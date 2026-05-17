@extends('layouts.admin')
@section('title','Edit User')
@section('page_title','Edit User')
@section('content')
<div style="max-width:580px;">
  <div class="card">
    <div class="card-body p-6">
      <div style="display:flex;align-items:center;gap:.875rem;padding:.875rem;background:#f0fdf4;border-radius:12px;margin-bottom:1.5rem;">
        <img src="{{ $user->avatar_url }}" style="width:52px;height:52px;border-radius:50%;object-fit:cover;border:2px solid #bbf7d0;">
        <div>
          <p style="font-weight:700;font-size:.9rem;color:#111827;">{{ $user->name }}</p>
          <p style="font-size:.78rem;color:#6b7280;">{{ $user->email }}</p>
          <span class="badge {{ $user->role==='admin'?'badge-red':($user->role==='seller'?'badge-blue':'badge-green') }}" style="margin-top:.25rem;">{{ ucfirst($user->role) }}</span>
        </div>
      </div>
      @if($errors->any())<div class="alert alert-error">❌ {{ $errors->first() }}</div>@endif
      <form action="{{ route('admin.users.update',$user) }}" method="POST">
        @csrf @method('PUT')
        <div class="grid md:grid-cols-2 gap-4">
          <div class="form-group"><label class="form-label">Nama <span class="req">*</span></label><input type="text" name="name" class="form-input" value="{{ old('name',$user->name) }}" required></div>
          <div class="form-group"><label class="form-label">Email <span class="req">*</span></label><input type="email" name="email" class="form-input" value="{{ old('email',$user->email) }}" required></div>
          <div class="form-group"><label class="form-label">Role <span class="req">*</span></label>
            <select name="role" class="form-select" required>
              @foreach(['admin','seller','buyer'] as $r)<option value="{{ $r }}" {{ old('role',$user->role)===$r?'selected':'' }}>{{ ucfirst($r) }}</option>@endforeach
            </select>
          </div>
          <div class="form-group"><label class="form-label">Status <span class="req">*</span></label>
            <select name="is_active" class="form-select" required>
              <option value="1" {{ old('is_active',$user->is_active)?'selected':'' }}>Aktif</option>
              <option value="0" {{ !old('is_active',$user->is_active)?'selected':'' }}>Nonaktif</option>
            </select>
          </div>
          <div class="form-group"><label class="form-label">No. HP</label><input type="text" name="phone" class="form-input" value="{{ old('phone',$user->phone) }}"></div>
          <div class="form-group"><label class="form-label">Password Baru</label><input type="password" name="password" class="form-input" placeholder="Kosongkan jika tidak diubah"><span class="form-hint">Min. 8 karakter.</span></div>
        </div>
        <div style="display:flex;gap:.625rem;margin-top:.5rem;">
          <button type="submit" class="btn btn-primary">💾 Simpan</button>
          <a href="{{ route('admin.users') }}" class="btn btn-ghost">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
