@extends('layouts.app')
@section('title','Daftar Akun')
@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4" style="background:linear-gradient(145deg,#f0fdf4 0%,#dcfce7 50%,#f9fafb 100%);">
  <div class="w-full max-w-lg">

    <div class="text-center mb-8">
      <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 mb-3">
        <svg width="38" height="38" viewBox="0 0 32 32" fill="none"><rect width="32" height="32" rx="9" fill="#16a34a"/><path d="M9 10h14M9 10l2 11h10l2-11M9 10L8 7H5" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="13" cy="25" r="1.5" fill="#fff"/><circle cx="19" cy="25" r="1.5" fill="#fff"/></svg>
        <span style="font-family:'DM Serif Display',serif;font-size:1.5rem;color:#15803d;">Lapak<span style="color:#111827;">Digital</span></span>
      </a>
      <p class="text-gray-500 text-sm mt-1">Buat lapak digitalmu, gratis selamanya!</p>
    </div>

    <div class="card" style="box-shadow:0 8px 40px rgba(22,163,74,.1);">
      <div class="card-body p-7 md:p-8">

        @if($errors->any())
          <div class="alert alert-error"><i data-lucide="x-circle" style="width:1rem;height:1rem;"></i><span>{{ $errors->first() }}</span></div>
        @endif

        <form action="{{ route('register') }}" method="POST" id="registerForm">
          @csrf

          {{-- ═══ USERNAME (URL Lapak) — auto-prefill dari hero form ═══ --}}
          <div class="form-group">
            <label class="form-label">URL Lapakmu <span class="req">*</span></label>
            <div class="username-input-wrap">
              <span class="username-prefix">lapakdigital.com/toko/</span>
              <input type="text"
                     name="username"
                     id="usernameInput"
                     class="form-input username-input {{ $errors->has('username')?'is-error':'' }}"
                     value="{{ old('username', $prefilledUsername ?? '') }}"
                     placeholder="username-keren"
                     pattern="[a-z0-9._\-]+"
                     minlength="3" maxlength="30"
                     autocomplete="off"
                     required>
              <span class="username-status" id="usernameStatus"></span>
            </div>
            <div id="usernameMsg" class="username-msg"></div>
            @error('username')<span class="form-error">{{ $message }}</span>@enderror
            <span class="form-hint">Hanya huruf kecil, angka, titik, garis bawah, atau strip. Min 3, max 30 karakter.</span>
          </div>

          <div class="form-group">
            <label class="form-label">Nama Lengkap <span class="req">*</span></label>
            <input type="text" name="name" class="form-input {{ $errors->has('name')?'is-error':'' }}" value="{{ old('name') }}" placeholder="Nama lengkap kamu" required>
            @error('name')<span class="form-error">{{ $message }}</span>@enderror
          </div>

          <div class="form-group">
            <label class="form-label">Email <span class="req">*</span></label>
            <input type="email" name="email" class="form-input {{ $errors->has('email')?'is-error':'' }}" value="{{ old('email') }}" placeholder="email@kamu.com" required>
            @error('email')<span class="form-error">{{ $message }}</span>@enderror
          </div>

          <div class="form-group">
            <label class="form-label">No. HP / WhatsApp</label>
            <input type="text" name="phone" class="form-input" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div class="form-group">
              <label class="form-label">Password <span class="req">*</span></label>
              <div class="relative">
                <input type="password" name="password" id="pw1" class="form-input {{ $errors->has('password')?'is-error':'' }} pr-10" placeholder="Min. 8 karakter" required>
                <button type="button" onclick="togglePw('pw1')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </button>
              </div>
              @error('password')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
              <label class="form-label">Konfirmasi Password <span class="req">*</span></label>
              <input type="password" name="password_confirmation" id="pw2" class="form-input" placeholder="Ulangi password" required>
            </div>
          </div>

          <div class="form-group">
            <label class="form-check">
              <input type="checkbox" name="agree" class="form-check-input" value="1" required {{ old('agree')?'checked':'' }}>
              <span class="form-check-label">Saya menyetujui <a href="#" class="text-green-700 underline">Syarat & Ketentuan</a> dan <a href="#" class="text-green-700 underline">Kebijakan Privasi</a></span>
            </label>
          </div>

          <button type="submit" class="btn btn-primary btn-block btn-lg" id="submitBtn">
            <i data-lucide="rocket"></i> Buat Akun Sekarang
          </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-5">
          Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-green-700 hover:underline">Masuk</a>
        </p>
      </div>
    </div>
  </div>
</div>

<style>
.username-input-wrap{
  position:relative;
  display:flex;align-items:stretch;
  background:#fff;border:1.5px solid #d1fae5;border-radius:10px;
  overflow:hidden;
  transition:border-color .15s,box-shadow .15s;
}
.username-input-wrap:focus-within{
  border-color:#16a34a;
  box-shadow:0 0 0 3px rgba(22,163,74,.1);
}
.username-input-wrap.ok{border-color:#16a34a;}
.username-input-wrap.err{border-color:#ef4444;}
.username-prefix{
  background:#f0fdf4;
  color:#15803d;
  font-size:.82rem;font-weight:600;
  padding:.55rem .75rem;
  display:flex;align-items:center;
  white-space:nowrap;
  border-right:1px solid #d1fae5;
}
.username-input{
  flex:1;
  border:none !important;
  border-radius:0 !important;
  background:transparent !important;
  padding-right:2.5rem !important;
}
.username-input:focus{
  box-shadow:none !important;
  outline:none !important;
}
.username-status{
  position:absolute;right:.75rem;top:50%;transform:translateY(-50%);
  width:1.1rem;height:1.1rem;
  display:flex;align-items:center;justify-content:center;
}
.username-status.checking{color:#9ca3af;}
.username-status.ok{color:#16a34a;}
.username-status.err{color:#ef4444;}
.username-msg{
  font-size:.78rem;
  margin-top:.35rem;
  min-height:1.1rem;
}
.username-msg.ok{color:#15803d;}
.username-msg.err{color:#ef4444;}
.spinner{
  width:1.1rem;height:1.1rem;
  border:2px solid #d1fae5;
  border-top-color:#16a34a;
  border-radius:50%;
  animation:spin 0.7s linear infinite;
}
@keyframes spin{to{transform:rotate(360deg);}}

@media(max-width:480px){
  .username-prefix{font-size:.7rem;padding:.55rem .5rem;}
}
</style>

<script>
function togglePw(id){const i=document.getElementById(id);i.type=i.type==='password'?'text':'password';}

// Username live availability check
(function(){
  const input  = document.getElementById('usernameInput');
  const wrap   = input.closest('.username-input-wrap');
  const status = document.getElementById('usernameStatus');
  const msg    = document.getElementById('usernameMsg');
  const submit = document.getElementById('submitBtn');

  if (!input) return;

  let timer = null;
  let lastChecked = '';

  function setOk(text){
    wrap.classList.remove('err'); wrap.classList.add('ok');
    status.className = 'username-status ok';
    status.innerHTML = '<i data-lucide="check-circle-2"></i>';
    msg.className = 'username-msg ok';
    msg.textContent = text;
    if (window.lucide) lucide.createIcons({ nodes: [status] });
  }
  function setErr(text, suggested){
    wrap.classList.remove('ok'); wrap.classList.add('err');
    status.className = 'username-status err';
    status.innerHTML = '<i data-lucide="x-circle"></i>';
    msg.className = 'username-msg err';
    msg.innerHTML = text + (suggested ? ` <a href="#" class="text-green-700 underline" data-suggest="${suggested}">Pakai "${suggested}"</a>` : '');
    if (window.lucide) lucide.createIcons({ nodes: [status] });
  }
  function setChecking(){
    wrap.classList.remove('ok','err');
    status.className = 'username-status checking';
    status.innerHTML = '<div class="spinner"></div>';
    msg.className = 'username-msg';
    msg.textContent = 'Mengecek ketersediaan...';
  }
  function setIdle(){
    wrap.classList.remove('ok','err');
    status.innerHTML = '';
    msg.textContent = '';
  }

  function normalize(v){
    return (v || '').toLowerCase().replace(/[^a-z0-9._\-]/g,'').slice(0,30);
  }

  async function check(){
    const v = normalize(input.value);

    // Auto-clean input value (lowercase + filter)
    if (input.value !== v) input.value = v;

    if (v.length === 0) { setIdle(); return; }
    if (v.length < 3)   { setErr('Minimal 3 karakter.'); return; }
    if (v === lastChecked) return;
    lastChecked = v;

    setChecking();
    try {
      const r = await fetch(`/api/check-username?username=${encodeURIComponent(v)}`);
      const j = await r.json();
      if (j.available) {
        setOk('✓ Username tersedia! lapakdigital.com/toko/' + v);
      } else {
        setErr(j.message || 'Username tidak tersedia.', j.suggested);
      }
    } catch (e) {
      setErr('Gagal cek ketersediaan. Coba lagi.');
    }
  }

  input.addEventListener('input', () => {
    clearTimeout(timer);
    timer = setTimeout(check, 350);
  });

  // Click "Pakai" suggestion
  msg.addEventListener('click', e => {
    const link = e.target.closest('[data-suggest]');
    if (!link) return;
    e.preventDefault();
    input.value = link.dataset.suggest;
    lastChecked = ''; // reset cache
    check();
  });

  // Initial check kalau ada prefill
  if (input.value) {
    setTimeout(check, 100);
  }
})();
</script>
@endsection
