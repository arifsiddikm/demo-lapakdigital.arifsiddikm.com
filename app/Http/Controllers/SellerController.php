<?php

namespace App\Http\Controllers;

use App\Models\{Product, Order, Category, Withdrawal, SellerBalance};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SellerController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!Auth::check() || (!Auth::user()->isSeller() && !Auth::user()->isAdmin())) {
                abort(403);
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $user      = Auth::user();
        $balance   = $user->sellerBalance ?? SellerBalance::firstOrCreate(['user_id' => $user->id]);
        $totalProducts = Product::where('user_id', $user->id)->count();
        $totalSales    = Order::whereHas('product', fn($q) => $q->where('user_id', $user->id))->where('status','paid')->count();
        $recentOrders  = Order::whereHas('product', fn($q) => $q->where('user_id', $user->id))->with('product')->latest()->take(10)->get();

        return view('admin.seller.dashboard', compact('balance','totalProducts','totalSales','recentOrders'));
    }

    // ---- Products CRUD ----
    public function products(Request $request)
    {
        $products = Product::where('user_id', Auth::id())->with('category')->latest()->paginate(15)->withQueryString();
        return view('admin.seller.products', compact('products'));
    }

    public function createProduct()
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.seller.product-form', compact('categories'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:200',
            'category_id'       => 'required|exists:categories,id',
            'short_description' => 'required|string|max:500',
            'description'       => 'required|string',
            'price'             => 'required|numeric|min:1000',
            'discount_price'    => 'nullable|numeric|lt:price',
            'thumbnail'         => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'digital_file'      => 'required|file|max:51200', // 50MB
            'demo_url'          => 'nullable|url',
        ]);

        $slug = Str::slug($request->name) . '-' . Str::random(5);

        // Upload thumbnail
        $thumbPath = $request->file('thumbnail')->store('products/thumbnails', 'public');

        // Upload digital file (private)
        $file     = $request->file('digital_file');
        $filePath = $file->store('products/files', 'private');

        Product::create([
            'user_id'           => Auth::id(),
            'category_id'       => $request->category_id,
            'name'              => strip_tags($request->name),
            'slug'              => $slug,
            'short_description' => strip_tags($request->short_description),
            'description'       => $request->description, // CKEditor HTML
            'price'             => $request->price,
            'discount_price'    => $request->discount_price ?: null,
            'thumbnail'         => $thumbPath,
            'file_path'         => $filePath,
            'file_name'         => $file->getClientOriginalName(),
            'file_type'         => $file->getClientOriginalExtension(),
            'file_size'         => $file->getSize(),
            'demo_url'          => $request->demo_url,
            'status'            => $request->status ?? 'draft',
            'tags'              => $request->tags ? explode(',', $request->tags) : null,
        ]);

        return redirect()->route('seller.products')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function editProduct(Product $product)
    {
        $this->authorizeProduct($product);
        $categories = Category::where('is_active', true)->get();
        return view('admin.seller.product-form', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $this->authorizeProduct($product);

        $request->validate([
            'name'              => 'required|string|max:200',
            'category_id'       => 'required|exists:categories,id',
            'short_description' => 'required|string|max:500',
            'description'       => 'required|string',
            'price'             => 'required|numeric|min:1000',
            'discount_price'    => 'nullable|numeric|lt:price',
            'thumbnail'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'digital_file'      => 'nullable|file|max:51200',
        ]);

        $data = [
            'category_id'       => $request->category_id,
            'name'              => strip_tags($request->name),
            'short_description' => strip_tags($request->short_description),
            'description'       => $request->description,
            'price'             => $request->price,
            'discount_price'    => $request->discount_price ?: null,
            'demo_url'          => $request->demo_url,
            'status'            => $request->status ?? $product->status,
            'tags'              => $request->tags ? explode(',', $request->tags) : null,
        ];

        if ($request->hasFile('thumbnail')) {
            if ($product->thumbnail) Storage::disk('public')->delete($product->thumbnail);
            $data['thumbnail'] = $request->file('thumbnail')->store('products/thumbnails', 'public');
        }

        if ($request->hasFile('digital_file')) {
            if ($product->file_path) Storage::disk('private')->delete($product->file_path);
            $file = $request->file('digital_file');
            $data['file_path'] = $file->store('products/files', 'private');
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_type'] = $file->getClientOriginalExtension();
            $data['file_size'] = $file->getSize();
        }

        $product->update($data);
        return redirect()->route('seller.products')->with('success', 'Produk berhasil diperbarui!');
    }

    public function deleteProduct(Product $product)
    {
        $this->authorizeProduct($product);
        if ($product->thumbnail) Storage::disk('public')->delete($product->thumbnail);
        if ($product->file_path) Storage::disk('private')->delete($product->file_path);
        $product->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }

    // ---- Orders ----
    public function orders()
    {
        $orders = Order::whereHas('product', fn($q) => $q->where('user_id', Auth::id()))
            ->with('product')->latest()->paginate(20);
        return view('admin.seller.orders', compact('orders'));
    }

    // ---- Withdrawals ----
    public function withdrawals()
    {
        $balance     = Auth::user()->sellerBalance;
        $withdrawals = Withdrawal::where('user_id', Auth::id())->latest()->paginate(10);
        return view('admin.seller.withdrawals', compact('balance', 'withdrawals'));
    }

    public function requestWithdrawal(Request $request)
    {
        $request->validate([
            'amount'         => 'required|numeric|min:50000',
            'bank_name'      => 'required|string|max:50',
            'account_number' => 'required|string|max:30',
            'account_name'   => 'required|string|max:100',
        ]);

        $balance = Auth::user()->sellerBalance;
        if (!$balance || $balance->balance < $request->amount) {
            return back()->with('error', 'Saldo tidak mencukupi.');
        }

        Withdrawal::create([
            'user_id'        => Auth::id(),
            'amount'         => $request->amount,
            'bank_name'      => $request->bank_name,
            'account_number' => $request->account_number,
            'account_name'   => $request->account_name,
        ]);

        $balance->decrement('balance', $request->amount);

        return back()->with('success', 'Permintaan penarikan berhasil diajukan.');
    }

    private function authorizeProduct(Product $product): void
    {
        if (!Auth::user()->isAdmin() && $product->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
