@extends('layouts.app')
@section('title','LapakDigital — Powering Creators Economy')
@section('meta_desc','Bikin lapak digital sendiri buat jualan ebook, template, kursus, atau terima donasi. Satu link untuk semua produkmu.')
@section('content')

{{-- ═══════════════════════════════════════
     HERO
═══════════════════════════════════════ --}}
<section style="background:linear-gradient(135deg,#f0fdf4 0%,#ecfdf5 50%,#f0fdf4 100%);position:relative;overflow:hidden;">
  <div class="absolute" style="top:-100px;right:-100px;width:400px;height:400px;background:radial-gradient(circle,#bbf7d0 0%,transparent 70%);opacity:.5;border-radius:50%;"></div>
  <div class="absolute" style="bottom:-150px;left:-100px;width:350px;height:350px;background:radial-gradient(circle,#86efac 0%,transparent 70%);opacity:.4;border-radius:50%;"></div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 relative">
    <div class="grid md:grid-cols-2 gap-12 items-center">
      <div>
        <div style="display:inline-flex;align-items:center;gap:.4rem;padding:.35rem .85rem;background:#dcfce7;border:1px solid #86efac;border-radius:99px;font-size:.78rem;font-weight:600;color:#15803d;margin-bottom:1.25rem;">
          <span style="width:6px;height:6px;background:#22c55e;border-radius:50%;animation:pulse 2s infinite;"></span>
          Powered by Indonesian Creators
        </div>
        <h1 style="font-family:'DM Serif Display',serif;font-size:clamp(2rem,5vw,3.5rem);color:#111827;line-height:1.1;margin-bottom:1.25rem;letter-spacing:-.02em;">
          {{ $heroTitle }}
        </h1>
        <p style="font-size:1.05rem;color:#4b5563;line-height:1.7;margin-bottom:1.75rem;max-width:480px;">
          {{ $heroSubtitle }}
        </p>

        <form action="{{ route('register') }}" method="GET" style="display:flex;background:#fff;border-radius:12px;overflow:hidden;border:1.5px solid #d1fae5;box-shadow:0 4px 24px rgba(22,163,74,.08);max-width:440px;margin-bottom:1rem;">
          <span style="display:flex;align-items:center;padding:0 0 0 .9rem;color:#9ca3af;font-size:.92rem;white-space:nowrap;">lapakdigital.com/toko/</span>
          <input type="text" name="username" placeholder="username" style="flex:1;padding:.75rem .25rem;border:none;outline:none;font-size:.92rem;font-family:'DM Sans',sans-serif;color:#111827;min-width:0;">
          <button type="submit" class="btn btn-primary" style="border-radius:0;padding:0 1.25rem;font-size:.85rem;">Buat <i data-lucide="arrow-right"></i></button>
        </form>
        <p style="font-size:.75rem;color:#6b7280;display:flex;align-items:center;gap:.4rem;flex-wrap:wrap;">
          <span style="display:inline-flex;align-items:center;gap:.25rem;"><i data-lucide="check-circle-2" style="width:.85rem;height:.85rem;color:#16a34a;"></i> Gratis selamanya</span>
          <span style="display:inline-flex;align-items:center;gap:.25rem;"><i data-lucide="check-circle-2" style="width:.85rem;height:.85rem;color:#16a34a;"></i> Tanpa kartu kredit</span>
          <span style="display:inline-flex;align-items:center;gap:.25rem;"><i data-lucide="check-circle-2" style="width:.85rem;height:.85rem;color:#16a34a;"></i> Setup 30 detik</span>
        </p>

        <div style="display:flex;gap:1.5rem;margin-top:2rem;padding-top:1.5rem;border-top:1px solid #d1fae5;flex-wrap:wrap;">
          @foreach([
            [number_format($totalUsers), 'Kreator', 'users'],
            [number_format($totalProducts), 'Produk Digital', 'package'],
            [number_format($totalSales), 'Transaksi', 'trending-up'],
          ] as [$v,$l,$ic])
          <div style="display:flex;align-items:center;gap:.6rem;">
            <div style="width:38px;height:38px;border-radius:10px;background:#dcfce7;display:flex;align-items:center;justify-content:center;color:#15803d;">
              <i data-lucide="{{ $ic }}" style="width:1.1rem;height:1.1rem;"></i>
            </div>
            <div>
              <p style="font-family:'DM Serif Display',serif;font-size:1.4rem;color:#15803d;line-height:1;">{{ $v }}+</p>
              <p style="font-size:.74rem;color:#6b7280;margin-top:.15rem;">{{ $l }}</p>
            </div>
          </div>
          @endforeach
        </div>
      </div>

      <div class="flex justify-center md:justify-end">
        <div style="position:relative;">
          <div style="position:absolute;top:30px;left:-30px;background:#fff;border-radius:14px;padding:.6rem .9rem;box-shadow:0 8px 28px rgba(22,163,74,.15);font-size:.78rem;display:flex;align-items:center;gap:.55rem;border:1px solid #d1fae5;animation:float1 4s ease-in-out infinite;z-index:2;">
            <div style="width:32px;height:32px;border-radius:8px;background:#dcfce7;display:flex;align-items:center;justify-content:center;color:#15803d;flex-shrink:0;">
              <i data-lucide="trending-up" style="width:1rem;height:1rem;"></i>
            </div>
            <div>
              <p style="font-weight:700;color:#111827;font-size:.78rem;line-height:1.1;">+Rp 2.450.000</p>
              <p style="color:#6b7280;font-size:.68rem;">Penjualan minggu ini</p>
            </div>
          </div>

          <div style="position:absolute;bottom:60px;right:-40px;background:#fff;border-radius:14px;padding:.6rem .9rem;box-shadow:0 8px 28px rgba(22,163,74,.15);font-size:.78rem;display:flex;align-items:center;gap:.55rem;border:1px solid #d1fae5;animation:float2 4s ease-in-out infinite;z-index:2;">
            <div style="width:32px;height:32px;border-radius:8px;background:#fef3c7;display:flex;align-items:center;justify-content:center;color:#a16207;flex-shrink:0;">
              <i data-lucide="zap" style="width:1rem;height:1rem;"></i>
            </div>
            <div>
              <p style="font-weight:700;color:#111827;font-size:.78rem;line-height:1.1;">Produk Baru Laku!</p>
              <p style="color:#6b7280;font-size:.68rem;">Ebook · 12 menit lalu</p>
            </div>
          </div>

          <div style="width:280px;height:560px;background:#111827;border-radius:42px;padding:8px;box-shadow:0 25px 60px rgba(22,163,74,.2);">
            <div style="background:#f0fdf4;border-radius:34px;height:100%;overflow:hidden;position:relative;display:flex;flex-direction:column;">
              <div style="height:18px;background:#111827;width:100px;margin:0 auto;border-radius:0 0 14px 14px;"></div>

              <div style="padding:1.5rem 1rem 1rem;text-align:center;background:linear-gradient(180deg,#dcfce7 0%,#f0fdf4 100%);">
                <div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,#16a34a,#22c55e);margin:0 auto .55rem;display:flex;align-items:center;justify-content:center;color:#fff;font-family:'DM Serif Display',serif;font-size:1.4rem;border:3px solid #fff;box-shadow:0 4px 14px rgba(22,163,74,.25);">A</div>
                <p style="font-weight:700;font-size:.85rem;color:#111827;">Andini Pratiwi</p>
                <p style="font-size:.7rem;color:#6b7280;">@andinipratiwi</p>
              </div>

              <div style="flex:1;padding:.75rem;display:flex;flex-direction:column;gap:.5rem;">
                @foreach([
                  ['book-open','Ebook: Cara Menulis Cepat','Rp 49.000'],
                  ['graduation-cap','Mini Course Notion','Rp 99.000'],
                  ['mail','Newsletter Mingguan','Gratis'],
                  ['coffee','Buy Me a Coffee','Donasi'],
                ] as [$ic,$tt,$pr])
                <div style="background:#fff;border:1px solid #d1fae5;border-radius:11px;padding:.55rem .7rem;display:flex;align-items:center;gap:.55rem;">
                  <div style="width:30px;height:30px;border-radius:8px;background:#dcfce7;display:flex;align-items:center;justify-content:center;color:#15803d;flex-shrink:0;">
                    <i data-lucide="{{ $ic }}" style="width:.95rem;height:.95rem;"></i>
                  </div>
                  <div style="flex:1;min-width:0;">
                    <p style="font-weight:700;font-size:.72rem;color:#111827;line-height:1.2;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $tt }}</p>
                    <p style="font-size:.62rem;color:#15803d;font-weight:600;">{{ $pr }}</p>
                  </div>
                </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.5}}
