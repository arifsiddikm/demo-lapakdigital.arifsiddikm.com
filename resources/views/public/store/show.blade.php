@extends('layouts.app')
@section('title', $seller->effective_store_name)
@section('meta_desc', $seller->store_description ?? 'Lapak digital '.$seller->name)

@push('styles')
<link href="https://fonts.googleapis.com/css2?family={{ urlencode($seller->theme['font_family'] ?? 'DM Sans') }}:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
.lapak-wrap{
  /* CSS variables di-inject dari seller->theme_css (--brand, --brand-light, --text, --font, --btn-radius, --card-radius) */
  {{ $seller->theme_css ?? '' }};
  font-family:var(--font,'DM Sans',sans-serif);
  color:var(--text,#111827);
  min-height:60vh;
}
.lapak-bg-wrap{
  position:relative;
}
.lapak-bg-wrap::before{
  content:'';position:absolute;inset:0;
  {{ $seller->theme_background_css ?? '' }}
  z-index:-2;
}
@if(($seller->theme['bg_type'] ?? '') === 'image')
.lapak-bg-wrap::after{
  content:'';position:absolute;inset:0;
  background:rgba(255,255,255,var(--bg-overlay-opacity,.5));
  z-index:-1;
}
@endif

/* ═══ BANNER ═══ */
.lapak-banner-outer{ width:100%;padding:0; }
.lapak-banner{
  width:100%;
  aspect-ratio:5/2;
  min-height:130px;max-height:220px;
  position:relative;overflow:hidden;
  border-radius:0;
  background:linear-gradient(135deg,var(--brand,#16a34a) 0%,var(--brand-light,#22c55e) 100%);
}
@media(min-width:768px){
  .lapak-banner-outer{ max-width:80%; margin:1.25rem auto 0; }
  .lapak-banner{
    aspect-ratio:5/1.6;
    max-height:280px;
    border-radius:18px;
    box-shadow:0 6px 28px rgba(0,0,0,.08);
  }
}

/* ═══ LINK CARDS — ikut card_style ═══ */
.lapak-link-card{
  background:#fff;
  border:1.5px solid color-mix(in srgb, var(--brand,#16a34a) 18%, #fff);
  border-radius:var(--card-radius,16px);
  transition:all .2s;text-decoration:none;
  color:var(--text,#111827);
  box-shadow:0 1px 4px rgba(0,0,0,.04);
  display:flex;align-items:center;gap:.875rem;padding:.875rem 1.125rem;
}
.lapak-link-card:hover{
  border-color:var(--brand,#16a34a);
  box-shadow:0 6px 20px color-mix(in srgb, var(--brand,#16a34a) 18%, transparent);
  transform:translateY(-2px);
}

/* ═══ SOSMED ICONS ═══ */
.sosmed-icon{
  width:40px;height:40px;
  border-radius:var(--card-radius,12px);
  background:#fff;
  border:1.5px solid color-mix(in srgb, var(--brand,#16a34a) 18%, #fff);
  color:var(--brand,#16a34a);
  display:inline-flex;align-items:center;justify-content:center;
  text-decoration:none;transition:all .2s;flex-shrink:0;
}
.sosmed-icon svg{width:18px;height:18px;}
.sosmed-icon:hover{
  background:var(--brand,#16a34a);
  color:#fff;
  transform:translateY(-2px);
  box-shadow:0 4px 12px color-mix(in srgb, var(--brand,#16a34a) 35%, transparent);
}
.sosmed-icon:hover svg{color:#fff;}
.sosmed-icon.wa{color:#25D366;}
.sosmed-icon.wa:hover{background:#25D366;}

/* ═══ FILTER CHIP ═══ */
.filter-chip{
  display:inline-flex;align-items:center;gap:.3rem;
  padding:.3rem .7rem;
  border-radius:99px;
  font-size:.73rem;font-weight:600;
  color:#6b7280;background:#f3f4f6;
  border:1.5px solid transparent;
  text-decoration:none;transition:all .15s;
}
.filter-chip:hover{
  background:color-mix(in srgb, var(--brand,#16a34a) 10%, #fff);
  color:var(--brand,#16a34a);
  border-color:color-mix(in srgb, var(--brand,#16a34a) 30%, #fff);
}
.filter-chip.active{
  background:color-mix(in srgb, var(--brand,#16a34a) 18%, #fff);
  color:var(--brand,#16a34a);
  border-color:var(--brand,#16a34a);
}

.stat-pill{display:inline-flex;align-items:center;gap:.35rem;font-size:.78rem;color:rgba(75,85,99,.85);}
.stat-pill svg{width:.9rem;height:.9rem;color:var(--brand,#16a34a);}

/* ═══ PRODUCT CARDS — ikut card_style ═══ */
.product-card{
  background:#fff;
  border:1px solid color-mix(in srgb, var(--brand,#16a34a) 12%, #fff);
  border-radius:var(--card-radius,14px);
  overflow:hidden;text-decoration:none;
  color:var(--text,#111827);
  transition:all .2s;display:block;
}
.product-card:hover{
  transform:translateY(-3px);
  box-shadow:0 8px 24px color-mix(in srgb, var(--brand,#16a34a) 14%, transparent);
  border-color:var(--brand,#16a34a);
}
.product-card img{width:100%;aspect-ratio:3/2;object-fit:cover;background:#f0fdf4;}
.product-card .p-info{padding:.75rem;}
.product-card .p-title{font-weight:700;font-size:.84rem;color:var(--text,#111827);line-height:1.35;margin-bottom:.3rem;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;}
.product-card .p-price{font-weight:800;font-size:.9rem;color:var(--brand,#16a34a);}
.product-card .p-orig{font-size:.75rem;color:#9ca3af;text-decoration:line-through;}

/* Username highlighted dengan brand color */
.lapak-username{color:var(--brand,#16a34a);font-weight:700;}
</style>
@endpush

@section('content')
@php
  $svgInstagram = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>';
  $svgYoutube  = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46A2.78 2.78 0 0 0 1.46 6.42 29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58A2.78 2.78 0 0 0 3.41 19.6C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 0 0 1.95-1.95A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"/><polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02"/></svg>';
  $svgTwitter  = '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>';
  $svgTiktok   = '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.28 0 .54.04.8.1V9.4a6.84 6.84 0 0 0-.8-.05A6.33 6.33 0 0 0 5.8 20.1a6.34 6.34 0 0 0 10.86-4.43V8.34a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1.84-.77z"/></svg>';
  $svgGlobe    = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>';
  $svgWa       = '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12.05 2.003c-5.523 0-10.004 4.477-10.004 9.997 0 1.762.461 3.413 1.27 4.847L2 22l5.283-1.384a9.946 9.946 0 0 0 4.767 1.212c5.524 0 10.005-4.477 10.005-9.997 0-5.523-4.481-9.997-10.005-9.997z"/></svg>';

  $socials = $seller->social_links ?? [];
@endphp

<div class="lapak-wrap lapak-bg-wrap">

  {{-- ═══ BANNER ═══ --}}
  <div class="lapak-banner-outer">
    <div class="lapak-banner">
      @if($seller->store_banner)
        <img src="{{ $seller->store_banner_url }}" alt="" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;">
        <div style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,.04) 60%,rgba(0,0,0,.3) 100%);"></div>
      @else
        <div style="position:absolute;inset:0;background:radial-gradient(ellipse at top right,rgba(255,255,255,.2) 0%,transparent 60%);"></div>
      @endif
    </div>
  </div>

  {{-- ═══ AVATAR + PROFILE ═══ --}}
  <div class="max-w-2xl mx-auto px-4" style="margin-top:-3.5rem;position:relative;z-index:10;padding-bottom:1rem;">
    <div class="flex flex-col items-center text-center">
      <img src="{{ $seller->avatar_url }}" alt="{{ $seller->name }}" style="width:100px;height:100px;border-radius:50%;object-fit:cover;border:5px solid #fff;box-shadow:0 6px 24px rgba(0,0,0,.15);">

      <div class="mt-3">
        <h1 style="font-family:'DM Serif Display',serif;font-size:1.55rem;color:var(--text,#111827);margin-bottom:.2rem;line-height:1.2;">
          {{ $seller->effective_store_name }}
        </h1>
        <p style="font-size:.78rem;color:#9ca3af;margin-bottom:.5rem;">
          lapakdigital.com/toko/<strong class="lapak-username">{{ $seller->username }}</strong>
        </p>

        @if($seller->bio)
          <p style="font-size:.875rem;color:#4b5563;max-width:440px;margin:0 auto .8rem;line-height:1.6;">{{ $seller->bio }}</p>
        @endif

        <div style="display:flex;justify-content:center;gap:1rem;flex-wrap:wrap;margin-bottom:.65rem;">
          <span class="stat-pill">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            {{ $seller->published_products_count }} produk
          </span>
          <span class="stat-pill">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            {{ $seller->total_sales }}× terjual
          </span>
          <span class="stat-pill">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            {{ number_format($totalViews) }} kunjungan
          </span>
        </div>

        @if(!$seller->store_is_open)
          <span style="display:inline-flex;align-items:center;gap:.3rem;padding:.2rem .65rem;background:#fee2e2;color:#dc2626;border-radius:99px;font-size:.72rem;font-weight:700;">🔴 Lapak Tutup</span>
        @endif

        {{-- ═══ SOSMED ICONS ═══ --}}
        <div style="display:flex;justify-content:center;gap:.5rem;margin-top:.85rem;flex-wrap:wrap;">
          @if(!empty($socials['instagram']))
            @php $url = str_starts_with($socials['instagram'],'http') ? $socials['instagram'] : 'https://instagram.com/'.ltrim($socials['instagram'],'@'); @endphp
            <a href="{{ $url }}" target="_blank" rel="noopener" title="Instagram" class="sosmed-icon">{!! $svgInstagram !!}</a>
          @endif
          @if(!empty($socials['twitter']))
            @php $url = str_starts_with($socials['twitter'],'http') ? $socials['twitter'] : 'https://twitter.com/'.ltrim($socials['twitter'],'@'); @endphp
            <a href="{{ $url }}" target="_blank" rel="noopener" title="Twitter / X" class="sosmed-icon">{!! $svgTwitter !!}</a>
          @endif
          @if(!empty($socials['youtube']))
            @php $url = str_starts_with($socials['youtube'],'http') ? $socials['youtube'] : 'https://youtube.com/@'.ltrim($socials['youtube'],'@'); @endphp
            <a href="{{ $url }}" target="_blank" rel="noopener" title="YouTube" class="sosmed-icon">{!! $svgYoutube !!}</a>
          @endif
          @if(!empty($socials['tiktok']))
            @php $url = str_starts_with($socials['tiktok'],'http') ? $socials['tiktok'] : 'https://tiktok.com/@'.ltrim($socials['tiktok'],'@'); @endphp
            <a href="{{ $url }}" target="_blank" rel="noopener" title="TikTok" class="sosmed-icon">{!! $svgTiktok !!}</a>
          @endif
          @if(!empty($socials['website']))
            @php $url = str_starts_with($socials['website'],'http') ? $socials['website'] : 'https://'.$socials['website']; @endphp
            <a href="{{ $url }}" target="_blank" rel="noopener" title="Website" class="sosmed-icon">{!! $svgGlobe !!}</a>
          @endif
          @if($seller->whatsapp)
            <a href="https://wa.me/{{ preg_replace('/\D/','',$seller->whatsapp) }}" target="_blank" rel="noopener" title="WhatsApp" class="sosmed-icon wa">{!! $svgWa !!}</a>
          @endif
        </div>
      </div>
    </div>
  </div>

  {{-- ═══ LINKS + PRODUCTS ═══ --}}
  <div class="max-w-2xl mx-auto px-4 pb-16">
    @if(isset($storeLinks) && $storeLinks->count())
    <div style="margin-bottom:2rem;display:flex;flex-direction:column;gap:.6rem;">
      @foreach($storeLinks as $link)
      <a href="{{ route('link.redirect',$link->id) }}" target="_blank" rel="noopener" class="lapak-link-card">
        @if($link->thumbnail_url)
          <img src="{{ $link->thumbnail_url }}" alt="" style="width:48px;height:48px;border-radius:11px;object-fit:cover;flex-shrink:0;">
        @else
          <div style="width:48px;height:48px;border-radius:11px;background:color-mix(in srgb, var(--brand,#16a34a) 12%, #fff);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            @php
              $icon = match($link->type ?? '') {
                'whatsapp'  => $svgWa,
                'instagram' => $svgInstagram,
                'youtube'   => $svgYoutube,
                'tiktok'    => $svgTiktok,
                'website'   => $svgGlobe,
                default     => $svgGlobe,
              };
            @endphp
            <div style="width:22px;height:22px;color:var(--brand,#16a34a);">{!! $icon !!}</div>
          </div>
        @endif
        <div style="flex:1;min-width:0;">
          <p style="font-weight:700;font-size:.9rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $link->title }}</p>
          <p style="font-size:.73rem;color:#9ca3af;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
            {{ $link->type === 'whatsapp' ? 'WhatsApp' : Str::limit($link->url, 45) }}
          </p>
        </div>
        <svg style="width:.9rem;height:.9rem;color:#d1d5db;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
      </a>
      @endforeach
    </div>
    @endif

    @if(isset($products) && ($products->total() > 0 || request('category') || request('sort')))
    <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1.5rem;">
      <div style="flex:1;height:1px;background:color-mix(in srgb, var(--brand,#16a34a) 14%, #fff);"></div>
      <span style="font-size:.72rem;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:.07em;">Produk Digital</span>
      <div style="flex:1;height:1px;background:color-mix(in srgb, var(--brand,#16a34a) 14%, #fff);"></div>
    </div>

    <div style="display:flex;flex-wrap:wrap;gap:.5rem;align-items:center;justify-content:space-between;margin-bottom:1.25rem;">
      <div style="display:flex;gap:.4rem;flex-wrap:wrap;">
        <a href="{{ route('store.show',$seller->username) }}" class="filter-chip {{ !request('category')?'active':'' }}">Semua</a>
        @foreach($categories as $cat)
          @php $isLucide = $cat->icon && preg_match('/^[a-z][a-z0-9-]+$/', strtolower($cat->icon)); @endphp
          <a href="{{ route('store.show',$seller->username) }}?category={{ $cat->id }}" class="filter-chip {{ request('category')==$cat->id?'active':'' }}">
            @if($isLucide)
              <i data-lucide="{{ strtolower($cat->icon) }}" style="width:.85rem;height:.85rem;"></i>
            @elseif($cat->icon)
              {{ $cat->icon }}
            @endif
            {{ $cat->name }}
          </a>
        @endforeach
      </div>
      <select class="form-select" style="font-size:.78rem;padding:.3rem 1.5rem .3rem .6rem;border-radius:8px;width:auto;" onchange="location.href='{{ route('store.show',$seller->username) }}?sort='+this.value+'{{ request('category')?'&category='.request('category'):'' }}'">
        <option value="" {{ !request('sort')?'selected':'' }}>Terbaru</option>
        <option value="popular" {{ request('sort')==='popular'?'selected':'' }}>Terpopuler</option>
        <option value="price_asc" {{ request('sort')==='price_asc'?'selected':'' }}>Harga ↑</option>
        <option value="price_desc" {{ request('sort')==='price_desc'?'selected':'' }}>Harga ↓</option>
      </select>
    </div>

    <div class="grid grid-cols-2 gap-4">
      @foreach($products as $product)
        <a href="{{ route('store.product',[$seller->username,$product->slug]) }}" class="product-card">
          <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}" loading="lazy">
          <div class="p-info">
            <p class="p-title">{{ $product->name }}</p>
            <div style="display:flex;align-items:baseline;gap:.4rem;flex-wrap:wrap;">
              <span class="p-price">Rp {{ number_format($product->effective_price,0,',','.') }}</span>
              @if($product->discount_price)
                <span class="p-orig">Rp {{ number_format($product->price,0,',','.') }}</span>
              @endif
            </div>
          </div>
        </a>
      @endforeach
    </div>

    @if($products->hasPages())
    <div class="mt-6 flex justify-center">
      <div class="pager">
        @if(!$products->onFirstPage())<a href="{{ $products->previousPageUrl() }}">‹</a>@else<span style="color:#d1d5db;">‹</span>@endif
        @foreach($products->getUrlRange(max(1,$products->currentPage()-2),min($products->lastPage(),$products->currentPage()+2)) as $pg=>$url)
          @if($pg==$products->currentPage())<span class="cur">{{ $pg }}</span>@else<a href="{{ $url }}">{{ $pg }}</a>@endif
        @endforeach
        @if($products->hasMorePages())<a href="{{ $products->nextPageUrl() }}">›</a>@else<span style="color:#d1d5db;">›</span>@endif
      </div>
    </div>
    @endif

    @elseif(!isset($storeLinks) || !$storeLinks->count())
    <div style="text-align:center;padding:4rem 0;">
      <div style="font-size:3rem;margin-bottom:.75rem;">📦</div>
      <p style="color:#9ca3af;">Lapak ini belum memiliki konten.</p>
    </div>
    @endif

  </div>
</div>
@endsection
