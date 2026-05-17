<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{User, Product, Order, Withdrawal, Setting, SellerBalance};
use App\Services\{EmailService};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Hash, Storage, DB};

class AdminController extends Controller
{
    private function monthExpr(string $col): string
    {
        return DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', {$col})"
            : "DATE_FORMAT({$col}, '%Y-%m')";
    }

    public function dashboard()
    {
        $stats = [
            'total_sellers'       => User::where('role','seller')->count(),
            'total_buyers'        => User::where('role','buyer')->count(),
            'total_products'      => Product::count(),
            'published_products'  => Product::where('status','published')->count(),
            'total_orders'        => Order::count(),
            'paid_orders'         => Order::where('status','paid')->count(),
            'total_revenue'       => Order::where('status','paid')->sum('total'),
            'pending_withdrawals' => Withdrawal::where('status','pending')->count(),
        ];
        $recentOrders   = Order::with(['product','seller'])->latest()->take(10)->get();
        $topSellers     = User::where('role','seller')->orderByDesc('total_sales')->take(5)->get();
        $sortKey        = $this->monthExpr('paid_at');
        $monthlyRevenue = Order::where('status','paid')->whereDate('paid_at','>=',now()->subMonths(6))
            ->selectRaw("{$sortKey} as sort_key, SUM(total) as total")
            ->groupBy('sort_key')->orderBy('sort_key')->get();
        return view('admin.dashboard.index', compact('stats','recentOrders','topSellers','monthlyRevenue'));
    }

    public function sellers(Request $request)
    {
        $q = User::where('role','seller');
        if ($request->search) { $s='%'.$request->search.'%'; $q->where(fn($x)=>$x->where('name','like',$s)->orWhere('email','like',$s)->orWhere('username','like',$s)); }
        if ($request->status === 'active')   $q->where('is_active', true);
        if ($request->status === 'inactive') $q->where('is_active', false);
        $sellers = $q->withCount(['products'=>fn($x)=>$x->where('status','published')])->latest()->paginate(20)->withQueryString();
        return view('admin.sellers.index', compact('sellers'));
    }

    public function toggleSeller(User $user) { $user->update(['is_active'=>!$user->is_active]); return back()->with('success','Status seller diperbarui.'); }

    public function users(Request $request)
    {
        $q = User::query();
        if ($request->role)   $q->where('role', $request->role);
        if ($request->search) { $s='%'.$request->search.'%'; $q->where(fn($x)=>$x->where('name','like',$s)->orWhere('email','like',$s)); }
        $users = $q->latest()->paginate(20)->withQueryString();
        return view('admin.users.index', compact('users'));
    }

    public function createUser() { return view('admin.users.create'); }

    public function storeUser(Request $request)
    {
        $request->validate(['name'=>'required|string|max:100','email'=>'required|email|unique:users','password'=>'required|min:8','role'=>'required|in:admin,seller,buyer']);
        $user = User::create([
            'name'=>strip_tags($request->name),'username'=>User::generateUsername($request->name),
            'email'=>$request->email,'password'=>Hash::make($request->password),'role'=>$request->role,
            'phone'=>$request->phone,'is_active'=>$request->boolean('is_active',true),
            'store_name'=>strip_tags($request->name)."'s Lapak",
        ]);
        if ($user->isSeller()) SellerBalance::create(['user_id'=>$user->id]);
        return redirect()->route('admin.users')->with('success','User berhasil ditambahkan.');
    }

    public function editUser(User $user) { return view('admin.users.edit', compact('user')); }

    public function updateUser(Request $request, User $user)
    {
        $request->validate(['name'=>'required|string|max:100','email'=>'required|email|unique:users,email,'.$user->id,'role'=>'required|in:admin,seller,buyer','is_active'=>'required|boolean']);
        $data = $request->only('name','email','role','phone','is_active');
        if ($request->filled('password')) $data['password'] = Hash::make($request->password);
        $user->update($data);
        return redirect()->route('admin.users')->with('success','User berhasil diperbarui.');
    }

    public function deleteUser(User $user)
    {
        if ($user->isAdmin()) return back()->with('error','Admin tidak bisa dihapus.');
        $user->delete();
        return back()->with('success','User dihapus.');
    }

    public function products(Request $request)
    {
        $q = Product::with(['user','category']);
        if ($request->status) $q->where('status', $request->status);
        if ($request->search) $q->where('name','like','%'.$request->search.'%');
        $products = $q->latest()->paginate(20)->withQueryString();
        return view('admin.products.index', compact('products'));
    }

    public function toggleProduct(Product $product) { $product->update(['status'=>$product->status==='published'?'archived':'published']); return back()->with('success','Status produk diperbarui.'); }
    public function deleteProduct(Product $product) { $product->delete(); return back()->with('success','Produk dihapus.'); }