@keyframes float1{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
@keyframes float2{0%,100%{transform:translateY(0)}50%{transform:translateY(8px)}}
</style>

{{-- ═══════════════════════════════════════
     LOGOS BAR
═══════════════════════════════════════ --}}
<section style="background:#fff;padding:2rem 0;border-bottom:1px solid #f0fdf4;">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <p style="text-align:center;font-size:.78rem;color:#9ca3af;font-weight:600;letter-spacing:.05em;margin-bottom:1.25rem;text-transform:uppercase;">Dipercaya oleh kreator dari berbagai brand</p>
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:2.5rem;opacity:.7;">
      @foreach($partners as $partner)
        @if(!empty($partner['logo_url']))
          <img src="{{ $partner['logo_url'] }}" alt="{{ $partner['name'] ?? '' }}" style="height:32px;filter:grayscale(100%);">
        @else
          <span style="font-family:'DM Serif Display',serif;font-size:1.1rem;color:#9ca3af;letter-spacing:.04em;">{{ $partner['name'] }}</span>
        @endif
      @endforeach
    </div>
  </div>
</section>

{{-- ═══════════════════════════════════════
     FITUR
═══════════════════════════════════════ --}}
<section id="fitur" style="background:#fff;padding:5rem 0;">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div style="text-align:center;margin-bottom:3rem;">
      <h2 style="font-family:'DM Serif Display',serif;font-size:clamp(1.75rem,4vw,2.5rem);color:#111827;line-height:1.2;margin-bottom:.65rem;">Bukan Sekadar Link-in-Bio</h2>
      <p style="font-size:1rem;color:#6b7280;max-width:560px;margin:0 auto;">LapakDigital mengurus seluruh alur jualan digitalmu — dari halaman, pembayaran, hingga pengiriman file.</p>
    </div>

    <div style="display:flex;gap:.5rem;flex-wrap:wrap;justify-content:center;margin-bottom:2.5rem;">
      @foreach([
        ['shopping-bag','Produk Digital'],
        ['file-text','Blog & Tulisan'],
        ['calendar','Booking & Jadwal'],
        ['graduation-cap','Kursus Online'],
        ['ticket','Event Webinar'],
        ['heart','Donasi'],
        ['store','Lapak'],
      ] as [$ic,$lb])
      <div style="display:inline-flex;align-items:center;gap:.4rem;padding:.5rem 1rem;background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:99px;font-size:.84rem;font-weight:600;color:#15803d;">
        <i data-lucide="{{ $ic }}" style="width:1rem;height:1rem;"></i> {{ $lb }}
      </div>
      @endforeach
    </div>

    <div style="max-width:880px;margin:0 auto;">
      <div class="grid md:grid-cols-2 gap-6 items-center" style="background:linear-gradient(135deg,#f0fdf4 0%,#ecfdf5 100%);border:1px solid #d1fae5;border-radius:24px;padding:2.5rem;">
        <div>
          <div style="width:56px;height:56px;border-radius:14px;background:#16a34a;color:#fff;display:flex;align-items:center;justify-content:center;margin-bottom:1rem;">
            <i data-lucide="package" style="width:1.6rem;height:1.6rem;"></i>
          </div>
          <h3 style="font-family:'DM Serif Display',serif;font-size:1.6rem;color:#111827;margin-bottom:.65rem;line-height:1.2;">Produk Digital</h3>
          <p style="font-size:.94rem;color:#4b5563;line-height:1.65;margin-bottom:1rem;">Jual ebook, template, software, source code, asset desain, atau apapun produk digitalmu. Pembeli langsung dapet link download otomatis ke email setelah bayar.</p>
          <ul style="display:flex;flex-direction:column;gap:.4rem;font-size:.85rem;color:#374151;">
            <li style="display:flex;align-items:center;gap:.5rem;"><i data-lucide="check" style="width:1rem;height:1rem;color:#16a34a;"></i> Auto-delivery via email</li>
            <li style="display:flex;align-items:center;gap:.5rem;"><i data-lucide="check" style="width:1rem;height:1rem;color:#16a34a;"></i> Token download dengan limit & masa berlaku</li>
            <li style="display:flex;align-items:center;gap:.5rem;"><i data-lucide="check" style="width:1rem;height:1rem;color:#16a34a;"></i> Pembayaran instant via Midtrans</li>
          </ul>
        </div>
        <div style="display:flex;justify-content:center;">
          <div style="width:200px;background:#fff;border-radius:16px;padding:1rem;box-shadow:0 8px 32px rgba(22,163,74,.12);">
            <div style="height:130px;background:linear-gradient(135deg,#16a34a,#22c55e);border-radius:10px;display:flex;align-items:center;justify-content:center;color:#fff;margin-bottom:.65rem;">
              <i data-lucide="book-open" style="width:2.5rem;height:2.5rem;"></i>
            </div>
            <p style="font-weight:700;font-size:.84rem;color:#111827;margin-bottom:.25rem;">Ebook: 7 Habits</p>
            <p style="font-size:.75rem;color:#6b7280;margin-bottom:.65rem;">Pengembangan diri</p>
            <p style="font-weight:800;color:#15803d;font-size:1rem;">Rp 49.000</p>
            <button style="background:#16a34a;color:#fff;border:none;width:100%;padding:.5rem;border-radius:8px;font-size:.78rem;font-weight:700;margin-top:.65rem;display:flex;align-items:center;justify-content:center;gap:.3rem;">
              <i data-lucide="shopping-cart" style="width:.85rem;height:.85rem;"></i> Beli Sekarang
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ═══════════════════════════════════════
     TESTIMONI — MARQUEE
═══════════════════════════════════════ --}}
<section id="testimoni" style="background:#fafffe;padding:5rem 0;overflow:hidden;">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div style="text-align:center;margin-bottom:3rem;">
      <h2 style="font-family:'DM Serif Display',serif;font-size:clamp(1.75rem,4vw,2.5rem);color:#111827;line-height:1.2;margin-bottom:.65rem;">Apa Kata Mereka?</h2>
      <p style="font-size:1rem;color:#6b7280;max-width:560px;margin:0 auto;">Kreator dari berbagai bidang sudah memilih LapakDigital — gak perlu bayar 5+ tools terpisah lagi.</p>
    </div>
  </div>

  {{-- Marquee 1 — left to right --}}
  <div class="marquee-wrap">
    <div class="marquee-track marquee-ltr">
      @foreach(array_merge($testimonies, $testimonies) as $t)
      <div class="testimoni-card">
        <div style="display:flex;align-items:center;gap:.7rem;margin-bottom:.85rem;">
          <div style="width:42px;height:42px;border-radius:50%;background:linear-gradient(135deg,#16a34a,#22c55e);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.95rem;font-family:'DM Serif Display',serif;flex-shrink:0;">{{ strtoupper(substr($t['name'] ?? '?', 0, 1)) }}</div>
          <div style="min-width:0;">
            <p style="font-weight:700;font-size:.84rem;color:#111827;line-height:1.2;">{{ $t['name'] ?? '-' }}</p>
            <p style="font-size:.72rem;color:#9ca3af;">{{ $t['handle'] ?? '' }} @if(!empty($t['role']))· {{ $t['role'] }}@endif</p>
          </div>
        </div>
        <div style="display:flex;gap:.15rem;margin-bottom:.55rem;color:#fbbf24;">
          @for($i=0;$i<5;$i++)<i data-lucide="star" style="width:.85rem;height:.85rem;fill:currentColor;"></i>@endfor
        </div>
        <p style="font-size:.86rem;color:#4b5563;line-height:1.6;">"{{ $t['text'] ?? '' }}"</p>
      </div>
      @endforeach
    </div>
  </div>

  {{-- Marquee 2 — right to left (offset) --}}
  <div class="marquee-wrap" style="margin-top:1rem;">
    <div class="marquee-track marquee-rtl">
      @foreach(array_merge(array_reverse($testimonies), array_reverse($testimonies)) as $t)
      <div class="testimoni-card">
        <div style="display:flex;align-items:center;gap:.7rem;margin-bottom:.85rem;">
          <div style="width:42px;height:42px;border-radius:50%;background:linear-gradient(135deg,#22c55e,#16a34a);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.95rem;font-family:'DM Serif Display',serif;flex-shrink:0;">{{ strtoupper(substr($t['name'] ?? '?', 0, 1)) }}</div>
          <div style="min-width:0;">
            <p style="font-weight:700;font-size:.84rem;color:#111827;line-height:1.2;">{{ $t['name'] ?? '-' }}</p>
            <p style="font-size:.72rem;color:#9ca3af;">{{ $t['handle'] ?? '' }} @if(!empty($t['role']))· {{ $t['role'] }}@endif</p>
          </div>
        </div>
        <div style="display:flex;gap:.15rem;margin-bottom:.55rem;color:#fbbf24;">
          @for($i=0;$i<5;$i++)<i data-lucide="star" style="width:.85rem;height:.85rem;fill:currentColor;"></i>@endfor
        </div>
        <p style="font-size:.86rem;color:#4b5563;line-height:1.6;">"{{ $t['text'] ?? '' }}"</p>
      </div>
      @endforeach
    </div>
  </div>
