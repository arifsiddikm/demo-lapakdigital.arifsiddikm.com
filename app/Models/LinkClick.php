<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class LinkClick extends Model {
    protected $fillable = ['store_link_id','ip_address','user_agent','referer'];
    public function link() { return $this->belongsTo(StoreLink::class, 'store_link_id'); }
}
