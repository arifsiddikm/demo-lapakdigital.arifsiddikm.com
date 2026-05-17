@extends('layouts.app')
@section('title','Explore Toko Digital')
@section('content')

{{-- Search bar header --}}
<section style="background:linear-gradient(135deg,#14532d 0%,#16a34a 60%,#22c55e 100%);padding:1.5rem 0 2rem;">
  <div class="max-w-5xl mx-auto px-4 sm:px-6">
    <p style="color:rgba(255,255,255,.8);font-size:.875rem;font-weight:600;margin-bottom:.75rem;text-align:center;">🏪 Explore Toko Digital</p>
    <form method="GET" style="display:flex;gap:.625rem;">
      <div style="position:relative;flex:1;">
        <svg style="position:absolute;left:1rem;top:50%;transform:translateY(-50%);color:#9ca3af;" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama toko atau seller..." style="width:100%;padding:.75rem 1rem .75rem 2.75rem;border:none;border-radius:12px;outline:none;font-size:.9rem;font-family:'DM Sans',sans-serif;background:#fff;color:#111827;">
      </div>
      @if(request('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif
      <button type="submit" style="background:rgba(255,255,255,.2);border:1.5px solid rgba(255,255,255,.5);color:#fff;border-radius:12px;padding:.75rem 1.25rem;font-size:.875rem;font-weight:700;cursor:pointer;font-family:'DM Sans',sans-serif;">Cari</button>
    </form>
  </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

  {{-- Toolbar --}}
  <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.625rem;margin-bottom:1.5rem;">
    <p style="font-size:.84rem;color:#6b7280;"><strong style="color:#111827;">{{ $sellers->total() }}</strong> toko ditemukan</p>
    <form method="GET" id="sortFrm">
      @if(request('search'))<input type="hidden" name="search" value="{{ request('search') }}">@endif
      <select name="sort" style="border:1.5px solid #e5e7eb;border-radius:9px;padding:.35rem .875rem;font-size:.84rem;color:#374151;background:#fff;font-family:'DM Sans',sans-serif;outline:none;" onchange="document.getElementById('sortFrm').submit()">
        <option value="popular"  {{ request('sort','popular')==='popular'?'selected':'' }}>Terpopuler</option>
        <option value="newest"   {{ request('sort')==='newest'?'selected':'' }}>Terbaru Daftar</option>
        <option value="products" {{ request('sort')==='products'?'selected':'' }}>Terbanyak Produk</option>
      </select>
    </form>
  </div>

  @if($sellers->count())
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:1rem;">
    @foreach($sellers as $seller)
      @include('public.store._seller_card',compact('seller'))
    @endforeach
  </div>

  @if($sellers->hasPages())
  <div style="margin-top:2rem;display:flex;justify-content:center;">
    <div class="pager">
      @if(!$sellers->onFirstPage())<a href="{{ $sellers->previousPageUrl() }}">‹</a>@else<span style="color:#d1d5db;">‹</span>@endif
      @foreach($sellers->getUrlRange(max(1,$sellers->currentPage()-2),min($sellers->lastPage(),$sellers->currentPage()+2)) as $pg=>$url)
        @if($pg==$sellers->currentPage())<span class="cur">{{ $pg }}</span>@else<a href="{{ $url }}">{{ $pg }}</a>@endif
      @endforeach
      @if($sellers->hasMorePages())<a href="{{ $sellers->nextPageUrl() }}">›</a>@else<span style="color:#d1d5db;">›</span>@endif
    </div>
  </div>
  @endif

  @else
  <div style="text-align:center;padding:5rem 0;background:#fff;border-radius:14px;border:1px solid #e6f5ec;">
    <div style="font-size:3.5rem;margin-bottom:.875rem;">🏪</div>
    <p style="font-weight:600;color:#374151;margin-bottom:.375rem;">Toko tidak ditemukan</p>
    <a href="{{ route('explore') }}" class="btn btn-ghost btn-sm" style="margin-top:.5rem;">Reset</a>
  </div>
  @endif
</div>
@endsection
