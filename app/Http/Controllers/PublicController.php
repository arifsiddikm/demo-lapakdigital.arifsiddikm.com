<?php

namespace App\Http\Controllers;

use App\Models\{User, Product, Category, StoreView, StoreLink, LinkClick, Setting};
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Landing Page (mirip lynk.id) — bukan marketplace.
     * Tidak menampilkan list produk publik.
     * Menampilkan testimoni, mitra, total stats yang di-manage admin.
     */
    public function home()
    {
        // Stats agregat (cuma angka, tidak expose seller/produk individual)
        $totalUsers     = User::where('is_active', true)->count();
        $totalProducts  = Product::where('status', 'published')->count();
        $totalSales     = (int) Setting::get('lp_total_sales_display', 1200);

        // Testimoni — diambil dari Setting (admin bisa edit di /admin/pengaturan)
        // Format JSON: [{name, handle, avatar, text, role}, ...]
        $testimoniRaw = Setting::get('lp_testimonies', null);
        $testimonies  = $testimoniRaw ? json_decode($testimoniRaw, true) : self::defaultTestimonies();
        if (!is_array($testimonies)) $testimonies = self::defaultTestimonies();

        // Mitra/companies — diambil dari Setting (logo URL list)
        // Format JSON: [{name, logo_url}, ...]
        $mitraRaw = Setting::get('lp_partners', null);
        $partners = $mitraRaw ? json_decode($mitraRaw, true) : self::defaultPartners();
        if (!is_array($partners)) $partners = self::defaultPartners();

        // Hero content — admin bisa override
        $heroTitle    = Setting::get('lp_hero_title', 'Powering Creators Economy');
        $heroSubtitle = Setting::get('lp_hero_subtitle', 'Buat halaman jualan instan untuk produk digital, kelas online, donasi, dan lebih banyak lagi. Bagikan satu link ke mana saja.');

        return view('public.home.index', compact(
            'totalUsers', 'totalProducts', 'totalSales',
            'testimonies', 'partners',
            'heroTitle', 'heroSubtitle'
        ));
    }

    public function store(Request $request, string $username)
    {
        $seller = User::where('username', $username)->where('is_active', true)->firstOrFail();

        // Jika toko nonaktif, tetap render tapi dengan flag tutup
        if (!StoreView::where('user_id', $seller->id)->where('ip_address', $request->ip())->whereDate('created_at', today())->exists()) {
            StoreView::create([
                'user_id'    => $seller->id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        $storeLinks = StoreLink::where('user_id', $seller->id)
            ->where('is_active', true)
            ->orderBy('sort_order')->get();

        $products = Product::where('user_id', $seller->id)
            ->where('status', 'published')
            ->with('category')
            ->when($request->category, fn($q) => $q->where('category_id', $request->category))
            ->when($request->sort === 'price_asc',  fn($q) => $q->orderByRaw('COALESCE(discount_price,price) ASC'))
            ->when($request->sort === 'price_desc', fn($q) => $q->orderByRaw('COALESCE(discount_price,price) DESC'))
            ->when($request->sort === 'popular',    fn($q) => $q->orderByDesc('total_sales'))
            ->when(!$request->sort,                 fn($q) => $q->orderBy('sort_order')->orderByDesc('created_at'))
            ->paginate(12)->withQueryString();

        $categories = Category::whereIn('id',
            Product::where('user_id', $seller->id)->where('status', 'published')->pluck('category_id')
        )->get();

        $totalViews = StoreView::where('user_id', $seller->id)->count();

        return view('public.store.show', compact('seller', 'storeLinks', 'products', 'categories', 'totalViews'));
    }

    public function linkRedirect(Request $request, int $linkId)
    {
        $link = StoreLink::findOrFail($linkId);
        LinkClick::create([
            'store_link_id' => $link->id,
            'ip_address'    => $request->ip(),
            'user_agent'    => $request->userAgent(),
            'referer'       => $request->header('referer'),
        ]);
        $link->increment('click_count');
        return redirect($link->full_url);
    }

    public function productDetail(string $username, string $slug)
    {
        $seller  = User::where('username', $username)->firstOrFail();
        $product = Product::where('user_id', $seller->id)
            ->where('slug', $slug)
            ->published()
            ->with(['category', 'reviews' => fn($q) => $q->where('is_approved', true)->with('user')])
            ->firstOrFail();

        // Cegah jika seller nonaktif atau toko tutup
        if (!$seller->is_active || !$seller->store_is_open) {
            abort(404);
        }

        $related = Product::where('user_id', $seller->id)
            ->where('status', 'published')
            ->where('id', '!=', $product->id)
            ->take(4)->get();

        return view('public.product.detail', compact('seller', 'product', 'related'));
    }

    /* ═══════════════════════════════════════
       LP Default Content (fallback)
    ═══════════════════════════════════════ */
    private static function defaultTestimonies(): array
    {
        return [
            ['name' => 'Andini Pratiwi', 'handle' => '@andinipratiwi', 'text' => 'Fitur-fitur LapakDigital lengkap banget. Saya gak perlu bayar tools mahal lagi buat jualan ebook.', 'role' => 'Penulis Ebook'],
            ['name' => 'Rizky Hidayat',   'handle' => '@rizkyhidayatdev', 'text' => 'Setup-nya cepat. Saya jualan template Notion sehari laku puluhan dengan link yang sama.', 'role' => 'Notion Creator'],
            ['name' => 'Mira Lestari',    'handle' => '@miralestari',    'text' => 'Awalnya saya pakai 4 tools beda. Sekarang cuma butuh LapakDigital. Hemat ratusan ribu.', 'role' => 'Course Creator'],
            ['name' => 'Bayu Anggoro',    'handle' => '@bayuanggoro',    'text' => 'Pembayaran masuk otomatis ke saldo, langsung bisa ditarik. Gak ribet sama sekali.', 'role' => 'Source Code Seller'],
            ['name' => 'Salsabila Nur',   'handle' => '@salsanur',       'text' => 'Statistik viewer-nya membantu banget buat tau konten mana yang paling laku.', 'role' => 'Content Creator'],
            ['name' => 'Fikri Ramadhan',  'handle' => '@fikriramadhan',  'text' => 'Custom domain bikin lapak saya kelihatan lebih profesional. Klien jadi lebih percaya.', 'role' => 'Designer Freelance'],
        ];
    }

    private static function defaultPartners(): array
    {
        return [
            ['name' => 'Midtrans',  'logo_url' => ''],
            ['name' => 'Hostinger', 'logo_url' => ''],
            ['name' => 'Cloudflare','logo_url' => ''],
            ['name' => 'WhatsApp',  'logo_url' => ''],
            ['name' => 'Google',    'logo_url' => ''],
            ['name' => 'Meta',      'logo_url' => ''],
        ];
    }
}