</section>

<style>
.marquee-wrap{overflow:hidden;position:relative;mask-image:linear-gradient(to right,transparent 0%,black 6%,black 94%,transparent 100%);-webkit-mask-image:linear-gradient(to right,transparent 0%,black 6%,black 94%,transparent 100%);}
.marquee-track{display:flex;gap:1.25rem;width:max-content;}
.marquee-ltr{animation:marqueeLeft 50s linear infinite;}
.marquee-rtl{animation:marqueeRight 50s linear infinite;}
.marquee-wrap:hover .marquee-track{animation-play-state:paused;}
.testimoni-card{flex-shrink:0;width:340px;background:#fff;border:1px solid #e6f5ec;border-radius:18px;padding:1.5rem;}
@keyframes marqueeLeft{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}
@keyframes marqueeRight{0%{transform:translateX(-50%)}100%{transform:translateX(0)}}
</style>

{{-- ═══════════════════════════════════════
     BRANDING
═══════════════════════════════════════ --}}
<section style="background:#fff;padding:5rem 0;">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid md:grid-cols-2 gap-12 items-center">
      <div>
        <h2 style="font-family:'DM Serif Display',serif;font-size:clamp(1.75rem,4vw,2.5rem);color:#111827;line-height:1.2;margin-bottom:1rem;">Branding yang Pribadi</h2>
        <p style="font-size:1rem;color:#4b5563;line-height:1.7;margin-bottom:1.25rem;">Pilih username unik, atur tema warna, upload banner, dan bikin lapakmu kelihatan profesional. Bagikan satu link ke media sosialmu — semua produk, kontak, dan konten ada di situ.</p>
        <ul style="display:flex;flex-direction:column;gap:.55rem;margin-bottom:1.5rem;">
          <li style="display:flex;align-items:center;gap:.5rem;font-size:.92rem;color:#374151;"><i data-lucide="check-circle-2" style="width:1.05rem;height:1.05rem;color:#16a34a;"></i> URL khusus: lapakdigital.com/toko/<b>kamu</b></li>
          <li style="display:flex;align-items:center;gap:.5rem;font-size:.92rem;color:#374151;"><i data-lucide="check-circle-2" style="width:1.05rem;height:1.05rem;color:#16a34a;"></i> Tema warna fully kustomisasi</li>
          <li style="display:flex;align-items:center;gap:.5rem;font-size:.92rem;color:#374151;"><i data-lucide="check-circle-2" style="width:1.05rem;height:1.05rem;color:#16a34a;"></i> Background flat, gradient, atau gambar</li>
          <li style="display:flex;align-items:center;gap:.5rem;font-size:.92rem;color:#374151;"><i data-lucide="check-circle-2" style="width:1.05rem;height:1.05rem;color:#16a34a;"></i> Upload sampul, banner, & avatar custom</li>
        </ul>
        <a href="{{ route('register') }}" class="btn btn-primary btn-lg"><i data-lucide="rocket"></i> Buat Lapak Saya</a>
      </div>
      <div style="display:flex;justify-content:center;">
        <div style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);border-radius:24px;padding:2.5rem;border:1px solid #d1fae5;width:100%;max-width:380px;">
          <div style="background:#fff;border-radius:14px;padding:1rem;box-shadow:0 4px 14px rgba(22,163,74,.08);margin-bottom:1rem;">
            <div style="display:flex;align-items:center;gap:.5rem;font-size:.78rem;color:#9ca3af;border:1px solid #d1fae5;border-radius:8px;padding:.5rem .75rem;">
              <i data-lucide="lock" style="width:.85rem;height:.85rem;color:#16a34a;"></i>
              <span>lapakdigital.com/toko/<b style="color:#15803d;">kreatif.id</b></span>
            </div>
          </div>
          <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:.5rem;">
            @foreach(['#16a34a','#3b82f6','#a855f7','#f59e0b','#ec4899','#0f172a'] as $c)
            <div style="aspect-ratio:1;border-radius:10px;background:{{ $c }};"></div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ═══════════════════════════════════════
     CARA KERJA
