<?php

namespace App\Services;

use Illuminate\Support\Facades\{Log, Mail};

/**
 * EmailService — SMTP via PHPMailer, fallback ke Laravel Mail.
 *
 * FROM address selalu dari .env:
 *   MAIL_FROM_ADDRESS=noreply@arifsiddikm.com
 *   MAIL_FROM_NAME="LapakDigital"
 *
 * Setelah update .env: php artisan config:clear
 */
class EmailService
{
    private function from(): array
    {
        return [
            env('MAIL_FROM_ADDRESS', 'noreply@lapakdigital.com'),
            env('MAIL_FROM_NAME', 'LapakDigital'),
        ];
    }

    private function hasPhpMailer(): bool
    {
        return class_exists('\PHPMailer\PHPMailer\PHPMailer');
    }

    /* ─────────────────────────────────────────────
     *  PUBLIC METHODS
     * ───────────────────────────────────────────── */

    public function sendOrderPaid(array $data): bool
    {
        try {
            $dl = route('download.file', $data['download_token']);

            $buyerOk = $this->send(
                $data['buyer_email'],
                $data['buyer_name'] ?? '',
                '✅ Pembayaran Berhasil — '.$data['order_code'],
                $this->tplBuyer($data, $dl)
            );

            $sellerOk = true;
            if (!empty($data['seller_email'])) {
                $sellerOk = $this->send(
                    $data['seller_email'],
                    $data['seller_name'] ?? '',
                    '🎉 Pesanan Baru Masuk — '.$data['order_code'],
                    $this->tplSeller($data)
                );
            }

            return $buyerOk && $sellerOk;
        } catch (\Throwable $e) {
            Log::error('EmailService::sendOrderPaid '.$e->getMessage());
            return false;
        }
    }

    public function sendWelcome(string $name, string $email): bool
    {
        try {
            $dashboard = route('dashboard.index');
            $safeName  = htmlspecialchars($name);
            $body = <<<HTML
<div style="font-family:'Segoe UI',sans-serif;max-width:560px;margin:0 auto;">
  <div style="background:linear-gradient(135deg,#16a34a,#22c55e);padding:28px;border-radius:12px;text-align:center;">
    <h1 style="color:#fff;margin:0;">Selamat Datang, {$safeName}! 🎉</h1>
  </div>
  <div style="background:#fff;padding:24px;border-radius:12px;margin-top:14px;">
    <p style="color:#374151;">Akun Anda di LapakDigital berhasil dibuat. Saatnya bikin lapak digitalmu!</p>
    <div style="text-align:center;margin-top:20px;">
      <a href="{$dashboard}" style="background:#16a34a;color:#fff;padding:12px 28px;border-radius:10px;text-decoration:none;font-weight:700;display:inline-block;">Buka Dashboard</a>
    </div>
  </div>
</div>
HTML;
            return $this->send($email, $name, '🎉 Selamat Datang di LapakDigital!', $body);
        } catch (\Throwable $e) {
            Log::error('EmailService::sendWelcome '.$e->getMessage());
            return false;
        }
    }

