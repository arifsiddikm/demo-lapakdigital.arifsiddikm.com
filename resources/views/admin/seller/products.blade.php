@extends('layouts.admin')
@section('title','Produk Saya')
@section('page_title','Produk Saya')
@section('content')
<div class="flex justify-between items-center mb-5">
    <p class="text-sm text-gray-500">{{ $products->total() }} produk</p>
    <a href="{{ route('seller.products.create') }}" class="btn btn-primary btn-sm">+ Tambah Produk</a>
</div>
<div class="card">
    <div class="table-wrapper" style="border:none;border-radius:0;">
        <table class="data-table">
            <thead>
                <tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Terjual</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <img src="{{ $product->thumbnail_url }}" class="w-12 h-8 rounded object-cover border border-green-100">
                            <div>
                                <p class="font-semibold text-sm text-gray-900 leading-tight">{{ Str::limit($product->name, 40) }}</p>
                                <p class="text-xs text-gray-400 uppercase">{{ $product->file_type ?? '-' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="text-xs">{{ $product->category->name ?? '-' }}</td>
                    <td>
                        <span class="font-bold text-green-600 text-sm">Rp {{ number_format($product->effective_price, 0, ',', '.') }}</span>
                        @if($product->discount_price)
                            <br><span class="text-xs text-gray-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        @endif
                    </td>
                    <td class="text-sm font-semibold text-center">{{ $product->total_sales }}</td>
                    <td>
                        @php $sc = ['published'=>'badge-green','draft'=>'badge-yellow','archived'=>'badge-gray']; @endphp
                        <span class="badge {{ $sc[$product->status] ?? 'badge-gray' }}">{{ ucfirst($product->status) }}</span>
                    </td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('seller.products.edit', $product) }}" class="btn btn-gray btn-sm">Edit</a>
                            <form id="del{{ $product->id }}" action="{{ route('seller.products.delete', $product) }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
                            <button onclick="confirmDelete('del{{ $product->id }}','Produk ini dan semua datanya akan dihapus permanen.')" class="btn btn-danger btn-sm">Hapus</button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-10 text-gray-400">Belum ada produk. <a href="{{ route('seller.products.create') }}" class="text-green-600 font-semibold">Tambah sekarang</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
    <div class="p-4">{{ $products->links() }}</div>
    @endif
</div>
@endsection
