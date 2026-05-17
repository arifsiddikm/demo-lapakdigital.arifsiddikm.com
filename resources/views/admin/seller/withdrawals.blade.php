@extends('layouts.admin')
@section('title','Saldo & Penarikan')
@section('page_title','Saldo & Penarikan')
@section('content')
<div class="grid md:grid-cols-3 gap-5 mb-6">
    <div class="stat-card md:col-span-1">
        <p class="text-sm text-gray-500 mb-1">Saldo Tersedia</p>
        <p class="text-3xl font-extrabold text-green-600">Rp {{ number_format($balance->balance ?? 0, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-1">Total earned: Rp {{ number_format($balance->total_earned ?? 0, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400">Total withdrawn: Rp {{ number_format($balance->total_withdrawn ?? 0, 0, ',', '.') }}</p>
    </div>
    <div class="card md:col-span-2">
        <div class="card-body">
            <h3 class="font-bold text-gray-900 mb-4">💸 Ajukan Penarikan</h3>
            @if(session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
            <form action="{{ route('seller.withdrawals.request') }}" method="POST">
                @csrf
                <div class="grid md:grid-cols-2 gap-4">
                    <div class="form-group">
                        <label class="form-label">Jumlah (Rp) <span class="required">*</span></label>
                        <input type="number" name="amount" class="form-input {{ $errors->has('amount') ? 'error' : '' }}" min="50000" max="{{ $balance->balance ?? 0 }}" placeholder="Min. Rp 50.000" required>
                        @error('amount')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Bank <span class="required">*</span></label>
                        <select name="bank_name" class="form-select" required>
                            <option value="">-- Pilih Bank --</option>
                            @foreach(['BCA','BNI','BRI','Mandiri','CIMB Niaga','GoPay','OVO','Dana','ShopeePay'] as $b)
                                <option value="{{ $b }}">{{ $b }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. Rekening / Akun <span class="required">*</span></label>
                        <input type="text" name="account_number" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Pemilik Rekening <span class="required">*</span></label>
                        <input type="text" name="account_name" class="form-input" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Ajukan Penarikan</button>
            </form>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">Riwayat Penarikan</span></div>
    <div class="table-wrapper" style="border:none;border-radius:0;">
        <table class="data-table">
            <thead><tr><th>Tanggal</th><th>Jumlah</th><th>Bank</th><th>No. Rekening</th><th>Status</th><th>Catatan Admin</th></tr></thead>
            <tbody>
                @forelse($withdrawals as $w)
                <tr>
                    <td class="text-xs text-gray-400">{{ $w->created_at->format('d M Y H:i') }}</td>
                    <td class="font-bold text-green-600">Rp {{ number_format($w->amount, 0, ',', '.') }}</td>
                    <td class="text-sm">{{ $w->bank_name }}</td>
                    <td class="text-sm font-mono">{{ $w->account_number }}<br><span class="text-xs text-gray-400">{{ $w->account_name }}</span></td>
                    <td>
                        @php $sc=['pending'=>'badge-yellow','approved'=>'badge-blue','rejected'=>'badge-red','processed'=>'badge-green']; @endphp
                        <span class="badge {{ $sc[$w->status] ?? 'badge-gray' }}">{{ ucfirst($w->status) }}</span>
                    </td>
                    <td class="text-xs text-gray-500">{{ $w->admin_notes ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-8 text-gray-400">Belum ada riwayat penarikan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
