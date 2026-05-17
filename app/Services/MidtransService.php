<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * MidtransService — Riplabs Bridge (default) + Direct Midtrans (fallback)
 *
 * Mode 1 PRIMARY: Riplabs Bridge
 *   POST ke RIPLABS_SNAPTOKEN_URL pakai RIPLABS_KEY
 *   Format: form-encoded {key, order_id, total_harga, nama, email, notelp, namaproduk}
 *   Response: {status: true, snaptoken: "uuid"} kalau sukses
 *
 * Mode 2 FALLBACK: Direct Midtrans Snap API
 *   Otomatis fallback kalau Mode 1 gagal (network, server error, dll)
 *   POST ke https://app.sandbox.midtrans.com/snap/v1/transactions
 *   Pakai MIDTRANS_SERVER_KEY sebagai BasicAuth
 */
class MidtransService
{
    public function getSnapToken(array $data): array
    {
        $riplabsKey = config('midtrans.riplabs_key');
        $riplabsUrl = config('midtrans.riplabs_snaptoken_url');

        // Coba Riplabs dulu (kalau env terisi)
        if (!empty($riplabsKey) && !empty($riplabsUrl)) {
            $result = $this->getSnapTokenViaRiplabs($data, $riplabsKey, $riplabsUrl);
            if ($result['success']) {
                return $result;
            }

            Log::warning('Riplabs gagal, fallback ke direct Midtrans', [
                'message' => $result['message'] ?? '',
            ]);
            // continue ke direct...
        }

        return $this->getSnapTokenViaMidtrans($data);
    }

    private function getSnapTokenViaRiplabs(array $data, string $key, string $url): array
    {
        try {
            Log::info('Midtrans: requesting via Riplabs', [
                'url'      => $url,
                'order_id' => $data['order_id'],
                'total'    => $data['total'],
            ]);

            $response = Http::timeout(30)
                ->withHeaders(['Accept' => 'application/json'])
                ->asForm()
                ->post($url, [
                    'key'         => $key,
                    'order_id'    => $data['order_id'],
                    'total_harga' => (string) (int) $data['total'],
                    'nama'        => $data['name'],
                    'email'       => $data['email'],
                    'notelp'      => $data['phone'] ?? '0',
                    'namaproduk'  => $data['product_name'],
                ]);

            $body = $response->body();
            $result = $response->json();

            Log::info('Riplabs response', [
                'status_code' => $response->status(),
                'body'        => $body,
            ]);

            // Sukses Riplabs: status: true, snaptoken: "..."
            if ($result && isset($result['status']) && $result['status'] === true && !empty($result['snaptoken'])) {
                return ['success' => true, 'snap_token' => $result['snaptoken']];
            }

            // Gagal — return error msg
            $msg = $result['message'] ?? $body;
            return ['success' => false, 'message' => 'Riplabs: '.$msg];
        } catch (\Throwable $e) {
            Log::error('Riplabs exception: '.$e->getMessage());
            return ['success' => false, 'message' => 'Riplabs error: '.$e->getMessage()];
        }
    }

    private function getSnapTokenViaMidtrans(array $data): array
    {
        $serverKey    = config('midtrans.server_key');
        $isProduction = config('midtrans.is_production', false);

        if (empty($serverKey)) {
            Log::error('MIDTRANS_SERVER_KEY belum di-set');
            return [
                'success' => false,
                'message' => 'Payment gateway belum dikonfigurasi (MIDTRANS_SERVER_KEY belum di-set).',
            ];
        }

        $endpoint = $isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $payload = [
            'transaction_details' => [
                'order_id'     => $data['order_id'],
                'gross_amount' => (int) $data['total'],
            ],
            'customer_details' => [
                'first_name' => substr($data['name'] ?? 'Customer', 0, 50),
                'email'      => $data['email'] ?? 'noreply@lapakdigital.com',
                'phone'      => $data['phone'] ?? '',
            ],
            'item_details' => [[
                'id'       => 'P'.substr($data['order_id'], -6),
                'price'    => (int) $data['total'],
                'quantity' => 1,
                'name'     => substr($data['product_name'] ?? 'Produk', 0, 50),
            ]],
        ];

        try {
            Log::info('Midtrans: requesting direct API', [
                'endpoint' => $endpoint,
                'order_id' => $data['order_id'],
            ]);

            $response = Http::timeout(30)
                ->withBasicAuth($serverKey, '')
                ->acceptJson()
                ->asJson()
                ->post($endpoint, $payload);

            $result = $response->json();
            Log::info('Midtrans response', ['code' => $response->status(), 'body' => $response->body()]);

            if ($response->successful() && !empty($result['token'])) {
                return ['success' => true, 'snap_token' => $result['token']];
            }

            $errMsg = isset($result['error_messages'])
                ? implode(', ', $result['error_messages'])
                : ($result['status_message'] ?? $response->body());

            return ['success' => false, 'message' => 'Midtrans: '.$errMsg];
        } catch (\Throwable $e) {
            Log::error('Midtrans direct exception: '.$e->getMessage());
            return ['success' => false, 'message' => 'Midtrans error: '.$e->getMessage()];
        }
    }

    public function handleNotification(array $data): array
    {
        $status  = $data['transaction_status'] ?? null;
        $type    = $data['payment_type'] ?? null;
        $orderId = $data['order_id'] ?? null;

        if (!$status || !$orderId) {
            return ['success' => false, 'message' => 'Data notifikasi tidak lengkap.'];
        }

        return [
            'success'            => true,
            'order_id'           => $orderId,
            'transaction_status' => $status,
            'payment_type'       => $type,
        ];
    }

    public function resolveOrderStatus(string $transactionStatus, string $fraudStatus = 'accept'): string
    {
        return match ($transactionStatus) {
            'capture'                 => $fraudStatus === 'challenge' ? 'pending' : 'paid',
            'settlement'              => 'paid',
            'pending'                 => 'pending',
            'deny','cancel','failure' => 'failed',
            'expire'                  => 'expired',
            'refund'                  => 'refunded',
            default                   => 'pending',
        };
    }
}
