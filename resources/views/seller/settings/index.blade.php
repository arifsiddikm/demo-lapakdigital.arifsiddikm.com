@extends('layouts.admin')
@section('title','Pengaturan Lapak')
@section('page_title','Pengaturan Lapak')

@push('styles')
<style>
.color-presets{display:flex;gap:.4rem;flex-wrap:wrap;margin-top:.4rem;}
.color-preset{width:30px;height:30px;border-radius:8px;border:2px solid transparent;cursor:pointer;transition:all .15s;}
.color-preset:hover{transform:scale(1.1);}
.color-preset.selected{border-color:#16a34a;box-shadow:0 0 0 2px rgba(22,163,74,.2);}
.tab-btn{padding:.6rem 1rem;font-size:.85rem;font-weight:600;color:#6b7280;background:none;border:none;cursor:pointer;border-bottom:2.5px solid transparent;transition:all .15s;display:inline-flex;align-items:center;gap:.45rem;white-space:nowrap;}
.tab-btn:hover{color:#15803d;}
.tab-btn.active{color:#15803d;border-bottom-color:#16a34a;}
.tab-content{display:none;}
.tab-content.active{display:block;}
.section-card{background:#fafffe;border:1px solid #e6f5ec;border-radius:12px;padding:1.25rem;margin-bottom:1rem;}
.section-title{font-weight:700;color:#111827;font-size:.95rem;margin-bottom:1rem;padding-bottom:.6rem;border-bottom:1px solid #e6f5ec;display:flex;align-items:center;gap:.5rem;}
.section-title [data-lucide]{color:#16a34a;}

.theme-radio{display:flex;flex-direction:column;align-items:center;gap:.4rem;padding:.75rem;border:2px solid #e5e7eb;border-radius:12px;cursor:pointer;transition:all .15s;text-align:center;}
.theme-radio:hover{border-color:#86efac;}
.theme-radio input{display:none;}
.theme-radio.selected{border-color:#16a34a;background:#f0fdf4;}
.theme-radio-preview{width:100%;height:48px;border-radius:8px;}
.theme-radio-label{font-size:.78rem;font-weight:600;color:#374151;}
</style>
@endpush

@section('content')
@php $theme = $user->theme; @endphp
<div style="max-width:880px;">
  <form action="{{ route('dashboard.settings.update') }}" method="POST" enctype="multipart/form-data" id="settingsForm">
    @csrf

    {{-- Tabs --}}
    <div style="display:flex;gap:.25rem;border-bottom:1px solid #e6f5ec;margin-bottom:1.25rem;overflow-x:auto;">
      <button type="button" class="tab-btn active" data-tab="profile"><i data-lucide="user" style="width:.95rem;height:.95rem;"></i> Profil & Kontak</button>
      <button type="button" class="tab-btn" data-tab="appearance"><i data-lucide="palette" style="width:.95rem;height:.95rem;"></i> Tampilan & Tema</button>
      <button type="button" class="tab-btn" data-tab="social"><i data-lucide="share-2" style="width:.95rem;height:.95rem;"></i> Sosial Media</button>
      <button type="button" class="tab-btn" data-tab="account"><i data-lucide="user-cog" style="width:.95rem;height:.95rem;"></i> Akun Saya</button>
    </div>

    @if($errors->any())
      <div class="alert alert-error mb-3"><i data-lucide="x-circle" style="width:1rem;height:1rem;"></i><span>{{ $errors->first() }}</span></div>
    @endif

    {{-- ════════════ TAB: PROFIL ════════════ --}}
    <div class="tab-content active" id="tab-profile">
      <div class="section-card">
        <div class="section-title"><i data-lucide="store"></i> Profil Lapak</div>
        <div class="grid md:grid-cols-2 gap-4">
          <div class="form-group">
            <label class="form-label">Nama Lapak <span class="req">*</span></label>
            <input type="text" name="store_name" class="form-input" value="{{ old('store_name',$user->store_name) }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">No. WhatsApp</label>
            <input type="text" name="whatsapp" class="form-input" value="{{ old('whatsapp',$user->whatsapp) }}" placeholder="6289xxxxxxxxx">
            <span class="form-hint">Tanpa spasi atau tanda +. Contoh: 6289514392694</span>
          </div>
          <div class="md:col-span-2 form-group">
            <label class="form-label">Deskripsi Lapak</label>
            <textarea name="store_description" class="form-textarea" rows="2" maxlength="500">{{ old('store_description',$user->store_description) }}</textarea>
          </div>
          <div class="md:col-span-2 form-group">
            <label class="form-label">Bio / Tentang Saya</label>
            <textarea name="bio" class="form-textarea" rows="2" maxlength="300">{{ old('bio',$user->bio) }}</textarea>
            <span class="form-hint">Tampil di halaman lapak. Maks 300 karakter.</span>
          </div>
          <div class="form-group">
            <label class="form-check">
              <input type="checkbox" name="store_is_open" class="form-check-input" value="1" {{ old('store_is_open',$user->store_is_open)?'checked':'' }}>
              <span class="form-check-label">Lapak buka (bisa diakses publik)</span>
            </label>
          </div>
        </div>
      </div>

      <div class="section-card">
        <div class="section-title"><i data-lucide="image"></i> Foto Profil & Sampul</div>
        <div class="grid md:grid-cols-2 gap-4">
          <div class="form-group">
            <label class="form-label">Foto Profil</label>
            <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.5rem;">
              <img src="{{ $user->avatar_url }}" id="avatarPreview" style="width:60px;height:60px;border-radius:50%;object-fit:cover;border:2px solid #e6f5ec;">
              <input type="file" name="avatar" class="form-input" accept="image/*" onchange="previewImg(this,'avatarPreview')">
            </div>
            <span class="form-hint">JPG/PNG/WebP, maks 1MB.</span>
          </div>
          <div class="form-group">
            <label class="form-label">Sampul Lapak (Banner)</label>
            <div style="margin-bottom:.5rem;">
              @if($user->store_banner)
                <img src="{{ $user->store_banner_url }}" id="bannerPreview" style="width:100%;aspect-ratio:5/1.6;object-fit:cover;border-radius:10px;border:1px solid #e6f5ec;">
              @else
                <div id="bannerPreview" style="width:100%;aspect-ratio:5/1.6;border-radius:10px;border:1.5px dashed #d1fae5;background:#f0fdf4;display:flex;align-items:center;justify-content:center;color:#16a34a;">
                  <i data-lucide="image-plus" style="width:1.5rem;height:1.5rem;"></i>
                </div>
              @endif
            </div>
            <input type="file" name="store_banner" class="form-input" accept="image/*" onchange="previewBanner(this)">
            <span class="form-hint">JPG/PNG/WebP, maks 5MB. Rasio 5:1.6 ideal. Tampil di atas profile lapakmu.</span>
          </div>
        </div>
      </div>
    </div>

    {{-- ════════════ TAB: APPEARANCE ════════════ --}}
    <div class="tab-content" id="tab-appearance">

      <div class="section-card">
        <div class="section-title"><i data-lucide="droplet"></i> Warna Tema</div>

        <div class="grid md:grid-cols-3 gap-4">
          <div class="form-group">
            <label class="form-label">Warna Utama (Primary)</label>
            <input type="color" name="primary_color" id="primary_color" class="form-input" value="{{ old('primary_color',$theme['primary_color']) }}" style="height:42px;padding:.25rem;cursor:pointer;">
            <div class="color-presets">
              @foreach(['#16a34a','#2563eb','#7c3aed','#db2777','#ea580c','#0891b2','#0f172a','#dc2626'] as $c)
                <span class="color-preset" style="background:{{ $c }};" data-color="{{ $c }}" data-target="primary_color"></span>
              @endforeach
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Warna Aksen</label>
            <input type="color" name="accent_color" id="accent_color" class="form-input" value="{{ old('accent_color',$theme['accent_color']) }}" style="height:42px;padding:.25rem;cursor:pointer;">
            <div class="color-presets">
              @foreach(['#22c55e','#3b82f6','#a855f7','#ec4899','#f97316','#06b6d4','#374151','#ef4444'] as $c)
                <span class="color-preset" style="background:{{ $c }};" data-color="{{ $c }}" data-target="accent_color"></span>
              @endforeach
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Warna Teks</label>
            <input type="color" name="text_color" id="text_color" class="form-input" value="{{ old('text_color',$theme['text_color']) }}" style="height:42px;padding:.25rem;cursor:pointer;">
            <div class="color-presets">
              @foreach(['#111827','#1f2937','#374151','#475569','#0f172a','#fff'] as $c)
                <span class="color-preset" style="background:{{ $c }};border:1.5px solid #e5e7eb;" data-color="{{ $c }}" data-target="text_color"></span>
              @endforeach
            </div>
          </div>
        </div>
      </div>

      <div class="section-card">
        <div class="section-title"><i data-lucide="type"></i> Font</div>
        <div class="form-group">
          <label class="form-label">Font Family</label>
          <select name="font_family" class="form-select">
            @foreach(['DM Sans','Inter','Plus Jakarta Sans','Poppins','DM Serif Display','Roboto','Lato','Open Sans'] as $f)
              <option value="{{ $f }}" {{ old('font_family',$theme['font_family'])===$f?'selected':'' }} style="font-family:'{{ $f }}',sans-serif;">{{ $f }}</option>
            @endforeach
          </select>
          <span class="form-hint">Akan diterapkan ke seluruh elemen di halaman lapakmu.</span>
        </div>
      </div>

      <div class="section-card">
        <div class="section-title"><i data-lucide="paintbrush"></i> Background Lapak</div>

        <div class="grid grid-cols-3 gap-3 mb-4">
          @foreach([
            ['flat','Warna Solid','linear-gradient(45deg,#dcfce7,#dcfce7)'],
            ['gradient','Gradasi','linear-gradient(135deg,#dcfce7,#bbf7d0,#86efac)'],
            ['image','Gambar','url(\'https://images.unsplash.com/photo-1557682250-33bd709cbe85?w=200&q=70\') center/cover'],
          ] as [$val,$label,$preview])
          <label class="theme-radio {{ $theme['bg_type']===$val?'selected':'' }}" data-bg-type="{{ $val }}">
            <input type="radio" name="bg_type" value="{{ $val }}" {{ $theme['bg_type']===$val?'checked':'' }}>
            <div class="theme-radio-preview" style="background:{{ $preview }};"></div>
            <span class="theme-radio-label">{{ $label }}</span>
          </label>
          @endforeach
        </div>

        {{-- Flat color --}}
        <div id="bg-flat-options" class="form-group" style="display:{{ $theme['bg_type']==='flat'?'block':'none' }};">
          <label class="form-label">Warna Background</label>
          <input type="color" id="bg_color_flat" class="form-input" value="{{ old('bg_color',$theme['bg_color']) }}" style="height:42px;padding:.25rem;cursor:pointer;">
          <div class="color-presets">
            @foreach(['#f0fdf4','#fff','#fafafa','#f3f4f6','#dbeafe','#fce7f3','#fef3c7','#0f172a','#1f2937'] as $c)
              <span class="color-preset" style="background:{{ $c }};border:1.5px solid #e5e7eb;" data-color="{{ $c }}" data-target="bg_color_flat"></span>
            @endforeach
          </div>
        </div>

        {{-- Gradient --}}
        <div id="bg-gradient-options" style="display:{{ $theme['bg_type']==='gradient'?'block':'none' }};">
          <div class="grid md:grid-cols-2 gap-4">
            <div class="form-group">
              <label class="form-label">Warna 1</label>
              <input type="color" id="bg_color_g1" class="form-input" value="{{ old('bg_color',$theme['bg_color']) }}" style="height:42px;padding:.25rem;cursor:pointer;">
            </div>
            <div class="form-group">
              <label class="form-label">Warna 2</label>
              <input type="color" name="bg_color_2" id="bg_color_g2" class="form-input" value="{{ old('bg_color_2',$theme['bg_color_2']) }}" style="height:42px;padding:.25rem;cursor:pointer;">
            </div>
          </div>
          <div id="gradient-preview" style="height:50px;border-radius:10px;border:1px solid #e6f5ec;background:linear-gradient(135deg,{{ $theme['bg_color'] }},{{ $theme['bg_color_2'] }});"></div>
        </div>

        {{-- Image upload --}}
        <div id="bg-image-options" style="display:{{ $theme['bg_type']==='image'?'block':'none' }};">
          @if(!empty($theme['bg_image']))
            <div style="margin-bottom:.5rem;">
              @php
                $bgUrl = str_starts_with($theme['bg_image'],'http') ? $theme['bg_image'] : asset('storage/'.$theme['bg_image']);
              @endphp
              <img src="{{ $bgUrl }}" style="width:100%;max-height:120px;object-fit:cover;border-radius:8px;border:1px solid #e6f5ec;">
            </div>
          @endif
          <div class="form-group">
            <label class="form-label">Upload Gambar Background</label>
            <input type="file" name="bg_image" class="form-input" accept="image/*">
            <span class="form-hint">JPG/PNG/WebP, maks 5MB.</span>
          </div>
          <div class="form-group">
            <label class="form-label">Opacity Overlay (Putih) — <span id="opacityVal">{{ (int)(($theme['bg_opacity'] ?? .5)*100) }}%</span></label>
            <input type="range" name="bg_opacity" min="0" max="1" step="0.05" value="{{ $theme['bg_opacity'] }}" oninput="document.getElementById('opacityVal').textContent=Math.round(this.value*100)+'%'" style="width:100%;">
            <span class="form-hint">Overlay putih di atas gambar (semakin tinggi = makin terang). 50% direkomendasikan.</span>
          </div>
        </div>
      </div>

      <div class="section-card">
        <div class="section-title"><i data-lucide="square"></i> Style Komponen</div>
        <div class="grid md:grid-cols-2 gap-4">
          <div class="form-group">
            <label class="form-label">Style Tombol</label>
            <select name="button_style" class="form-select">
              @foreach(['rounded'=>'Rounded (default)','pill'=>'Pill (full rounded)','square'=>'Square (kotak)'] as $k=>$v)
                <option value="{{ $k }}" {{ ($theme['button_style']??'rounded')===$k?'selected':'' }}>{{ $v }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Style Card</label>
            <select name="card_style" class="form-select">
              @foreach(['rounded'=>'Rounded (default)','flat'=>'Flat (siku)','shadow'=>'Extra Rounded'] as $k=>$v)
                <option value="{{ $k }}" {{ ($theme['card_style']??'rounded')===$k?'selected':'' }}>{{ $v }}</option>
              @endforeach
            </select>
          </div>
        </div>
      </div>
    </div>

    {{-- ════════════ TAB: SOCIAL ════════════ --}}
    <div class="tab-content" id="tab-social">
      <div class="section-card">
        <div class="section-title"><i data-lucide="share-2"></i> Tautan Sosial Media</div>
        <div class="grid md:grid-cols-2 gap-4">
          @foreach([
            'instagram'=>['Instagram','instagram','@username atau URL'],
            'twitter'=>['Twitter / X','twitter','@username atau URL'],
            'youtube'=>['YouTube','youtube','@channelname atau URL'],
            'tiktok'=>['TikTok','music-2','@username atau URL'],
            'website'=>['Website','globe','https://...'],
          ] as $k=>[$lbl,$ic,$ph])
          <div class="form-group">
            <label class="form-label" style="display:flex;align-items:center;gap:.4rem;"><i data-lucide="{{ $ic }}" style="width:.95rem;height:.95rem;color:#16a34a;"></i> {{ $lbl }}</label>
            <input type="text" name="{{ $k }}" class="form-input" value="{{ old($k,$user->social_links[$k]??'') }}" placeholder="{{ $ph }}">
          </div>
          @endforeach
        </div>
      </div>

      <div class="section-card" style="background:#f0fdf4;border-color:#bbf7d0;">
        <div style="display:flex;align-items:center;gap:.75rem;">
          <div style="width:42px;height:42px;border-radius:11px;background:#16a34a;color:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i data-lucide="link-2" style="width:1.2rem;height:1.2rem;"></i>
          </div>
          <div style="flex:1;min-width:0;">
            <p style="font-size:.78rem;font-weight:700;color:#15803d;">URL Lapak Kamu</p>
            <p style="font-size:.85rem;color:#374151;word-break:break-all;">{{ config('app.url') }}/toko/<strong>{{ $user->username }}</strong></p>
          </div>
          <button type="button" onclick="navigator.clipboard.writeText('{{ config('app.url') }}/toko/{{ $user->username }}').then(()=>showToast('URL disalin!'))" class="btn btn-ghost btn-sm">
            <i data-lucide="copy"></i> Salin
          </button>
        </div>
      </div>
    </div>

    <div id="themeSubmitWrap" style="display:flex;gap:.5rem;margin-top:1.5rem;">
      <button type="submit" class="btn btn-primary"><i data-lucide="save"></i> Simpan Pengaturan</button>
      <a href="{{ route('store.show',$user->username) }}" target="_blank" class="btn btn-ghost"><i data-lucide="eye"></i> Preview Lapak</a>
    </div>
  </form>

  {{-- ════════════ TAB: AKUN SAYA — FORM TERPISAH ════════════ --}}
  <div class="tab-content" id="tab-account">
    <div class="section-card">
      <div class="section-title"><i data-lucide="user-cog"></i> Informasi Akun</div>
      <p style="font-size:.82rem;color:#6b7280;margin-bottom:1rem;">Update nama, email, dan no. HP-mu. Email akan dipakai untuk notifikasi pesanan masuk.</p>

      @if(session('account_success'))
        <div class="alert alert-success mb-3"><i data-lucide="check-circle-2" style="width:1rem;height:1rem;"></i><span>{{ session('account_success') }}</span></div>
      @endif
      @if($errors->updateAccount->any())
        <div class="alert alert-error mb-3"><i data-lucide="x-circle" style="width:1rem;height:1rem;"></i><span>{{ $errors->updateAccount->first() }}</span></div>
      @endif

      <form action="{{ route('seller.account.update') }}" method="POST">
        @csrf
        <div class="grid md:grid-cols-2 gap-4">
          <div class="form-group">
            <label class="form-label">Nama Lengkap <span class="req">*</span></label>
            <input type="text" name="name" class="form-input" value="{{ old('name', $user->name) }}" required>
            @error('name', 'updateAccount')<span class="form-error">{{ $message }}</span>@enderror
          </div>
          <div class="form-group">
            <label class="form-label">Email <span class="req">*</span></label>
            <input type="email" name="email" class="form-input" value="{{ old('email', $user->email) }}" required>
            <span class="form-hint">Notifikasi pesanan akan dikirim ke email ini.</span>
            @error('email', 'updateAccount')<span class="form-error">{{ $message }}</span>@enderror
          </div>
          <div class="form-group">
            <label class="form-label">No. HP / WhatsApp</label>
            <input type="text" name="phone" class="form-input" value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx">
          </div>
          <div class="form-group">
            <label class="form-label">Username</label>
            <input type="text" class="form-input" value="{{ $user->username }}" readonly style="background:#f9fafb;color:#6b7280;cursor:not-allowed;">
            <span class="form-hint">Username tidak bisa diubah (URL lapakmu).</span>
          </div>
        </div>

        <div style="margin-top:1.5rem;display:flex;gap:.5rem;">
          <button type="submit" class="btn btn-primary"><i data-lucide="save"></i> Simpan Profil</button>
        </div>
      </form>
    </div>

    <div class="section-card" style="margin-top:1.25rem;">
      <div class="section-title"><i data-lucide="lock"></i> Ganti Password</div>

      @if(session('password_success'))
        <div class="alert alert-success mb-3"><i data-lucide="check-circle-2" style="width:1rem;height:1rem;"></i><span>{{ session('password_success') }}</span></div>
      @endif
      @if($errors->updatePassword->any())
        <div class="alert alert-error mb-3"><i data-lucide="x-circle" style="width:1rem;height:1rem;"></i><span>{{ $errors->updatePassword->first() }}</span></div>
      @endif

      <form action="{{ route('seller.password.update') }}" method="POST">
        @csrf
        <div class="grid md:grid-cols-2 gap-4">
          <div class="form-group">
            <label class="form-label">Password Lama <span class="req">*</span></label>
            <input type="password" name="current_password" class="form-input" required>
            @error('current_password', 'updatePassword')<span class="form-error">{{ $message }}</span>@enderror
          </div>
          <div></div>
          <div class="form-group">
            <label class="form-label">Password Baru <span class="req">*</span></label>
            <input type="password" name="password" class="form-input" placeholder="Min. 8 karakter" required>
            @error('password', 'updatePassword')<span class="form-error">{{ $message }}</span>@enderror
          </div>
          <div class="form-group">
            <label class="form-label">Konfirmasi Password <span class="req">*</span></label>
            <input type="password" name="password_confirmation" class="form-input" required>
          </div>
        </div>

        <div style="margin-top:1.5rem;">
          <button type="submit" class="btn btn-primary"><i data-lucide="lock"></i> Ganti Password</button>
        </div>
      </form>
    </div>
  </div>

</div>

<script>
// ── Tab switching
document.querySelectorAll('.tab-btn').forEach(btn=>{
  btn.addEventListener('click',()=>{
    const targetTab = btn.dataset.tab;

    document.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(c=>c.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('tab-'+targetTab).classList.add('active');

    // Sembunyikan tombol submit form theme settings kalau tab "account" aktif
    // (karena tab account punya form-nya sendiri)
    const themeSubmitWrap = document.getElementById('themeSubmitWrap');
    if (themeSubmitWrap) {
      themeSubmitWrap.style.display = (targetTab === 'account') ? 'none' : 'flex';
    }

    if(window.lucide) lucide.createIcons();
  });
});

// Default load — kalau ada flash success dari account/password form, auto-switch ke tab account
@if(session('account_success') || session('password_success') || $errors->updateAccount->any() || $errors->updatePassword->any())
  document.addEventListener('DOMContentLoaded',()=>{
    const accBtn = document.querySelector('.tab-btn[data-tab="account"]');
    if (accBtn) accBtn.click();
  });
@endif

// ── Color preset clickers
document.querySelectorAll('.color-preset').forEach(el=>{
  el.addEventListener('click',()=>{
    const target = document.getElementById(el.dataset.target);
    if(target){
      target.value = el.dataset.color;
      target.dispatchEvent(new Event('input',{bubbles:true}));
    }
  });
});

// ── Background type radio toggle
document.querySelectorAll('input[name="bg_type"]').forEach(r=>{
  r.addEventListener('change',()=>{
    document.querySelectorAll('.theme-radio').forEach(l=>l.classList.remove('selected'));
    document.querySelector(`.theme-radio[data-bg-type="${r.value}"]`).classList.add('selected');
    document.getElementById('bg-flat-options').style.display     = r.value==='flat'?'block':'none';
    document.getElementById('bg-gradient-options').style.display = r.value==='gradient'?'block':'none';
    document.getElementById('bg-image-options').style.display    = r.value==='image'?'block':'none';
  });
});

// ── Live gradient preview
['bg_color_g1','bg_color_g2'].forEach(id=>{
  const el = document.getElementById(id);
  if(el) el.addEventListener('input',()=>{
    const c1 = document.getElementById('bg_color_g1').value;
    const c2 = document.getElementById('bg_color_g2').value;
    document.getElementById('gradient-preview').style.background = `linear-gradient(135deg,${c1},${c2})`;
  });
});

// ── Sync flat & gradient color1 input (mereka pakai field yang sama: bg_color)
//    Saat user di-flat mode, hanya bg_color_flat yang relevant.
//    Saat di-gradient mode, hanya bg_color_g1 yang relevant.
//    Ini ditangani oleh server: ambil sesuai bg_type.

// ── Image preview helper
function previewImg(input, previewId){
  if(input.files && input.files[0]){
    const r = new FileReader();
    r.onload = e => document.getElementById(previewId).src = e.target.result;
    r.readAsDataURL(input.files[0]);
  }
}
function previewBanner(input){
  if(input.files && input.files[0]){
    const r = new FileReader();
    r.onload = e => {
      const wrap = document.getElementById('bannerPreview');
      if(wrap.tagName==='IMG'){ wrap.src = e.target.result; }
      else {
        wrap.outerHTML = `<img src="${e.target.result}" id="bannerPreview" style="width:100%;aspect-ratio:5/1.6;object-fit:cover;border-radius:10px;border:1px solid #e6f5ec;">`;
      }
    };
    r.readAsDataURL(input.files[0]);
  }
}

// ── Submit: assign name="bg_color" ke input yang aktif aja
document.getElementById('settingsForm').addEventListener('submit', e=>{
  const bgType = document.querySelector('input[name="bg_type"]:checked').value;
  if(bgType === 'flat'){
    document.getElementById('bg_color_flat').name = 'bg_color';
  } else if(bgType === 'gradient'){
    document.getElementById('bg_color_g1').name = 'bg_color';
  }
  // Untuk image: bg_color tidak dikirim, controller pakai default
});
</script>
@endsection
