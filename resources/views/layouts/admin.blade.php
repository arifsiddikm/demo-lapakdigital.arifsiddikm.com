<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Dashboard') — LapakDigital</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&family=DM+Serif+Display&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config={theme:{extend:{fontFamily:{sans:['"DM Sans"','sans-serif'],serif:['"DM Serif Display"','serif']}}}}</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
<style>
*,*::before,*::after{box-sizing:border-box;}
body{font-family:"DM Sans",sans-serif;background:#f5faf5;color:#111827;-webkit-font-smoothing:antialiased;}

/* sidebar */
.sidebar{width:252px;min-height:100vh;background:#0f1f0f;position:fixed;top:0;left:0;z-index:50;display:flex;flex-direction:column;transition:transform .3s;}
.sidebar-brand{font-family:"DM Serif Display",serif;font-size:1.2rem;color:#fff;padding:1.125rem 1.25rem;border-bottom:1px solid #1a3a1a;display:flex;align-items:center;gap:.6rem;}
.sidebar-section{padding:.5rem .625rem;}
.sidebar-label{font-size:.65rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#2d6b2d;padding:.5rem .625rem .2rem;}
.sl{display:flex;align-items:center;gap:.65rem;padding:.525rem .75rem;border-radius:9px;color:#4b8a4b;font-size:.84rem;font-weight:500;text-decoration:none;transition:all .15s;white-space:nowrap;}
.sl:hover{background:#1a3a1a;color:#fff;}
.sl.active{background:#16a34a;color:#fff;font-weight:600;}
.sl svg{width:1rem;height:1rem;flex-shrink:0;}
.sl .cnt{margin-left:auto;background:#ef4444;color:#fff;font-size:.6rem;padding:.1rem .4rem;border-radius:99px;font-weight:700;}

/* main */
.main{margin-left:252px;min-height:100vh;}
.topbar{background:#fff;border-bottom:1px solid #e6f5ec;padding:0 1.5rem;height:60px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:40;}
.topbar-title{font-size:1rem;font-weight:700;color:#111827;}

/* buttons */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:.35rem;padding:.45rem 1rem;border-radius:9px;font-size:.84rem;font-weight:600;cursor:pointer;transition:all .15s;text-decoration:none;border:none;line-height:1.5;}
.btn-primary{background:#16a34a;color:#fff;}
.btn-primary:hover{background:#15803d;}
.btn-outline{background:transparent;color:#16a34a;border:1.5px solid #16a34a;}
.btn-outline:hover{background:#f0fdf4;}
.btn-ghost{background:#f3f4f6;color:#374151;border:1px solid #e5e7eb;}
.btn-ghost:hover{background:#e5e7eb;}
.btn-danger{background:#ef4444;color:#fff;}
.btn-danger:hover{background:#dc2626;}
.btn-warning{background:#f59e0b;color:#fff;}
.btn-warning:hover{background:#d97706;}
.btn-sm{padding:.275rem .7rem;font-size:.78rem;border-radius:7px;}
.btn-block{width:100%;}

/* forms */
.form-group{margin-bottom:1.125rem;}
.form-label{display:block;font-size:.8rem;font-weight:600;color:#374151;margin-bottom:.3rem;}
.form-label .req{color:#ef4444;margin-left:2px;}
.form-input,.form-select,.form-textarea{display:block;width:100%;padding:.5rem .875rem;border:1.5px solid #d1fae5;border-radius:9px;font-size:.84rem;font-family:"DM Sans",sans-serif;color:#111827;background:#fff;transition:border-color .15s,box-shadow .15s;}
.form-input:focus,.form-select:focus,.form-textarea:focus{outline:none;border-color:#16a34a;box-shadow:0 0 0 3px rgba(22,163,74,.1);}
.form-textarea{resize:vertical;min-height:90px;}
.form-select{appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right .7rem center;background-size:.9rem;padding-right:2.25rem;}
.form-error{display:block;font-size:.75rem;color:#ef4444;margin-top:.25rem;}
.form-hint{display:block;font-size:.75rem;color:#6b7280;margin-top:.25rem;}
.form-check{display:flex;align-items:center;gap:.45rem;cursor:pointer;}
.form-check-input{width:.95rem;height:.95rem;border:1.5px solid #d1fae5;border-radius:4px;accent-color:#16a34a;cursor:pointer;}
.form-check-input[type="radio"]{border-radius:50%;}
.form-check-label{font-size:.84rem;color:#374151;}

/* card */
.card{background:#fff;border:1px solid #e6f5ec;border-radius:14px;}
.card-header{padding:.875rem 1.125rem;border-bottom:1px solid #f0fdf4;display:flex;align-items:center;justify-content:space-between;}
.card-title{font-weight:700;font-size:.9rem;color:#111827;}
.card-body{padding:1.125rem;}

/* stat card */
.stat-card{background:#fff;border:1px solid #e6f5ec;border-radius:14px;padding:1.125rem;}
.stat-val{font-size:1.5rem;font-weight:800;color:#111827;line-height:1.2;}
.stat-lbl{font-size:.75rem;color:#6b7280;margin-top:.2rem;}
.stat-ico{width:2.25rem;height:2.25rem;border-radius:9px;display:flex;align-items:center;justify-content:center;}

/* table */
.tbl-wrap{overflow-x:auto;border-radius:12px;border:1px solid #e6f5ec;}
table.tbl{width:100%;border-collapse:collapse;}
table.tbl thead th{background:#f0fdf4;padding:.6rem 1rem;text-align:left;font-size:.7rem;font-weight:700;color:#374151;text-transform:uppercase;letter-spacing:.06em;border-bottom:1px solid #e6f5ec;white-space:nowrap;}
table.tbl tbody td{padding:.7rem 1rem;font-size:.84rem;color:#374151;border-bottom:1px solid #f5faf5;vertical-align:middle;}
table.tbl tbody tr:last-child td{border-bottom:none;}
table.tbl tbody tr:hover td{background:#fafffe;}

/* badges */
.badge{display:inline-flex;align-items:center;padding:.15rem .55rem;border-radius:99px;font-size:.7rem;font-weight:700;}
.badge-green{background:#dcfce7;color:#15803d;}
.badge-yellow{background:#fef9c3;color:#a16207;}
.badge-red{background:#fee2e2;color:#b91c1c;}
.badge-gray{background:#f3f4f6;color:#4b5563;}
.badge-blue{background:#dbeafe;color:#1d4ed8;}

/* alert */
.alert{padding:.7rem .9rem;border-radius:9px;font-size:.84rem;margin-bottom:1rem;}
.alert-success{background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;}
.alert-error{background:#fff1f2;border:1px solid #fecaca;color:#b91c1c;}

/* toast */
.toast-wrap{position:fixed;top:1rem;right:1rem;z-index:9999;display:flex;flex-direction:column;gap:.5rem;}
.toast{background:#fff;border-left:3px solid #16a34a;border-radius:10px;padding:.75rem 1rem;box-shadow:0 8px 32px rgba(0,0,0,.12);font-size:.84rem;max-width:340px;display:flex;align-items:center;gap:.5rem;animation:si .3s ease;}
.toast.err{border-left-color:#ef4444;}
@keyframes si{from{transform:translateX(110%);opacity:0}to{transform:translateX(0);opacity:1}}

/* autofill */
.autofill-btn{display:inline-flex;align-items:center;gap:.3rem;padding:.3rem .7rem;border-radius:7px;background:#fefce8;border:1.5px dashed #f59e0b;color:#92400e;font-size:.75rem;font-weight:600;cursor:pointer;transition:all .15s;}
.autofill-btn:hover{background:#fef9c3;}

/* divider */
.divider{height:1px;background:#e6f5ec;margin:1rem 0;}

/* mobile */
.sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:49;}
.sidebar-overlay.show{display:block;}
@media(max-width:768px){
  .sidebar{transform:translateX(-100%);}
  .sidebar.open{transform:translateX(0);}
  .main{margin-left:0;}
}
</style>
@stack('styles')
</head>
<body>

<div class="toast-wrap" id="toastWrap"></div>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <svg width="24" height="24" viewBox="0 0 32 32" fill="none"><rect width="32" height="32" rx="9" fill="#22c55e"/><path d="M9 10h14M9 10l2 11h10l2-11M9 10L8 7H5" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
    LapakDigital
  </div>

  <div class="flex-1 overflow-y-auto py-2">
    <!-- User info -->
    <div class="px-2.5 py-2 mb-1">
      <div class="flex items-center gap-2.5 rounded-xl px-2.5 py-2" style="background:#1a3a1a;">
        <img src="{{ Auth::user()->avatar_url }}" class="w-8 h-8 rounded-full object-cover border-2 border-green-700 flex-shrink-0" alt="">
        <div class="min-w-0">
          <p class="text-white text-xs font-semibold truncate">{{ Auth::user()->name }}</p>
          <p style="color:#4ade80;" class="text-xs capitalize">{{ Auth::user()->role }}</p>
        </div>
      </div>
    </div>

    @if(Auth::user()->isAdmin())
    <div class="sidebar-label">Overview</div>
    <div class="sidebar-section">
      <a href="{{ route('admin.dashboard') }}" class="sl {{ request()->routeIs('admin.dashboard') ? 'active':'' }}">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        Dashboard
      </a>
    </div>
    <div class="sidebar-label">Manajemen</div>
    <div class="sidebar-section">
      <a href="{{ route('admin.sellers') }}" class="sl {{ request()->routeIs('admin.sellers*') ? 'active':'' }}">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
        Sellers
      </a>
      <a href="{{ route('admin.users') }}" class="sl {{ request()->routeIs('admin.users*') ? 'active':'' }}">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        Users
      </a>
      <a href="{{ route('admin.products') }}" class="sl {{ request()->routeIs('admin.products*') ? 'active':'' }}">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
        Produk
      </a>
      <a href="{{ route('admin.orders') }}" class="sl {{ request()->routeIs('admin.orders*') ? 'active':'' }}">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        Pesanan
      </a>
      <a href="{{ route('admin.withdrawals') }}" class="sl {{ request()->routeIs('admin.withdrawals*') ? 'active':'' }}">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
        Penarikan
      </a>
      <a href="{{ route('admin.settings') }}" class="sl {{ request()->routeIs('admin.settings*') ? 'active':'' }}">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        Pengaturan
      </a>
    </div>
    @endif

    @if(!Auth::user()->isAdmin())
    <div class="sidebar-label">Dashboard</div>
    <div class="sidebar-section">
      <a href="{{ route('seller.dashboard') }}" class="sl {{ request()->routeIs('seller.dashboard')||request()->routeIs('dashboard.index') ? 'active':'' }}">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        Overview
      </a>
    </div>

    <div class="sidebar-label">Saya Jual</div>
    <div class="sidebar-section">
      <a href="{{ route('seller.products') }}" class="sl {{ request()->routeIs('seller.products*') ? 'active':'' }}">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
        Produk Saya
      </a>
      <a href="{{ route('seller.orders') }}" class="sl {{ request()->routeIs('seller.orders*') ? 'active':'' }}">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        Penjualan Masuk
      </a>
      <a href="{{ route('seller.withdrawals') }}" class="sl {{ request()->routeIs('seller.withdrawals*') ? 'active':'' }}">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        Saldo & Tarik
      </a>
      <a href="{{ route('seller.links') }}" class="sl {{ request()->routeIs('seller.links*') ? 'active':'' }}">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
        Link di Lapak
      </a>
    </div>

    <div class="sidebar-label">Saya Beli</div>
    <div class="sidebar-section">
      <a href="{{ route('buyer.dashboard') }}" class="sl {{ request()->routeIs('buyer.*') ? 'active':'' }}">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
        Pesanan Saya
      </a>
    </div>

    <div class="sidebar-label">Akun</div>
    <div class="sidebar-section">
      <a href="{{ route('seller.settings') }}" class="sl {{ request()->routeIs('seller.settings*') ? 'active':'' }}">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        Pengaturan Lapak
      </a>
      <a href="{{ route('store.show', Auth::user()->username) }}" target="_blank" class="sl" style="color:#4ade80;">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
        Lihat Lapak Saya ↗
      </a>
    </div>
    @endif
    </div>
  </div>

  <!-- Logout -->
  <div class="p-2.5" style="border-top:1px solid #1a3a1a;">
    <form action="{{ route('logout') }}" method="POST" id="logoutForm">@csrf
      <button type="button" onclick="confirmLogout()" class="sl w-full justify-start" style="color:#f87171;">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
        Keluar
      </button>
    </form>
  </div>
</aside>

<!-- MAIN -->
<div class="main">
  <div class="topbar">
    <div class="flex items-center gap-3">
      <button onclick="toggleSidebar()" class="md:hidden p-2 rounded-lg hover:bg-green-50">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>
      <h1 class="topbar-title">@yield('page_title','Dashboard')</h1>
    </div>
    <div class="flex items-center gap-2">
      @if(!Auth::user()->isAdmin())
      <a href="{{ route('store.show', Auth::user()->username) }}" target="_blank" class="btn btn-primary btn-sm hidden md:inline-flex">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
        Lihat Lapak ↗
      </a>
      @endif
      <a href="{{ route('home') }}" class="btn btn-ghost btn-sm hidden md:inline-flex" target="_blank">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
        Website
      </a>
    </div>
  </div>

  <div class="p-5 md:p-6">
    @if(session('success'))<div class="alert alert-success mb-4">✅ {{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-error mb-4">❌ {{ session('error') }}</div>@endif
    @yield('content')
  </div>
</div>

<script>
function toggleSidebar(){document.getElementById('sidebar').classList.toggle('open');document.getElementById('sidebarOverlay').classList.toggle('show');}
function closeSidebar(){document.getElementById('sidebar').classList.remove('open');document.getElementById('sidebarOverlay').classList.remove('show');}
function confirmLogout(){Swal.fire({title:'Keluar?',icon:'question',showCancelButton:true,confirmButtonColor:'#ef4444',cancelButtonColor:'#6b7280',confirmButtonText:'Ya, Keluar',cancelButtonText:'Batal'}).then(r=>{if(r.isConfirmed) document.getElementById('logoutForm').submit();});}
function showToast(msg,type='success'){const c=document.getElementById('toastWrap');const t=document.createElement('div');t.className=`toast ${type==='error'?'err':''}`;t.innerHTML=`<span>${type==='success'?'✅':'❌'}</span><span style="flex:1;color:#374151;">${msg}</span><button onclick="this.closest('.toast').remove()" style="color:#9ca3af;background:none;border:none;cursor:pointer;font-size:1.1rem;">×</button>`;c.appendChild(t);setTimeout(()=>t.remove(),5000);}
function confirmDelete(formId,msg='Data ini akan dihapus permanen.'){Swal.fire({title:'Hapus?',text:msg,icon:'warning',showCancelButton:true,confirmButtonColor:'#ef4444',cancelButtonColor:'#6b7280',confirmButtonText:'Hapus',cancelButtonText:'Batal'}).then(r=>{if(r.isConfirmed) document.getElementById(formId).submit();});}
</script>
@stack('scripts')
<script>document.addEventListener('DOMContentLoaded',()=>{if(window.lucide)lucide.createIcons();});</script>

<!-- Scroll to top button -->
<button id="scrollTopBtn" onclick="window.scrollTo({top:0,behavior:'smooth'})" style="position:fixed;bottom:24px;right:24px;width:46px;height:46px;border-radius:50%;background:#16a34a;color:#fff;border:none;display:none;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 4px 16px rgba(22,163,74,.4);z-index:1000;transition:transform .2s,box-shadow .2s;" aria-label="Scroll to top">
  <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
</button>

<script>
// Scroll to top toggle
(function(){
  const btn=document.getElementById('scrollTopBtn');
  if(!btn) return;
  function tog(){ btn.style.display = window.scrollY > 200 ? 'flex' : 'none'; }
  window.addEventListener('scroll', tog, {passive:true});
  tog();
})();

// Rupiah masking — global. Apply ke semua input dengan class .rupiah-display + data-target
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('input.rupiah-display').forEach(disp => {
    const targetName = disp.dataset.target;
    if (!targetName) return;
    const hidden = document.querySelector(`input[name="${targetName}"][type="hidden"]`);
    if (!hidden) return;

    disp.removeAttribute('required');
    const fmt = n => new Intl.NumberFormat('id-ID').format(n);

    disp.addEventListener('input', () => {
      const digits = disp.value.replace(/\D/g, '');
      hidden.value = digits || '';
      disp.value = digits ? fmt(parseInt(digits, 10)) : '';
    });

    if (hidden.value) {
      const num = parseInt(hidden.value, 10);
      if (!isNaN(num)) disp.value = fmt(num);
    }
  });

  // Auto-format input number dengan name="price", "discount_price", "amount" — kalau gak pakai .rupiah-display, tetep apply
  document.querySelectorAll('input[type="number"][data-rupiah]').forEach(inp => {
    // skip — biarin native number input
  });
});
</script>

</body>
</html>
