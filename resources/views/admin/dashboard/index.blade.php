@extends('layouts.admin')
@section('title','Dashboard Admin')
@section('page_title','Dashboard Admin')
@section('content')

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
  @foreach([
    ['💰','Total Pendapatan','Rp '.number_format($stats['total_revenue']/1000,0,',','.').'K','#dcfce7','#15803d'],
    ['🛒','Pesanan Lunas',$stats['paid_orders'],'#dbeafe','#1d4ed8'],
    ['🏪','Total Seller',$stats['total_sellers'],'#f0fdf4','#15803d'],
    ['📦','Total Produk',$stats['total_products'],'#fff7ed','#c2410c'],
  ] as [$ic,$lb,$vl,$bg,$cl])
  <div class="stat-card">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:.625rem;">
      <div class="stat-ico" style="background:{{ $bg }};"><span style="font-size:1.1rem;">{{ $ic }}</span></div>
    </div>
    <div class="stat-val">{{ $vl }}</div>
    <div class="stat-lbl">{{ $lb }}</div>
  </div>
  @endforeach
</div>

<div class="grid md:grid-cols-3 gap-5 mb-5">
  <div class="card md:col-span-2">
    <div class="card-header"><span class="card-title">📈 Pendapatan 6 Bulan Terakhir</span></div>
    <div class="card-body"><canvas id="revChart" height="210"></canvas></div>
  </div>
  <div class="card">
    <div class="card-header"><span class="card-title">📊 Ringkasan</span></div>
    <div class="card-body" style="display:flex;flex-direction:column;gap:.5rem;">
      @foreach([
        ['Total Pesanan',$stats['total_orders'],'#111827'],
        ['Pesanan Lunas',$stats['paid_orders'],'#15803d'],
        ['Total Buyer',$stats['total_buyers'],'#1d4ed8'],
        ['Produk Published',$stats['published_products'],'#15803d'],
      ] as [$lb,$vl,$cl])
      <div style="display:flex;justify-content:space-between;align-items:center;padding:.5rem 0;border-bottom:1px solid #f5faf5;">
        <span style="font-size:.84rem;color:#6b7280;">{{ $lb }}</span>
        <span style="font-weight:700;font-size:.875rem;color:{{ $cl }};">{{ number_format($vl) }}</span>
      </div>
      @endforeach
      @if($stats['pending_withdrawals']>0)
      <a href="{{ route('admin.withdrawals') }}?status=pending" class="btn btn-warning btn-sm btn-block" style="margin-top:.375rem;">{{ $stats['pending_withdrawals'] }} penarikan pending</a>
      @endif
    </div>
  </div>
</div>

<div class="grid md:grid-cols-2 gap-5 mb-5">
  <div class="card">
    <div class="card-header"><span class="card-title">🏆 Top Seller</span><a href="{{ route('admin.sellers') }}" class="btn btn-ghost btn-sm">Semua →</a></div>
    <div style="padding:.625rem;">
      @forelse($topSellers as $i => $seller)
      <div style="display:flex;align-items:center;gap:.75rem;padding:.625rem .625rem;border-radius:10px;transition:background .15s;" onmouseover="this.style.background='#f5faf5'" onmouseout="this.style.background='transparent'">
        <span style="width:1.5rem;text-align:center;font-size:.78rem;font-weight:700;color:#9ca3af;">{{ $i+1 }}</span>
        <img src="{{ $seller->avatar_url }}" style="width:32px;height:32px;border-radius:50%;object-fit:cover;flex-shrink:0;">
        <div style="flex:1;min-width:0;">
          <p style="font-weight:600;font-size:.84rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $seller->effective_store_name }}</p>
          <p style="font-size:.73rem;color:#9ca3af;">&#64;{{ $seller->username }}</p>
        </div>
        <span style="font-size:.78rem;font-weight:700;color:#15803d;">{{ $seller->total_sales }}x</span>
      </div>
      @empty
      <p style="text-align:center;padding:1.5rem;color:#9ca3af;font-size:.875rem;">Belum ada data.</p>
      @endforelse
    </div>
  </div>

  <div class="card">
    <div class="card-header"><span class="card-title">🛍️ Pesanan Terbaru</span><a href="{{ route('admin.orders') }}" class="btn btn-ghost btn-sm">Semua →</a></div>
    <div class="tbl-wrap" style="border:none;border-radius:0;">
      <table class="tbl">
        <thead><tr><th>Kode</th><th>Pembeli</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
        @forelse($recentOrders->take(6) as $o)
        <tr>
          <td style="font-family:monospace;font-size:.73rem;font-weight:700;">{{ $o->order_code }}</td>
          <td><p style="font-size:.8rem;font-weight:600;">{{ Str::limit($o->buyer_name,18) }}</p></td>
          <td style="font-weight:700;color:#15803d;font-size:.84rem;">Rp {{ number_format($o->total/1000,0,',','.').'K' }}</td>
          <td>@php $sc=['paid'=>'badge-green','pending'=>'badge-yellow','failed'=>'badge-red','expired'=>'badge-gray'];@endphp<span class="badge {{ $sc[$o->status]??'badge-gray' }}">{{ ucfirst($o->status) }}</span></td>
        </tr>
        @empty
        <tr><td colspan="4" style="text-align:center;padding:1.5rem;color:#9ca3af;">Belum ada pesanan.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
new Chart(document.getElementById('revChart'),{type:'bar',data:{
  labels:@json($monthlyRevenue->pluck('month')),
  datasets:[{label:'Pendapatan',data:@json($monthlyRevenue->pluck('total')),backgroundColor:'rgba(22,163,74,.18)',borderColor:'#16a34a',borderWidth:2,borderRadius:7,borderSkipped:false}]
},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{y:{ticks:{callback:v=>'Rp '+(v/1000).toFixed(0)+'K',font:{size:10}},grid:{color:'#f0fdf4'}},x:{ticks:{font:{size:10}},grid:{display:false}}}}});
</script>
@endpush