    public function orders(Request $request)
    {
        $q = Order::with(['product','seller']);
        if ($request->status) $q->where('status', $request->status);
        if ($request->search) { $s='%'.$request->search.'%'; $q->where(fn($x)=>$x->where('order_code','like',$s)->orWhere('buyer_email','like',$s)); }
        $orders = $q->latest()->paginate(20)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function orderDetail(Order $order) { $order->load(['product','seller','user']); return view('admin.orders.detail', compact('order')); }

    /**
     * Manual mark-as-paid (untuk dev tanpa webhook).
     */
    public function markOrderPaid(Order $order)
    {
        if ($order->status === 'paid') return back()->with('error','Order ini sudah paid.');
        $order->update(['status'=>'paid','paid_at'=>now(),'payment_method'=>'manual']);
        $commission = (int)(Setting::get('seller_commission', 80)) / 100;
        $earn       = $order->total * $commission;
        $bal        = SellerBalance::firstOrCreate(['user_id'=>$order->seller_id],['balance'=>0,'total_earned'=>0,'total_withdrawn'=>0]);
        $bal->increment('balance', $earn); $bal->increment('total_earned', $earn);
        if ($order->product) { $order->product->increment('total_sales'); User::where('id',$order->product->user_id)->increment('total_sales'); }
        try { app(EmailService::class)->sendOrderPaid(['order_code'=>$order->order_code,'buyer_name'=>$order->buyer_name,'buyer_email'=>$order->buyer_email,'seller_name'=>$order->product?->user?->name??'','seller_email'=>$order->product?->user?->email??'','store_name'=>$order->product?->user?->effective_store_name??'','product_name'=>$order->product?->name??'-','total'=>$order->total,'download_token'=>$order->download_token]); } catch (\Throwable $e) { \Log::error('markOrderPaid email: '.$e->getMessage()); }
        return back()->with('success','Order ditandai paid + email terkirim.');
    }

    /* ─────────── WITHDRAWALS ─────────── */

    public function withdrawals(Request $request)
    {
        $q = Withdrawal::with('user');
        if ($request->status) $q->where('status', $request->status);
        $withdrawals = $q->latest()->paginate(20)->withQueryString();
        return view('admin.withdraw.index', compact('withdrawals'));
    }

    public function withdrawalDetail(Withdrawal $withdrawal)
    {
        $withdrawal->load('user');
        return view('admin.withdraw.detail', compact('withdrawal'));
    }

    /**
     * Proses penarikan — dengan upload bukti transfer + email ke seller.
     * Form submit bisa lama karena kirim email (normal).
     */
    public function processWithdrawal(Request $request, Withdrawal $withdrawal)
    {
        // Kalau sudah processed, block submit lagi
        if ($withdrawal->status === 'processed') {
            return back()->with('error','Penarikan ini sudah diproses sebelumnya.');
        }

        $request->validate([
            'status'       => 'required|in:approved,rejected,processed',
            'admin_notes'  => 'nullable|string|max:500',
            'transfer_ref' => 'nullable|string|max:100',
            'proof_image'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        $data = [
            'status'       => $request->status,
            'admin_notes'  => $request->admin_notes,
            'transfer_ref' => $request->transfer_ref,
        ];

        if ($request->status === 'processed') {
            $data['processed_at'] = now();
        }

        // Upload bukti transfer
        if ($request->hasFile('proof_image')) {
            if ($withdrawal->proof_image && !str_starts_with($withdrawal->proof_image, 'http')) {
                Storage::disk('public')->delete($withdrawal->proof_image);
            }
            $data['proof_image'] = $request->file('proof_image')->store('withdrawals/proofs', 'public');
        }

        // Refund saldo kalau rejected
        if ($request->status === 'rejected' && $withdrawal->status !== 'rejected') {
            $balance = SellerBalance::where('user_id', $withdrawal->user_id)->first();
            if ($balance) {
                $balance->increment('balance', $withdrawal->amount);
                $balance->decrement('total_withdrawn', $withdrawal->amount);
            }
        }

        $withdrawal->update($data);

        // Email notif ke seller
        try {
            $proofUrl = !empty($data['proof_image'])
                ? Storage::disk('public')->url($data['proof_image'])
                : (!empty($withdrawal->proof_image) ? Storage::disk('public')->url($withdrawal->proof_image) : null);

            app(EmailService::class)->sendWithdrawalProcessed([
                'seller_name'    => $withdrawal->user?->name ?? '-',
                'seller_email'   => $withdrawal->user?->email ?? '',
                'amount'         => $withdrawal->amount,
                'status'         => $request->status,
                'admin_notes'    => $request->admin_notes ?? '',
                'transfer_ref'   => $request->transfer_ref ?? '',
                'proof_url'      => $proofUrl,
            ]);
        } catch (\Throwable $e) {
            \Log::error('Withdrawal email seller error: '.$e->getMessage());
        }

        $label = match($request->status) {
            'approved'  => 'disetujui',
            'rejected'  => 'ditolak',
            'processed' => 'ditandai selesai',
            default     => 'diperbarui',
        };

        return redirect()->route('admin.withdrawals.detail', $withdrawal)
            ->with('success', "Penarikan berhasil {$label} dan email notifikasi terkirim ke seller.");
    }

    /* ─────────── SETTINGS ─────────── */

    public function settings() { $settings = Setting::all()->keyBy('key'); return view('admin.settings.index', compact('settings')); }

    public function saveSettings(Request $request)
    {
        // List checkbox-style settings — kalau gak di-submit (unchecked),
        // browser GAK kirim key-nya. Kita harus set ke 0 manual.
        $checkboxes = ['maintenance_mode', 'lp_enable_testimonies', 'lp_enable_partners'];

        $data = $request->except(['_token', '_method']);

        // Pastiin checkbox yang missing di-set ke 0 (off)
        foreach ($checkboxes as $cb) {
            if (!array_key_exists($cb, $data)) {
                $data[$cb] = 0;
            }
        }

        foreach ($data as $k => $v) {
            Setting::set($k, $v);
        }

        return back()->with('success', 'Pengaturan disimpan.');
    }
}
