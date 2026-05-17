@extends('layouts.admin')
@section('title','Detail Pesanan')
@section('page_title','Detail Pesanan')
@section('content')
<div style="max-width:760px;">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem;">
    <a href="{{ route('admin.orders') }}" class="btn btn-ghost btn-sm">← Kembali</a>
    @php $sc=['paid'=>'badge-green','pending'=>'badge-yellow','failed'=>'badge-red','expired'=>'badge-gray','refunded'=>'badge-blue'];@endphp
    <span class="badge {{ $sc[$order->status]??'badge-gray' }}" style="font-size:.8rem;padding:.3rem .875rem;">{{ ucfirst($order->status) }}</span>
  </div>

  <div class="grid md:grid-cols-2 gap-5 mb-5">
    <div class="card p-5">
      <h3 style="font-weight:700;font-size:.84rem;color:#6b7280;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.875rem;">Info Pesanan</h3>
      @foreach([['Kode Order',$order->order_code,'monospace'],['Total','Rp '.number_format($order->total,0,',','.'),''],['Metode',strtoupper($order->payment_method??'-'),''],['Dibayar',$order->paid_at?$order->paid_at->format('d M Y H:i'):'-',''],['Download',$order->download_count.'/'.$order->download_limit.'x','']] as [$lb,$vl,$ff])
      <div style="display:flex;justify-content:space-between;padding:.5rem 0;border-bottom:1px solid #f5faf5;font-size:.84rem;">
        <span style="color:#6b7280;">{{ $lb }}</span>
        <span style="font-weight:600;color:#111827;font-family:{{ $ff }};">{{ $vl }}</span>
      </div>
      @endforeach
    </div>
    <div class="card p-5">
      <h3 style="font-weight:700;font-size:.84rem;color:#6b7280;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.875rem;">Data Pembeli</h3>
      @foreach([['Nama',$order->buyer_name],['Email',$order->buyer_email],['No. HP',$order->buyer_phone??'-']] as [$lb,$vl])
      <div style="display:flex;justify-content:space-between;padding:.5rem 0;border-bottom:1px solid #f5faf5;font-size:.84rem;">
        <span style="color:#6b7280;">{{ $lb }}</span><span style="font-weight:600;color:#111827;">{{ $vl }}</span>
      </div>
      @endforeach
    </div>
  </div>

  <div class="card p-5 mb-5">
    <h3 style="font-weight:700;font-size:.84rem;color:#6b7280;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.875rem;">Produk</h3>
    @if($order->product)
    <div style="display:flex;align-items:center;gap:.875rem;">
      <img src="{{ $order->product->thumbnail_url }}" style="width:80px;height:50px;border-radius:10px;object-fit:cover;border:1px solid #e6f5ec;">
      <div style="flex:1;">
        <p style="font-weight:700;font-size:.9rem;color:#111827;">{{ $order->product->name }}</p>
        <p style="font-size:.78rem;color:#6b7280;">Toko: {{ $order->seller->effective_store_name??'-' }}</p>
        <a href="{{ route('store.product',[$order->seller->username??'',$order->product->slug]) }}" target="_blank" class="btn btn-ghost btn-sm" style="margin-top:.375rem;">Lihat Produk ↗</a>
      </div>
    </div>
    @else
    <p style="color:#9ca3af;font-size:.875rem;">Produk sudah dihapus.</p>
    @endif
  </div>

  @if($order->logs->count())
  <div class="card p-5">
    <h3 style="font-weight:700;font-size:.84rem;color:#6b7280;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.875rem;">Log Pembayaran</h3>
    <div style="display:flex;flex-direction:column;gap:.375rem;">
      @foreach($order->logs as $log)
      <div style="display:flex;align-items:center;gap:.75rem;padding:.5rem .75rem;background:#f5faf5;border-radius:8px;font-size:.8rem;">
        <span class="badge badge-gray" style="text-transform:uppercase;font-size:.68rem;">{{ $log->transaction_status }}</span>
        <span style="color:#6b7280;">{{ $log->payment_type??'—' }}</span>
        <span style="color:#9ca3af;margin-left:auto;white-space:nowrap;">{{ $log->created_at->format('d M Y H:i:s') }}</span>
      </div>
      @endforeach
    </div>
  </div>
  @endif
</div>
@endsection
