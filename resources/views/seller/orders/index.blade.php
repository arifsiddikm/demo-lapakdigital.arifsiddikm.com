@extends('layouts.admin')
@section('title','Pesanan Masuk')
@section('page_title','Pesanan Masuk')
@section('content')
<div class="card mb-4"><div class="card-body" style="padding:.75rem 1rem;">
  <form method="GET" style="display:flex;gap:.5rem;flex-wrap:wrap;">
    <select name="status" class="form-select" style="width:140px;" onchange="this.form.submit()">
      <option value="">Semua Status</option>
      @foreach(['pending','paid','failed','expired'] as $s)<option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst($s) }}</option>@endforeach
    </select>
    <a href="{{ route('seller.orders') }}" class="btn btn-ghost btn-sm">Reset</a>
  </form>
</div></div>
<div class="card">
  <div class="tbl-wrap" style="border:none;border-radius:0;">
    <table class="tbl">
      <thead><tr><th>Kode</th><th>Pembeli</th><th>Produk</th><th>Total</th><th>Status</th><th>Waktu</th></tr></thead>
      <tbody>
      @forelse($orders as $o)
      <tr>
        <td style="font-family:monospace;font-size:.78rem;font-weight:700;">{{ $o->order_code }}</td>
        <td><p style="font-weight:600;font-size:.84rem;">{{ $o->buyer_name }}</p><p style="font-size:.73rem;color:#9ca3af;">{{ $o->buyer_email }}</p></td>
        <td style="font-size:.8rem;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $o->product->name??'-' }}</td>
        <td style="font-weight:700;color:#15803d;font-size:.875rem;">Rp {{ number_format($o->total,0,',','.') }}</td>
        <td>@php $sc=['paid'=>'badge-green','pending'=>'badge-yellow','failed'=>'badge-red','expired'=>'badge-gray'];@endphp<span class="badge {{ $sc[$o->status]??'badge-gray' }}">{{ ucfirst($o->status) }}</span></td>
        <td style="font-size:.75rem;color:#9ca3af;">{{ $o->created_at->format('d M Y H:i') }}</td>
      </tr>
      @empty
      <tr><td colspan="6" style="text-align:center;padding:2.5rem;color:#9ca3af;">Belum ada pesanan.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  @if($orders->hasPages())<div style="padding:1rem 1.25rem;border-top:1px solid #f0fdf4;">{{ $orders->links() }}</div>@endif
</div>
@endsection
