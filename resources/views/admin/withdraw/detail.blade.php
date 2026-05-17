@extends('layouts.admin')
@section('title','Detail Penarikan')
@section('page_title','Detail Penarikan Saldo')
@section('content')

@php $isLocked = in_array($withdrawal->status, ['processed','rejected']); @endphp

<div class="grid md:grid-cols-3 gap-6">

  {{-- ═══ INFO PENARIKAN ═══ --}}
  <div class="md:col-span-2">
    <div class="card mb-5">
      <div class="card-body p-6">
        <h2 style="font-family:'DM Serif Display',serif;font-size:1.3rem;margin-bottom:1.5rem;color:#111827;">
          Permintaan Penarikan
          <span class="badge {{ match($withdrawal->status) {
            'pending'   => 'badge-yellow',
            'approved'  => 'badge-blue',
            'processed' => 'badge-green',
            'rejected'  => 'badge-red',
            default     => 'badge-gray',
          } }} ml-2">{{ ucfirst($withdrawal->status) }}</span>
        </h2>

        <div class="grid grid-cols-2 gap-4 text-sm mb-6">
          <div>
            <p class="text-gray-400 text-xs font-semibold uppercase tracking-wide mb-1">Seller</p>
            <p class="font-semibold">{{ $withdrawal->user->name ?? '-' }}</p>
            <p class="text-gray-500 text-xs">{{ $withdrawal->user->email ?? '' }}</p>
          </div>
          <div>
            <p class="text-gray-400 text-xs font-semibold uppercase tracking-wide mb-1">Jumlah</p>
            <p class="font-bold text-green-700 text-xl">Rp {{ number_format($withdrawal->amount, 0, ',', '.') }}</p>
          </div>
          <div>
            <p class="text-gray-400 text-xs font-semibold uppercase tracking-wide mb-1">Bank</p>
            <p class="font-semibold">{{ $withdrawal->bank_name }}</p>
          </div>
          <div>
            <p class="text-gray-400 text-xs font-semibold uppercase tracking-wide mb-1">No. Rekening</p>
            <p class="font-mono font-semibold">{{ $withdrawal->account_number }}</p>
            <p class="text-gray-500 text-xs">a.n. {{ $withdrawal->account_name }}</p>
          </div>
          <div>
            <p class="text-gray-400 text-xs font-semibold uppercase tracking-wide mb-1">Tanggal Pengajuan</p>
            <p>{{ $withdrawal->created_at->format('d M Y, H:i') }}</p>
          </div>
          @if($withdrawal->processed_at)
          <div>
            <p class="text-gray-400 text-xs font-semibold uppercase tracking-wide mb-1">Tanggal Diproses</p>
            <p>{{ $withdrawal->processed_at->format('d M Y, H:i') }}</p>
          </div>
          @endif
          @if($withdrawal->transfer_ref)
          <div>
            <p class="text-gray-400 text-xs font-semibold uppercase tracking-wide mb-1">No. Referensi Transfer</p>
            <p class="font-mono">{{ $withdrawal->transfer_ref }}</p>
          </div>
          @endif
          @if($withdrawal->admin_notes)
          <div class="col-span-2">
            <p class="text-gray-400 text-xs font-semibold uppercase tracking-wide mb-1">Catatan Admin</p>
            <p>{{ $withdrawal->admin_notes }}</p>
          </div>
          @endif
        </div>

        {{-- Bukti Transfer --}}
        @if($withdrawal->proof_image)
        <div style="margin-top:.5rem;">
          <p class="text-gray-400 text-xs font-semibold uppercase tracking-wide mb-2">Bukti Transfer</p>
          <a href="{{ Storage::disk('public')->url($withdrawal->proof_image) }}" target="_blank">
            <img src="{{ Storage::disk('public')->url($withdrawal->proof_image) }}"
                 alt="Bukti Transfer"
                 style="max-width:100%;max-height:400px;border-radius:12px;border:1px solid #e5e7eb;object-fit:contain;cursor:zoom-in;">
          </a>
          <p class="text-xs text-gray-400 mt-1">Klik gambar untuk memperbesar</p>
        </div>
        @endif
      </div>
    </div>

    {{-- ═══ FORM PROSES — disabled kalau sudah processed/rejected ═══ --}}
    <div class="card">
      <div class="card-body p-6">

        @if($isLocked)
          <div class="alert alert-{{ $withdrawal->status === 'processed' ? 'success' : 'error' }} mb-4">
            @if($withdrawal->status === 'processed')
              ✅ Penarikan ini sudah diproses. Tidak bisa diubah lagi.
            @else
              ❌ Penarikan ini sudah ditolak.
            @endif
          </div>
        @endif

        <h3 class="font-bold text-gray-700 mb-4">{{ $isLocked ? 'Riwayat Proses' : 'Proses Penarikan' }}</h3>

        <form action="{{ route('admin.withdrawals.process', $withdrawal) }}" method="POST" enctype="multipart/form-data" id="processForm">
          @csrf

          <div class="form-group">
            <label class="form-label">Status <span class="req">*</span></label>
            <select name="status" class="form-select" {{ $isLocked ? 'disabled' : '' }} required>
              <option value="">— Pilih Status —</option>
              <option value="approved"  {{ $withdrawal->status==='approved'  ? 'selected':'' }}>✅ Disetujui</option>
              <option value="rejected"  {{ $withdrawal->status==='rejected'  ? 'selected':'' }}>❌ Ditolak</option>
              <option value="processed" {{ $withdrawal->status==='processed' ? 'selected':'' }}>🏦 Sudah Ditransfer</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">No. Referensi Transfer (opsional)</label>
            <input type="text" name="transfer_ref" class="form-input" value="{{ old('transfer_ref', $withdrawal->transfer_ref) }}" placeholder="Contoh: REF20240501XXXX" {{ $isLocked ? 'readonly' : '' }}>
          </div>

          <div class="form-group">
            <label class="form-label">Catatan Admin</label>
            <textarea name="admin_notes" class="form-input" rows="3" placeholder="Catatan untuk seller..." {{ $isLocked ? 'readonly' : '' }}>{{ old('admin_notes', $withdrawal->admin_notes) }}</textarea>
          </div>

          @if(!$isLocked)
          <div class="form-group">
            <label class="form-label">Upload Bukti Transfer (opsional)</label>
            <input type="file" name="proof_image" class="form-input" accept="image/*">
            <span class="form-hint">JPG/PNG/WEBP, maks 3MB</span>
          </div>
          @endif

          @if(!$isLocked)
          <button type="submit" class="btn btn-primary" id="submitBtn">
            <i data-lucide="check-circle-2" style="width:1rem;height:1rem;"></i>
            Simpan & Kirim Notifikasi ke Seller
          </button>
          <p class="text-xs text-gray-400 mt-2">* Email notifikasi akan dikirim ke seller secara otomatis. Proses submit mungkin perlu beberapa detik.</p>
          @endif
        </form>
      </div>
    </div>
  </div>

  {{-- ═══ SIDEBAR QUICK INFO ═══ --}}
  <div>
    <div class="card mb-4">
      <div class="card-body p-5">
        <h3 class="font-bold text-gray-700 mb-3 text-sm">Info Seller</h3>
        @php $user = $withdrawal->user; @endphp
        <div class="flex items-center gap-3 mb-3">
          <img src="{{ $user->avatar_url ?? '' }}" alt="" style="width:44px;height:44px;border-radius:50%;object-fit:cover;background:#f0fdf4;">
          <div>
            <p class="font-semibold text-sm">{{ $user->name }}</p>
            <p class="text-xs text-gray-400">&#64;{{ $user->username }}</p>
          </div>
        </div>
        <p class="text-xs text-gray-500 mb-1">Email: {{ $user->email }}</p>
        @if($user->phone)<p class="text-xs text-gray-500">HP: {{ $user->phone }}</p>@endif
        <hr style="margin:.75rem 0;">
        <p class="text-xs text-gray-400 mb-1">Saldo Saat Ini</p>
        <p class="font-bold text-green-700">Rp {{ number_format($user->sellerBalance?->balance ?? 0, 0, ',', '.') }}</p>
      </div>
    </div>

    <div class="card">
      <div class="card-body p-5">
        <h3 class="font-bold text-gray-700 mb-3 text-sm">Riwayat Penarikan</h3>
        @php
          $history = \App\Models\Withdrawal::where('user_id', $withdrawal->user_id)
            ->where('id','!=',$withdrawal->id)
            ->latest()->take(5)->get();
        @endphp
        @forelse($history as $h)
          <div style="display:flex;justify-content:space-between;align-items:center;padding:.4rem 0;border-bottom:1px solid #f3f4f6;font-size:.78rem;">
            <span>Rp {{ number_format($h->amount,0,',','.') }}</span>
            <span class="badge {{ match($h->status){'processed'=>'badge-green','rejected'=>'badge-red','approved'=>'badge-blue',default=>'badge-yellow'} }} text-xs">{{ $h->status }}</span>
          </div>
        @empty
          <p class="text-xs text-gray-400">Tidak ada riwayat lain.</p>
        @endforelse
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
const form = document.getElementById('processForm');
const btn  = document.getElementById('submitBtn');
if (form && btn) {
  form.addEventListener('submit', () => {
    btn.disabled = true;
    btn.innerHTML = '<span style="display:inline-flex;align-items:center;gap:.5rem;"><svg style="animation:spin .7s linear infinite;width:1rem;height:1rem;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 11-6.219-8.56"/></svg> Memproses & Mengirim Email...</span>';
    return true;
  });
}
</script>
<style>@keyframes spin{to{transform:rotate(360deg);}}</style>
@endpush
@endsection
