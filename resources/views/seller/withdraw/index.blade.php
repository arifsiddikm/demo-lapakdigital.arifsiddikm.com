@extends('layouts.admin')
@section('title','Saldo & Penarikan')
@section('page_title','Saldo & Penarikan')
@section('content')
<div class="grid md:grid-cols-3 gap-5 mb-6">
  <div class="stat-card md:col-span-1" style="border-left:4px solid #16a34a;">
    <p style="font-size:.78rem;color:#6b7280;margin-bottom:.375rem;display:flex;align-items:center;gap:.35rem;">
      <i data-lucide="wallet" style="width:.85rem;height:.85rem;color:#16a34a;"></i> Saldo Tersedia
    </p>
    <p style="font-size:1.65rem;font-weight:800;color:#15803d;">Rp {{ number_format($balance->balance??0,0,',','.') }}</p>
    <p style="font-size:.73rem;color:#9ca3af;margin-top:.5rem;">Total earned: Rp {{ number_format($balance->total_earned??0,0,',','.') }}</p>
    <p style="font-size:.73rem;color:#9ca3af;">Total withdrawn: Rp {{ number_format($balance->total_withdrawn??0,0,',','.') }}</p>
  </div>

  <div class="card md:col-span-2">
    <div class="card-body">
      <h3 style="font-weight:700;color:#111827;font-size:.9rem;margin-bottom:1rem;display:flex;align-items:center;gap:.4rem;">
        <i data-lucide="banknote" style="width:1rem;height:1rem;color:#16a34a;"></i> Ajukan Penarikan
      </h3>
      @if($errors->any())
        <div class="alert alert-error"><i data-lucide="x-circle" style="width:1rem;height:1rem;"></i><span>{{ $errors->first() }}</span></div>
      @endif

      <form action="{{ route('dashboard.withdrawals.request') }}" method="POST">
        @csrf
        <div class="grid md:grid-cols-2 gap-4">
          <div class="form-group">
            <label class="form-label">Jumlah <span class="req">*</span></label>
            <div class="input-currency">
              <input type="text" class="form-input rupiah-display" data-target="amount" placeholder="Min. 50.000" required>
              <input type="hidden" name="amount" value="" required>
            </div>
            <span class="form-hint">Min. Rp 50.000 · Maks. Rp {{ number_format($balance->balance??0,0,',','.') }}</span>
            @error('amount')<span class="form-error">{{ $message }}</span>@enderror
          </div>
          <div class="form-group">
            <label class="form-label">Bank / E-Wallet <span class="req">*</span></label>
            <select name="bank_name" class="form-select" required>
              <option value="">-- Pilih --</option>
              @foreach(['BCA','BNI','BRI','Mandiri','CIMB Niaga','GoPay','OVO','Dana','ShopeePay','LinkAja'] as $b)
                <option value="{{ $b }}">{{ $b }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">No. Rekening / Akun <span class="req">*</span></label>
            <input type="text" name="account_number" class="form-input" required>
          </div>
          <div class="form-group">
            <label class="form-label">Nama Pemilik <span class="req">*</span></label>
            <input type="text" name="account_name" class="form-input" required>
          </div>
        </div>
        <button type="submit" class="btn btn-primary btn-sm"><i data-lucide="send"></i> Ajukan Penarikan</button>
      </form>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header"><span class="card-title"><i data-lucide="history"></i> Riwayat Penarikan</span></div>
  <div class="tbl-wrap" style="border:none;border-radius:0;">
    <table class="tbl">
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Jumlah</th>
          <th>Bank</th>
          <th>Rekening</th>
          <th>Status</th>
          <th>Catatan Admin</th>
        </tr>
      </thead>
      <tbody>
      @forelse($withdrawals as $w)
      <tr>
        <td style="font-size:.78rem;color:#6b7280;">{{ $w->created_at->format('d M Y') }}</td>
        <td style="font-weight:700;color:#15803d;">Rp {{ number_format($w->amount,0,',','.') }}</td>
        <td style="font-size:.84rem;">{{ $w->bank_name }}</td>
        <td style="font-size:.78rem;font-family:monospace;">{{ $w->account_number }}<br><span style="color:#9ca3af;font-family:sans-serif;">{{ $w->account_name }}</span></td>
        <td>
          @php $sc=['pending'=>'badge-yellow','approved'=>'badge-blue','rejected'=>'badge-red','processed'=>'badge-green'];@endphp
          <span class="badge {{ $sc[$w->status]??'badge-gray' }}">{{ ucfirst($w->status) }}</span>
        </td>
        <td style="font-size:.78rem;color:#6b7280;">{{ $w->admin_notes??'-' }}</td>
      </tr>
      @empty
      <tr><td colspan="6" style="text-align:center;padding:2.5rem;color:#9ca3af;">Belum ada riwayat.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>

<script>
// Rupiah masking handler — formatting input nominal otomatis + sync ke hidden input
(function(){
  document.querySelectorAll('input.rupiah-display').forEach(disp => {
    const targetName = disp.dataset.target;
    if (!targetName) return;
    const hidden = document.querySelector(`input[name="${targetName}"][type="hidden"]`);
    if (!hidden) return;

    // Hapus required dari display, pindahkan ke hidden (validation backend pakai hidden)
    disp.removeAttribute('required');

    function format(num) {
      return new Intl.NumberFormat('id-ID').format(num);
    }

    disp.addEventListener('input', () => {
      // Ambil digit aja
      const digits = disp.value.replace(/\D/g, '');
      hidden.value = digits || '';
      disp.value = digits ? format(parseInt(digits, 10)) : '';
    });

    // Init: kalau hidden punya value, format dan set ke display
    if (hidden.value) {
      const num = parseInt(hidden.value, 10);
      if (!isNaN(num)) disp.value = format(num);
    }
  });
})();
</script>

@endsection