    /**
     * Kirim notif ke ADMIN ketika seller request penarikan saldo.
     */
    public function sendWithdrawalRequest(array $data): bool
    {
        try {
            $adminEmail = env('ADMIN_EMAIL');
            if (!$adminEmail) {
                Log::warning('EmailService::sendWithdrawalRequest — ADMIN_EMAIL not set');
                return false;
            }
            $adminUrl = url('/admin/penarikan');
            $amount   = 'Rp '.number_format($data['amount'], 0, ',', '.');
            $seller   = htmlspecialchars($data['seller_name'] ?? '-');
            $bank     = htmlspecialchars($data['bank_name'] ?? '-');
            $accNum   = htmlspecialchars($data['account_number'] ?? '-');
            $accName  = htmlspecialchars($data['account_name'] ?? '-');

            $body = <<<HTML
<div style="font-family:'Segoe UI',sans-serif;max-width:560px;margin:0 auto;background:#f9fafb;padding:20px;border-radius:16px;">
  <div style="background:linear-gradient(135deg,#1e40af,#3b82f6);padding:24px;border-radius:12px;text-align:center;">
    <h1 style="color:#fff;margin:0;font-size:20px;">💰 Permintaan Penarikan Baru</h1>
  </div>
  <div style="background:#fff;padding:24px;border-radius:12px;margin-top:14px;">
    <p style="color:#374151;">Ada permintaan penarikan saldo masuk yang perlu diproses:</p>
    <table style="width:100%;border-collapse:collapse;font-size:14px;">
      <tr><td style="padding:7px 0;color:#6b7280;">Seller</td><td style="text-align:right;font-weight:700;">{$seller}</td></tr>
      <tr><td style="padding:7px 0;color:#6b7280;">Jumlah</td><td style="text-align:right;font-weight:800;color:#15803d;">{$amount}</td></tr>
      <tr><td style="padding:7px 0;color:#6b7280;">Bank</td><td style="text-align:right;">{$bank}</td></tr>
      <tr><td style="padding:7px 0;color:#6b7280;">No. Rekening</td><td style="text-align:right;font-family:monospace;">{$accNum}</td></tr>
      <tr><td style="padding:7px 0;color:#6b7280;">Atas Nama</td><td style="text-align:right;">{$accName}</td></tr>
    </table>
    <div style="text-align:center;margin-top:20px;">
      <a href="{$adminUrl}" style="background:#1e40af;color:#fff;padding:12px 28px;border-radius:10px;text-decoration:none;font-weight:700;display:inline-block;">Buka Panel Admin</a>
    </div>
  </div>
</div>
HTML;
            return $this->send($adminEmail, 'Admin LapakDigital', '💰 Permintaan Penarikan Baru — '.$seller, $body);
        } catch (\Throwable $e) {
            Log::error('EmailService::sendWithdrawalRequest '.$e->getMessage());
            return false;
        }
    }

    /**
     * Kirim notif ke SELLER ketika admin approve/reject/process penarikan.
     */
    public function sendWithdrawalProcessed(array $data): bool
    {
        try {
            $sellerEmail = $data['seller_email'] ?? null;
            if (!$sellerEmail) return false;

            $status  = $data['status'] ?? '';
            $amount  = 'Rp '.number_format($data['amount'], 0, ',', '.');
            $seller  = htmlspecialchars($data['seller_name'] ?? '-');
            $notes   = htmlspecialchars($data['admin_notes'] ?? '-');
            $ref     = htmlspecialchars($data['transfer_ref'] ?? '');
            $proofHtml = !empty($data['proof_url'])
                ? "<tr><td style='padding:7px 0;color:#6b7280;'>Bukti Transfer</td><td style='text-align:right;'><a href='{$data['proof_url']}' style='color:#15803d;'>Lihat Bukti</a></td></tr>"
                : '';

            $refHtml = !empty($ref)
                ? "<tr><td style='padding:7px 0;color:#6b7280;'>No. Referensi</td><td style='text-align:right;font-family:monospace;'>{$ref}</td></tr>"
                : '';

            [$emoji, $statusLabel, $headerColor] = match($status) {
                'approved'  => ['✅', 'Disetujui', 'linear-gradient(135deg,#15803d,#22c55e)'],
                'rejected'  => ['❌', 'Ditolak', 'linear-gradient(135deg,#dc2626,#ef4444)'],
                'processed' => ['🏦', 'Dana Ditransfer', 'linear-gradient(135deg,#15803d,#22c55e)'],
                default     => ['📋', ucfirst($status), 'linear-gradient(135deg,#374151,#6b7280)'],
            };

            $dashboard = route('dashboard.withdrawals');

            $body = <<<HTML
<div style="font-family:'Segoe UI',sans-serif;max-width:560px;margin:0 auto;background:#f9fafb;padding:20px;border-radius:16px;">
  <div style="background:{$headerColor};padding:24px;border-radius:12px;text-align:center;">
    <h1 style="color:#fff;margin:0;font-size:20px;">{$emoji} Penarikan {$statusLabel}</h1>
  </div>
  <div style="background:#fff;padding:24px;border-radius:12px;margin-top:14px;">
    <p style="color:#374151;">Halo <b>{$seller}</b>, berikut update status penarikan saldomu:</p>
    <table style="width:100%;border-collapse:collapse;font-size:14px;">
      <tr><td style="padding:7px 0;color:#6b7280;">Status</td><td style="text-align:right;font-weight:700;">{$emoji} {$statusLabel}</td></tr>
      <tr><td style="padding:7px 0;color:#6b7280;">Jumlah</td><td style="text-align:right;font-weight:800;color:#15803d;">{$amount}</td></tr>
      <tr><td style="padding:7px 0;color:#6b7280;">Catatan Admin</td><td style="text-align:right;">{$notes}</td></tr>
      {$refHtml}
      {$proofHtml}
    </table>
    <div style="text-align:center;margin-top:20px;">
      <a href="{$dashboard}" style="background:#16a34a;color:#fff;padding:12px 28px;border-radius:10px;text-decoration:none;font-weight:700;display:inline-block;">Lihat Dashboard Saldo</a>
    </div>
  </div>
</div>
HTML;
            $subject = "{$emoji} Penarikan Saldo {$statusLabel} — LapakDigital";
            return $this->send($sellerEmail, $seller, $subject, $body);
        } catch (\Throwable $e) {
            Log::error('EmailService::sendWithdrawalProcessed '.$e->getMessage());
            return false;
        }
    }

