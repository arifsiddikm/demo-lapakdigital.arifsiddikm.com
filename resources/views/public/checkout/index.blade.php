@extends('layouts.app')
@section('title','Checkout — '.$product->name)
@section('content')
<div class="max-w-4xl mx-auto px-4 py-10">
  <div style="margin-bottom:1.5rem;">
    <a href="{{ route('store.product',[$seller->username,$product->slug]) }}" style="display:inline-flex;align-items:center;gap:.375rem;font-size:.84rem;color:#6b7280;text-decoration:none;">← Kembali ke produk</a>
  </div>
  <div class="grid md:grid-cols-3 gap-8">
    <div class="md:col-span-2">
      <div class="card">
        <div class="card-body p-6 md:p-8">
          <h1 style="font-family:'DM Serif Display',serif;font-size:1.35rem;color:#111827;margin-bottom:1.5rem;">Data Pembeli</h1>
          @if($errors->any())<div class="alert alert-error">❌ {{ $errors->first() }}</div>@endif
          {{-- FIX: pakai array params untuk multi-segment route --}}
          <form action="{{ route('checkout.process', ['username' => $seller->username, 'slug' => $product->slug]) }}" method="POST" id="coForm">
            @csrf
            <div class="form-group">
              <label class="form-label">Nama Lengkap <span class="req">*</span></label>
              <input type="text" name="buyer_name" class="form-input {{ $errors->has('buyer_name')?'is-error':'' }}" value="{{ old('buyer_name',Auth::user()?->name) }}" required>
            </div>
            <div class="form-group">
              <label class="form-label">Email <span class="req">*</span></label>
              <input type="email" name="buyer_email" class="form-input {{ $errors->has('buyer_email')?'is-error':'' }}" value="{{ old('buyer_email',Auth::user()?->email) }}" required>
              <span class="form-hint">Link download akan dikirim ke email ini.</span>
            </div>
            <div class="form-group">
              <label class="form-label">No. WhatsApp</label>
              <input type="text" name="buyer_phone" class="form-input" value="{{ old('buyer_phone',Auth::user()?->phone) }}" placeholder="08xxxxxxxxxx">
            </div>
            <div style="background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:12px;padding:1rem;margin-bottom:1.25rem;">
              <p style="font-size:.84rem;font-weight:600;color:#15803d;display:flex;align-items:center;gap:.375rem;margin-bottom:.25rem;">🔒 Pembayaran Aman via Midtrans</p>
              <p style="font-size:.78rem;color:#4b5563;">Transfer Bank, QRIS, GoPay, OVO, ShopeePay, dan lainnya tersedia.</p>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg" id="coBtn">Lanjut ke Pembayaran →</button>
          </form>
        </div>
      </div>
    </div>
    <div>
      <div class="card p-5 sticky top-20">
        <h3 style="font-weight:700;font-size:.875rem;color:#111827;margin-bottom:.875rem;">Ringkasan Pesanan</h3>
        <img src="{{ $product->thumbnail_url }}" style="width:100%;border-radius:12px;aspect-ratio:16/9;object-fit:cover;margin-bottom:.875rem;">
        <p style="font-weight:700;font-size:.875rem;color:#111827;margin-bottom:.375rem;line-height:1.4;">{{ $product->name }}</p>
        <p style="font-size:.78rem;color:#9ca3af;margin-bottom:.875rem;">{{ $seller->effective_store_name }}</p>
        <div style="height:1px;background:#e6f5ec;margin:.875rem 0;"></div>
        @if($product->discount_price)
        <div style="display:flex;justify-content:space-between;font-size:.84rem;margin-bottom:.375rem;"><span style="color:#6b7280;">Harga</span><span style="text-decoration:line-through;color:#9ca3af;">Rp {{ number_format($product->price,0,',','.') }}</span></div>
        <div style="display:flex;justify-content:space-between;font-size:.84rem;margin-bottom:.375rem;"><span style="color:#15803d;">Diskon</span><span style="color:#15803d;">-Rp {{ number_format($product->price-$product->discount_price,0,',','.') }}</span></div>
        <div style="height:1px;background:#e6f5ec;margin:.875rem 0;"></div>
        @endif
        <div style="display:flex;justify-content:space-between;align-items:center;">
          <span style="font-weight:700;color:#111827;">Total</span>
          <span style="font-size:1.15rem;font-weight:800;color:#15803d;">Rp {{ number_format($product->effective_price,0,',','.') }}</span>
        </div>
        <p style="font-size:.72rem;color:#9ca3af;text-align:center;margin-top:.875rem;">📥 Download langsung · 🔒 Aman & terpercaya</p>
      </div>
    </div>
  </div>
</div>
<script>document.getElementById('coForm').addEventListener('submit',()=>{const b=document.getElementById('coBtn');b.disabled=true;b.textContent='Memproses...';});</script>
@endsection
