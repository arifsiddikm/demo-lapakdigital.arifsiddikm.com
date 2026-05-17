@extends('layouts.app')
@section('title', request('q') ? 'Hasil: '.request('q') : 'Semua Produk')
@section('content')

{{-- Search bar header (konsisten dengan homepage) --}}
<section style="background:linear-gradient(135deg,#14532d 0%,#16a34a 60%,#22c55e 100%);padding:1.5rem 0 2rem;">
  <div class="max-w-5xl mx-auto px-4 sm:px-6">
    <form action="{{ route('search') }}" method="GET">
      <div style="display:flex;background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 8px 32px rgba(0,0,0,.2);">
        <div style="position:relative;flex:1;">
          <svg style="position:absolute;left:1rem;top:50%;transform:translateY(-50%);color:#9ca3af;" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari produk digital..." style="width:100%;padding:.8rem 1rem .8rem 2.75rem;border:none;outline:none;font-size:.9rem;font-family:'DM Sans',sans-serif;color:#111827;background:transparent;">
        </div>
        @foreach(request()->only(['category','sort','file_type','price_range','featured']) as $k=>$v)
          @if($v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
        @endforeach
        <button type="submit" style="background:#16a34a;color:#fff;border:none;padding:.8rem 1.375rem;font-size:.875rem;font-weight:700;cursor:pointer;font-family:'DM Sans',sans-serif;" onmouseover="this.style.background='#15803d'" onmouseout="this.style.background='#16a34a'">Cari</button>
      </div>
    </form>
  </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
  <div style="display:flex;gap:1.5rem;align-items:flex-start;">

    {{-- ── SIDEBAR FILTER ── --}}
    <aside style="width:220px;flex-shrink:0;display:none;" id="filterSidebar" class="md:block">
      <div style="background:#fff;border:1px solid #e6f5ec;border-radius:14px;padding:1.125rem;position:sticky;top:80px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
          <h3 style="font-weight:700;font-size:.875rem;color:#111827;">Filter</h3>
          @if(request()->anyFilled(['category','sort','file_type','price_range','featured']))
            <a href="{{ route('search') }}{{ request('q')?'?q='.urlencode(request('q')):'' }}" style="font-size:.75rem;color:#ef4444;text-decoration:none;font-weight:600;">Reset</a>
          @endif
        </div>

        <form method="GET" id="filterForm">
          @if(request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif

          {{-- Kategori --}}
          <div style="margin-bottom:1.25rem;border-bottom:1px solid #f0fdf4;padding-bottom:1.25rem;">
            <p style="font-size:.72rem;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.625rem;">Kategori</p>
            <div style="display:flex;flex-direction:column;gap:.4rem;">
              <label style="display:flex;align-items:center;gap:.45rem;cursor:pointer;font-size:.84rem;color:#374151;">
                <input type="radio" name="category" value="" class="form-check-input" {{ !request('category')?'checked':'' }} onchange="filterForm.submit()"> Semua
              </label>
              @foreach($categories as $cat)
              <label style="display:flex;align-items:center;gap:.45rem;cursor:pointer;font-size:.84rem;color:#374151;">
                <input type="radio" name="category" value="{{ $cat->slug }}" class="form-check-input" {{ request('category')===$cat->slug?'checked':'' }} onchange="filterForm.submit()">
                <span>{{ $cat->icon }} {{ $cat->name }}</span>
              </label>
              @endforeach
            </div>
          </div>

          {{-- Harga --}}
          <div style="margin-bottom:1.25rem;border-bottom:1px solid #f0fdf4;padding-bottom:1.25rem;">
            <p style="font-size:.72rem;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.625rem;">Harga</p>
            <div style="display:flex;flex-direction:column;gap:.4rem;">
              @foreach(['' => 'Semua Harga','under50' => 'Rp 0 – 50rb','under100' => 'Rp 50 – 100rb','above100' => 'Rp 100rb+'] as $val => $lbl)
              <label style="display:flex;align-items:center;gap:.45rem;cursor:pointer;font-size:.82rem;color:#374151;">
                <input type="radio" name="price_range" value="{{ $val }}" class="form-check-input" {{ request('price_range')===$val?'checked':'' }} onchange="filterForm.submit()"> {{ $lbl }}
              </label>
              @endforeach
            </div>
          </div>

          {{-- Tipe File --}}
          <div style="margin-bottom:1.25rem;border-bottom:1px solid #f0fdf4;padding-bottom:1.25rem;">
            <p style="font-size:.72rem;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.625rem;">Tipe File</p>
            <div style="display:flex;flex-direction:column;gap:.4rem;">
              @foreach(['' => 'Semua','pdf' => '📄 PDF','zip' => '🗜️ ZIP/RAR','mp4' => '🎬 Video'] as $val => $lbl)
              <label style="display:flex;align-items:center;gap:.45rem;cursor:pointer;font-size:.82rem;color:#374151;">
                <input type="radio" name="file_type" value="{{ $val }}" class="form-check-input" {{ request('file_type')===$val?'checked':'' }} onchange="filterForm.submit()"> {{ $lbl }}
              </label>
              @endforeach
            </div>
          </div>

          {{-- Lainnya --}}
          <div>
            <p style="font-size:.72rem;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.625rem;">Lainnya</p>
            <label style="display:flex;align-items:center;gap:.45rem;cursor:pointer;font-size:.82rem;color:#374151;">
              <input type="checkbox" name="featured" value="1" class="form-check-input" {{ request('featured')?'checked':'' }} onchange="filterForm.submit()"> ⭐ Produk Unggulan
            </label>
          </div>
        </form>
      </div>
    </aside>

    {{-- ── MAIN RESULTS ── --}}
    <div style="flex:1;min-width:0;">

      {{-- Toolbar --}}
      <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.625rem;margin-bottom:1.25rem;background:#fff;border:1px solid #e6f5ec;border-radius:12px;padding:.625rem 1rem;">
        <div style="display:flex;align-items:center;gap:.75rem;flex-wrap:wrap;">
          {{-- Filter toggle (mobile) --}}
          <button onclick="document.getElementById('filterSidebar').style.display=document.getElementById('filterSidebar').style.display==='none'?'block':'none'" style="display:flex;align-items:center;gap:.35rem;padding:.35rem .75rem;border:1.5px solid #e5e7eb;border-radius:8px;background:#fff;cursor:pointer;font-size:.8rem;font-weight:600;color:#374151;" class="md:hidden">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><line x1="4" y1="6" x2="20" y2="6"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="10" y1="18" x2="14" y2="18"/></svg>
            Filter
          </button>
          <p style="font-size:.84rem;color:#6b7280;">
            <strong style="color:#111827;">{{ $products->total() }}</strong> produk
            @if(request('q')) untuk "<strong style="color:#16a34a;">{{ request('q') }}</strong>"@endif
          </p>

          {{-- Active filter chips --}}
          @if(request('category'))
            <span style="display:inline-flex;align-items:center;gap:.3rem;padding:.2rem .625rem;background:#dcfce7;border-radius:99px;font-size:.75rem;font-weight:600;color:#15803d;">
              {{ $categories->firstWhere('slug',request('category'))?->name }}
              <a href="{{ route('search') }}{{ request('q')?'?q='.urlencode(request('q')):'' }}" style="color:#15803d;font-weight:700;text-decoration:none;">×</a>
            </span>
          @endif
          @if(request('price_range'))
            <span style="display:inline-flex;align-items:center;gap:.3rem;padding:.2rem .625rem;background:#dbeafe;border-radius:99px;font-size:.75rem;font-weight:600;color:#1d4ed8;">
              {{ ['under50'=>'≤50rb','under100'=>'50-100rb','above100'=>'>100rb'][request('price_range')] }}
              <a href="{{ url()->current().'?'.http_build_query(request()->except('price_range')) }}" style="color:#1d4ed8;font-weight:700;text-decoration:none;">×</a>
            </span>
          @endif
        </div>

        {{-- Sort --}}
        <form method="GET" style="display:flex;align-items:center;gap:.5rem;">
          @foreach(request()->only(['q','category','file_type','price_range','featured']) as $k=>$v)
            @if($v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
          @endforeach
          <label style="font-size:.8rem;color:#6b7280;white-space:nowrap;">Urutkan:</label>
          <select name="sort" style="border:1.5px solid #e5e7eb;border-radius:8px;padding:.3rem .75rem;font-size:.82rem;color:#374151;background:#fff;font-family:'DM Sans',sans-serif;outline:none;" onchange="this.form.submit()">
            <option value=""           {{ !request('sort')?'selected':'' }}>Terbaru</option>
            <option value="popular"    {{ request('sort')==='popular'?'selected':'' }}>Terpopuler</option>
            <option value="price_asc"  {{ request('sort')==='price_asc'?'selected':'' }}>Harga ↑</option>
            <option value="price_desc" {{ request('sort')==='price_desc'?'selected':'' }}>Harga ↓</option>
            <option value="rating"     {{ request('sort')==='rating'?'selected':'' }}>Rating ↑</option>
          </select>
        </form>
      </div>

      {{-- Products grid --}}
      @if($products->count())
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(178px,1fr));gap:1rem;">
        @foreach($products as $product)@include('public.product._card',compact('product'))@endforeach
      </div>

      {{-- Pagination --}}
      @if($products->hasPages())
      <div style="margin-top:2rem;display:flex;justify-content:center;">
        <div class="pager">
          @if(!$products->onFirstPage())<a href="{{ $products->previousPageUrl() }}">‹</a>@else<span style="color:#d1d5db;">‹</span>@endif
          @foreach($products->getUrlRange(max(1,$products->currentPage()-2),min($products->lastPage(),$products->currentPage()+2)) as $pg=>$url)
            @if($pg==$products->currentPage())<span class="cur">{{ $pg }}</span>@else<a href="{{ $url }}">{{ $pg }}</a>@endif
          @endforeach
          @if($products->hasMorePages())<a href="{{ $products->nextPageUrl() }}">›</a>@else<span style="color:#d1d5db;">›</span>@endif
        </div>
      </div>
      @endif

      @else
      <div style="text-align:center;padding:5rem 0;background:#fff;border-radius:14px;border:1px solid #e6f5ec;">
        <div style="font-size:3rem;margin-bottom:.875rem;">🔍</div>
        <p style="font-weight:600;color:#374151;margin-bottom:.375rem;">Produk tidak ditemukan</p>
        <p style="font-size:.875rem;color:#9ca3af;margin-bottom:1.25rem;">Coba kata kunci atau filter yang berbeda</p>
        <a href="{{ route('search') }}" class="btn btn-primary btn-sm">Reset Pencarian</a>
      </div>
      @endif
    </div>
  </div>
</div>

<style>
  @media(min-width:768px){ #filterSidebar{display:block !important;} }
</style>
@endsection