    /* ─────────────────────────────────────────────
     *  INTERNAL HELPERS
     * ───────────────────────────────────────────── */

    private function send(string $toEmail, string $toName, string $subject, string $htmlBody): bool
    {
        Log::info('EmailService::send attempting', ['to' => $toEmail, 'subject' => $subject]);

        if ($this->hasPhpMailer()) {
            $ok = $this->sendViaPhpMailer($toEmail, $toName, $subject, $htmlBody);
            if ($ok) { Log::info('Email sent via PHPMailer', ['to' => $toEmail]); return true; }
            Log::warning('PHPMailer gagal, fallback ke Laravel Mail');
        }

        $ok = $this->sendViaLaravelMail($toEmail, $toName, $subject, $htmlBody);
        if ($ok) { Log::info('Email sent via Laravel Mail', ['to' => $toEmail]); return true; }
        Log::error('Email send failed via all methods', ['to' => $toEmail]);
        return false;
    }

    private function sendViaPhpMailer(string $toEmail, string $toName, string $subject, string $htmlBody): bool
    {
        try {
            $mailerClass = '\PHPMailer\PHPMailer\PHPMailer';
            $mail = new $mailerClass(true);
            $mail->isSMTP();
            $mail->Host     = env('MAIL_HOST', 'smtp.hostinger.com');
            $mail->SMTPAuth = true;
            $mail->Username = env('MAIL_USERNAME');
            $mail->Password = env('MAIL_PASSWORD');

            $enc = strtolower((string) env('MAIL_ENCRYPTION', 'ssl'));
            $mail->SMTPSecure = in_array($enc, ['ssl','smtps'])
                ? $mailerClass::ENCRYPTION_SMTPS
                : $mailerClass::ENCRYPTION_STARTTLS;
            $mail->Port    = (int) env('MAIL_PORT', 465);
            $mail->CharSet = 'UTF-8';
            $mail->Timeout = 15;

            [$fromAddr, $fromName] = $this->from();
            $mail->setFrom($fromAddr, $fromName);
            $mail->addAddress($toEmail, $toName);
            $mail->Subject = $subject;
            $mail->isHTML(true);
            $mail->Body    = $htmlBody;
            $mail->AltBody = strip_tags($htmlBody);
            $mail->send();
            return true;
        } catch (\Throwable $e) {
            Log::error('PHPMailer send failed: '.$e->getMessage(), [
                'host'    => env('MAIL_HOST'),
                'port'    => env('MAIL_PORT'),
                'user'    => env('MAIL_USERNAME'),
                'errInfo' => isset($mail) ? ($mail->ErrorInfo ?? '') : '',
            ]);
            return false;
        }
    }

    private function sendViaLaravelMail(string $toEmail, string $toName, string $subject, string $htmlBody): bool
    {
        try {
            [$fromAddr, $fromName] = $this->from();
            Mail::html($htmlBody, function ($message) use ($toEmail, $toName, $subject, $fromAddr, $fromName) {
                $message->from($fromAddr, $fromName)->to($toEmail, $toName)->subject($subject);
            });
            return true;
        } catch (\Throwable $e) {
            Log::error('Laravel Mail send failed: '.$e->getMessage());
            return false;
        }
    }

