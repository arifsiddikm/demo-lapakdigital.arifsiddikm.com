<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_code','user_id','product_id','seller_id','buyer_name','buyer_email',
        'buyer_phone','price','total','status','payment_method','snap_token',
        'transaction_id','notes','paid_at','expired_at','download_token',
        'download_count','download_limit','download_expired_at',
    ];

    protected $casts = [
        'paid_at'             => 'datetime',
        'expired_at'          => 'datetime',
        'download_expired_at' => 'datetime',
        'price'               => 'decimal:2',
        'total'               => 'decimal:2',
    ];

    public function user()    { return $this->belongsTo(User::class); }
    public function seller()  { return $this->belongsTo(User::class, 'seller_id'); }
    public function product() { return $this->belongsTo(Product::class); }
    public function logs()    { return $this->hasMany(PaymentLog::class); }
    public function review()  { return $this->hasOne(ProductReview::class); }

    public function isPaid():    bool { return $this->status === 'paid'; }
    public function isPending(): bool { return $this->status === 'pending'; }

    public function canDownload(): bool
    {
        if (!$this->isPaid()) return false;
        if ($this->download_count >= $this->download_limit) return false;
        if ($this->download_expired_at && $this->download_expired_at->isPast()) return false;
        return true;
    }

    public static function generateOrderCode(): string
    {
        // Format: LAPAKDIGITAL-YYYYMMDD-RAND6 (e.g. LAPAKDIGITAL-20260503-A7K3PM)
        // Selalu unique walau retry/concurrent — gak rely on max ID.
        $prefix = config('midtrans.order_prefix', 'LAPAKDIGITAL');
        do {
            $code = $prefix . '-' . now()->format('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(6));
        } while (static::where('order_code', $code)->exists());
        return $code;
    }
}
