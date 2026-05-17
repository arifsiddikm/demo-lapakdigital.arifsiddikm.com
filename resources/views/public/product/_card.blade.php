<a href="{{ route('store.product', [$product->user->username ?? '', $product->slug]) }}" class="product-card">
  <div style="position:relative;">
    <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}" loading="lazy">
    @if($product->discount_percent)
      <div style="position:absolute;top:.6rem;left:.6rem;">
        <span class="badge badge-red" style="font-size:.68rem;">-{{ $product->discount_percent }}%</span>
      </div>
    @endif
    @if($product->is_featured)
      <div style="position:absolute;top:.6rem;right:.6rem;">
        <span class="badge badge-yellow" style="font-size:.68rem;">⭐ Unggulan</span>
      </div>
    @endif
  </div>
  <div class="p-info">
    @if($product->category)
      <span class="badge badge-green" style="font-size:.65rem;margin-bottom:.4rem;display:inline-flex;">{{ $product->category->icon }} {{ $product->category->name }}</span>
    @endif
    <p class="p-title">{{ $product->name }}</p>
    <p class="p-seller mb-1.5">oleh {{ $product->user->effective_store_name ?? $product->user->name ?? 'Seller' }}</p>
    <div style="display:flex;align-items:center;gap:.5rem;flex-wrap:wrap;">
      <span class="p-price">Rp {{ number_format($product->effective_price, 0, ',', '.') }}</span>
      @if($product->discount_price)
        <span class="p-orig">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
      @endif
    </div>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:.5rem;">
      <span style="font-size:.72rem;color:#9ca3af;text-transform:uppercase;font-weight:600;">{{ $product->file_type ?? 'digital' }}</span>
      <span style="font-size:.72rem;color:#9ca3af;">{{ $product->total_sales }}x terjual</span>
    </div>
  </div>
</a>
