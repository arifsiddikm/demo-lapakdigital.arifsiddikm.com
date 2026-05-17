<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\{Product, Order, Category, Withdrawal, SellerBalance, StoreView, StoreLink};
use App\Services\EmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Storage};
use Illuminate\Support\Str;

class SellerController extends Controller
{
    // No constructor middleware — tidak kompatibel Laravel 13
    // Auth check dilakukan via route middleware 'auth' + gate() di setiap method

    private function requireSeller(): void
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['seller', 'admin'])) {
            abort(403, 'Akses hanya untuk seller.');
        }
    }

    /* ── DASHBOARD ── */
    public function dashboard()
    {
        $this->requireSeller();
        $user    = Auth::user();
        $balance = $user->sellerBalance ?? SellerBalance::firstOrCreate(['user_id' => $user->id]);
        $stats   = [
            'products'    => Product::where('user_id', $user->id)->count(),
            'published'   => Product::where('user_id', $user->id)->where('status', 'published')->count(),
            'total_sales' => Order::where('seller_id', $user->id)->where('status', 'paid')->count(),
            'pending'     => Order::where('seller_id', $user->id)->where('status', 'pending')->count(),
            'store_views' => StoreView::where('user_id', $user->id)->count(),
            'total_links' => StoreLink::where('user_id', $user->id)->count(),
        ];
        $recentOrders   = Order::where('seller_id', $user->id)->with('product')->latest()->take(10)->get();
        $monthlyRevenue = Order::where('seller_id', $user->id)->where('status', 'paid')
            ->whereDate('paid_at', '>=', now()->subMonths(6))
            ->selectRaw('DATE_FORMAT(paid_at,"%b") as month, DATE_FORMAT(paid_at,"%Y-%m") as sort_key, SUM(total) as total')
            ->groupBy('month', 'sort_key')->orderBy('sort_key')->get();

        return view('seller.dashboard.index', compact('balance', 'stats', 'recentOrders', 'monthlyRevenue'));
    }

    /* ── PRODUCTS ── */
    public function products(Request $request)
    {
        $this->requireSeller();
        $q = Product::where('user_id', Auth::id())->with('category');
        if ($request->status) $q->where('status', $request->status);
        if ($request->search) $q->where('name', 'like', '%' . $request->search . '%');
        $products = $q->orderBy('sort_order')->latest()->paginate(15)->withQueryString();
        return view('seller.products.index', compact('products'));
    }

    public function createProduct()
    {
        $this->requireSeller();
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        return view('seller.products.form', compact('categories'));
    }

    public function storeProduct(Request $request)
    {
        $this->requireSeller();
        $request->validate([
            'name'              => 'required|string|max:200',
            'category_id'       => 'required|exists:categories,id',
            'short_description' => 'required|string|max:500',
            'description'       => 'required|string',
            'price'             => 'required|numeric|min:1000',
            'discount_price'    => 'nullable|numeric|lt:price',
            'thumbnail'         => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'digital_file'      => 'required|file|max:51200',
            'demo_url'          => 'nullable|url',
        ]);

        $slug      = Str::slug($request->name) . '-' . Str::random(5);
        $thumbPath = $request->file('thumbnail')->store('products/thumbnails', 'public');
        $file      = $request->file('digital_file');
        $filePath  = $file->store('products/files', 'private');

        Product::create([
            'user_id'           => Auth::id(),
            'category_id'       => $request->category_id,
            'name'              => strip_tags($request->name),
            'slug'              => $slug,
            'short_description' => strip_tags($request->short_description),
            'description'       => $request->description,
            'price'             => $request->price,
            'discount_price'    => $request->discount_price ?: null,
            'thumbnail'         => $thumbPath,
            'file_path'         => $filePath,
            'file_name'         => $file->getClientOriginalName(),
            'file_type'         => strtolower($file->getClientOriginalExtension()),
            'file_size'         => $file->getSize(),
            'demo_url'          => $request->demo_url,
            'status'            => $request->status ?? 'draft',
            'tags'              => $request->tags ? array_map('trim', explode(',', $request->tags)) : null,
        ]);

        return redirect()->route('seller.products')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function editProduct(Product $product)
    {
        $this->requireSeller();
        $this->gate($product);
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        return view('seller.products.form', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $this->requireSeller();
        $this->gate($product);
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
            'tags'              => $request->tags ? array_map('trim', explode(',', $request->tags)) : null,
        ];

        if ($request->hasFile('thumbnail')) {
            if ($product->thumbnail) Storage::disk('public')->delete($product->thumbnail);
            $data['thumbnail'] = $request->file('thumbnail')->store('products/thumbnails', 'public');
        }
        if ($request->hasFile('digital_file')) {
            if ($product->file_path) Storage::disk('private')->delete($product->file_path);
            $f               = $request->file('digital_file');
            $data['file_path'] = $f->store('products/files', 'private');
            $data['file_name'] = $f->getClientOriginalName();
            $data['file_type'] = strtolower($f->getClientOriginalExtension());
            $data['file_size'] = $f->getSize();
        }

        $product->update($data);
        return redirect()->route('seller.products')->with('success', 'Produk berhasil diperbarui!');
    }

    public function deleteProduct(Product $product)
    {
        $this->requireSeller();
        $this->gate($product);
        if ($product->thumbnail) Storage::disk('public')->delete($product->thumbnail);
        if ($product->file_path) Storage::disk('private')->delete($product->file_path);
        $product->delete();
        return back()->with('success', 'Produk dihapus.');
    }

    public function reorderProducts(Request $request)
    {
        $this->requireSeller();
        foreach ($request->order ?? [] as $item) {
            Product::where('id', $item['id'])->where('user_id', Auth::id())->update(['sort_order' => $item['order']]);
        }
        return response()->json(['ok' => true]);
    }

    /* ── ORDERS ── */
    public function orders(Request $request)
    {
        $this->requireSeller();
        $q = Order::where('seller_id', Auth::id())->with('product');
        if ($request->status) $q->where('status', $request->status);
        $orders = $q->latest()->paginate(20)->withQueryString();
        return view('seller.orders.index', compact('orders'));
    }

    /* ── WITHDRAW ── */
    public function withdrawals()
    {
        $this->requireSeller();
        $balance     = Auth::user()->sellerBalance ?? SellerBalance::firstOrCreate(['user_id' => Auth::id()]);
        $withdrawals = Withdrawal::where('user_id', Auth::id())->latest()->paginate(15);
        return view('seller.withdraw.index', compact('balance', 'withdrawals'));
    }

    public function requestWithdrawal(Request $request)
    {
        $this->requireSeller();
        $request->validate([
            'amount'         => 'required|numeric|min:50000',
            'bank_name'      => 'required|string|max:50',
            'account_number' => 'required|string|max:30',
            'account_name'   => 'required|string|max:100',
        ]);
        $balance = Auth::user()->sellerBalance;
        if (!$balance || $balance->balance < $request->amount) return back()->with('error', 'Saldo tidak mencukupi.');
        Withdrawal::create([
            'user_id'        => Auth::id(),
            'amount'         => $request->amount,
            'bank_name'      => $request->bank_name,
            'account_number' => $request->account_number,
            'account_name'   => $request->account_name,
        ]);
        $balance->decrement('balance', $request->amount);
        $balance->increment('total_withdrawn', $request->amount);

        // Kirim notif email ke admin
        try {
            app(\App\Services\EmailService::class)->sendWithdrawalRequest([
                'seller_name'    => Auth::user()->name,
                'amount'         => $request->amount,
                'bank_name'      => $request->bank_name,
                'account_number' => $request->account_number,
                'account_name'   => $request->account_name,
            ]);
        } catch (\Throwable $e) {
            \Log::error('sendWithdrawalRequest email: '.$e->getMessage());
        }

        return back()->with('success', 'Permintaan penarikan berhasil diajukan. Admin akan segera memproses.');
    }

    /* ── STORE LINKS ── */
    public function links()
    {
        $this->requireSeller();
        $links = StoreLink::where('user_id', Auth::id())->orderBy('sort_order')->get();
        return view('seller.links.index', compact('links'));
    }

    public function storeLink(Request $request)
    {
        $this->requireSeller();
        $request->validate([
            'title'     => 'required|string|max:100',
            'url'       => 'required|string|max:500',
            'type'      => 'required|string',
            'icon'      => 'nullable|string|max:10',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024',
        ]);
        $maxOrder = StoreLink::where('user_id', Auth::id())->max('sort_order') ?? 0;
        $data = [
            'user_id'    => Auth::id(),
            'title'      => strip_tags($request->title),
            'url'        => $request->url,
            'type'       => $request->type,
            'icon'       => $request->icon,
            'is_active'  => true,
            'sort_order' => $maxOrder + 1,
        ];
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('links', 'public');
        }
        StoreLink::create($data);
        return back()->with('success', 'Link berhasil ditambahkan!');
    }

    public function updateLink(Request $request, StoreLink $link)
    {
        $this->requireSeller();
        if ($link->user_id !== Auth::id()) abort(403);
        $request->validate(['title' => 'required|string|max:100', 'url' => 'required|string|max:500', 'type' => 'required|string']);
        $data = [
            'title'     => strip_tags($request->title),
            'url'       => $request->url,
            'type'      => $request->type,
            'icon'      => $request->icon,
            'is_active' => $request->boolean('is_active', true),
        ];
        if ($request->hasFile('thumbnail')) {
            if ($link->thumbnail) Storage::disk('public')->delete($link->thumbnail);
            $data['thumbnail'] = $request->file('thumbnail')->store('links', 'public');
        }
        $link->update($data);
        return back()->with('success', 'Link diperbarui.');
    }

    public function deleteLink(StoreLink $link)
    {
        $this->requireSeller();
        if ($link->user_id !== Auth::id()) abort(403);
        if ($link->thumbnail) Storage::disk('public')->delete($link->thumbnail);
        $link->delete();
        return back()->with('success', 'Link dihapus.');
    }

    public function reorderLinks(Request $request)
    {
        $this->requireSeller();
        foreach ($request->order ?? [] as $item) {
            StoreLink::where('id', $item['id'])->where('user_id', Auth::id())->update(['sort_order' => $item['order']]);
        }
        return response()->json(['ok' => true]);
    }

    /* ── STORE SETTINGS ── */
    public function storeSettings()
    {
        $this->requireSeller();
        return view('seller.settings.index', ['user' => Auth::user()]);
    }

    public function updateStoreSettings(Request $request)
    {
        $this->requireSeller();
        $user = Auth::user();
        $request->validate([
            'store_name'        => 'required|string|max:100',
            'store_description' => 'nullable|string|max:500',
            'store_theme'       => 'nullable|string|max:30',
            'bio'               => 'nullable|string|max:300',
            'whatsapp'          => 'nullable|string|max:20',
            'avatar'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024',
            'store_banner'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'primary_color'     => 'nullable|string|max:9',
            'accent_color'      => 'nullable|string|max:9',
            'text_color'        => 'nullable|string|max:9',
            'font_family'       => 'nullable|string|max:50',
            'bg_type'           => 'nullable|in:flat,gradient,image',
            'bg_color'          => 'nullable|string|max:9',
            'bg_color_2'        => 'nullable|string|max:9',
            'bg_image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'bg_opacity'        => 'nullable|numeric|min:0|max:1',
            'card_style'        => 'nullable|in:rounded,flat,shadow',
            'button_style'      => 'nullable|in:rounded,pill,square',
        ]);
        $data = $request->only('store_name', 'store_description', 'bio', 'whatsapp');
        if ($request->filled('store_theme')) $data['store_theme'] = $request->store_theme;
        $data['store_is_open'] = $request->boolean('store_is_open');
        $data['social_links']  = array_filter([
            'instagram' => $request->instagram,
            'twitter'   => $request->twitter,
            'youtube'   => $request->youtube,
            'tiktok'    => $request->tiktok,
            'website'   => $request->website,
        ]);
        if ($request->hasFile('avatar')) {
            if ($user->avatar && !str_starts_with($user->avatar, 'http')) Storage::disk('public')->delete($user->avatar);
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }
        if ($request->hasFile('store_banner')) {
            if ($user->store_banner && !str_starts_with($user->store_banner, 'http')) Storage::disk('public')->delete($user->store_banner);
            $data['store_banner'] = $request->file('store_banner')->store('banners', 'public');
        }

        // Theme settings — save ke kolom theme_settings (JSON)
        $existing = $user->theme_settings ?? [];
        $themeUpdate = array_filter([
            'primary_color' => $request->primary_color,
            'accent_color'  => $request->accent_color,
            'text_color'    => $request->text_color,
            'font_family'   => $request->font_family,
            'bg_type'       => $request->bg_type,
            'bg_color'      => $request->bg_color,
            'bg_color_2'    => $request->bg_color_2,
            'card_style'    => $request->card_style,
            'button_style'  => $request->button_style,
        ], fn($v) => $v !== null && $v !== '');
        if ($request->filled('bg_opacity')) $themeUpdate['bg_opacity'] = (float) $request->bg_opacity;
        if ($request->hasFile('bg_image')) {
            if (!empty($existing['bg_image']) && !str_starts_with($existing['bg_image'], 'http')) {
                Storage::disk('public')->delete($existing['bg_image']);
            }
            $themeUpdate['bg_image'] = $request->file('bg_image')->store('backgrounds', 'public');
        }
        $data['theme_settings'] = array_merge($existing, $themeUpdate);

        $user->update($data);
        return back()->with('success', 'Pengaturan lapak berhasil disimpan!');
    }

    /**
     * Update profil akun seller (nama, email, phone)
     */
    public function updateAccount(Request $request)
    {
        $this->requireSeller();
        $user = Auth::user();

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'name'  => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'phone' => 'nullable|string|max:20',
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator, 'updateAccount')->withInput();
        }

        $user->update($request->only('name', 'email', 'phone'));
        return back()->with('account_success', 'Profil akun berhasil diperbarui!');
    }

    /**
     * Update password seller
     */
    public function updatePassword(Request $request)
    {
        $this->requireSeller();
        $user = Auth::user();

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator, 'updatePassword');
        }

        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah.'], 'updatePassword');
        }

        $user->update(['password' => \Illuminate\Support\Facades\Hash::make($request->password)]);
        return back()->with('password_success', 'Password berhasil diubah!');
    }

    private function gate(Product $product): void
    {
        if (!Auth::user()->isAdmin() && $product->user_id !== Auth::id()) abort(403);
    }
}
