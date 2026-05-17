<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StoreLink extends Model
{
    protected $fillable = [
        'user_id','title','url','icon','type','thumbnail',
        'is_active','sort_order','click_count',
    ];
    protected $casts = ['is_active' => 'boolean'];

    public function user()   { return $this->belongsTo(User::class); }
    public function clicks() { return $this->hasMany(LinkClick::class); }

    public function getThumbnailUrlAttribute(): ?string
    {
        if ($this->thumbnail && file_exists(storage_path('app/public/'.$this->thumbnail))) {
            return asset('storage/'.$this->thumbnail);
        }
        return null;
    }

    // Return full URL (add https if missing)
    public function getFullUrlAttribute(): string
    {
        $url = $this->url;
        if ($this->type === 'whatsapp') {
            $num = preg_replace('/\D/','',$url);
            if (str_starts_with($num,'0')) $num = '62'.substr($num,1);
            return 'https://wa.me/'.$num;
        }
        if (!str_starts_with($url,'http://') && !str_starts_with($url,'https://')) {
            return 'https://'.$url;
        }
        return $url;
    }

    public static function typeIcon(string $type): string
    {
        return match($type) {
            'whatsapp'  => '💬',
            'instagram' => '📸',
            'youtube'   => '🎬',
            'tiktok'    => '🎵',
            'shopee'    => '🛍️',
            'tokopedia' => '🟢',
            'website'   => '🌐',
            'email'     => '✉️',
            'telegram'  => '✈️',
            default     => '🔗',
        };
    }
}
