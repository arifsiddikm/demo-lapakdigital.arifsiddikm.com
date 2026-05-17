@extends('layouts.app')
@section('title','Selesaikan Pembayaran')
@section('content')
<div class="max-w-xl mx-auto px-4 py-14 text-center">
  <div class="card p-8 md:p-12">
    <div style="width:60px;height:60px;background:#f0fdf4;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem;">
      <svg style="width:28px;height:28px;color:#16a34a;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
    </div>
    <h1 style="font-family:'DM Serif Display',serif;font-size:1.5rem;color:#111827;margin-bottom:.375rem;">Selesaikan Pembayaran</h1>
    <p style="font-size:.84rem;color:#9ca3af;margin-bottom:1.5rem;">Kode: <strong style="color:#111827;font-family:monospace;">{{ $order->order_code }}</strong></p>
    <div style="background:#f0fdf4;border:1px solid #d1fae5;border-radius:12px;padding:1rem;display:flex;align-items:center;gap:.875rem;margin-bottom:1.5rem;text-align:left;">
      <img src="{{ $product->thumbnail_url }}" style="width:56px;height:56px;border-radius:10px;object-fit:cover;flex-shrink:0;">
      <div style="flex:1;min-width:0;">
        <p style="font-weight:700;font-size:.875rem;color:#111827;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $product->name }}</p>
        <p style="font-size:.78rem;color:#6b7280;">{{ $order->buyer_name }}</p>
        <p style="font-size:.95rem;font-weight:800;color:#15803d;">Rp {{ number_format($order->total,0,',','.') }}</p>
      </div>
    </div>
    <button id="payBtn" onclick="startPay()" class="btn btn-primary btn-block btn-lg" style="margin-bottom:.75rem;font-size:.95rem;">💳 Bayar Sekarang</button>
    <p style="font-size:.75rem;color:#9ca3af;">Pembayaran diproses aman via Midtrans. Pastikan pop-up tidak diblokir browser.</p>
  </div>
</div>
<script src="{{ $snap_js_url }}" data-client-key="{{ $client_key }}"></script>
<script>
const token='{{ $snap_token }}', code='{{ $order->order_code }}', base='{{ route("payment.finish-redirect") }}';
function startPay(){
  const b=document.getElementById('payBtn'); b.disabled=true; b.textContent='Membuka pembayaran...';
  snap.pay(token,{
    onSuccess:r=>location.href=base+'?order_id='+code+'&status_code=200&transaction_status=settlement',
    onPending:r=>location.href=base+'?order_id='+code+'&status_code=201&transaction_status=pending',
    onError:r=>location.href=base+'?order_id='+code+'&status_code=500&transaction_status=deny',
    onClose:()=>{b.disabled=false;b.textContent='💳 Bayar Sekarang';Swal.fire({title:'Pembayaran ditutup',text:'Pesanan masih aktif. Anda bisa melanjutkan pembayaran nanti.',icon:'info',confirmButtonColor:'#16a34a'});}
  });
}
window.addEventListener('load',()=>setTimeout(startPay,800));
</script>
@endsection