    private function tplBuyer(array $d, string $dl): string
    {
        $total       = 'Rp '.number_format($d['total'], 0, ',', '.');
        $productName = htmlspecialchars($d['product_name'] ?? '-');
        $buyerName   = htmlspecialchars($d['buyer_name']);
        $orderCode   = htmlspecialchars($d['order_code']);
        $storeName   = htmlspecialchars($d['store_name'] ?? 'LapakDigital');
        return <<<HTML
<div style="font-family:'Segoe UI',sans-serif;max-width:560px;margin:0 auto;background:#f9fafb;padding:20px;border-radius:16px;">
  <div style="background:linear-gradient(135deg,#16a34a,#22c55e);padding:28px;border-radius:12px;text-align:center;">
    <h1 style="color:#fff;margin:0;font-size:22px;">✅ Pembayaran Berhasil!</h1>
    <p style="color:rgba(255,255,255,.85);margin:6px 0 0;font-size:13px;">Terima kasih berbelanja di {$storeName}</p>
  </div>
  <div style="background:#fff;padding:24px;border-radius:12px;margin-top:14px;">
    <p style="color:#374151;">Halo <b>{$buyerName}</b>, pesanan kamu sudah kami terima.</p>
    <table style="width:100%;border-collapse:collapse;font-size:14px;">
      <tr><td style="padding:7px 0;color:#6b7280;">Kode Order</td><td style="text-align:right;font-weight:700;font-family:monospace;">{$orderCode}</td></tr>
      <tr><td style="padding:7px 0;color:#6b7280;">Produk</td><td style="text-align:right;">{$productName}</td></tr>
      <tr><td style="padding:7px 0;color:#6b7280;">Toko</td><td style="text-align:right;">{$storeName}</td></tr>
      <tr><td style="padding:7px 0;color:#6b7280;">Total Bayar</td><td style="text-align:right;font-weight:800;color:#16a34a;">{$total}</td></tr>
    </table>
    <div style="text-align:center;margin-top:24px;">
      <a href="{$dl}" style="background:#16a34a;color:#fff;padding:12px 32px;border-radius:10px;text-decoration:none;font-weight:700;font-size:15px;display:inline-block;">📥 Download File Produk</a>
    </div>
    <p style="color:#9ca3af;font-size:12px;text-align:center;margin-top:14px;">Link aktif 30 hari · Maks. 5× download</p>
  </div>
</div>
HTML;
    }

    private function tplSeller(array $d): string
    {
        $total       = 'Rp '.number_format($d['total'], 0, ',', '.');
        $productName = htmlspecialchars($d['product_name'] ?? '-');
        $buyerName   = htmlspecialchars($d['buyer_name']);
        $buyerEmail  = htmlspecialchars($d['buyer_email']);
        $orderCode   = htmlspecialchars($d['order_code']);
        $sellerName  = htmlspecialchars($d['seller_name'] ?? 'Penjual');
        $dashboard   = route('dashboard.orders');
        return <<<HTML
<div style="font-family:'Segoe UI',sans-serif;max-width:560px;margin:0 auto;background:#f9fafb;padding:20px;border-radius:16px;">
  <div style="background:linear-gradient(135deg,#15803d,#22c55e);padding:28px;border-radius:12px;text-align:center;">
    <h1 style="color:#fff;margin:0;font-size:22px;">🎉 Pesanan Baru!</h1>
    <p style="color:rgba(255,255,255,.85);margin:6px 0 0;font-size:13px;">Ada pembelian masuk di lapakmu</p>
  </div>
  <div style="background:#fff;padding:24px;border-radius:12px;margin-top:14px;">
    <p style="color:#374151;">Halo <b>{$sellerName}</b>! Pesanan baru sudah dibayar.</p>
    <table style="width:100%;border-collapse:collapse;font-size:14px;">
      <tr><td style="padding:7px 0;color:#6b7280;">Kode Order</td><td style="text-align:right;font-weight:700;font-family:monospace;">{$orderCode}</td></tr>
      <tr><td style="padding:7px 0;color:#6b7280;">Produk</td><td style="text-align:right;">{$productName}</td></tr>
      <tr><td style="padding:7px 0;color:#6b7280;">Pembeli</td><td style="text-align:right;">{$buyerName}<br><span style="color:#9ca3af;font-size:12px;">{$buyerEmail}</span></td></tr>
      <tr><td style="padding:7px 0;color:#6b7280;">Total</td><td style="text-align:right;font-weight:800;color:#16a34a;">{$total}</td></tr>
    </table>
    <div style="text-align:center;margin-top:24px;">
      <a href="{$dashboard}" style="background:#16a34a;color:#fff;padding:12px 32px;border-radius:10px;text-decoration:none;font-weight:700;font-size:15px;display:inline-block;">📊 Lihat di Dashboard</a>
    </div>
  </div>
</div>
HTML;
    }
}
