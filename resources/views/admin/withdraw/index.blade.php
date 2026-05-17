@extends('layouts.admin')
@section('title','Penarikan Saldo')
@section('page_title','Penarikan Saldo')
@section('content')

<div class="card mb-4">
  <div class="card-body" style="padding:.75rem 1rem;">
    <form method="GET" style="display:flex;gap:.5rem;flex-wrap:wrap;align-items:center;">
      <select name="status" class="form-select" style="width:170px;" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        @foreach(['pending','approved','rejected','processed'] as $s)
          <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
        @endforeach
      </select>
      <a href="{{ route('admin.withdrawals') }}" class="btn btn-ghost btn-sm"><i data-lucide="rotate-ccw"></i> Reset</a>
    </form>
  </div>
</div>

<div class="card">
  <div class="tbl-wrap" style="border:none;border-radius:0;">
    <table class="tbl">
      <thead>
        <tr>
          <th>Seller</th>
          <th>Jumlah</th>
          <th>Rekening</th>
          <th>Status</th>
          <th>Bukti TF</th>
          <th>Tanggal</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
      @forelse($withdrawals as $w)
      <tr>
        <td>
          <div style="display:flex;align-items:center;gap:.55rem;">
            <img src="{{ $w->user->avatar_url ?? '' }}" style="width:34px;height:34px;border-radius:50%;object-fit:cover;border:1.5px solid #e6f5ec;flex-shrink:0;">
            <div style="min-width:0;">
              <p style="font-weight:600;font-size:.84rem;">{{ $w->user->name??'-' }}</p>
              <p style="font-size:.72rem;color:#9ca3af;">{{ '@'.($w->user->username ?? '-') }}</p>
            </div>
          </div>
        </td>
        <td style="font-weight:700;color:#15803d;font-size:.9rem;">Rp {{ number_format($w->amount,0,',','.') }}</td>
        <td>
          <p style="font-size:.84rem;font-weight:600;">{{ $w->bank_name }}</p>
          <p style="font-size:.75rem;font-family:monospace;">{{ $w->account_number }}</p>
          <p style="font-size:.72rem;color:#6b7280;">{{ $w->account_name }}</p>
        </td>
        <td>
          @php $sc=['pending'=>'badge-yellow','approved'=>'badge-blue','rejected'=>'badge-red','processed'=>'badge-green'];@endphp
          <span class="badge {{ $sc[$w->status]??'badge-gray' }}">{{ ucfirst($w->status) }}</span>
        </td>
        <td>
          @if($w->proof_image)
            <a href="{{ asset('storage/'.$w->proof_image) }}" target="_blank" style="color:#16a34a;font-size:.78rem;display:inline-flex;align-items:center;gap:.3rem;text-decoration:none;">
              <i data-lucide="image-check" style="width:.95rem;height:.95rem;"></i> Ada
            </a>
          @else
            <span style="font-size:.78rem;color:#9ca3af;">—</span>
          @endif
        </td>
        <td style="font-size:.75rem;color:#9ca3af;">{{ $w->created_at->format('d M Y') }}</td>
        <td>
          <a href="{{ route('admin.withdrawals.detail',$w) }}" class="btn btn-primary btn-sm"><i data-lucide="eye"></i> Detail</a>
        </td>
      </tr>
      @empty
      <tr><td colspan="7" style="text-align:center;padding:3rem;color:#9ca3af;">Tidak ada data penarikan.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  @if($withdrawals->hasPages())
    <div style="padding:.75rem 1rem;border-top:1px solid #f0fdf4;">{{ $withdrawals->links() }}</div>
  @endif
</div>
@endsection
