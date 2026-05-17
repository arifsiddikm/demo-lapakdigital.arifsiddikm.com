@extends('layouts.admin')
@section('title','Pengaturan')
@section('page_title','Pengaturan Website')
@section('content')
<div style="max-width:760px;">
  <div class="card">
    <div class="card-body p-6">
      <form action="{{ route('admin.settings.save') }}" method="POST">
        @csrf

        {{-- ─────────────── UMUM ─────────────── --}}
        <h3 style="font-weight:700;font-size:.875rem;color:#111827;margin-bottom:1.125rem;padding-bottom:.625rem;border-bottom:1px solid #e6f5ec;">⚙️ Umum</h3>
        <div class="grid md:grid-cols-2 gap-4 mb-5">
          <div class="form-group"><label class="form-label">Nama Website</label><input type="text" name="site_name" class="form-input" value="{{ $settings['site_name']->value??'LapakDigital' }}"></div>
          <div class="form-group"><label class="form-label">Tagline</label><input type="text" name="site_tagline" class="form-input" value="{{ $settings['site_tagline']->value??'' }}"></div>
          <div class="form-group"><label class="form-label">Email</label><input type="email" name="site_email" class="form-input" value="{{ $settings['site_email']->value??'' }}"></div>
          <div class="form-group"><label class="form-label">No. WA Admin</label><input type="text" name="site_phone" class="form-input" value="{{ $settings['site_phone']->value??'' }}"></div>
        </div>

        {{-- ─────────────── KEUANGAN ─────────────── --}}
        <h3 style="font-weight:700;font-size:.875rem;color:#111827;margin-bottom:1.125rem;padding-bottom:.625rem;border-bottom:1px solid #e6f5ec;">💰 Keuangan</h3>
        <div class="grid md:grid-cols-3 gap-4 mb-5">
          <div class="form-group">
            <label class="form-label">Komisi Seller (%)</label>
            <input type="number" name="seller_commission" class="form-input" value="{{ $settings['seller_commission']->value??80 }}" min="0" max="100">
            <span class="form-hint">Persentase untuk seller.</span>
          </div>
          <div class="form-group">
            <label class="form-label">Komisi Admin (%)</label>
            <input type="number" name="admin_commission" class="form-input" value="{{ $settings['admin_commission']->value??20 }}" min="0" max="100">
          </div>
          <div class="form-group">
            <label class="form-label">Min. Penarikan (Rp)</label>
            <input type="number" name="min_withdrawal" class="form-input" value="{{ $settings['min_withdrawal']->value??50000 }}" min="0">
          </div>
        </div>

        {{-- ─────────────── BATAS ─────────────── --}}
        <h3 style="font-weight:700;font-size:.875rem;color:#111827;margin-bottom:1.125rem;padding-bottom:.625rem;border-bottom:1px solid #e6f5ec;">🔧 Batas & Lainnya</h3>
        <div class="grid md:grid-cols-2 gap-4 mb-5">
          <div class="form-group">
            <label class="form-label">Maks. Link per Lapak</label>
            <input type="number" name="max_links_per_store" class="form-input" value="{{ $settings['max_links_per_store']->value??20 }}" min="1">
          </div>
          <div class="form-group">
            <label class="form-label">Maks. Produk per Lapak</label>
            <input type="number" name="max_products_per_store" class="form-input" value="{{ $settings['max_products_per_store']->value??50 }}" min="1">
          </div>
        </div>

        <div class="form-group" style="margin-bottom:1.25rem;">
          <label class="form-check">
            <input type="checkbox" name="maintenance_mode" value="1" class="form-check-input" {{ ($settings['maintenance_mode']->value??0)?'checked':'' }}>
            <span class="form-check-label">Mode Maintenance (website tidak bisa diakses publik)</span>
          </label>
        </div>
        <div class="form-group" style="margin-bottom:1.25rem;">
          <label class="form-check">
            <input type="checkbox" name="allow_registration" value="1" class="form-check-input" {{ ($settings['allow_registration']->value??1)?'checked':'' }}>
            <span class="form-check-label">Izinkan Registrasi Baru</span>
          </label>
        </div>

        {{-- ─────────────── KONTEN LANDING PAGE ─────────────── --}}
        <h3 style="font-weight:700;font-size:.875rem;color:#111827;margin-bottom:1.125rem;padding-bottom:.625rem;border-bottom:1px solid #e6f5ec;">🎨 Konten Landing Page</h3>

        <div class="form-group">
          <label class="form-label">Judul Hero</label>
          <input type="text" name="lp_hero_title" class="form-input" value="{{ $settings['lp_hero_title']->value??'Powering Creators Economy' }}" placeholder="Powering Creators Economy">
          <span class="form-hint">Headline besar di atas LP.</span>
        </div>

        <div class="form-group">
          <label class="form-label">Subjudul Hero</label>
          <textarea name="lp_hero_subtitle" class="form-textarea" rows="2" placeholder="Deskripsi singkat di bawah headline...">{{ $settings['lp_hero_subtitle']->value??'Buat halaman jualan instan untuk produk digital, kelas online, donasi, dan lebih banyak lagi. Bagikan satu link ke mana saja.' }}</textarea>
        </div>

        <div class="form-group">
          <label class="form-label">Total Transaksi (untuk display)</label>
          <input type="number" name="lp_total_sales_display" class="form-input" value="{{ $settings['lp_total_sales_display']->value??1200 }}" min="0">
          <span class="form-hint">Angka yang di-display di hero LP. Bukan angka real dari DB.</span>
        </div>

                <button type="submit" class="btn btn-primary" style="margin-top:.75rem;">💾 Simpan Pengaturan</button>
      </form>
    </div>
  </div>

  {{-- Helper info --}}
  <div style="margin-top:1rem;padding:.85rem 1rem;background:#fefce8;border:1px solid #fde68a;border-radius:10px;font-size:.78rem;color:#92400e;line-height:1.5;">
    💡 <b>Tips:</b> Setelah ubah settings, hapus cache di server (<code>php artisan cache:clear</code>) supaya perubahan langsung kelihatan.
  </div>
</div>
@endsection
