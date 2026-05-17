@extends('layouts.admin')
@section('title','Dashboard Seller')
@section('page_title','Dashboard Seller')
@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="stat-card">
        <div class="stat-icon mb-2" style="background:#dcfce7;"><svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
        <div class="stat-value">Rp {{ number_format($balance->balance ?? 0, 0, ',', '.') }}</div>
        <div class="stat-label">Saldo Tersedia</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon mb-2" style="background:#dcfce7;"><svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg></div>
        <div class="stat-value">{{ $totalProducts }}</div>
        <div class="stat-label">Total Produk</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon mb-2" style="background:#dbeafe;"><svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg></div>
        <div class="stat-value">{{ $totalSales }}</div>
        <div class="stat-label">Total Penjualan</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon mb-2" style="background:#f0fdf4;"><svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg></div>
        <div class="stat-value">Rp {{ number_format($balance->total_earned ?? 0, 0, ',', '.') }}</div>
        <div class="stat-label">Total Pendapatan</div>
    </div>
</div>

<div class="flex gap-3 mb-5">
    <a href="{{ route('seller.products.create') }}" class="btn btn-primary btn-sm">+ Tambah Produk</a>
    <a href="{{ route('seller.withdrawals') }}" class="btn btn-outline btn-sm">💸 Tarik Saldo</a>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Pesanan Terbaru</span>
        <a href="{{ route('seller.orders') }}" class="btn btn-gray btn-sm">Lihat Semua</a>
    </div>
    <div class="table-wrapper" style="border:none;border-radius:0;">
        <table class="data-table">
            <thead><tr><th>Kode</th><th>Pembeli</th><th>Produk</th><th>Total</th><th>Status</th><th>Waktu</th></tr></thead>
            <tbody>
                @forelse($recentOrders as $order)
                <tr>
                    <td class="font-mono text-xs font-bold">{{ $order->order_code }}</td>
                    <td>
                        <p class="text-sm font-semibold">{{ $order->buyer_name }}</p>
                        <p class="text-xs text-gray-400">{{ $order->buyer_email }}</p>
                    </td>
                    <td class="text-xs">{{ Str::limit($order->product->name ?? '-', 30) }}</td>
                    <td class="font-bold text-green-600 text-sm">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    <td>
                        @php $sc=['paid'=>'badge-green','pending'=>'badge-yellow','failed'=>'badge-red','expired'=>'badge-gray']; @endphp
                        <span class="badge {{ $sc[$order->status] ?? 'badge-gray' }}">{{ ucfirst($order->status) }}</span>
                    </td>
                    <td class="text-xs text-gray-400">{{ $order->created_at->diffForHumans() }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-8 text-gray-400">Belum ada pesanan masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
