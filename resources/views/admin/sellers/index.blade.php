@extends('layouts.admin')
@section('title','Manajemen Seller')
@section('page_title','Manajemen Seller')
@section('content')
<div class="card mb-4"><div class="card-body" style="padding:.75rem 1rem;">
  <form method="GET" style="display:flex;gap:.5rem;flex-wrap:wrap;">
    <input type="text" name="search" class="form-input" style="width:220px;" value="{{ request('search') }}" placeholder="Cari nama / email / username...">
    <select name="status" class="form-select" style="width:150px;" onchange="this.form.submit()">
      <option value="">Semua Status</option>
      <option value="active" {{ request('status')==='active'?'selected':'' }}>Aktif</option>
      <option value="inactive" {{ request('status')==='inactive'?'selected':'' }}>Nonaktif</option>
    </select>
    <button class="btn btn-primary btn-sm">Filter</button>
    <a href="{{ route('admin.sellers') }}" class="btn btn-ghost btn-sm">Reset</a>
  </form>
</div></div>

<div class="card">
  <div class="tbl-wrap" style="border:none;border-radius:0;">
    <table class="tbl">
      <thead><tr><th>Seller</th><th>Toko</th><th>Produk</th><th>Penjualan</th><th>Status</th><th>Daftar</th><th>Aksi</th></tr></thead>
      <tbody>
      @forelse($sellers as $seller)
      <tr>
        <td>
          <div style="display:flex;align-items:center;gap:.625rem;">
            <img src="{{ $seller->avatar_url }}" style="width:36px;height:36px;border-radius:50%;object-fit:cover;flex-shrink:0;">
            <div>
              <p style="font-weight:600;font-size:.84rem;">{{ $seller->name }}</p>
              <p style="font-size:.73rem;color:#9ca3af;">{{ $seller->email }}</p>
            </div>
          </div>
        </td>
        <td>
          <p style="font-size:.84rem;font-weight:600;">{{ $seller->effective_store_name }}</p>
          <a href="{{ route('store.show',$seller->username) }}" target="_blank" style="font-size:.73rem;color:#15803d;text-decoration:none;">&#64;{{ $seller->username }} ↗</a>
        </td>
        <td style="text-align:center;font-weight:600;">{{ $seller->products_count }}</td>
        <td style="text-align:center;font-weight:600;color:#15803d;">{{ $seller->total_sales }}x</td>
        <td>
          <span class="badge {{ $seller->is_active?'badge-green':'badge-red' }}">{{ $seller->is_active?'Aktif':'Nonaktif' }}</span>
          @if($seller->store_is_open)
            <span class="badge badge-blue" style="margin-left:.25rem;">Buka</span>
          @endif
        </td>
        <td style="font-size:.75rem;color:#9ca3af;">{{ $seller->created_at->format('d M Y') }}</td>
        <td>
          <div style="display:flex;gap:.375rem;">
            <form action="{{ route('admin.sellers.toggle',$seller) }}" method="POST" style="display:inline;">
              @csrf
              <button type="submit" class="btn btn-sm {{ $seller->is_active?'btn-warning':'btn-primary' }}" onclick="return confirm('{{ $seller->is_active?'Nonaktifkan':'Aktifkan' }} seller ini?')">
                {{ $seller->is_active?'Nonaktifkan':'Aktifkan' }}
              </button>
            </form>
            <a href="{{ route('store.show',$seller->username) }}" target="_blank" class="btn btn-ghost btn-sm">Toko ↗</a>
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="7" style="text-align:center;padding:3rem;color:#9ca3af;">Tidak ada seller ditemukan.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  @if($sellers->hasPages())<div style="padding:1rem 1.25rem;border-top:1px solid #f5faf5;">{{ $sellers->links() }}</div>@endif
</div>
@endsection