═══════════════════════════════════════ --}}
<section id="cara-kerja" style="background:#fafffe;padding:5rem 0;">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div style="text-align:center;margin-bottom:3rem;">
      <h2 style="font-family:'DM Serif Display',serif;font-size:clamp(1.75rem,4vw,2.5rem);color:#111827;line-height:1.2;margin-bottom:.65rem;">Cara Kerja LapakDigital</h2>
      <p style="font-size:1rem;color:#6b7280;max-width:560px;margin:0 auto;">Empat langkah simpel dari nol sampai dapet penjualan pertamamu.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
      @foreach([
        ['user-plus','1','Daftar & Pilih Username','Buat akun gratis. Pilih username unik untuk URL lapakmu.'],
        ['layout','2','Atur Lapak & Upload Produk','Set tema, banner, deskripsi. Upload produk digital + atur harga.'],
        ['share-2','3','Bagikan Link','Sebar satu link ke Instagram, TikTok, WhatsApp — di mana saja.'],
        ['credit-card','4','Terima Pembayaran Otomatis','Pembeli bayar via Midtrans. File terkirim auto. Saldo masuk otomatis.'],
      ] as [$ic,$n,$tt,$dc])
      <div style="background:#fff;border:1.5px solid #e6f5ec;border-radius:16px;padding:1.5rem;transition:all .25s;position:relative;" class="card-hover">
        <div style="position:absolute;top:-14px;left:1.25rem;width:32px;height:32px;background:#16a34a;color:#fff;border-radius:10px;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:.95rem;font-family:'DM Serif Display',serif;">{{ $n }}</div>
        <div style="display:inline-flex;width:48px;height:48px;border-radius:12px;background:#dcfce7;color:#15803d;align-items:center;justify-content:center;margin-bottom:.85rem;margin-top:.5rem;">
          <i data-lucide="{{ $ic }}" style="width:1.4rem;height:1.4rem;"></i>
        </div>
        <h3 style="font-weight:700;font-size:1rem;color:#111827;margin-bottom:.5rem;">{{ $tt }}</h3>
        <p style="font-size:.85rem;color:#6b7280;line-height:1.55;">{{ $dc }}</p>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ═══════════════════════════════════════
     UNTUK SIAPA
