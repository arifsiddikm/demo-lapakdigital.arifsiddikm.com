<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'LapakDigital') — Platform Toko Digital Personal</title>
<meta name="description" content="@yield('meta_desc', 'LapakDigital — Platform untuk membuat dan mengelola toko produk digital personal. Jual ebook, template, source code, dan lebih banyak lagi.')">
<meta name="keywords" content="lapakdigital, toko digital, jual produk digital, ebook, template, source code">
<meta property="og:title" content="@yield('title','LapakDigital')">
<meta property="og:description" content="@yield('meta_desc','Platform toko digital personal')">
<meta property="og:type" content="website">
<link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">

<!-- Fonts: DM Sans (body) + DM Serif Display (headings) — clean, professional, tidak alay -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">

<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
    theme: {
        extend: {
            colors: {
                brand: {
                    50:'#f0fdf4', 100:'#dcfce7', 200:'#bbf7d0', 300:'#86efac',
                    400:'#4ade80', 500:'#22c55e', 600:'#16a34a', 700:'#15803d',
                    800:'#166534', 900:'#14532d', 950:'#052e16',
                },
            },
            fontFamily: {
                sans:  ['"DM Sans"','ui-sans-serif','system-ui','sans-serif'],
                serif: ['"DM Serif Display"','Georgia','serif'],
            },
        }
    }
}
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

