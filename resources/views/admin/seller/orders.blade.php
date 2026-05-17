@extends('layouts.admin')
@section('title','Pesanan Masuk')
@section('page_title','Pesanan Masuk')
@section('content')
<div class="card">
    <div class="table-wrapper" style="border:none;border-radius:0;">
        <table class="data-table">
            <thead><tr><th>Kode</th><th>Pembeli</th><th>Produk</th><th>Total</th><th>Status</th><th>Waktu</th></tr></thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td class="font-mono text-xs font-bold">{{ $order->order_code }}</td>
                    <td>
                        <p class="text-sm font-semibold">{{ $order->buyer_name }}</p>
                        <p class="text-xs text-gray-400">{{ $order->buyer_email }}</p>
                    </td>
                    <td class="text-xs">{{ Str::limit($order->product->name ?? '-', 35) }}</td>
                    <td class="font-bold text-green-600">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    <td>
                        @php $sc=['paid'=>'badge-green','pending'=>'badge-yellow','failed'=>'badge-red','expired'=>'badge-gray']; @endphp
                        <span class="badge {{ $sc[$order->status] ?? 'badge-gray' }}">{{ ucfirst($order->status) }}</span>
                    </td>
                    <td class="text-xs text-gray-400">{{ $order->created_at->format('d M Y H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-8 text-gray-400">Belum ada pesanan masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages())<div class="p-4 border-t border-gray-50">{{ $orders->links() }}</div>@endif
</div>
@endsection