═══════════════════════════════════════ --}}
<section style="background:#fff;padding:5rem 0;">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div style="text-align:center;margin-bottom:3rem;">
      <h2 style="font-family:'DM Serif Display',serif;font-size:clamp(1.75rem,4vw,2.5rem);color:#111827;line-height:1.2;margin-bottom:.65rem;">Bisa Dipakai Untuk Apa Saja?</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 max-w-5xl mx-auto">
      @foreach([
        ['book-open','Jual Produk Digital','Ebook, template, preset, desain, atau source code — apapun yang bisa di-download.'],
        ['graduation-cap','Kelas Online','Bagikan pengetahuanmu lewat video kelas atau materi belajar berbayar.'],
        ['heart','Terima Donasi','Buat penggemar yang ingin support karyamu lewat sekali bayar.'],
        ['link-2','Link Konsolidasi','Satu link untuk semua: Instagram, TikTok, YouTube, kontak, dan produk.'],
        ['message-square','Tanya Jawab','Tawarkan jawaban pertanyaan dari follower lewat teks, audio, atau video.'],
        ['palette','Custom Branding','Kustomisasi total tampilan toko sesuai brandingmu — gak terlihat generic.'],
      ] as [$ic,$tt,$dc])
      <div style="background:#fff;border:1px solid #e6f5ec;border-radius:16px;padding:1.5rem;transition:all .25s;" class="card-hover">
        <div style="width:48px;height:48px;background:#dcfce7;border-radius:12px;display:flex;align-items:center;justify-content:center;margin-bottom:.85rem;color:#15803d;">
          <i data-lucide="{{ $ic }}" style="width:1.4rem;height:1.4rem;"></i>
        </div>
        <h3 style="font-weight:700;font-size:1rem;color:#111827;margin-bottom:.4rem;">{{ $tt }}</h3>
        <p style="font-size:.85rem;color:#6b7280;line-height:1.55;">{{ $dc }}</p>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ═══════════════════════════════════════
     FAQ
