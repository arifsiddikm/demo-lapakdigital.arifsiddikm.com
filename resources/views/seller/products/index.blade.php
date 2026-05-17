@extends('layouts.admin')
@section('title','Produk Saya')
@section('page_title','Produk Saya')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem;">
  <div style="display:flex;gap:.5rem;flex-wrap:wrap;">
    <form method="GET" style="display:flex;gap:.5rem;">
      <input type="text" name="search" class="form-input" style="width:200px;" value="{{ request('search') }}" placeholder="Cari produk...">
      <select name="status" class="form-select" style="width:130px;" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        <option value="published" {{ request('status')==='published'?'selected':'' }}>Published</option>
        <option value="draft" {{ request('status')==='draft'?'selected':'' }}>Draft</option>
        <option value="archived" {{ request('status')==='archived'?'selected':'' }}>Archived</option>
      </select>
      <button class="btn btn-ghost btn-sm">Filter</button>
    </form>
  </div>
  <a href="{{ route('seller.products.create') }}" class="btn btn-primary btn-sm">+ Tambah Produk</a>
</div>
<div class="card">
  <div class="tbl-wrap" style="border:none;border-radius:0;">
    <table class="tbl">
      <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Terjual</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
      @forelse($products as $product)
      <tr>
        <td>
          <div style="display:flex;align-items:center;gap:.75rem;">
            <img src="{{ $product->thumbnail_url }}" style="width:52px;height:34px;border-radius:8px;object-fit:cover;border:1px solid #e6f5ec;" loading="lazy">
            <div>
              <p style="font-weight:600;font-size:.84rem;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $product->name }}</p>
              <p style="font-size:.72rem;color:#9ca3af;text-transform:uppercase;">{{ $product->file_type??'digital' }}</p>
            </div>
          </div>
        </td>
        <td style="font-size:.8rem;">{{ $product->category->name??'-' }}</td>
        <td>
          <span style="font-weight:700;color:#15803d;font-size:.875rem;">Rp {{ number_format($product->effective_price,0,',','.') }}</span>
          @if($product->discount_price)<br><span style="font-size:.72rem;color:#9ca3af;text-decoration:line-through;">Rp {{ number_format($product->price,0,',','.') }}</span>@endif
        </td>
        <td style="text-align:center;font-weight:600;font-size:.875rem;">{{ $product->total_sales }}</td>
        <td>
          @php $sc=['published'=>'badge-green','draft'=>'badge-yellow','archived'=>'badge-gray'];@endphp
          <span class="badge {{ $sc[$product->status]??'badge-gray' }}">{{ ucfirst($product->status) }}</span>
        </td>
        <td>
          <div style="display:flex;gap:.375rem;">
            <a href="{{ route('seller.products.edit',$product) }}" class="btn btn-ghost btn-sm">Edit</a>
            <a href="{{ route('store.product',[Auth::user()->username,$product->slug]) }}" target="_blank" class="btn btn-ghost btn-sm">↗</a>
            <form id="dp{{ $product->id }}" action="{{ route('seller.products.delete',$product) }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
            <button onclick="confirmDelete('dp{{ $product->id }}')" class="btn btn-danger btn-sm">✕</button>
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="6" style="text-align:center;padding:3rem;color:#9ca3af;">Belum ada produk. <a href="{{ route('seller.products.create') }}" style="color:#15803d;font-weight:600;">Tambah sekarang</a></td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  @if($products->hasPages())<div style="padding:1rem 1.25rem;border-top:1px solid #f0fdf4;">{{ $products->links() }}</div>@endif
</div>
@endsection
