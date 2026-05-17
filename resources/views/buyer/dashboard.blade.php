@extends('layouts.admin')
@section('title','Riwayat Pembelian')
@section('page_title','Riwayat Pembelian')
@section('content')

{{-- Header bar dengan info user --}}
<div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.5rem;flex-wrap:wrap;background:linear-gradient(135deg,#f0fdf4,#dcfce7);border-radius:14px;padding:1.125rem 1.25rem;">
  <img src="{{ $user->avatar_url }}" style="width:54px;height:54px;border-radius:50%;object-fit:cover;border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,.06);">
  <div style="flex:1;min-width:0;">
    <h2 style="font-family:'DM Serif Display',serif;font-size:1.25rem;color:#111827;line-height:1.2;margin-bottom:.15rem;">Riwayat Pembelianmu 🛒</h2>
    <p style="font-size:.82rem;color:#374151;">Daftar produk digital yang pernah kamu beli.</p>
  </div>
  <a href="{{ route('home') }}" class="btn btn-ghost btn-sm" style="flex-shrink:0;" target="_blank">
    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
    Buka Website
  </a>
</div>

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:.85rem;margin-bottom:1.5rem;">
  @foreach([
    ['Total Pesanan', $stats['total_orders'], '#f0fdf4', '#15803d', '🛍️'],
    ['Pesanan Lunas', $stats['paid_orders'],  '#eff6ff', '#1d4ed8', '✅'],
    ['Menunggu Bayar',$stats['pending'],      '#fffbeb', '#a16207', '⏳'],
  ] as [$lb,$vl,$bg,$cl,$ic])
  <div style="background:{{ $bg }};border:1px solid #e6f5ec;border-radius:14px;padding:1rem 1.125rem;display:flex;align-items:center;gap:.85rem;">
    <div style="width:36px;height:36px;border-radius:9px;background:#fff;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;">{{ $ic }}</div>
    <div style="min-width:0;">
      <p style="font-size:1.35rem;font-weight:800;color:{{ $cl }};line-height:1;">{{ $vl }}</p>
      <p style="font-size:.74rem;color:#6b7280;margin-top:.2rem;">{{ $lb }}</p>
    </div>
  </div>
  @endforeach
</div>

{{-- Orders list --}}
<div class="card">
  <div class="card-header">
    <h2 class="card-title">📋 Daftar Pembelian</h2>
    <span style="font-size:.75rem;color:#9ca3af;">{{ $orders->total() ?? 0 }} pesanan</span>
  </div>

  @forelse($orders as $order)
  <div style="padding:1rem 1.125rem;border-bottom:1px solid #f5faf5;display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">
    @if($order->product)
      <img src="{{ $order->product->thumbnail_url }}" style="width:64px;height:42px;border-radius:8px;object-fit:cover;flex-shrink:0;border:1px solid #e6f5ec;">
    @else
      <div style="width:64px;height:42px;border-radius:8px;background:#f3f4f6;display:flex;align-items:center;justify-content:center;color:#9ca3af;font-size:1.1rem;flex-shrink:0;">📦</div>
    @endif
    <div style="flex:1;min-width:200px;">
      <p style="font-weight:600;font-size:.875rem;color:#111827;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $order->product->name ?? 'Produk dihapus' }}</p>
      <p style="font-size:.73rem;color:#9ca3af;margin-top:.15rem;">
        {{ $order->product->user->effective_store_name ?? '-' }} · {{ $order->created_at->format('d M Y · H:i') }}
      </p>
      <p style="font-size:.74rem;font-family:monospace;color:#6b7280;margin-top:.1rem;">{{ $order->order_code }}</p>
    </div>
    <div style="text-align:right;flex-shrink:0;">
      <p style="font-weight:800;color:#15803d;font-size:.9rem;">Rp {{ number_format($order->total,0,',','.') }}</p>
      @php $sc=['paid'=>'badge-green','pending'=>'badge-yellow','failed'=>'badge-red','expired'=>'badge-gray']; @endphp
      <span class="badge {{ $sc[$order->status]??'badge-gray' }}" style="font-size:.68rem;margin-top:.25rem;">{{ ucfirst($order->status) }}</span>
    </div>
    <div style="flex-shrink:0;">
      @if($order->isPaid() && $order->canDownload())
        <a href="{{ route('download.file',$order->download_token) }}" class="btn btn-primary btn-sm">
          <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
          Download
        </a>
      @elseif($order->isPaid())
        <span style="font-size:.73rem;color:#9ca3af;">Download habis</span>
      @elseif($order->isPending() && $order->product)
        <a href="{{ route('checkout', ['username'=>$order->product->user->username??'', 'slug'=>$order->product->slug??'']) }}" class="btn btn-warning btn-sm">Bayar</a>
      @endif
    </div>
  </div>
  @empty
  <div style="text-align:center;padding:4rem 1rem;">
    <div style="font-size:3rem;margin-bottom:1rem;">🛒</div>
    <p style="color:#374151;font-weight:600;font-size:.95rem;margin-bottom:.25rem;">Belum ada riwayat pembelian</p>
    <p style="color:#9ca3af;font-size:.82rem;margin-bottom:1rem;">Pembelianmu akan muncul di sini.</p>
    <a href="{{ route('dashboard.products.create') }}" class="btn btn-primary btn-sm">Mulai Jualan Sekarang</a>
  </div>
  @endforelse

  @if($orders->hasPages())
  <div style="padding:.85rem 1.125rem;border-top:1px solid #f5faf5;">{{ $orders->links() }}</div>
  @endif
</div>
@endsection