═══════════════════════════════════════ --}}
<section id="faq" style="background:#fff;padding:5rem 0;">
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <div style="text-align:center;margin-bottom:2.5rem;">
      <h2 style="font-family:'DM Serif Display',serif;font-size:clamp(1.75rem,4vw,2.5rem);color:#111827;line-height:1.2;margin-bottom:.65rem;">Pertanyaan yang Sering Ditanya</h2>
      <p style="font-size:.95rem;color:#6b7280;">Ada pertanyaan lain? Silakan hubungi kami via WhatsApp.</p>
    </div>

    <div style="display:flex;flex-direction:column;gap:.75rem;">
      @foreach([
        ['Apakah benar-benar gratis?','Ya. Bikin akun, bikin lapak, dan upload produk gratis selamanya. Kami hanya ambil komisi kecil dari setiap transaksi sukses.'],
        ['Bagaimana cara saya menerima pembayaran?','Pembeli bayar via Midtrans (transfer bank, e-wallet, kartu kredit, dll). Setelah pembayaran sukses, dana masuk ke saldo lapakmu otomatis. Kamu bisa tarik kapan saja ke rekening pribadi.'],
        ['Apakah produk saya akan ke-list di marketplace?','Tidak. Lapakmu adalah halaman privat — orang hanya bisa melihat lapakmu kalau kamu kasih link-nya langsung. Kami bukan marketplace yang me-listing semua produk.'],
        ['File produk saya aman?','Sangat. File disimpan di storage privat. Pembeli hanya dapat link download bertoken yang berlaku 30 hari dengan limit 5x download. Tidak bisa di-share-kan.'],
        ['Berapa komisi yang diambil platform?','Komisi default 20% dari setiap transaksi sukses. Sisa 80% langsung masuk ke saldo seller.'],
      ] as $i => [$q,$a])
      <details style="background:#fafffe;border:1px solid #e6f5ec;border-radius:12px;padding:0;overflow:hidden;">
        <summary style="cursor:pointer;padding:1rem 1.25rem;font-weight:700;font-size:.92rem;color:#111827;display:flex;align-items:center;justify-content:space-between;list-style:none;">
          <span style="display:flex;align-items:center;gap:.5rem;"><i data-lucide="help-circle" style="width:1rem;height:1rem;color:#16a34a;"></i> {{ $q }}</span>
          <i data-lucide="chevron-down" style="width:1.1rem;height:1.1rem;color:#16a34a;"></i>
        </summary>
        <div style="padding:0 1.25rem 1rem;font-size:.86rem;color:#4b5563;line-height:1.7;">{{ $a }}</div>
      </details>
      @endforeach
    </div>
  </div>
</section>

