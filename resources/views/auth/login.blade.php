@extends('layouts.app')
@section('title','Masuk')
@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4" style="background:linear-gradient(145deg,#f0fdf4 0%,#dcfce7 50%,#f9fafb 100%);">
  <div class="w-full max-w-md">

    <div class="text-center mb-8">
      <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 mb-3">
        <svg width="38" height="38" viewBox="0 0 32 32" fill="none"><rect width="32" height="32" rx="9" fill="#16a34a"/><path d="M9 10h14M9 10l2 11h10l2-11M9 10L8 7H5" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="13" cy="25" r="1.5" fill="#fff"/><circle cx="19" cy="25" r="1.5" fill="#fff"/></svg>
        <span style="font-family:'DM Serif Display',serif;font-size:1.5rem;color:#15803d;">Lapak<span style="color:#111827;">Digital</span></span>
      </a>
      <p class="text-gray-500 text-sm mt-1">Masuk ke akun Anda</p>
    </div>

    <div class="card" style="box-shadow:0 8px 40px rgba(22,163,74,.1);">
      <div class="card-body p-7 md:p-8">

        <!-- Autofill testing — 1 role 'user' aja -->
        <div class="mb-5 p-3 rounded-xl" style="background:#fffbeb;border:1.5px dashed #f59e0b;">
          <p class="text-xs font-bold text-yellow-800 mb-2">🔧 Quick Fill Testing</p>
          <div class="flex gap-2 flex-wrap">
            <button type="button" onclick="fill('admin@lapakdigital.com','admin123')" class="autofill-btn">👤 Admin</button>
            <button type="button" onclick="fill('arifsiddikmuharam@gmail.com','seller123')" class="autofill-btn">🙋 User</button>
          </div>
        </div>

        @if($errors->any())
          <div class="alert alert-error">❌ {{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login') }}" method="POST">
          @csrf
          <div class="form-group">
            <label class="form-label">Email <span class="req">*</span></label>
            <input type="email" name="email" id="f_email" class="form-input {{ $errors->has('email') ? 'is-error':'' }}" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
            @error('email')<span class="form-error">{{ $message }}</span>@enderror
          </div>

          <div class="form-group">
            <label class="form-label">Password <span class="req">*</span></label>
            <div class="relative">
              <input type="password" name="password" id="f_pass" class="form-input pr-10" placeholder="••••••••" required>
              <button type="button" onclick="togglePw('f_pass')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
              </button>
            </div>
          </div>

          <div class="flex items-center justify-between mb-5">
            <label class="form-check">
              <input type="checkbox" name="remember" class="form-check-input">
              <span class="form-check-label">Ingat saya</span>
            </label>
          </div>

          <button type="submit" class="btn btn-primary btn-block btn-lg">Masuk</button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-5">
          Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-green-700 hover:underline">Daftar Gratis</a>
        </p>
      </div>
    </div>
  </div>
</div>
<style>
.autofill-btn{display:inline-flex;align-items:center;gap:.3rem;padding:.3rem .7rem;border-radius:7px;background:#fefce8;border:1.5px dashed #f59e0b;color:#92400e;font-size:.75rem;font-weight:600;cursor:pointer;transition:all .15s;}
.autofill-btn:hover{background:#fef9c3;}
</style>
<script>
function fill(e,p){document.getElementById('f_email').value=e;document.getElementById('f_pass').value=p;}
function togglePw(id){const i=document.getElementById(id);i.type=i.type==='password'?'text':'password';}
</script>
@endsection
