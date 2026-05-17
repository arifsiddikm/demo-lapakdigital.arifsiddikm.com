@extends('layouts.app')
@section('title','Status Pembayaran')
@section('content')
<div class="max-w-lg mx-auto px-4 py-14 text-center">
@if($order->isPaid() || in_array($transactionStatus,['settlement','capture']))
  <div style="width:72px;height:72px;background:#dcfce7;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem;animation:pop .5s ease;">
    <svg style="width:36px;height:36px;color:#16a34a;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
  </div>
  <h1 style="font-family:'DM Serif Display',serif;font-size:1.75rem;color:#111827;margin-bottom:.5rem;">Pembayaran Berhasil! 🎉</h1>
  <p style="font-size:.9rem;color:#6b7280;margin-bottom:1.5rem;">Terima kasih! Link download telah dikirim ke <strong>{{ $order->buyer_email }}</strong></p>
  <div class="card p-4 mb-6 text-left" style="display:flex;align-items:center;gap:.875rem;">
    <img src="{{ $order->product->thumbnail_url ?? '' }}" style="width:56px;height:56px;border-radius:10px;object-fit:cover;">
    <div style="flex:1;min-width:0;">
      <p style="font-weight:700;font-size:.875rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $order->product->name??'-' }}</p>
      <p style="font-family:monospace;font-size:.75rem;color:#9ca3af;">{{ $order->order_code }}</p>
      <p style="font-weight:800;color:#15803d;">Rp {{ number_format($order->total,0,',','.') }}</p>
    </div>
  </div>
  <a href="{{ route('download.file',$order->download_token) }}" class="btn btn-primary btn-block btn-lg" style="margin-bottom:.75rem;">📥 Download Produk Sekarang</a>
  <p style="font-size:.75rem;color:#9ca3af;">Link aktif 30 hari · Maks. {{ $order->download_limit }}× download</p>

@elseif($transactionStatus === 'pending')
  <div style="width:72px;height:72px;background:#fef9c3;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem;">
    <svg style="width:36px;height:36px;color:#d97706;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
  </div>
  <h1 style="font-family:'DM Serif Display',serif;font-size:1.75rem;color:#111827;margin-bottom:.5rem;">Menunggu Pembayaran ⏳</h1>
  <p style="font-size:.9rem;color:#6b7280;margin-bottom:1.5rem;">Pesanan sedang menunggu konfirmasi. Setelah terkonfirmasi, link download dikirim ke email Anda.</p>
  <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:12px;padding:1rem;margin-bottom:1.5rem;">
    <p style="font-size:.875rem;font-weight:600;color:#92400e;">Kode Pesanan: {{ $order->order_code }}</p>
  </div>

@else
  <div style="width:72px;height:72px;background:#fee2e2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem;">
    <svg style="width:36px;height:36px;color:#ef4444;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
  </div>
  <h1 style="font-family:'DM Serif Display',serif;font-size:1.75rem;color:#111827;margin-bottom:.5rem;">Pembayaran Gagal</h1>
  <p style="font-size:.9rem;color:#6b7280;margin-bottom:1.5rem;">Transaksi tidak berhasil. Silakan coba lagi.</p>
  @if($order->product && $order->product->user)
  <a href="{{ route('checkout',$order->product->user->username.'/'.$order->product->slug) }}" class="btn btn-primary btn-block btn-lg" style="margin-bottom:.75rem;">Coba Lagi</a>
  @endif
@endif

  <a href="{{ route('home') }}" style="display:inline-block;margin-top:1rem;font-size:.84rem;color:#9ca3af;text-decoration:none;">← Kembali ke Beranda</a>
</div>
<style>@keyframes pop{0%{transform:scale(.5);opacity:0}70%{transform:scale(1.1)}100%{transform:scale(1);opacity:1}}</style>
@endsection
