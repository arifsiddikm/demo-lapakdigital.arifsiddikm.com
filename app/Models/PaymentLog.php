<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PaymentLog extends Model {
    protected $fillable = ['order_id','transaction_status','payment_type','raw_payload'];
    protected $casts    = ['raw_payload'=>'array'];
    public function order() { return $this->belongsTo(Order::class); }
}
