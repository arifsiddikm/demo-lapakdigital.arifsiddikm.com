<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id','category_id','name','slug','short_description','description',
        'price','discount_price','thumbnail','thumbnail_url_external',
        'gallery','file_path','file_name','file_type','file_size','demo_url',
        'status','is_featured','total_sales','rating','rating_count',
        'tags','sort_order',
    ];

    protected $casts = [
        'gallery'        => 'array',
        'tags'           => 'array',
        'is_featured'    => 'boolean',
        'price'          => 'decimal:2',
        'discount_price' => 'decimal:2',
    ];

    public function user()     { return $this->belongsTo(User::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function orders()   { return $this->hasMany(Order::class); }
    public function reviews()  { return $this->hasMany(ProductReview::class); }

    public function getEffectivePriceAttribute(): float
    {
        return (float)($this->discount_price ?? $this->price);
    }

    public function getDiscountPercentAttribute(): ?int
    {
        if (!$this->discount_price || $this->price <= 0) return null;
        return (int)round((($this->price - $this->discount_price) / $this->price) * 100);
    }

    /**
     * Smart thumbnail resolver:
     * 1. Kalau `thumbnail` field punya path uploaded → pakai itu
     * 2. Else kalau `thumbnail_url_external` ada (URL Unsplash dll) → pakai itu
     * 3. Else fallback ke placeholder default (Unsplash random by category name)
     */
    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail) {
            if (str_starts_with($this->thumbnail, 'http')) return $this->thumbnail;
            if (file_exists(storage_path('app/public/'.$this->thumbnail))) {
                return asset('storage/'.$this->thumbnail);
            }
        }
        if (!empty($this->thumbnail_url_external)) {
            return $this->thumbnail_url_external;
        }
        // Fallback: Unsplash placeholder by name keyword
        $kw = urlencode(strtolower(preg_replace('/[^a-zA-Z0-9 ]/','', $this->name ?? 'digital')));
        return "https://source.unsplash.com/640x360/?{$kw},digital,product";
    }

    public function getFileSizeHumanAttribute(): string
    {
        if (!$this->file_size) return '-';
        $units = ['B','KB','MB','GB'];
        $i = (int)floor(log($this->file_size, 1024));
        return round($this->file_size / pow(1024, $i), 2).' '.$units[$i];
    }

    public function scopePublished($q) { return $q->where('status','published'); }
    public function scopeFeatured($q)  { return $q->where('is_featured', true); }
}
