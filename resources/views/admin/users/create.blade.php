@extends('layouts.admin')
@section('title','Tambah User')
@section('page_title','Tambah User Baru')
@section('content')
<div style="max-width:520px;">
  <div class="card">
    <div class="card-body p-6">
      @if($errors->any())<div class="alert alert-error mb-4">❌ {{ $errors->first() }}</div>@endif
      <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        <div class="grid md:grid-cols-2 gap-4">
          <div class="form-group md:col-span-2">
            <label class="form-label">Nama Lengkap <span class="req">*</span></label>
            <input type="text" name="name" class="form-input" value="{{ old('name') }}" required>
          </div>
          <div class="form-group md:col-span-2">
            <label class="form-label">Email <span class="req">*</span></label>
            <input type="email" name="email" class="form-input" value="{{ old('email') }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Password <span class="req">*</span></label>
            <input type="password" name="password" class="form-input" placeholder="Min. 8 karakter" required>
          </div>
          <div class="form-group">
            <label class="form-label">No. HP</label>
            <input type="text" name="phone" class="form-input" value="{{ old('phone') }}">
          </div>
          <div class="form-group">
            <label class="form-label">Role <span class="req">*</span></label>
            <select name="role" class="form-select" required>
              @foreach(['buyer'=>'Buyer','seller'=>'Seller','admin'=>'Admin'] as $k=>$v)
                <option value="{{ $k }}" {{ old('role','buyer')===$k?'selected':'' }}>{{ $v }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Status</label>
            <select name="is_active" class="form-select">
              <option value="1">Aktif</option>
              <option value="0">Nonaktif</option>
            </select>
          </div>
        </div>
        <div style="display:flex;gap:.625rem;margin-top:.5rem;">
          <button type="submit" class="btn btn-primary">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah User
          </button>
          <a href="{{ route('admin.users') }}" class="btn btn-ghost">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
