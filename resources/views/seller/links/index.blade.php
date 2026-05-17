@extends('layouts.admin')
@section('title','Kelola Links')
@section('page_title','Link & Konten Lapak')
@section('content')
<div class="grid md:grid-cols-2 gap-6">

  {{-- ───────────── FORM TAMBAH LINK ───────────── --}}
  <div class="card">
    <div class="card-header"><span class="card-title">➕ Tambah Link Baru</span></div>
    <div class="card-body">
      <form action="{{ route('dashboard.links.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($errors->any())<div class="alert alert-error">❌ {{ $errors->first() }}</div>@endif
        <div class="form-group">
          <label class="form-label">Tipe Link <span class="req">*</span></label>
          <select name="type" id="linkType" class="form-select" required onchange="updateIcon()">
            <option value="link">🔗 Link Biasa</option>
            <option value="whatsapp">💬 WhatsApp</option>
            <option value="instagram">📸 Instagram</option>
            <option value="youtube">🎬 YouTube</option>
            <option value="tiktok">🎵 TikTok</option>
            <option value="shopee">🛍️ Shopee</option>
            <option value="tokopedia">🟢 Tokopedia</option>
            <option value="telegram">✈️ Telegram</option>
            <option value="email">✉️ Email</option>
            <option value="website">🌐 Website</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Judul <span class="req">*</span></label>
          <input type="text" name="title" class="form-input" id="linkTitle" placeholder="Contoh: Chat WhatsApp Saya" required>
        </div>
        <div class="form-group">
          <label class="form-label">URL / Nomor <span class="req">*</span></label>
          <input type="text" name="url" id="linkUrl" class="form-input" placeholder="https://..." required>
          <span class="form-hint" id="urlHint">Masukkan URL lengkap.</span>
        </div>
        <div class="form-group">
          <label class="form-label">Emoji / Icon</label>
          <input type="text" name="icon" id="linkIcon" class="form-input" placeholder="🔗" maxlength="4" style="width:80px;">
        </div>

        {{-- Thumbnail/Sampul gambar --}}
        <div class="form-group">
          <label class="form-label">Sampul Gambar (Opsional)</label>
          <input type="file" name="thumbnail" id="thumbInput" class="form-input" accept="image/*" onchange="previewThumb(this,'thumbPreview')">
          <span class="form-hint">JPG/PNG/WebP, max 1MB. Akan tampil sebagai sampul kecil di samping link.</span>
          <div id="thumbPreview" style="display:none;margin-top:.5rem;">
            <img id="thumbImg" src="" style="width:80px;height:80px;border-radius:10px;object-fit:cover;border:1.5px solid #e6f5ec;">
          </div>
        </div>

        <button type="submit" class="btn btn-primary">+ Tambah Link</button>
      </form>
    </div>
  </div>

  {{-- ───────────── DAFTAR LINK ───────────── --}}
  <div>
    <div class="card">
      <div class="card-header">
        <span class="card-title">🔗 Links Aktif ({{ $links->count() }})</span>
        <a href="{{ route('store.show',Auth::user()->username) }}" target="_blank" class="btn btn-ghost btn-sm">Lihat Lapak ↗</a>
      </div>
      <div style="padding:.75rem;">
        @if($links->count())
        <div id="linksList" style="display:flex;flex-direction:column;gap:.5rem;">
          @foreach($links as $link)
          <div class="link-item" data-id="{{ $link->id }}" style="background:#fafafa;border:1.5px solid #e6f5ec;border-radius:12px;padding:.75rem;display:flex;align-items:center;gap:.625rem;">
            <div style="cursor:grab;color:#d1d5db;padding:.25rem;" class="drag-handle">⠿</div>

            {{-- Thumbnail / icon --}}
            @if(!empty($link->thumbnail) && file_exists(storage_path('app/public/'.$link->thumbnail)))
              <img src="{{ asset('storage/'.$link->thumbnail) }}" style="width:42px;height:42px;border-radius:9px;object-fit:cover;flex-shrink:0;border:1.5px solid #e6f5ec;">
            @else
              <div style="width:42px;height:42px;border-radius:9px;background:#f0fdf4;display:flex;align-items:center;justify-content:center;font-size:1.15rem;flex-shrink:0;">
                {{ $link->icon ?: \App\Models\StoreLink::typeIcon($link->type) }}
              </div>
            @endif

            <div style="flex:1;min-width:0;">
              <p style="font-weight:600;font-size:.84rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $link->title }}</p>
              <p style="font-size:.72rem;color:#9ca3af;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ Str::limit($link->url,40) }}</p>
            </div>
            <div style="display:flex;gap:.375rem;flex-shrink:0;align-items:center;">
              <span class="badge {{ $link->is_active?'badge-green':'badge-gray' }}" style="font-size:.65rem;">{{ $link->is_active?'ON':'OFF' }}</span>
              <button onclick="editLink({{ $link->id }}, @js($link->title), @js($link->url), @js($link->type), @js($link->icon), {{ $link->is_active ? 'true':'false' }}, @js($link->thumbnail ? asset('storage/'.$link->thumbnail) : ''))" class="btn btn-ghost btn-sm" style="padding:.25rem .5rem;font-size:.75rem;">Edit</button>
              <form id="dl{{ $link->id }}" action="{{ route('dashboard.links.delete',$link) }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
              <button onclick="confirmDelete('dl{{ $link->id }}','Link ini akan dihapus.')" class="btn btn-danger btn-sm" style="padding:.25rem .5rem;font-size:.75rem;">✕</button>
            </div>
          </div>
          @endforeach
        </div>
        @else
        <div style="text-align:center;padding:2.5rem 0;color:#9ca3af;font-size:.875rem;">Belum ada link. Tambahkan link pertamamu!</div>
        @endif
      </div>
    </div>

    {{-- Preview URL --}}
    <div class="card mt-4 p-4" style="border-style:dashed;">
      <p style="font-size:.75rem;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.5rem;">URL Lapakmu</p>
      <div style="display:flex;align-items:center;gap:.5rem;background:#f0fdf4;border:1px solid #d1fae5;border-radius:9px;padding:.5rem .75rem;">
        <span style="font-size:.78rem;color:#6b7280;flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">lapakdigital.com/toko/<strong style="color:#15803d;">{{ Auth::user()->username }}</strong></span>
        <button onclick="copyUrl()" class="btn btn-ghost btn-sm" style="padding:.25rem .5rem;font-size:.72rem;">Salin</button>
      </div>
    </div>
  </div>
