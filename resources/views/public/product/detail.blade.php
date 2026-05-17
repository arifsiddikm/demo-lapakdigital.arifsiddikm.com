@extends('layouts.app')
@section('title', $product->name)
@section('meta_desc', $product->short_description)
@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  <div style="font-size:.8rem;color:#9ca3af;margin-bottom:1.5rem;display:flex;align-items:center;gap:.4rem;flex-wrap:wrap;">
    <a href="{{ route('home') }}" style="color:#9ca3af;text-decoration:none;hover:color:#15803d;">Beranda</a>
    <span>/</span>
    <a href="{{ route('store.show',$seller->username) }}" style="color:#9ca3af;text-decoration:none;">{{ $seller->effective_store_name }}</a>
    <span>/</span>
    <span style="color:#374151;">{{ Str::limit($product->name,40) }}</span>
  </div>

  <div class="grid md:grid-cols-3 gap-8">
    {{-- Main --}}
    <div class="md:col-span-2">
      <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}" style="width:100%;border-radius:20px;aspect-ratio:16/9;object-fit:cover;margin-bottom:1.5rem;box-shadow:0 4px 24px rgba(0,0,0,.08);">

      <div style="display:flex;flex-wrap:wrap;gap:.5rem;margin-bottom:.875rem;">
        @if($product->category)<span class="badge badge-green">{{ $product->category->icon }} {{ $product->category->name }}</span>@endif
        @if($product->is_featured)<span class="badge badge-yellow">⭐ Unggulan</span>@endif
        @if($product->file_type)<span class="badge badge-gray" style="text-transform:uppercase;">{{ $product->file_type }}</span>@endif
      </div>

      <h1 style="font-family:'DM Serif Display',serif;font-size:1.75rem;color:#111827;margin-bottom:.5rem;line-height:1.25;">{{ $product->name }}</h1>
      <div style="display:flex;align-items:center;gap:.75rem;font-size:.84rem;color:#6b7280;margin-bottom:1.5rem;flex-wrap:wrap;">
        <a href="{{ route('store.show',$seller->username) }}" style="display:flex;align-items:center;gap:.5rem;color:#15803d;text-decoration:none;font-weight:600;">
          <img src="{{ $seller->avatar_url }}" style="width:22px;height:22px;border-radius:50%;object-fit:cover;">
          {{ $seller->effective_store_name }}
        </a>
        <span>·</span>
        <span>{{ $product->total_sales }}x terjual</span>
        @if($product->file_size)<span>·</span><span>{{ $product->file_size_human }}</span>@endif
        @if($product->reviews->count())
          <span>·</span>
          <span style="color:#f59e0b;">★ {{ number_format($product->rating,1) }} ({{ $product->reviews->count() }} ulasan)</span>
        @endif
      </div>

      <div class="card p-6 mb-6">
        <h2 style="font-weight:700;color:#111827;margin-bottom:1rem;font-size:.95rem;">Deskripsi Produk</h2>
        <div style="font-size:.9rem;color:#374151;line-height:1.75;" class="ck-content">
          {!! $product->description !!}
        </div>
      </div>

      @if($product->demo_url)
      <div class="card p-4 mb-6" style="display:flex;align-items:center;gap:.875rem;">
        <div style="width:40px;height:40px;border-radius:10px;background:#f0fdf4;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <svg width="18" height="18" fill="none" stroke="#16a34a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
        </div>
        <div style="flex:1;"><p style="font-weight:600;font-size:.875rem;color:#111827;">Demo / Preview</p><p style="font-size:.78rem;color:#9ca3af;">Lihat sebelum membeli</p></div>
        <a href="{{ $product->demo_url }}" target="_blank" class="btn btn-outline btn-sm">Lihat Demo</a>
      </div>
      @endif

      @if($product->reviews->count())
      <div class="card p-6">
        <h2 style="font-weight:700;color:#111827;margin-bottom:1rem;font-size:.95rem;">Ulasan ({{ $product->reviews->count() }})</h2>
        <div style="display:flex;flex-direction:column;gap:1rem;">
          @foreach($product->reviews as $review)
          <div style="padding-bottom:1rem;border-bottom:1px solid #f0fdf4;" class="last:border-0">
            <div style="display:flex;align-items:center;gap:.625rem;margin-bottom:.375rem;">
              <img src="{{ $review->user->avatar_url }}" style="width:30px;height:30px;border-radius:50%;">
              <div>
                <p style="font-weight:600;font-size:.84rem;color:#111827;">{{ $review->user->name }}</p>
                <p style="color:#f59e0b;font-size:.84rem;line-height:1;">{{ str_repeat('★',$review->rating) }}<span style="color:#e5e7eb;">{{ str_repeat('★',5-$review->rating) }}</span></p>
              </div>
            </div>
            @if($review->comment)<p style="font-size:.875rem;color:#4b5563;line-height:1.55;">{{ $review->comment }}</p>@endif
          </div>
          @endforeach
        </div>
      </div>
      @endif
    </div>

    {{-- Buy Box --}}
    <div>
      <div class="card p-5 sticky top-20">
        <div style="margin-bottom:1.25rem;">
          @if($product->discount_price)
            <p style="font-size:1.5rem;font-weight:800;color:#15803d;">Rp {{ number_format($product->discount_price,0,',','.') }}</p>
            <div style="display:flex;align-items:center;gap:.5rem;margin-top:.25rem;">
              <span style="font-size:.84rem;color:#9ca3af;text-decoration:line-through;">Rp {{ number_format($product->price,0,',','.') }}</span>
              <span class="badge badge-red" style="font-size:.65rem;">-{{ $product->discount_percent }}%</span>
            </div>
          @else
            <p style="font-size:1.5rem;font-weight:800;color:#15803d;">Rp {{ number_format($product->price,0,',','.') }}</p>
          @endif
        </div>

        <ul style="font-size:.84rem;color:#4b5563;margin-bottom:1.25rem;display:flex;flex-direction:column;gap:.45rem;">
          @foreach(['Download langsung setelah bayar','Link aktif 30 hari · Maks. 5× download','Pembayaran aman via Midtrans'] as $feat)
          <li style="display:flex;align-items:center;gap:.5rem;">
            <svg width="14" height="14" fill="none" stroke="#16a34a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            {{ $feat }}
          </li>
          @endforeach
          @if($product->file_type)
          <li style="display:flex;align-items:center;gap:.5rem;">
            <svg width="14" height="14" fill="none" stroke="#16a34a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            Format: <strong style="text-transform:uppercase;">{{ $product->file_type }}</strong>@if($product->file_size) · {{ $product->file_size_human }}@endif
          </li>
          @endif
        </ul>

        {{-- FIX: use named params array untuk checkout --}}
        <a href="{{ route('checkout', ['username' => $seller->username, 'slug' => $product->slug]) }}" class="btn btn-primary btn-block btn-lg" style="margin-bottom:.625rem;font-size:.95rem;">
          <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/></svg>
          Beli Sekarang
        </a>

        @if($seller->whatsapp)
        <a href="https://wa.me/{{ $seller->whatsapp }}?text={{ urlencode('Halo, saya tertarik dengan produk: '.$product->name) }}" target="_blank" class="btn btn-block btn-sm" style="background:#25D366;color:#fff;border:none;gap:.4rem;">
          <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
          Tanya via WhatsApp
        </a>
        @endif

        <div style="height:1px;background:#e6f5ec;margin:1rem 0;"></div>
        <a href="{{ route('store.show',$seller->username) }}" style="display:flex;align-items:center;gap:.625rem;text-decoration:none;">
          <img src="{{ $seller->avatar_url }}" style="width:32px;height:32px;border-radius:50%;object-fit:cover;">
          <div>
            <p style="font-size:.73rem;color:#9ca3af;">Dijual oleh</p>
            <p style="font-size:.84rem;font-weight:700;color:#15803d;">{{ $seller->effective_store_name }}</p>
          </div>
          <svg width="14" height="14" fill="none" stroke="#9ca3af" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" style="margin-left:auto;"><polyline points="9 18 15 12 9 6"/></svg>
        </a>
      </div>
    </div>
  </div>

  @if($related->count())
  <div style="margin-top:3rem;">
    <h2 style="font-family:'DM Serif Display',serif;font-size:1.35rem;color:#111827;margin-bottom:1.25rem;">Produk Lain dari Toko Ini</h2>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:1.25rem;">
      @foreach($related as $rProduct)@include('public.product._card',['product'=>$rProduct])@endforeach
    </div>
  </div>
  @endif
</div>
<style>.ck-content p{margin-bottom:.75rem;}.ck-content ul,.ck-content ol{padding-left:1.5rem;margin-bottom:.75rem;}.ck-content li{margin-bottom:.3rem;}.ck-content h2,.ck-content h3{font-weight:700;color:#111827;margin:1rem 0 .5rem;}.ck-content strong{font-weight:700;}</style>
@endsection
