{{-- Seller card: banner → avatar overlap → info --}}
<a href="{{ route('store.show', $seller->username) }}"
   style="display:block;text-decoration:none;background:#fff;border:1px solid #e6f5ec;border-radius:16px;overflow:hidden;transition:all .25s;"
   onmouseover="this.style.boxShadow='0 6px 24px rgba(22,163,74,.12)';this.style.transform='translateY(-2px)';this.style.borderColor='#86efac';"
   onmouseout="this.style.boxShadow='none';this.style.transform='translateY(0)';this.style.borderColor='#e6f5ec';">

  {{-- Banner (atas) --}}
  <div style="height:60px;background:linear-gradient(135deg,#15803d,#22c55e);position:relative;overflow:hidden;flex-shrink:0;">
    @if($seller->store_banner)
      <img src="{{ $seller->store_banner_url }}" style="width:100%;height:100%;object-fit:cover;opacity:.65;display:block;" alt="">
    @endif
  </div>

  {{-- Body: avatar overlap + info --}}
  <div style="padding:0 .875rem .875rem;text-align:center;">
    {{-- Avatar — margin-top negatif supaya overlap dari banner --}}
    <div style="margin-top:-1.5rem;margin-bottom:.5rem;">
      <img src="{{ $seller->avatar_url }}"
           style="width:48px;height:48px;border-radius:50%;object-fit:cover;border:2.5px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,.12);display:inline-block;"
           alt="{{ $seller->name }}">
    </div>

    <p style="font-weight:700;font-size:.82rem;color:#111827;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-bottom:.15rem;">{{ $seller->effective_store_name }}</p>
    <p style="font-size:.7rem;color:#9ca3af;margin-bottom:.5rem;">&#64;{{ $seller->username }}</p>
    <div style="display:flex;justify-content:center;gap:.75rem;font-size:.7rem;color:#6b7280;margin-bottom:.625rem;">
      <span>📦 {{ $seller->products_count }}</span>
      <span>🛒 {{ $seller->total_sales }}x</span>
    </div>
    <span style="display:inline-block;padding:.2rem .65rem;background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0;border-radius:7px;font-size:.72rem;font-weight:600;">Kunjungi →</span>
  </div>
</a>
