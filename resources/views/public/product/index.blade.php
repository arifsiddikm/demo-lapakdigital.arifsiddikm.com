@extends('layouts.app')
@section('title','Semua Produk Digital')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col md:flex-row gap-7">
        <!-- Sidebar Filter -->
        <aside class="w-full md:w-56 flex-shrink-0">
            <div class="card p-4 sticky top-20">
                <h3 class="font-bold text-gray-900 mb-4 text-sm">Filter Produk</h3>
                <form method="GET" id="filterForm">
                    @if(request('search'))<input type="hidden" name="search" value="{{ request('search') }}">@endif

                    <div class="mb-4">
                        <label class="form-label text-xs mb-2">Kategori</label>
                        <div class="space-y-1.5">
                            <label class="form-check">
                                <input type="radio" name="category" value="" class="form-check-input" {{ !request('category') ? 'checked' : '' }} onchange="this.form.submit()">
                                <span class="form-check-label">Semua Kategori</span>
                            </label>
                            @foreach($categories as $cat)
                            <label class="form-check">
                                <input type="radio" name="category" value="{{ $cat->slug }}" class="form-check-input" {{ request('category') === $cat->slug ? 'checked' : '' }} onchange="this.form.submit()">
                                <span class="form-check-label">{{ $cat->icon }} {{ $cat->name }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-xs mb-2">Urutkan</label>
                        <select name="sort" class="form-select text-sm" onchange="this.form.submit()">
                            <option value="" {{ !request('sort') ? 'selected':'' }}>Terbaru</option>
                            <option value="popular" {{ request('sort')==='popular' ? 'selected':'' }}>Terpopuler</option>
                            <option value="price_asc" {{ request('sort')==='price_asc' ? 'selected':'' }}>Harga Terendah</option>
                            <option value="price_desc" {{ request('sort')==='price_desc' ? 'selected':'' }}>Harga Tertinggi</option>
                            <option value="rating" {{ request('sort')==='rating' ? 'selected':'' }}>Rating Terbaik</option>
                        </select>
                    </div>
                </form>
                @if(request('category') || request('sort') || request('search'))
                    <a href="{{ route('products') }}" class="btn btn-gray btn-sm btn-block">Reset Filter</a>
                @endif
            </div>
        </aside>

        <!-- Products Grid -->
        <div class="flex-1">
            <!-- Search bar -->
            <div class="search-wrapper mb-6">
                <form method="GET" action="{{ route('products') }}">
                    @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                    @if(request('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif
                    <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/></svg>
                    <input type="text" name="search" class="search-input" placeholder="Cari produk digital..." value="{{ request('search') }}">
                </form>
            </div>

            <div class="flex items-center justify-between mb-4">
                <p class="text-sm text-gray-500">
                    Menampilkan <strong>{{ $products->total() }}</strong> produk
                    @if(request('search')) untuk "<strong>{{ request('search') }}</strong>" @endif
                    @if(request('category')) di kategori <strong>{{ $categories->firstWhere('slug', request('category'))?->name }}</strong> @endif
                </p>
            </div>

            @if($products->count())
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-5">
                @foreach($products as $product)
                    @include('public.product._card', compact('product'))
                @endforeach
            </div>

            <!-- Pagination -->
            @if($products->hasPages())
            <div class="mt-8 flex justify-center">
                <div class="pagination">
                    {{-- Custom pagination --}}
                    @if($products->onFirstPage())
                        <span class="disabled">‹</span>
                    @else
                        <a href="{{ $products->previousPageUrl() }}">‹</a>
                    @endif

                    @foreach($products->getUrlRange(max(1, $products->currentPage()-2), min($products->lastPage(), $products->currentPage()+2)) as $page => $url)
                        @if($page == $products->currentPage())
                            <span class="active-page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if($products->hasMorePages())
                        <a href="{{ $products->nextPageUrl() }}">›</a>
                    @else
                        <span class="disabled">›</span>
                    @endif
                </div>
            </div>
            @endif

            @else
            <div class="text-center py-16">
                <div class="text-5xl mb-4">🔍</div>
                <p class="text-gray-400 font-medium">Tidak ada produk ditemukan.</p>
                <a href="{{ route('products') }}" class="btn btn-secondary btn-sm mt-3">Lihat Semua Produk</a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