{{-- ═══════════════════════════════════════
     FINAL CTA — BIG, ANIMATED, GRADIENT
═══════════════════════════════════════ --}}
<section style="padding:5rem 0;background:#fafffe;">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="cta-box">
      {{-- decorative blobs --}}
      <div class="cta-blob cta-blob-1"></div>
      <div class="cta-blob cta-blob-2"></div>
      <div class="cta-blob cta-blob-3"></div>

      {{-- floating icons decoration --}}
      <div class="cta-icon cta-icon-1"><i data-lucide="package" style="width:1.5rem;height:1.5rem;"></i></div>
      <div class="cta-icon cta-icon-2"><i data-lucide="zap" style="width:1.5rem;height:1.5rem;"></i></div>
      <div class="cta-icon cta-icon-3"><i data-lucide="heart" style="width:1.5rem;height:1.5rem;"></i></div>
      <div class="cta-icon cta-icon-4"><i data-lucide="star" style="width:1.5rem;height:1.5rem;"></i></div>
      <div class="cta-icon cta-icon-5"><i data-lucide="sparkles" style="width:1.5rem;height:1.5rem;"></i></div>

      <div class="cta-content">
        <div class="cta-badge">
          <i data-lucide="rocket" style="width:.85rem;height:.85rem;"></i>
          <span>Mulai Sekarang Juga</span>
        </div>
        <h2 class="cta-headline">Siap Bikin Lapak Digitalmu?</h2>
        <p class="cta-sub">Gabung dengan <b>{{ number_format($totalUsers) }}+ kreator</b> Indonesia yang udah pakai LapakDigital untuk monetisasi karya digital mereka — gratis selamanya.</p>

        {{-- highlight features --}}
        <div class="cta-features">
          <div class="cta-feature">
            <i data-lucide="check-circle-2" style="width:1.1rem;height:1.1rem;"></i>
            <span>Setup 30 detik</span>
          </div>
          <div class="cta-feature">
            <i data-lucide="check-circle-2" style="width:1.1rem;height:1.1rem;"></i>
            <span>Tanpa kartu kredit</span>
          </div>
          <div class="cta-feature">
            <i data-lucide="check-circle-2" style="width:1.1rem;height:1.1rem;"></i>
            <span>Pembayaran otomatis</span>
          </div>
          <div class="cta-feature">
            <i data-lucide="check-circle-2" style="width:1.1rem;height:1.1rem;"></i>
            <span>Komisi 80% buat seller</span>
          </div>
        </div>

        <div class="cta-buttons">
          <a href="{{ route('register') }}" class="cta-btn-primary">
            <i data-lucide="rocket"></i>
            <span>Buat Lapak Saya Sekarang</span>
            <i data-lucide="arrow-right" class="cta-btn-arrow"></i>
          </a>
          <a href="{{ route('home') }}#cara-kerja" class="cta-btn-secondary">
            <i data-lucide="play-circle"></i>
            <span>Lihat Cara Kerja</span>
          </a>
        </div>

        <p class="cta-tagline">
          <i data-lucide="shield-check" style="width:.95rem;height:.95rem;"></i>
          Aman dipakai · Dikelola di Indonesia · Support full Bahasa Indonesia
        </p>
      </div>
    </div>
  </div>
</section>

