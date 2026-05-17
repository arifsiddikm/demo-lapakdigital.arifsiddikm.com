@extends('layouts.admin')
@section('title','Dashboard Seller')
@section('page_title','Dashboard')
@section('content')
<div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-6">
  @foreach([['💰','Saldo','Rp '.number_format($balance->balance??0,0,',','.')],['📦','Produk',$stats['published'].'/'.$stats['products']],['🛒','Penjualan',$stats['total_sales']],['⏳','Pending',$stats['pending']],['👁','Kunjungan Toko',$stats['store_views']],['🔗','Link Aktif',$stats['total_links']]] as [$ic,$lb,$vl])
  <div class="stat-card">
    <div style="font-size:1.4rem;margin-bottom:.5rem;">{{ $ic }}</div>
    <div class="stat-val" style="font-size:1.1rem;">{{ $vl }}</div>
    <div class="stat-lbl">{{ $lb }}</div>
  </div>
  @endforeach
</div>

<div class="grid md:grid-cols-2 gap-5 mb-5">
  <div class="card">
    <div class="card-header"><span class="card-title">📈 Pendapatan 6 Bulan</span></div>
    <div class="card-body"><canvas id="revChart" height="200"></canvas></div>
  </div>
  <div class="card">
    <div class="card-header"><span class="card-title">⚡ Aksi Cepat</span></div>
    <div class="card-body" style="display:flex;flex-direction:column;gap:.625rem;">
      <a href="{{ route('seller.products.create') }}" class="btn btn-primary btn-sm">+ Tambah Produk</a>
      <a href="{{ route('seller.links') }}" class="btn btn-outline btn-sm">🔗 Kelola Links</a>
      <a href="{{ route('seller.withdrawals') }}" class="btn btn-ghost btn-sm">💸 Tarik Saldo</a>
      <a href="{{ route('store.show',Auth::user()->username) }}" target="_blank" class="btn btn-ghost btn-sm">👁 Lihat Toko ↗</a>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header"><span class="card-title">Pesanan Terbaru</span><a href="{{ route('seller.orders') }}" class="btn btn-ghost btn-sm">Semua →</a></div>
  <div class="tbl-wrap" style="border:none;border-radius:0;">
    <table class="tbl"><thead><tr><th>Kode</th><th>Pembeli</th><th>Produk</th><th>Total</th><th>Status</th><th>Waktu</th></tr></thead>
    <tbody>
    @forelse($recentOrders as $o)
    <tr>
      <td style="font-family:monospace;font-size:.78rem;font-weight:700;">{{ $o->order_code }}</td>
      <td><p style="font-weight:600;font-size:.84rem;">{{ $o->buyer_name }}</p><p style="font-size:.75rem;color:#9ca3af;">{{ $o->buyer_email }}</p></td>
      <td style="font-size:.8rem;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $o->product->name??'-' }}</td>
      <td style="font-weight:700;color:#15803d;font-size:.875rem;">Rp {{ number_format($o->total,0,',','.') }}</td>
      <td>@php $sc=['paid'=>'badge-green','pending'=>'badge-yellow','failed'=>'badge-red','expired'=>'badge-gray'];@endphp<span class="badge {{ $sc[$o->status]??'badge-gray' }}">{{ ucfirst($o->status) }}</span></td>
      <td style="font-size:.75rem;color:#9ca3af;">{{ $o->created_at->diffForHumans() }}</td>
    </tr>
    @empty
    <tr><td colspan="6" style="text-align:center;padding:2.5rem;color:#9ca3af;">Belum ada pesanan.</td></tr>
    @endforelse
    </tbody></table>
  </div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
new Chart(document.getElementById('revChart'),{type:'bar',data:{labels:@json($monthlyRevenue->pluck('month')),datasets:[{label:'Pendapatan',data:@json($monthlyRevenue->pluck('total')),backgroundColor:'rgba(22,163,74,.2)',borderColor:'#16a34a',borderWidth:2,borderRadius:6}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{y:{ticks:{callback:v=>'Rp '+(v/1000).toFixed(0)+'K',font:{size:10}},grid:{color:'#f0fdf4'}},x:{ticks:{font:{size:10}},grid:{display:false}}}}});
</script>
@endpush
