<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\{Order, Product, User, PaymentLog, SellerBalance, Setting};
use App\Services\{MidtransService, EmailService};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Log};
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function __construct(
        protected MidtransService $midtrans,
        protected EmailService    $email
    ) {}

    public function checkout(Request $request, string $username, string $slug)
    {
        $seller  = User::where('username',$username)->whereIn('role',['seller','buyer'])->firstOrFail();
        $product = Product::where('user_id',$seller->id)->where('slug',$slug)->published()->firstOrFail();
        return view('public.checkout.index', compact('seller','product'));
    }

    public function processCheckout(Request $request, string $username, string $slug)
    {
        $seller  = User::where('username',$username)->whereIn('role',['seller','buyer'])->firstOrFail();
        $product = Product::where('user_id',$seller->id)->where('slug',$slug)->published()->firstOrFail();

        $request->validate([
            'buyer_name'  => 'required|string|max:100',
            'buyer_email' => 'required|email',
            'buyer_phone' => 'nullable|string|max:20',
        ]);

        $price = $product->effective_price;

        $order = Order::create([
            'order_code'          => Order::generateOrderCode(),
            'user_id'             => Auth::id(),
            'product_id'          => $product->id,
            'seller_id'           => $seller->id,
            'buyer_name'          => strip_tags($request->buyer_name),
            'buyer_email'         => $request->buyer_email,
            'buyer_phone'         => $request->buyer_phone,
            'price'               => $price,
            'total'               => $price,
            'status'              => 'pending',
            'expired_at'          => now()->addDay(),
            'download_token'      => Str::random(64),
            'download_limit'      => 5,
            'download_expired_at' => now()->addDays(30),
        ]);

        $result = $this->midtrans->getSnapToken([
            'order_id'     => $order->order_code,
            'total'        => (int)$price,
            'name'         => $order->buyer_name,
            'email'        => $order->buyer_email,
            'phone'        => $order->buyer_phone ?? '0',
            'product_name' => $product->name,
        ]);

        if (!$result['success']) {
            $order->delete();
            return back()->with('error', $result['message']);
        }

        $order->update(['snap_token'=>$result['snap_token']]);

        return view('public.checkout.pay', [
            'order'       => $order,
            'product'     => $product,
            'seller'      => $seller,
            'snap_token'  => $result['snap_token'],
            'client_key'  => config('midtrans.client_key'),
            'snap_js_url' => config('midtrans.snap_js_url'),
        ]);
    }

    /**
     * Webhook handler dari Midtrans/Riplabs.
     * Reachable hanya kalau server publik. Di local dev, fallback ke finishRedirect.
     */
    public function notification(Request $request)
    {
        Log::info('Midtrans notification', $request->all());

        $result = $this->midtrans->handleNotification($request->all());
        if (!$result['success']) return response()->json(['status'=>false,'message'=>$result['message']], 400);

        $order = Order::where('order_code',$result['order_id'])->first();
        if (!$order) return response()->json(['status'=>false,'message'=>'Order not found'], 404);

        PaymentLog::create([
            'order_id'           => $order->id,
            'transaction_status' => $result['transaction_status'],
            'payment_type'       => $result['payment_type'],
            'raw_payload'        => $request->all(),
        ]);

        $newStatus = $this->midtrans->resolveOrderStatus(
            $result['transaction_status'],
            $request->get('fraud_status','accept')
        );

        $this->handleStatusChange($order, $newStatus, $result['payment_type'] ?? null);

        return response()->json(['status'=>true,'message'=>'OK']);
    }

    /**
     * Centralized handler untuk perubahan status order.
     * Dipanggil dari webhook DAN dari finishRedirect (sebagai fallback).
     * Idempotent: bisa dipanggil multiple kali, tidak akan double-credit.
     */
    private function handleStatusChange(Order $order, string $newStatus, ?string $paymentMethod = null): void
    {
        if ($newStatus === 'paid' && $order->status !== 'paid') {
            $order->update([
                'status'         => 'paid',
                'payment_method' => $paymentMethod ?? $order->payment_method ?? 'auto',
                'paid_at'        => now(),
            ]);

            // Credit seller commission
            $product = $order->product;
            if ($product) {
                $commission = (int)(Setting::get('seller_commission', 80)) / 100;
                $earn       = $order->total * $commission;
                $bal        = SellerBalance::firstOrCreate(
                    ['user_id' => $product->user_id],
                    ['balance'=>0,'total_earned'=>0,'total_withdrawn'=>0]
                );
                $bal->increment('balance', $earn);
                $bal->increment('total_earned', $earn);
                $product->increment('total_sales');
                User::where('id', $product->user_id)->increment('total_sales');
            }

            // Send notification email (buyer + seller)
            try {
                $this->email->sendOrderPaid([
                    'order_code'     => $order->order_code,
                    'buyer_name'     => $order->buyer_name,
                    'buyer_email'    => $order->buyer_email,
                    'seller_name'    => $product?->user?->name ?? '',
                    'seller_email'   => $product?->user?->email ?? '',
                    'store_name'     => $product?->user?->effective_store_name ?? 'LapakDigital',
                    'product_name'   => $product?->name ?? '-',
                    'total'          => $order->total,
                    'download_token' => $order->download_token,
                ]);
                Log::info('Order paid email sent', ['order' => $order->order_code]);
            } catch (\Throwable $e) {
                Log::error('Email sendOrderPaid failed: '.$e->getMessage());
            }
        } elseif (in_array($newStatus, ['failed','expired'])) {
            $order->update(['status' => $newStatus]);
        }
    }

    /**
     * Redirect handler setelah Snap finish.
     *
     * IMPORTANT: Di local development webhook `notification()` GAK akan ke-trigger
     * karena Midtrans/Riplabs gak bisa reach localhost. Akibatnya order tetap
     * 'pending' selamanya dan download akan 403.
     *
     * Jadi di sini kita FALLBACK: kalau Midtrans redirect ke sini dengan
     * `transaction_status=settlement` atau `capture` (yang artinya bayaran sukses
     * dari sisi Midtrans), kita trigger handleStatusChange manual.
     *
     * Aman karena handleStatusChange idempotent — kalau webhook beneran kepanggil
     * duluan, status udah paid, blok mark-paid akan di-skip.
     */
    public function finishRedirect(Request $request)
    {
        $orderId = $request->get('order_id');
        if (!$orderId) return redirect()->route('home');

        $order = Order::where('order_code',$orderId)->with(['product','product.user'])->first();
        if (!$order) return redirect()->route('home')->with('error','Order tidak ditemukan.');

        $transactionStatus = $request->get('transaction_status');
        $paymentType       = $request->get('payment_type');
        $statusCode        = $request->get('status_code'); // 200 = success

        // FALLBACK: trigger paid kalau Midtrans bilang settlement/capture
        // Berlaku di SEMUA env (local + production), karena handleStatusChange idempotent.
        if (in_array($transactionStatus, ['settlement','capture']) && $order->status !== 'paid') {
            Log::info('finishRedirect: triggering paid via fallback', [
                'order'   => $orderId,
                'tx_stat' => $transactionStatus,
            ]);

            $newStatus = $this->midtrans->resolveOrderStatus($transactionStatus, $request->get('fraud_status','accept'));
            $this->handleStatusChange($order, $newStatus, $paymentType);
            $order->refresh();
        }

        return view('public.payment.finish', compact('order','transactionStatus'));
    }

    public function downloadFile(string $token)
    {
        $order = Order::where('download_token',$token)->with('product')->firstOrFail();

        if (!$order->canDownload()) {
            // Lebih informatif untuk debug
            $reason = !$order->isPaid() ? 'Order belum dibayar.'
                    : ($order->download_count >= $order->download_limit ? 'Limit download tercapai.'
                    : 'Link download sudah kadaluarsa.');
            abort(403, 'Link download tidak valid: '.$reason);
        }

        $product = $order->product;
        if (!$product || !$product->file_path) abort(404,'File produk tidak tersedia.');

        // Build full path. Storage::disk('private') maps ke storage/app/private/
        $path = storage_path('app/private/'.$product->file_path);

        // Fallback: kalau file ditaruh di disk default 'local' (storage/app/),
        // file_path sudah berisi path relatif. Cek beberapa kemungkinan lokasi.
        if (!file_exists($path)) {
            $alt = storage_path('app/'.$product->file_path);
            if (file_exists($alt)) {
                $path = $alt;
            } else {
                Log::error('Download file not found', [
                    'product_id' => $product->id,
                    'file_path'  => $product->file_path,
                    'tried'      => [$path, $alt],
                ]);
                abort(404, 'File tidak ditemukan di server. Hubungi admin.');
            }
        }

        $order->increment('download_count');
        return response()->download($path, $product->file_name ?? basename($product->file_path));
    }

    public function checkStatus(string $orderCode)
    {
        $order = Order::where('order_code',$orderCode)->first();
        if (!$order) return response()->json(['status'=>false]);

        return response()->json([
            'status'       => true,
            'order_status' => $order->status,
            'is_paid'      => $order->isPaid(),
        ]);
    }
}
