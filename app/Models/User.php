<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name','username','email','password','role','phone','avatar','bio',
        'whatsapp','store_name','store_description','store_banner','store_theme',
        'theme_settings','social_links','is_active','store_is_open',
        'total_sales','rating',
    ];

    protected $hidden = ['password','remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
            'store_is_open'     => 'boolean',
            'social_links'      => 'array',
            'theme_settings'    => 'array',
        ];
    }

    // ---- Relations ----
    public function products()      { return $this->hasMany(Product::class); }
    public function orders()        { return $this->hasMany(Order::class); }
    public function sales()         { return $this->hasMany(Order::class, 'seller_id'); }
    public function sellerBalance() { return $this->hasOne(SellerBalance::class); }
    public function withdrawals()   { return $this->hasMany(Withdrawal::class); }
    public function reviews()       { return $this->hasMany(ProductReview::class); }
    public function storeViews()    { return $this->hasMany(StoreView::class); }
    public function storeLinks()    { return $this->hasMany(StoreLink::class)->orderBy('sort_order'); }

    // ---- Roles ----
    public function isAdmin():  bool { return $this->role === 'admin'; }
    public function isSeller(): bool { return $this->role !== 'admin'; }
    public function isBuyer():  bool { return $this->role !== 'admin'; }

    // ---- Accessors ----
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar && str_starts_with($this->avatar, 'http')) return $this->avatar;
        if ($this->avatar && file_exists(storage_path('app/public/'.$this->avatar))) {
            return asset('storage/'.$this->avatar);
        }
        $name = urlencode(substr($this->name, 0, 2));
        return "https://ui-avatars.com/api/?name={$name}&background=16a34a&color=fff&size=128&bold=true";
    }

    public function getStoreBannerUrlAttribute(): string
    {
        if ($this->store_banner && str_starts_with($this->store_banner, 'http')) return $this->store_banner;
        if ($this->store_banner && file_exists(storage_path('app/public/'.$this->store_banner))) {
            return asset('storage/'.$this->store_banner);
        }
        return '';
    }

    public function getStoreUrlAttribute(): string
    {
        return route('store.show', $this->username);
    }

    public function getEffectiveStoreNameAttribute(): string
    {
        return $this->store_name ?: $this->name . "'s Lapak";
    }

    public function getPublishedProductsCountAttribute(): int
    {
        return $this->products()->where('status','published')->count();
    }

    /**
     * Theme settings dengan default value.
     * Default: warna hijau, font DM Sans, background flat hijau muda.
     */
    public function getThemeAttribute(): array
    {
        $defaults = [
            'primary_color' => '#16a34a',
            'accent_color'  => '#22c55e',
            'text_color'    => '#111827',
            'font_family'   => 'DM Sans',
            'bg_type'       => 'flat',          // flat | gradient | image
            'bg_color'      => '#f0fdf4',
            'bg_color_2'    => '#dcfce7',       // for gradient
            'bg_image'      => null,
            'bg_opacity'    => 0.5,             // for image overlay
            'card_style'    => 'rounded',       // rounded | flat | shadow
            'button_style'  => 'rounded',       // rounded | pill | square
        ];
        return array_merge($defaults, (array) ($this->theme_settings ?? []));
    }

    /**
     * Generate CSS variables dari theme settings.
     * Dipakai di public store page untuk inject style dinamis.
     */
    public function getThemeCssAttribute(): string
    {
        $t = $this->theme;

        $bgImageUrl = '';
        if (!empty($t['bg_image'])) {
            if (str_starts_with($t['bg_image'], 'http')) $bgImageUrl = $t['bg_image'];
            elseif (file_exists(storage_path('app/public/'.$t['bg_image']))) {
                $bgImageUrl = asset('storage/'.$t['bg_image']);
            }
        }

        // Generate background CSS
        $bg = match ($t['bg_type']) {
            'gradient' => 'linear-gradient(135deg,'.$t['bg_color'].' 0%,'.$t['bg_color_2'].' 100%)',
            'image'    => $bgImageUrl ? "url('{$bgImageUrl}') center/cover" : $t['bg_color'],
            default    => $t['bg_color'],
        };

        $rad = match ($t['button_style']) {
            'pill'   => '999px',
            'square' => '4px',
            default  => '12px',
        };
        $cardRad = match ($t['card_style']) {
            'flat'   => '0',
            'shadow' => '20px',
            default  => '16px',
        };
        $opacity = max(0, min(1, (float) $t['bg_opacity']));

        return implode(';', [
            "--brand: {$t['primary_color']}",
            "--brand-light: {$t['accent_color']}",
            "--text: {$t['text_color']}",
            "--font: '{$t['font_family']}', sans-serif",
            "--btn-radius: {$rad}",
            "--card-radius: {$cardRad}",
            "--bg-overlay-opacity: ".(1 - $opacity),
        ]);
    }

    public function getThemeBackgroundCssAttribute(): string
    {
        $t = $this->theme;
        if ($t['bg_type'] === 'gradient') {
            return 'background:linear-gradient(135deg,'.$t['bg_color'].' 0%,'.$t['bg_color_2'].' 100%);';
        }
        if ($t['bg_type'] === 'image') {
            $url = '';
            if (!empty($t['bg_image'])) {
                if (str_starts_with($t['bg_image'], 'http')) $url = $t['bg_image'];
                elseif (file_exists(storage_path('app/public/'.$t['bg_image']))) {
                    $url = asset('storage/'.$t['bg_image']);
                }
            }
            if ($url) return "background:url('{$url}') center/cover fixed;";
        }
        return 'background:'.$t['bg_color'].';';
    }

    // ---- Helpers ----
    public static function generateUsername(string $name): string
    {
        $base = Str::slug($name);
        if (!$base) $base = 'user';
        $username = $base;
        $i = 1;
        while (static::where('username', $username)->exists()) {
            $username = $base . $i++;
        }
        return $username;
    }
}