</div>

{{-- ───────────── EDIT MODAL ───────────── --}}
<div id="editModal" class="hidden" style="position:fixed;inset:0;z-index:200;background:rgba(0,0,0,.5);align-items:center;justify-content:center;padding:1rem;">
  <div style="background:#fff;border-radius:16px;padding:1.5rem;width:100%;max-width:440px;max-height:90vh;overflow-y:auto;">
    <h3 style="font-weight:700;color:#111827;margin-bottom:1.25rem;">Edit Link</h3>
    <form id="editForm" method="POST" enctype="multipart/form-data">
      @csrf @method('PUT')
      <div class="form-group">
        <label class="form-label">Tipe</label>
        <select name="type" id="eType" class="form-select">
          <option value="link">🔗 Link</option>
          <option value="whatsapp">💬 WhatsApp</option>
          <option value="instagram">📸 Instagram</option>
          <option value="youtube">🎬 YouTube</option>
          <option value="tiktok">🎵 TikTok</option>
          <option value="shopee">🛍️ Shopee</option>
          <option value="tokopedia">🟢 Tokopedia</option>
          <option value="website">🌐 Website</option>
        </select>
      </div>
      <div class="form-group"><label class="form-label">Judul</label><input type="text" name="title" id="eTitle" class="form-input" required></div>
      <div class="form-group"><label class="form-label">URL</label><input type="text" name="url" id="eUrl" class="form-input" required></div>
      <div class="form-group"><label class="form-label">Icon</label><input type="text" name="icon" id="eIcon" class="form-input" maxlength="4" style="width:80px;"></div>

      {{-- Edit thumbnail --}}
      <div class="form-group">
        <label class="form-label">Sampul Gambar (Opsional)</label>
        <input type="file" name="thumbnail" id="eThumb" class="form-input" accept="image/*" onchange="previewThumb(this,'eThumbPrev')">
        <span class="form-hint">Kosongkan kalau tidak ingin mengganti gambar lama.</span>
        <div id="eThumbPrev" style="margin-top:.5rem;display:none;">
          <img id="eThumbImg" src="" style="width:80px;height:80px;border-radius:10px;object-fit:cover;border:1.5px solid #e6f5ec;">
        </div>
      </div>

      <div class="form-group">
        <label class="form-check">
          <input type="checkbox" name="is_active" id="eActive" class="form-check-input" value="1">
          <span class="form-check-label">Link aktif</span>
        </label>
      </div>
      <div style="display:flex;gap:.625rem;">
        <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
        <button type="button" onclick="closeEdit()" class="btn btn-ghost btn-sm">Batal</button>
      </div>
    </form>
  </div>
