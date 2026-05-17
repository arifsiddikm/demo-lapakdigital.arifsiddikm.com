@extends('layouts.admin')
@section('title','Semua Produk')
@section('page_title','Semua Produk')
@section('content')
<div class="card mb-4"><div class="card-body" style="padding:.75rem 1rem;">
  <form method="GET" style="display:flex;gap:.5rem;flex-wrap:wrap;">
    <input type="text" name="search" class="form-input" style="width:220px;" value="{{ request('search') }}" placeholder="Cari nama produk...">
    <select name="status" class="form-select" style="width:140px;" onchange="this.form.submit()">
      <option value="">Semua Status</option>
      @foreach(['published','draft','archived'] as $s)<option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst($s) }}</option>@endforeach
    </select>
    <button class="btn btn-primary btn-sm">Filter</button>
    <a href="{{ route('admin.products') }}" class="btn btn-ghost btn-sm">Reset</a>
  </form>
</div></div>
<div class="card">
  <div class="tbl-wrap" style="border:none;border-radius:0;">
    <table class="tbl">
      <thead><tr><th>Produk</th><th>Seller</th><th>Harga</th><th>Terjual</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
      @forelse($products as $p)
      <tr>
        <td>
          <div style="display:flex;align-items:center;gap:.625rem;">
            <img src="{{ $p->thumbnail_url }}" style="width:52px;height:34px;border-radius:7px;object-fit:cover;border:1px solid #e6f5ec;" loading="lazy">
            <div>
              <p style="font-weight:600;font-size:.84rem;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $p->name }}</p>
              <p style="font-size:.72rem;color:#9ca3af;text-transform:uppercase;">{{ $p->file_type??'digital' }} @if($p->file_size)· {{ $p->file_size_human }}@endif</p>
            </div>
          </div>
        </td>
        <td>
          <p style="font-size:.84rem;font-weight:600;">{{ $p->user->effective_store_name??'-' }}</p>
          <p style="font-size:.73rem;color:#9ca3af;">&#64;{{ $p->user->username ?? '' }}</p>
        </td>
        <td>
          <span style="font-weight:700;color:#15803d;font-size:.875rem;">Rp {{ number_format($p->effective_price,0,',','.') }}</span>
          @if($p->discount_price)<br><span style="font-size:.72rem;text-decoration:line-through;color:#9ca3af;">Rp {{ number_format($p->price,0,',','.') }}</span>@endif
        </td>
        <td style="text-align:center;font-weight:600;">{{ $p->total_sales }}</td>
        <td>@php $sc=['published'=>'badge-green','draft'=>'badge-yellow','archived'=>'badge-gray'];@endphp<span class="badge {{ $sc[$p->status]??'badge-gray' }}">{{ ucfirst($p->status) }}</span></td>
        <td>
          <div style="display:flex;gap:.375rem;flex-wrap:wrap;">
            <form action="{{ route('admin.products.toggle',$p) }}" method="POST" style="display:inline;">@csrf
              <button class="btn btn-sm {{ $p->status==='published'?'btn-warning':'btn-primary' }}">{{ $p->status==='published'?'Arsip':'Publish' }}</button>
            </form>
            <a href="{{ route('store.product',[$p->user->username??'',$p->slug]) }}" target="_blank" class="btn btn-ghost btn-sm">↗</a>
            <form id="dp{{ $p->id }}" action="{{ route('admin.products.delete',$p) }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
            <button onclick="confirmDelete('dp{{ $p->id }}')" class="btn btn-danger btn-sm">✕</button>
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="6" style="text-align:center;padding:3rem;color:#9ca3af;">Tidak ada produk.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  @if($products->hasPages())<div style="padding:1rem 1.25rem;border-top:1px solid #f5faf5;">{{ $products->links() }}</div>@endif
</div>
@endsection
