@extends('layouts.admin')
@section('title','Penarikan Saldo')
@section('page_title','Penarikan Saldo')
@section('content')
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="flex gap-3">
            <select name="status" class="form-select" style="width:160px;">
                <option value="">Semua Status</option>
                @foreach(['pending','approved','rejected','processed'] as $s)
                    <option value="{{ $s }}" {{ request('status')===$s ? 'selected':'' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary btn-sm">Filter</button>
            <a href="{{ route('admin.withdrawals') }}" class="btn btn-gray btn-sm">Reset</a>
        </form>
    </div>
</div>
<div class="card">
    <div class="table-wrapper" style="border:none;border-radius:0;">
        <table class="data-table">
            <thead><tr><th>Seller</th><th>Jumlah</th><th>Bank</th><th>No. Rekening</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($withdrawals as $w)
                <tr>
                    <td>
                        <p class="font-semibold text-sm">{{ $w->user->name ?? '-' }}</p>
                        <p class="text-xs text-gray-400">{{ $w->user->email ?? '' }}</p>
                    </td>
                    <td class="font-bold text-green-600">Rp {{ number_format($w->amount, 0, ',', '.') }}</td>
                    <td class="text-sm">{{ $w->bank_name }}</td>
                    <td class="text-sm font-mono">{{ $w->account_number }}<br><span class="text-xs text-gray-400">{{ $w->account_name }}</span></td>
                    <td>
                        @php $sc=['pending'=>'badge-yellow','approved'=>'badge-blue','rejected'=>'badge-red','processed'=>'badge-green']; @endphp
                        <span class="badge {{ $sc[$w->status] ?? 'badge-gray' }}">{{ ucfirst($w->status) }}</span>
                    </td>
                    <td class="text-xs text-gray-400">{{ $w->created_at->format('d M Y') }}</td>
                    <td>
                        @if($w->status === 'pending')
                        <div x-data class="flex gap-2">
                            <form action="{{ route('admin.withdrawals.process', $w) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="status" value="processed">
                                <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm('Tandai sebagai diproses?')">✅ Proses</button>
                            </form>
                            <form action="{{ route('admin.withdrawals.process', $w) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tolak penarikan ini?')">❌ Tolak</button>
                            </form>
                        </div>
                        @else
                            <span class="text-xs text-gray-400">{{ $w->admin_notes ?? '-' }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-8 text-gray-400">Tidak ada penarikan ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($withdrawals->hasPages())<div class="p-4 border-t border-gray-50">{{ $withdrawals->links() }}</div>@endif
</div>
@endsection