<style>
*,*::before,*::after{box-sizing:border-box;}
html{scroll-behavior:smooth;}
body{font-family:"DM Sans",sans-serif;background:#fafffe;color:#111827;-webkit-font-smoothing:antialiased;}

/* ── NAVBAR ── */
.navbar{position:sticky;top:0;z-index:100;background:rgba(255,255,255,0.96);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);border-bottom:1px solid #e6f5ec;transition:box-shadow .3s;}
.navbar.scrolled{box-shadow:0 2px 20px rgba(22,163,74,.08);}
.nav-logo{font-family:"DM Serif Display",serif;font-size:1.35rem;color:#15803d;letter-spacing:-.01em;text-decoration:none;}
.nav-logo span{color:#111827;}
.nav-link{font-size:.875rem;font-weight:500;color:#374151;padding:.375rem .75rem;border-radius:8px;text-decoration:none;transition:all .15s;}
.nav-link:hover{color:#15803d;background:#f0fdf4;}
.nav-link.active{color:#15803d;font-weight:600;}

/* ── BUTTONS ── */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:.375rem;padding:.5rem 1.125rem;border-radius:10px;font-size:.875rem;font-weight:600;cursor:pointer;transition:all .15s;text-decoration:none;border:none;line-height:1.5;white-space:nowrap;}
.btn:focus-visible{outline:2px solid #16a34a;outline-offset:2px;}
.btn-primary{background:#16a34a;color:#fff;box-shadow:0 1px 3px rgba(22,163,74,.25);}
.btn-primary:hover{background:#15803d;box-shadow:0 4px 12px rgba(22,163,74,.3);transform:translateY(-1px);}
.btn-primary:active{transform:translateY(0);}
.btn-outline{background:transparent;color:#16a34a;border:1.5px solid #16a34a;}
.btn-outline:hover{background:#f0fdf4;}
.btn-ghost{background:transparent;color:#374151;border:1.5px solid #e5e7eb;}
.btn-ghost:hover{background:#f9fafb;border-color:#d1d5db;}
.btn-danger{background:#ef4444;color:#fff;}
.btn-danger:hover{background:#dc2626;}
.btn-warning{background:#f59e0b;color:#fff;}
.btn-warning:hover{background:#d97706;}
.btn-sm{padding:.3rem .75rem;font-size:.8rem;border-radius:8px;}
.btn-lg{padding:.65rem 1.5rem;font-size:.95rem;border-radius:12px;}
.btn-xl{padding:.8rem 2rem;font-size:1rem;border-radius:14px;}
.btn-block{width:100%;}

/* ── FORM ── */
.form-group{margin-bottom:1.125rem;}
.form-label{display:block;font-size:.82rem;font-weight:600;color:#374151;margin-bottom:.3rem;letter-spacing:.01em;}
.form-label .req{color:#ef4444;margin-left:2px;}
.form-input,.form-select,.form-textarea{display:block;width:100%;padding:.55rem .875rem;border:1.5px solid #d1fae5;border-radius:10px;font-size:.875rem;font-family:"DM Sans",sans-serif;color:#111827;background:#fff;transition:border-color .15s,box-shadow .15s;}
.form-input:focus,.form-select:focus,.form-textarea:focus{outline:none;border-color:#16a34a;box-shadow:0 0 0 3px rgba(22,163,74,.1);}
.form-input::placeholder,.form-textarea::placeholder{color:#9ca3af;}
.form-input.is-error,.form-select.is-error,.form-textarea.is-error{border-color:#ef4444;box-shadow:0 0 0 3px rgba(239,68,68,.08);}
.form-error{display:block;font-size:.78rem;color:#ef4444;margin-top:.3rem;}
.form-hint{display:block;font-size:.78rem;color:#6b7280;margin-top:.3rem;}
.form-textarea{resize:vertical;min-height:90px;}
.form-select{appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right .7rem center;background-size:1rem;padding-right:2.5rem;}
.form-check{display:flex;align-items:flex-start;gap:.5rem;cursor:pointer;}
.form-check-input{width:1rem;height:1rem;min-width:1rem;border:1.5px solid #d1fae5;border-radius:4px;background:#fff;cursor:pointer;accent-color:#16a34a;margin-top:.125rem;}
.form-check-input[type="radio"]{border-radius:50%;}
.form-check-label{font-size:.875rem;color:#374151;line-height:1.5;}

/* ── CARDS ── */
.card{background:#fff;border:1px solid #e6f5ec;border-radius:16px;}
.card-hover{transition:all .25s;}
.card-hover:hover{box-shadow:0 8px 28px rgba(22,163,74,.1);transform:translateY(-2px);border-color:#bbf7d0;}

/* ── PRODUCT CARD ── */
.product-card{display:block;text-decoration:none;color:inherit;background:#fff;border:1px solid #e6f5ec;border-radius:16px;overflow:hidden;transition:all .25s;}
.product-card:hover{box-shadow:0 8px 28px rgba(22,163,74,.12);transform:translateY(-3px);border-color:#86efac;}
.product-card img{width:100%;aspect-ratio:16/9;object-fit:cover;display:block;}
.product-card .p-info{padding:1rem;}
.product-card .p-title{font-weight:700;font-size:.875rem;color:#111827;line-height:1.45;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;margin-bottom:.375rem;}
.product-card .p-price{font-size:1rem;font-weight:800;color:#15803d;}
.product-card .p-orig{font-size:.78rem;color:#9ca3af;text-decoration:line-through;}
.product-card .p-seller{font-size:.75rem;color:#6b7280;}

/* ── SELLER CARD ── */
.seller-card{display:block;text-decoration:none;color:inherit;background:#fff;border:1px solid #e6f5ec;border-radius:20px;overflow:hidden;transition:all .25s;padding:1.5rem;text-align:center;}
.seller-card:hover{box-shadow:0 8px 28px rgba(22,163,74,.12);transform:translateY(-3px);border-color:#86efac;}

/* ── BADGE ── */
.badge{display:inline-flex;align-items:center;padding:.175rem .55rem;border-radius:99px;font-size:.72rem;font-weight:700;letter-spacing:.02em;}
.badge-green{background:#dcfce7;color:#15803d;}
.badge-yellow{background:#fef9c3;color:#a16207;}
.badge-red{background:#fee2e2;color:#b91c1c;}
.badge-gray{background:#f3f4f6;color:#4b5563;}
.badge-blue{background:#dbeafe;color:#1d4ed8;}
.badge-purple{background:#f3e8ff;color:#7c3aed;}

/* ── ALERTS ── */
.alert{padding:.75rem 1rem;border-radius:10px;font-size:.875rem;margin-bottom:1rem;display:flex;align-items:flex-start;gap:.5rem;}
.alert-success{background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;}
.alert-error{background:#fff1f2;border:1px solid #fecaca;color:#b91c1c;}
.alert-info{background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;}

/* ── SECTION ── */
.section-heading{font-family:"DM Serif Display",serif;font-size:1.65rem;color:#111827;line-height:1.25;}
.section-sub{font-size:.9rem;color:#6b7280;margin-top:.35rem;}

/* ── SEARCH ── */
.search-wrap{position:relative;}
.search-input{width:100%;padding:.525rem 1rem .525rem 2.5rem;border:1.5px solid #d1fae5;border-radius:99px;font-size:.875rem;background:#f0fdf4;transition:all .2s;font-family:"DM Sans",sans-serif;}
.search-input:focus{outline:none;border-color:#16a34a;background:#fff;box-shadow:0 0 0 3px rgba(22,163,74,.1);}
.search-icon-pos{position:absolute;left:.75rem;top:50%;transform:translateY(-50%);color:#9ca3af;pointer-events:none;}

/* ── TABLE ── */
.tbl-wrap{overflow-x:auto;border-radius:12px;border:1px solid #e6f5ec;}
table.tbl{width:100%;border-collapse:collapse;}
table.tbl thead th{background:#f0fdf4;padding:.65rem 1rem;text-align:left;font-size:.72rem;font-weight:700;color:#374151;text-transform:uppercase;letter-spacing:.06em;border-bottom:1px solid #e6f5ec;white-space:nowrap;}
table.tbl tbody td{padding:.75rem 1rem;font-size:.85rem;color:#374151;border-bottom:1px solid #f0fdf4;vertical-align:middle;}
table.tbl tbody tr:last-child td{border-bottom:none;}
table.tbl tbody tr:hover td{background:#fafffe;}

/* ── TOAST ── */
.toast-wrap{position:fixed;top:1rem;right:1rem;z-index:9999;display:flex;flex-direction:column;gap:.5rem;}
.toast{background:#fff;border-left:3px solid #16a34a;border-radius:10px;padding:.8rem 1.125rem;box-shadow:0 8px 32px rgba(0,0,0,.1);font-size:.84rem;max-width:340px;display:flex;align-items:center;gap:.6rem;animation:slideIn .3s ease;}
.toast.err{border-left-color:#ef4444;}
@keyframes slideIn{from{transform:translateX(110%);opacity:0}to{transform:translateX(0);opacity:1}}

/* ── PAGINATION ── */
.pager{display:flex;gap:.3rem;flex-wrap:wrap;align-items:center;}
.pager a,.pager span{display:inline-flex;align-items:center;justify-content:center;min-width:2rem;height:2rem;padding:0 .5rem;border-radius:8px;font-size:.82rem;font-weight:500;text-decoration:none;border:1px solid #e5e7eb;color:#374151;transition:all .15s;}
.pager a:hover{background:#f0fdf4;border-color:#16a34a;color:#16a34a;}
.pager .cur{background:#16a34a;color:#fff;border-color:#16a34a;}

/* ── DIVIDER ── */
.divider{height:1px;background:linear-gradient(to right,transparent,#d1fae5,transparent);margin:1.25rem 0;}

/* ── FOOTER ── */
.footer{background:#0f1f0f;color:#4b8a4b;}
.footer-brand{font-family:"DM Serif Display",serif;font-size:1.25rem;color:#fff;}
.footer a{color:#4b8a4b;text-decoration:none;font-size:.84rem;transition:color .15s;}
.footer a:hover{color:#4ade80;}
.footer-heading{font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#2d6b2d;margin-bottom:.75rem;}

/* ── MISC ── */
.price-main{font-size:1.05rem;font-weight:800;color:#15803d;}
.price-orig{font-size:.8rem;color:#9ca3af;text-decoration:line-through;}
.avatar-ring{border:2px solid #bbf7d0;}
#mobile-menu{display:none;}
#mobile-menu.open{display:block;}
</style>
@stack('styles')
</head>
<body>

<div class="toast-wrap" id="toastWrap"></div>

<!-- ══ NAVBAR ══ -->
<nav class="navbar" id="navbar">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-15 py-3">

      <!-- Logo -->
      <a href="{{ route('home') }}" class="nav-logo flex items-center gap-2">
        <svg width="30" height="30" viewBox="0 0 32 32" fill="none"><rect width="32" height="32" rx="9" fill="#16a34a"/><path d="M9 10h14M9 10l2 11h10l2-11M9 10L8 7H5" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="13" cy="25" r="1.5" fill="#fff"/><circle cx="19" cy="25" r="1.5" fill="#fff"/></svg>
        Lapak<span>Digital</span>
      </a>

      <!-- Nav center (desktop) -->
      <div class="hidden md:flex items-center gap-1">
        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home')?'active':'' }}">Beranda</a>
        <a href="{{ route('home') }}#fitur" class="nav-link">Fitur</a>
        <a href="{{ route('home') }}#cara-kerja" class="nav-link">Cara Kerja</a>
        <a href="{{ route('home') }}#testimoni" class="nav-link">Testimoni</a>
        <a href="{{ route('home') }}#faq" class="nav-link">FAQ</a>
      </div>

      <!-- Nav right (CTA / User menu) -->
      <div class="hidden md:flex items-center gap-2">
        @auth
          @if(Auth::user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="nav-link">Admin</a>
          @else
            <a href="{{ route('seller.dashboard') }}" class="nav-link">Dashboard</a>
            <a href="{{ route('store.show', Auth::user()->username) }}" class="nav-link" target="_blank">Lapak Saya ↗</a>
          @endif
          <div class="relative ml-1">
            <button onclick="toggleUserMenu()" class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-xl hover:bg-green-50 transition-colors">
              <img src="{{ Auth::user()->avatar_url }}" class="w-7 h-7 rounded-full object-cover avatar-ring" alt="">
              <span class="text-sm font-semibold text-gray-800">{{ Str::limit(Auth::user()->name, 12) }}</span>
              <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div id="userMenu" class="hidden absolute right-0 mt-2 w-52 bg-white border border-gray-100 rounded-2xl shadow-xl py-1.5 z-50">
              <div class="px-4 py-2 border-b border-gray-100">
                <p class="text-xs font-bold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-400 truncate">{{ Auth::user()->email }}</p>
              </div>
              @if(Auth::user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700">Admin Panel</a>
              @else
                <a href="{{ route('seller.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700">Dashboard</a>
                <a href="{{ route('seller.settings') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700">Pengaturan Toko</a>
              @endif
              <form action="{{ route('logout') }}" method="POST" id="logoutFormNav">@csrf
                <button type="button" onclick="confirmLogout()" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">Keluar</button>
              </form>
            </div>
          </div>
        @else
          <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Masuk</a>
          <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar Gratis</a>
        @endauth
      </div>

      <!-- Mobile burger -->
      <button onclick="toggleMobile()" class="md:hidden p-2 rounded-lg hover:bg-green-50">
        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>
    </div>
  </div>

  <!-- Mobile menu -->
  <div id="mobile-menu" class="md:hidden border-t border-green-100 bg-white px-4 py-3">
    <a href="{{ route('home') }}" class="block nav-link mb-1">Beranda</a>
    <a href="{{ route('home') }}#fitur" class="block nav-link mb-1">Fitur</a>
    <a href="{{ route('home') }}#cara-kerja" class="block nav-link mb-1">Cara Kerja</a>
    <a href="{{ route('home') }}#testimoni" class="block nav-link mb-1">Testimoni</a>
    <a href="{{ route('home') }}#faq" class="block nav-link mb-1">FAQ</a>
    @auth
      <hr class="my-2 border-green-100">
      @if(Auth::user()->isAdmin())
        <a href="{{ route('admin.dashboard') }}" class="block nav-link mb-1">Admin Panel</a>
      @else
        <a href="{{ route('seller.dashboard') }}" class="block nav-link mb-1">Dashboard</a>
        <a href="{{ route('store.show', Auth::user()->username) }}" class="block nav-link mb-1">Lihat Lapak Saya</a>
      @endif
      <button onclick="confirmLogout()" class="block w-full text-left nav-link text-red-600 mt-2">Keluar</button>
    @else
      <div class="flex gap-2 mt-3">
        <a href="{{ route('login') }}" class="btn btn-ghost btn-sm flex-1">Masuk</a>
        <a href="{{ route('register') }}" class="btn btn-primary btn-sm flex-1">Daftar Gratis</a>
      </div>
    @endauth
  </div>
</nav>

<!-- ══ CONTENT ══ -->
<main>
  @yield('content')
</main>

<!-- ══ FOOTER ══ -->
<footer class="footer mt-20">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-2 md:grid-cols-5 gap-8">
      <div class="col-span-2">
        <div class="footer-brand flex items-center gap-2 mb-3">
          <svg width="28" height="28" viewBox="0 0 32 32" fill="none"><rect width="32" height="32" rx="9" fill="#22c55e"/><path d="M9 10h14M9 10l2 11h10l2-11M9 10L8 7H5" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
          LapakDigital
        </div>
        <p style="font-size:.84rem;color:#4b8a4b;max-width:240px;line-height:1.6;">Platform untuk membuat dan mengelola toko produk digital personal. Mudah, cepat, dan terpercaya.</p>
        <div class="flex gap-2 mt-4">
          <a href="https://wa.me/{{ env('ADMIN_WHATSAPP','6289514392694') }}" target="_blank" class="p-2 rounded-lg hover:bg-green-900 transition-colors" style="background:#1a3a1a;">
            <svg class="w-4 h-4" style="color:#22c55e;" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
          </a>
        </div>
      </div>
      <div>
        <p class="footer-heading">Platform</p>
        <ul class="space-y-2">
          <li><a href="{{ route('home') }}#fitur">Fitur</a></li>
          <li><a href="{{ route('home') }}#cara-kerja">Cara Kerja</a></li>
          <li><a href="{{ route('register') }}">Buka Lapak Gratis</a></li>
        </ul>
      </div>
      <div>
        <p class="footer-heading">Kategori</p>
        <ul class="space-y-2">
          <li><a href="{{ route('home') }}#fitur">Produk Digital</a></li>
          <li><a href="{{ route('home') }}#fitur">Kursus Online</a></li>
          <li><a href="{{ route('home') }}#fitur">Link Konsolidasi</a></li>
          <li><a href="{{ route('home') }}#fitur">Terima Donasi</a></li>
        </ul>
      </div>
      <div>
        <p class="footer-heading">Bantuan</p>
        <ul class="space-y-2">
          <li><a href="#">Cara Pembelian</a></li>
          <li><a href="#">Kebijakan Privasi</a></li>
          <li><a href="#">Syarat & Ketentuan</a></li>
          <li><a href="https://wa.me/{{ env('ADMIN_WHATSAPP','6289514392694') }}" target="_blank">Hubungi Kami</a></li>
        </ul>
      </div>
    </div>
    <div class="mt-10 pt-6" style="border-top:1px solid #1a3a1a;">
      <p style="text-align:center;font-size:.8rem;color:#2d6b2d;">© {{ date('Y') }} LapakDigital. All rights reserved.</p>
    </div>
  </div>
</footer>

<script>
// Scroll navbar
window.addEventListener('scroll',()=>document.getElementById('navbar').classList.toggle('scrolled',scrollY>10));

// Mobile menu
function toggleMobile(){document.getElementById('mobile-menu').classList.toggle('open');}

// User dropdown
function toggleUserMenu(){document.getElementById('userMenu').classList.toggle('hidden');}
document.addEventListener('click',e=>{
  const m=document.getElementById('userMenu');
  if(m&&!e.target.closest('[onclick="toggleUserMenu()"]')&&!m.contains(e.target)) m.classList.add('hidden');
});

// Logout confirm
function confirmLogout(){
  Swal.fire({title:'Keluar dari akun?',icon:'question',showCancelButton:true,confirmButtonColor:'#ef4444',cancelButtonColor:'#6b7280',confirmButtonText:'Ya, Keluar',cancelButtonText:'Batal'})
  .then(r=>{if(r.isConfirmed) document.getElementById('logoutFormNav').submit();});
}

// Toast
function showToast(msg,type='success'){
  const c=document.getElementById('toastWrap');
  const t=document.createElement('div');
  t.className=`toast ${type==='error'?'err':''}`;
  t.innerHTML=`<span style="font-size:1rem">${type==='success'?'✅':'❌'}</span><span style="flex:1;color:#374151;">${msg}</span><button onclick="this.closest('.toast').remove()" style="color:#9ca3af;background:none;border:none;cursor:pointer;font-size:1.1rem;line-height:1;padding:0;">×</button>`;
  c.appendChild(t);
  setTimeout(()=>t.remove(),5000);
}

// Search suggest
const ns=document.getElementById('navSearch');
const nd=document.getElementById('searchDrop');
if(ns&&nd){
  let to;
  ns.addEventListener('input',function(){
    clearTimeout(to);
    const q=this.value.trim();
    if(q.length<2){nd.classList.add('hidden');return;}
    to=setTimeout(async()=>{
      try{
        const r=await fetch(`/api/suggest?q=${encodeURIComponent(q)}`);
        const data=await r.json();
        if(!data.length){nd.classList.add('hidden');return;}
        nd.innerHTML=data.map(p=>`
          <a href="${p.product_url}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-green-50 transition-colors">
            <img src="${p.thumb}" class="w-10 h-8 rounded-lg object-cover border border-green-100">
            <div class="flex-1 min-w-0">
              <p class="text-sm font-semibold text-gray-800 truncate">${p.name}</p>
              <p class="text-xs text-gray-400">${p.seller}</p>
            </div>
            <span class="text-sm font-bold text-green-700 shrink-0">${p.price}</span>
          </a>`).join('');
        nd.classList.remove('hidden');
      }catch(e){}
    },280);
  });
  ns.addEventListener('keydown',e=>{if(e.key==='Enter') window.location.href=`/cari?q=${encodeURIComponent(ns.value)}`;});
  document.addEventListener('click',e=>{if(!ns.contains(e.target)) nd.classList.add('hidden');});
}

// Session flash
@if(session('success')) document.addEventListener('DOMContentLoaded',()=>showToast('{{ addslashes(session('success')) }}','success')); @endif
@if(session('error'))   document.addEventListener('DOMContentLoaded',()=>showToast('{{ addslashes(session('error')) }}','error')); @endif
</script>
@stack('scripts')
<script>document.addEventListener('DOMContentLoaded',()=>{if(window.lucide)lucide.createIcons();});</script>

<!-- Scroll to top button -->
<button id="scrollTopBtn" onclick="window.scrollTo({top:0,behavior:'smooth'})" style="position:fixed;bottom:24px;right:24px;width:46px;height:46px;border-radius:50%;background:#16a34a;color:#fff;border:none;display:none;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 4px 16px rgba(22,163,74,.4);z-index:1000;transition:transform .2s,box-shadow .2s;" aria-label="Scroll to top">
  <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
</button>
<script>
(function(){
  const btn=document.getElementById('scrollTopBtn');
  if(!btn) return;
  function tog(){ btn.style.display = window.scrollY > 200 ? 'flex' : 'none'; }
  window.addEventListener('scroll', tog, {passive:true});
  tog();
})();
</script>

</body>
</html>
