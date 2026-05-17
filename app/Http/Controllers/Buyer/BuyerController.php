<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BuyerController extends Controller
{
    /**
     * Halaman riwayat pembelian — masuk ke menu sidebar dashboard.
     */
    public function purchases()
    {
        $user = Auth::user();

        $orders = Order::where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('buyer_email', $user->email);
            })
            ->with(['product', 'product.user'])
            ->latest()
            ->paginate(10);

        $stats = [
            'total_orders' => Order::where(fn($q) => $q->where('user_id', $user->id)->orWhere('buyer_email', $user->email))->count(),
            'paid_orders'  => Order::where(fn($q) => $q->where('user_id', $user->id)->orWhere('buyer_email', $user->email))->where('status', 'paid')->count(),
            'pending'      => Order::where(fn($q) => $q->where('user_id', $user->id)->orWhere('buyer_email', $user->email))->where('status', 'pending')->count(),
        ];

        return view('buyer.dashboard', compact('user', 'orders', 'stats'));
    }

    /**
     * Backward-compat alias — supaya route name `buyer.dashboard` lama
     * tetap bekerja (di-redirect via routes/web.php), tapi bila ada
     * controller call langsung, tetap tersedia.
     */
    public function dashboard()
    {
        return $this->purchases();
    }
}
