@extends('layouts.admin')
@section('title','Semua Pesanan')
@section('page_title','Semua Pesanan')
@section('content')
<div class="card mb-4"><div class="card-body" style="padding:.75rem 1rem;">
  <form method="GET" style="display:flex;gap:.5rem;flex-wrap:wrap;">
    <input type="text" name="search" class="form-input" style="width:220px;" value="{{ request('search') }}" placeholder="Kode order / email pembeli...">
    <select name="status" class="form-select" style="width:140px;" onchange="this.form.submit()">
      <option value="">Semua Status</option>
      @foreach(['pending','paid','failed','expired','refunded'] as $s)<option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst($s) }}</option>@endforeach
    </select>
    <button class="btn btn-primary btn-sm">Filter</button>
    <a href="{{ route('admin.orders') }}" class="btn btn-ghost btn-sm">Reset</a>
  </form>
</div></div>
<div class="card">
  <div class="tbl-wrap" style="border:none;border-radius:0;">
    <table class="tbl">
      <thead><tr><th>Kode</th><th>Pembeli</th><th>Produk</th><th>Seller</th><th>Total</th><th>Metode</th><th>Status</th><th>Waktu</th><th></th></tr></thead>
      <tbody>
      @forelse($orders as $o)
      <tr>
        <td style="font-family:monospace;font-size:.75rem;font-weight:700;">{{ $o->order_code }}</td>
        <td><p style="font-size:.84rem;font-weight:600;">{{ $o->buyer_name }}</p><p style="font-size:.72rem;color:#9ca3af;">{{ $o->buyer_email }}</p></td>
        <td style="font-size:.8rem;max-width:140px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $o->product->name??'-' }}</td>
        <td style="font-size:.8rem;">{{ $o->seller->effective_store_name??'-' }}</td>
        <td style="font-weight:700;color:#15803d;font-size:.875rem;">Rp {{ number_format($o->total,0,',','.') }}</td>
        <td style="font-size:.75rem;text-transform:uppercase;color:#6b7280;">{{ $o->payment_method??'-' }}</td>
        <td>@php $sc=['paid'=>'badge-green','pending'=>'badge-yellow','failed'=>'badge-red','expired'=>'badge-gray','refunded'=>'badge-blue'];@endphp<span class="badge {{ $sc[$o->status]??'badge-gray' }}">{{ ucfirst($o->status) }}</span></td>
        <td style="font-size:.73rem;color:#9ca3af;white-space:nowrap;">{{ $o->created_at->format('d M Y') }}</td>
        <td><a href="{{ route('admin.orders.detail',$o) }}" class="btn btn-ghost btn-sm">Detail</a></td>
      </tr>
      @empty
      <tr><td colspan="9" style="text-align:center;padding:3rem;color:#9ca3af;">Tidak ada pesanan.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  @if($orders->hasPages())<div style="padding:1rem 1.25rem;border-top:1px solid #f5faf5;">{{ $orders->links() }}</div>@endif
</div>
@endsection
