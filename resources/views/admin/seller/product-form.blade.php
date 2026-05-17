@extends('layouts.admin')
@section('title', isset($product) ? 'Edit Produk' : 'Tambah Produk')
@section('page_title', isset($product) ? 'Edit Produk' : 'Tambah Produk Baru')

@section('content')
<div class="max-w-3xl">
    <div class="card">
        <div class="card-body p-6">
            @if($errors->any())
                <div class="alert alert-error mb-4">❌ {{ $errors->first() }}</div>
            @endif

            <form action="{{ isset($product) ? route('seller.products.update', $product) : route('seller.products.store') }}"
                  method="POST" enctype="multipart/form-data" id="productForm">
                @csrf
                @if(isset($product)) @method('PUT') @endif

                <div class="grid md:grid-cols-2 gap-5">
                    <div class="md:col-span-2 form-group">
                        <label class="form-label">Nama Produk <span class="required">*</span></label>
                        <input type="text" name="name" class="form-input {{ $errors->has('name') ? 'error' : '' }}" value="{{ old('name', $product->name ?? '') }}" placeholder="Nama produk yang menarik" required>
                        @error('name')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Kategori <span class="required">*</span></label>
                        <select name="category_id" class="form-select {{ $errors->has('category_id') ? 'error' : '' }}" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->icon }} {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft" {{ old('status', $product->status ?? 'draft') === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status', $product->status ?? '') === 'published' ? 'selected' : '' }}>Published</option>
                            <option value="archived" {{ old('status', $product->status ?? '') === 'archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Harga (Rp) <span class="required">*</span></label>
                        <input type="number" name="price" class="form-input {{ $errors->has('price') ? 'error' : '' }}" value="{{ old('price', $product->price ?? '') }}" placeholder="50000" min="1000" required>
                        @error('price')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Harga Diskon (Rp)</label>
                        <input type="number" name="discount_price" class="form-input" value="{{ old('discount_price', $product->discount_price ?? '') }}" placeholder="Opsional">
                        <span class="form-hint">Isi jika ada harga promo (harus lebih kecil dari harga normal)</span>
                    </div>

                    <div class="md:col-span-2 form-group">
                        <label class="form-label">Deskripsi Singkat <span class="required">*</span></label>
                        <textarea name="short_description" class="form-textarea {{ $errors->has('short_description') ? 'error' : '' }}" rows="2" maxlength="500" placeholder="Deskripsi singkat max 500 karakter" required>{{ old('short_description', $product->short_description ?? '') }}</textarea>
                        @error('short_description')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="md:col-span-2 form-group">
                        <label class="form-label">Deskripsi Lengkap <span class="required">*</span></label>
                        <textarea name="description" id="productDesc" class="form-textarea" rows="8">{{ old('description', $product->description ?? '') }}</textarea>
                        @error('description')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Thumbnail <span class="required">{{ isset($product) ? '' : '*' }}</span></label>
                        @if(isset($product) && $product->thumbnail)
                            <div class="mb-2">
                                <img src="{{ $product->thumbnail_url }}" class="w-32 h-20 object-cover rounded-lg border border-green-200">
                                <p class="text-xs text-gray-400 mt-1">Thumbnail saat ini</p>
                            </div>
                        @endif
                        <input type="file" name="thumbnail" class="form-input" accept="image/jpg,image/jpeg,image/png,image/webp" {{ isset($product) ? '' : 'required' }}>
                        <span class="form-hint">JPG/PNG/WebP, max 2MB. Disarankan rasio 16:9.</span>
                        @error('thumbnail')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">File Digital <span class="required">{{ isset($product) ? '' : '*' }}</span></label>
                        @if(isset($product) && $product->file_name)
                            <div class="mb-2 p-2 rounded-lg text-xs text-gray-600" style="background:#f0fdf4;border:1px solid #d1fae5;">
                                📁 {{ $product->file_name }} ({{ $product->file_size_human }})
                            </div>
                        @endif
                        <input type="file" name="digital_file" class="form-input" {{ isset($product) ? '' : 'required' }}>
                        <span class="form-hint">PDF, ZIP, MP4, dll. Max 50MB.</span>
                        @error('digital_file')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="md:col-span-2 form-group">
                        <label class="form-label">URL Demo / Preview</label>
                        <input type="url" name="demo_url" class="form-input" value="{{ old('demo_url', $product->demo_url ?? '') }}" placeholder="https://demo.contoh.com">
                    </div>

                    <div class="md:col-span-2 form-group">
                        <label class="form-label">Tags</label>
                        <input type="text" name="tags" class="form-input" value="{{ old('tags', isset($product) && $product->tags ? implode(',', $product->tags) : '') }}" placeholder="ebook,bisnis,marketing (pisahkan dengan koma)">
                    </div>
                </div>

                <div class="flex gap-3 mt-4">
                    <button type="submit" class="btn btn-primary">
                        {{ isset($product) ? '💾 Simpan Perubahan' : '➕ Tambah Produk' }}
                    </button>
                    <a href="{{ route('seller.products') }}" class="btn btn-gray">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
ClassicEditor.create(document.querySelector('#productDesc'), {
    toolbar: ['heading','|','bold','italic','link','|','bulletedList','numberedList','|','blockQuote','|','undo','redo'],
    placeholder: 'Tulis deskripsi produk Anda secara lengkap di sini...',
}).catch(err => console.error(err));
</script>
@endpush