<style>
.cta-box{
  position:relative;
  border-radius:32px;
  padding:4rem 2rem;
  background:linear-gradient(135deg,#15803d 0%,#16a34a 35%,#22c55e 70%,#15803d 100%);
  background-size:300% 300%;
  animation:gradientShift 12s ease infinite;
  overflow:hidden;
  isolation:isolate;
  box-shadow:0 30px 60px -15px rgba(22,163,74,.4), 0 0 0 1px rgba(255,255,255,.05) inset;
}
@keyframes gradientShift{
  0%,100%{background-position:0% 50%}
  50%{background-position:100% 50%}
}
.cta-blob{position:absolute;border-radius:50%;filter:blur(60px);opacity:.4;z-index:-1;}
.cta-blob-1{top:-100px;left:-50px;width:300px;height:300px;background:#86efac;animation:blobMove1 15s ease-in-out infinite;}
.cta-blob-2{bottom:-80px;right:-50px;width:280px;height:280px;background:#bbf7d0;animation:blobMove2 18s ease-in-out infinite;}
.cta-blob-3{top:30%;left:50%;width:200px;height:200px;background:#dcfce7;animation:blobMove3 12s ease-in-out infinite;}
@keyframes blobMove1{0%,100%{transform:translate(0,0)}50%{transform:translate(40px,30px)}}
@keyframes blobMove2{0%,100%{transform:translate(0,0)}50%{transform:translate(-30px,-40px)}}
@keyframes blobMove3{0%,100%{transform:translate(-50%,-50%) scale(1)}50%{transform:translate(-50%,-50%) scale(1.2)}}

.cta-icon{position:absolute;background:rgba(255,255,255,.15);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);width:48px;height:48px;border-radius:14px;display:flex;align-items:center;justify-content:center;color:#fff;border:1px solid rgba(255,255,255,.2);}
.cta-icon-1{top:8%;left:5%;animation:iconFloat1 6s ease-in-out infinite;}
.cta-icon-2{top:15%;right:8%;animation:iconFloat2 7s ease-in-out infinite;}
.cta-icon-3{bottom:20%;left:8%;animation:iconFloat3 5.5s ease-in-out infinite;}
.cta-icon-4{bottom:12%;right:10%;animation:iconFloat4 6.5s ease-in-out infinite;}
.cta-icon-5{top:50%;right:3%;animation:iconFloat5 8s ease-in-out infinite;}
@keyframes iconFloat1{0%,100%{transform:translateY(0) rotate(0)}50%{transform:translateY(-15px) rotate(8deg)}}
@keyframes iconFloat2{0%,100%{transform:translateY(0) rotate(0)}50%{transform:translateY(15px) rotate(-8deg)}}
@keyframes iconFloat3{0%,100%{transform:translateY(0) rotate(0)}50%{transform:translateY(-12px) rotate(5deg)}}
@keyframes iconFloat4{0%,100%{transform:translateY(0) rotate(0)}50%{transform:translateY(12px) rotate(-5deg)}}
@keyframes iconFloat5{0%,100%{transform:translateY(0) scale(1)}50%{transform:translateY(-20px) scale(1.05)}}

@media(max-width:768px){
  .cta-icon{display:none;}
  .cta-box{padding:3rem 1.5rem;}
}

.cta-content{position:relative;z-index:2;text-align:center;max-width:760px;margin:0 auto;}
.cta-badge{display:inline-flex;align-items:center;gap:.4rem;padding:.4rem 1rem;background:rgba(255,255,255,.18);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,.25);border-radius:99px;color:#fff;font-size:.78rem;font-weight:600;margin-bottom:1.25rem;}
.cta-headline{font-family:'DM Serif Display',serif;font-size:clamp(1.75rem,5vw,3rem);color:#fff;line-height:1.15;margin-bottom:1rem;letter-spacing:-.01em;text-shadow:0 2px 20px rgba(0,0,0,.15);}
.cta-sub{font-size:clamp(.95rem,2vw,1.1rem);color:rgba(255,255,255,.95);max-width:600px;margin:0 auto 1.75rem;line-height:1.65;}
.cta-sub b{color:#fff;font-weight:700;}
.cta-features{display:flex;flex-wrap:wrap;justify-content:center;gap:1rem 1.5rem;margin-bottom:2.25rem;}
.cta-feature{display:inline-flex;align-items:center;gap:.4rem;color:#fff;font-size:.86rem;font-weight:500;}
.cta-feature [data-lucide]{color:#dcfce7;}
.cta-buttons{display:flex;flex-wrap:wrap;justify-content:center;gap:.75rem;margin-bottom:1.75rem;}
.cta-btn-primary{
  display:inline-flex;align-items:center;gap:.5rem;
  background:#fff;color:#15803d;
  padding:1rem 2rem;border-radius:14px;
  font-size:1rem;font-weight:700;text-decoration:none;
  box-shadow:0 12px 28px rgba(0,0,0,.18);
  transition:all .25s ease;
  position:relative;overflow:hidden;
}
.cta-btn-primary::before{
  content:"";position:absolute;inset:0;background:linear-gradient(120deg,transparent 30%,rgba(22,163,74,.15) 50%,transparent 70%);
  transform:translateX(-100%);transition:transform .6s;
}
.cta-btn-primary:hover{transform:translateY(-3px);box-shadow:0 18px 40px rgba(0,0,0,.25);}
.cta-btn-primary:hover::before{transform:translateX(100%);}
.cta-btn-primary [data-lucide]{width:1.05rem;height:1.05rem;}
.cta-btn-arrow{transition:transform .25s;}
.cta-btn-primary:hover .cta-btn-arrow{transform:translateX(4px);}

.cta-btn-secondary{
  display:inline-flex;align-items:center;gap:.5rem;
  background:rgba(255,255,255,.15);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);
  color:#fff;
  padding:1rem 1.75rem;border-radius:14px;
  font-size:.95rem;font-weight:600;text-decoration:none;
  border:1.5px solid rgba(255,255,255,.3);
  transition:all .2s;
}
.cta-btn-secondary:hover{background:rgba(255,255,255,.25);border-color:rgba(255,255,255,.5);}
.cta-btn-secondary [data-lucide]{width:1.1rem;height:1.1rem;}

.cta-tagline{display:inline-flex;align-items:center;gap:.4rem;font-size:.78rem;color:rgba(255,255,255,.85);font-weight:500;}
.cta-tagline [data-lucide]{color:#dcfce7;}
</style>

@endsection
