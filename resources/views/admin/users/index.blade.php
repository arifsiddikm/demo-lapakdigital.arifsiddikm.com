@extends('layouts.admin')
@section('title','Manajemen User')
@section('page_title','Manajemen User')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem;flex-wrap:wrap;gap:.75rem;">
  <div class="card" style="flex:1;min-width:0;"><div class="card-body" style="padding:.75rem 1rem;">
    <form method="GET" style="display:flex;gap:.5rem;flex-wrap:wrap;">
      <input type="text" name="search" class="form-input" style="width:200px;" value="{{ request('search') }}" placeholder="Cari nama / email...">
      <select name="role" class="form-select" style="width:130px;" onchange="this.form.submit()">
        <option value="">Semua Role</option>
        @foreach(['admin','seller','buyer'] as $r)<option value="{{ $r }}" {{ request('role')===$r?'selected':'' }}>{{ ucfirst($r) }}</option>@endforeach
      </select>
      <button class="btn btn-ghost btn-sm">Filter</button>
      <a href="{{ route('admin.users') }}" class="btn btn-ghost btn-sm">Reset</a>
    </form>
  </div></div>
  <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">
    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    Tambah User
  </a>
</div>

<div class="card">
  <div class="tbl-wrap" style="border:none;border-radius:0;">
    <table class="tbl">
      <thead><tr><th>User</th><th>Username</th><th>Role</th><th>No. HP</th><th>Status</th><th>Daftar</th><th>Aksi</th></tr></thead>
      <tbody>
      @forelse($users as $user)
      <tr>
        <td>
          <div style="display:flex;align-items:center;gap:.625rem;">
            <img src="{{ $user->avatar_url }}" style="width:32px;height:32px;border-radius:50%;object-fit:cover;flex-shrink:0;">
            <div><p style="font-weight:600;font-size:.84rem;">{{ $user->name }}</p><p style="font-size:.73rem;color:#9ca3af;">{{ $user->email }}</p></div>
          </div>
        </td>
        <td style="font-size:.8rem;font-family:monospace;color:#6b7280;">{{ $user->username }}</td>
        <td><span class="badge {{ $user->role==='admin'?'badge-red':($user->role==='seller'?'badge-blue':'badge-green') }}">{{ ucfirst($user->role) }}</span></td>
        <td style="font-size:.8rem;color:#6b7280;">{{ $user->phone??'-' }}</td>
        <td><span class="badge {{ $user->is_active?'badge-green':'badge-red' }}">{{ $user->is_active?'Aktif':'Nonaktif' }}</span></td>
        <td style="font-size:.75rem;color:#9ca3af;white-space:nowrap;">{{ $user->created_at->format('d M Y') }}</td>
        <td>
          <div style="display:flex;gap:.375rem;flex-wrap:wrap;">
            <a href="{{ route('admin.users.edit',$user) }}" class="btn btn-ghost btn-sm">Edit</a>
            @if(!$user->isAdmin())
              <form id="du{{ $user->id }}" action="{{ route('admin.users.delete',$user) }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
              <button onclick="confirmDelete('du{{ $user->id }}')" class="btn btn-danger btn-sm">Hapus</button>
            @endif
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="7" style="text-align:center;padding:3rem;color:#9ca3af;">Tidak ada user ditemukan.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  @if($users->hasPages())<div style="padding:1rem 1.25rem;border-top:1px solid #f5faf5;">{{ $users->links() }}</div>@endif
</div>
@endsection