</div>

<script>
const icons={link:'🔗',whatsapp:'💬',instagram:'📸',youtube:'🎬',tiktok:'🎵',shopee:'🛍️',tokopedia:'🟢',telegram:'✈️',email:'✉️',website:'🌐'};
const hints={whatsapp:'Nomor WA: 628xxxxxxxxxx (tanpa +)',instagram:'URL profil Instagram',youtube:'URL channel YouTube',email:'Alamat email',default:'URL lengkap dengan https://'};

function updateIcon(){
  const t=document.getElementById('linkType').value;
  document.getElementById('linkIcon').value=icons[t]||'🔗';
  document.getElementById('urlHint').textContent=hints[t]||hints.default;
  const u=document.getElementById('linkUrl');
  if(t==='whatsapp')u.placeholder='6289514392694';
  else if(t==='email')u.placeholder='nama@email.com';
  else u.placeholder='https://';
}

function previewThumb(input, previewId){
  const wrap=document.getElementById(previewId);
  if(input.files && input.files[0]){
    const r=new FileReader();
    r.onload=e=>{
      wrap.style.display='block';
      const img=wrap.querySelector('img');
      img.src=e.target.result;
    };
    r.readAsDataURL(input.files[0]);
  }
}

function editLink(id,title,url,type,icon,active,thumbUrl){
  document.getElementById('editModal').classList.remove('hidden');
  document.getElementById('editModal').style.display='flex';
  document.getElementById('editForm').action='{{ url('/dashboard/link-saya') }}/'+id;
  document.getElementById('eTitle').value=title;
  document.getElementById('eUrl').value=url;
  document.getElementById('eType').value=type;
  document.getElementById('eIcon').value=icon||'';
  document.getElementById('eActive').checked=!!active;
  // tampilkan thumbnail lama (kalau ada)
  const prev=document.getElementById('eThumbPrev');
  const img=document.getElementById('eThumbImg');
  if(thumbUrl){
    prev.style.display='block';
    img.src=thumbUrl;
  }else{
    prev.style.display='none';
    img.src='';
  }
}
function closeEdit(){
  document.getElementById('editModal').classList.add('hidden');
  document.getElementById('editModal').style.display='none';
}
function copyUrl(){
  navigator.clipboard.writeText('{{ config("app.url") }}/toko/{{ Auth::user()->username }}').then(()=>showToast('URL lapak disalin!'));
}
document.getElementById('editModal')?.addEventListener('click',e=>{
  if(e.target===document.getElementById('editModal')) closeEdit();
});
</script>
@endsection
