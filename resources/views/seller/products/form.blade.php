@extends('layouts.admin')
@section('title', isset($product)?'Edit Produk':'Tambah Produk')
@section('page_title', isset($product)?'Edit Produk':'Tambah Produk Baru')

@push('styles')
<style>
.thumb-mode-tabs{display:flex;gap:.4rem;margin-bottom:.6rem;}
.thumb-mode-btn{flex:1;padding:.55rem;font-size:.78rem;font-weight:600;border-radius:8px;border:1.5px solid #e5e7eb;background:#fff;color:#6b7280;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:.4rem;transition:all .15s;}
.thumb-mode-btn:hover{border-color:#86efac;}
.thumb-mode-btn.active{border-color:#16a34a;background:#f0fdf4;color:#15803d;}
.thumb-mode-content{display:none;}
.thumb-mode-content.active{display:block;}
.thumb-preview{width:100%;max-width:240px;aspect-ratio:16/9;border-radius:10px;background:#f3f4f6;border:1.5px dashed #d1d5db;display:flex;align-items:center;justify-content:center;color:#9ca3af;overflow:hidden;}
.thumb-preview img{width:100%;height:100%;object-fit:cover;}
</style>
@endpush

@section('content')
<div style="max-width:760px;">
  <div class="card">
    <div class="card-body p-6">
      @if($errors->any())
        <div class="alert alert-error mb-4"><i data-lucide="x-circle" style="width:1rem;height:1rem;"></i><span>{{ $errors->first() }}</span></div>
      @endif

      <form action="{{ isset($product)?route('dashboard.products.update',$product):route('dashboard.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($product)) @method('PUT') @endif

        <div class="grid md:grid-cols-2 gap-5">
          <div class="md:col-span-2 form-group">
            <label class="form-label">Nama Produk <span class="req">*</span></label>
            <input type="text" name="name" class="form-input {{ $errors->has('name')?'is-error':'' }}" value="{{ old('name',$product->name??'') }}" placeholder="Nama produk yang jelas dan menarik" required>
            @error('name')<span class="form-error">{{ $message }}</span>@enderror
          </div>

          <div class="form-group">
            <label class="form-label">Kategori <span class="req">*</span></label>
            <select name="category_id" class="form-select" required>
              <option value="">-- Pilih Kategori --</option>
              @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ old('category_id',$product->category_id??'')==$cat->id?'selected':'' }}>{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
              <option value="draft" {{ old('status',$product->status??'draft')==='draft'?'selected':'' }}>Draft</option>
              <option value="published" {{ old('status',$product->status??'')==='published'?'selected':'' }}>Published</option>
              <option value="archived" {{ old('status',$product->status??'')==='archived'?'selected':'' }}>Archived</option>
            </select>
          </div>

          {{-- Harga (Rupiah formatted) --}}
          <div class="form-group">
            <label class="form-label">Harga <span class="req">*</span></label>
            <div class="input-currency">
              <input type="text" class="form-input rupiah-display" data-target="price" placeholder="50.000" value="{{ old('price',$product->price??'') }}" required>
              <input type="hidden" name="price" value="{{ old('price',$product->price??'') }}">
            </div>
            @error('price')<span class="form-error">{{ $message }}</span>@enderror
          </div>

          {{-- Harga Diskon (Rupiah) --}}
          <div class="form-group">
            <label class="form-label">Harga Diskon</label>
            <div class="input-currency">
              <input type="text" class="form-input rupiah-display" data-target="discount_price" placeholder="Kosongkan jika tidak ada" value="{{ old('discount_price',$product->discount_price??'') }}">
              <input type="hidden" name="discount_price" value="{{ old('discount_price',$product->discount_price??'') }}">
            </div>
            <span class="form-hint">Harus lebih kecil dari harga normal.</span>
          </div>

          <div class="md:col-span-2 form-group">
            <label class="form-label">Deskripsi Singkat <span class="req">*</span></label>
            <textarea name="short_description" class="form-textarea" rows="2" maxlength="500" required>{{ old('short_description',$product->short_description??'') }}</textarea>
            <span class="form-hint">Maks. 500 karakter. Ditampilkan di halaman produk.</span>
          </div>

          <div class="md:col-span-2 form-group">
            <label class="form-label">Deskripsi Lengkap <span class="req">*</span></label>
            <textarea name="description" id="prodDesc" class="form-textarea" rows="8">{{ old('description',$product->description??'') }}</textarea>
          </div>

          {{-- ═══════════ THUMBNAIL DUAL MODE ═══════════ --}}
          <div class="md:col-span-2 form-group">
            <label class="form-label">Gambar Thumbnail Produk</label>

            <div class="thumb-mode-tabs">
              <button type="button" class="thumb-mode-btn active" data-mode="upload">
                <i data-lucide="upload" style="width:.95rem;height:.95rem;"></i> Upload File
              </button>
              <button type="button" class="thumb-mode-btn" data-mode="url">
                <i data-lucide="link-2" style="width:.95rem;height:.95rem;"></i> URL Online
              </button>
            </div>

            <div class="grid md:grid-cols-2 gap-4 items-start">
              {{-- Mode Upload --}}
              <div class="thumb-mode-content active" id="thumb-upload">
                <input type="file" name="thumbnail" id="thumbFile" class="form-input" accept="image/jpg,image/jpeg,image/png,image/webp" onchange="previewThumb(this)">
                <span class="form-hint">JPG/PNG/WebP, maks 2MB. Rasio 16:9 disarankan.</span>
              </div>

              {{-- Mode URL --}}
              <div class="thumb-mode-content" id="thumb-url">
                <input type="url" name="thumbnail_url_external" id="thumbUrl" class="form-input" value="{{ old('thumbnail_url_external',$product->thumbnail_url_external ?? '') }}" placeholder="https://images.unsplash.com/photo-..." oninput="updateUrlPreview()">
                <span class="form-hint">Tempel URL gambar online. Contoh dari <a href="https://unsplash.com" target="_blank" style="color:#16a34a;">Unsplash</a>.</span>
                <p style="font-size:.72rem;color:#16a34a;margin-top:.25rem;">
                  💡 Tip: Pakai
                  <code style="background:#f0fdf4;padding:.1rem .35rem;border-radius:4px;border:1px solid #d1fae5;font-size:.7rem;">https://source.unsplash.com/640x360/?ebook</code>
                  untuk gambar random sesuai keyword.
                </p>
              </div>

              {{-- Preview --}}
              <div>
                <p style="font-size:.74rem;color:#6b7280;font-weight:600;margin-bottom:.4rem;">Preview:</p>
                <div class="thumb-preview" id="thumbPreview">
                  @if(isset($product) && ($product->thumbnail || $product->thumbnail_url_external))
                    <img src="{{ $product->thumbnail_url }}" alt="Thumbnail">
                  @else
                    <i data-lucide="image" style="width:2rem;height:2rem;"></i>
                  @endif
                </div>
              </div>
            </div>

            <p style="font-size:.72rem;color:#9ca3af;margin-top:.5rem;">
              <i data-lucide="info" style="width:.7rem;height:.7rem;display:inline-block;vertical-align:middle;"></i>
              Kalau dua-duanya kosong, akan pakai gambar default Unsplash sesuai nama produk.
            </p>
          </div>

          <div class="form-group">
            <label class="form-label">File Digital <span class="req">{{ isset($product)?'':'*' }}</span></label>
            @if(isset($product) && $product->file_name)
              <div style="background:#f0fdf4;border:1px solid #d1fae5;border-radius:8px;padding:.5rem .75rem;margin-bottom:.5rem;font-size:.78rem;color:#15803d;display:flex;align-items:center;gap:.4rem;">
                <i data-lucide="file" style="width:.85rem;height:.85rem;"></i>
                {{ $product->file_name }} ({{ $product->file_size_human }})
              </div>
            @endif
            <input type="file" name="digital_file" class="form-input" {{ isset($product)?'':'required' }}>
            <span class="form-hint">PDF, ZIP, MP4, dll. Maks. 50MB.</span>
          </div>

          <div class="form-group">
            <label class="form-label">URL Demo / Preview</label>
            <input type="url" name="demo_url" class="form-input" value="{{ old('demo_url',$product->demo_url??'') }}" placeholder="https://demo.contoh.com">
          </div>

          <div class="md:col-span-2 form-group">
            <label class="form-label">Tags</label>
            <input type="text" name="tags" class="form-input" value="{{ old('tags',isset($product)&&$product->tags?implode(',',$product->tags):'') }}" placeholder="ebook,bisnis,marketing">
            <span class="form-hint">Pisahkan dengan koma.</span>
          </div>
        </div>

        <div style="display:flex;gap:.625rem;margin-top:.75rem;">
          <button type="submit" class="btn btn-primary">
            <i data-lucide="{{ isset($product)?'save':'plus' }}"></i>
            {{ isset($product)?'Simpan Perubahan':'Tambah Produk' }}
          </button>
          <a href="{{ route('dashboard.products') }}" class="btn btn-ghost">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
// Tab switching: upload vs URL
document.querySelectorAll('.thumb-mode-btn').forEach(btn=>{
  btn.addEventListener('click',()=>{
    const mode = btn.dataset.mode;
    document.querySelectorAll('.thumb-mode-btn').forEach(b=>b.classList.remove('active'));
    document.querySelectorAll('.thumb-mode-content').forEach(c=>c.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('thumb-'+mode).classList.add('active');

    // Clear field yang ga aktif supaya gak konflik di server
    if(mode==='upload'){
      document.getElementById('thumbUrl').value='';
    } else {
      document.getElementById('thumbFile').value='';
    }
    updateUrlPreview();
  });
});

function previewThumb(input){
  const preview = document.getElementById('thumbPreview');
  if(input.files && input.files[0]){
    const r = new FileReader();
    r.onload = e => {
      preview.innerHTML = `<img src="${e.target.result}" alt="">`;
    };
    r.readAsDataURL(input.files[0]);
  }
}

function updateUrlPreview(){
  const url = document.getElementById('thumbUrl').value.trim();
  const preview = document.getElementById('thumbPreview');
  if(url){
    preview.innerHTML = `<img src="${url}" alt="" onerror="this.parentElement.innerHTML='<div style=&quot;font-size:.74rem;color:#ef4444;text-align:center;padding:1rem;&quot;>URL gambar tidak valid</div>'">`;
  }
}

// Auto-detect mode on init: kalau ada thumbnail_url_external, set ke URL mode
document.addEventListener('DOMContentLoaded',()=>{
  const urlInput = document.getElementById('thumbUrl');
  if(urlInput && urlInput.value){
    document.querySelector('.thumb-mode-btn[data-mode="url"]').click();
  }
});
</script>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>ClassicEditor.create(document.querySelector('#prodDesc'),{toolbar:['heading','|','bold','italic','link','|','bulletedList','numberedList','|','blockQuote','undo','redo'],placeholder:'Tulis deskripsi lengkap produk Anda...'}).catch(console.error);</script>
@endpush
