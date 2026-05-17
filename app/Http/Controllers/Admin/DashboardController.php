<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{User, Product, Order, Withdrawal, Setting};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'    => User::where('role', '!=', 'admin')->count(),
            'total_sellers'  => User::where('role', 'seller')->count(),
            'total_products' => Product::count(),
            'total_orders'   => Order::count(),
            'paid_orders'    => Order::where('status', 'paid')->count(),
            'total_revenue'  => Order::where('status', 'paid')->sum('total'),
            'pending_withdrawals' => Withdrawal::where('status', 'pending')->count(),
        ];

        $recentOrders  = Order::with(['product', 'user'])->latest()->take(10)->get();
        $recentUsers   = User::where('role', '!=', 'admin')->latest()->take(5)->get();

        // Monthly revenue for chart (last 6 months)
        $monthlyRevenue = Order::where('status', 'paid')
            ->whereDate('paid_at', '>=', now()->subMonths(6))
            ->selectRaw('DATE_FORMAT(paid_at, "%Y-%m") as month, SUM(total) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.dashboard.index', compact('stats', 'recentOrders', 'recentUsers', 'monthlyRevenue'));
    }

    // ======== USERS ========
    public function users(Request $request)
    {
        $query = User::query();
        if ($request->role)   $query->where('role', $request->role);
        if ($request->search) {
            $s = '%' . $request->search . '%';
            $query->where(fn($q) => $q->where('name','like',$s)->orWhere('email','like',$s));
        }
        $users = $query->latest()->paginate(20)->withQueryString();
        return view('admin.users.index', compact('users'));
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|unique:users,email,' . $user->id,
            'role'    => 'required|in:admin,seller,buyer',
            'is_active'=> 'required|boolean',
        ]);
        $data = $request->only('name','email','role','phone','bio','whatsapp','is_active');
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        $user->update($data);
        return redirect()->route('admin.users')->with('success', 'User berhasil diperbarui.');
    }

    public function deleteUser(User $user)
    {
        if ($user->isAdmin()) return back()->with('error', 'Admin tidak dapat dihapus.');
        $user->delete();
        return back()->with('success', 'User berhasil dihapus.');
    }

    // ======== PRODUCTS ========
    public function products(Request $request)
    {
        $query = Product::with(['user','category']);
        if ($request->status)   $query->where('status', $request->status);
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        $products = $query->latest()->paginate(20)->withQueryString();
        return view('admin.products.index', compact('products'));
    }

    public function toggleProductStatus(Product $product)
    {
        $product->update(['status' => $product->status === 'published' ? 'archived' : 'published']);
        return back()->with('success', 'Status produk diperbarui.');
    }

    // ======== ORDERS ========
    public function orders(Request $request)
    {
        $query = Order::with(['product','user']);
        if ($request->status)  $query->where('status', $request->status);
        if ($request->search) {
            $s = '%' . $request->search . '%';
            $query->where(fn($q) => $q->where('order_code','like',$s)->orWhere('buyer_email','like',$s));
        }
        $orders = $query->latest()->paginate(20)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function orderDetail(Order $order)
    {
        $order->load(['product','user','logs']);
        return view('admin.orders.detail', compact('order'));
    }

    // ======== WITHDRAWALS ========
    public function withdrawals(Request $request)
    {
        $query = Withdrawal::with('user');
        if ($request->status) $query->where('status', $request->status);
        $withdrawals = $query->latest()->paginate(20)->withQueryString();
        return view('admin.withdrawals.index', compact('withdrawals'));
    }

    public function processWithdrawal(Request $request, Withdrawal $withdrawal)
    {
        $request->validate(['status' => 'required|in:approved,rejected,processed', 'admin_notes' => 'nullable|string']);
        $update = ['status' => $request->status, 'admin_notes' => $request->admin_notes];
        if ($request->status === 'processed') $update['processed_at'] = now();
        $withdrawal->update($update);
        return back()->with('success', 'Status penarikan diperbarui.');
    }

    // ======== SETTINGS ========
    public function settings()
    {
        $settings = Setting::all()->keyBy('key');
        return view('admin.settings.index', compact('settings'));
    }

    public function saveSettings(Request $request)
    {
        foreach ($request->except(['_token','_method']) as $key => $value) {
            Setting::set($key, $value);
        }
        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
