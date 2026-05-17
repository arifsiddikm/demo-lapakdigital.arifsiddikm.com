<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Banner extends Model {
    protected $fillable = ['title','image','url','is_active','sort_order'];
    public function getImageUrlAttribute(): string {
        return $this->image ? asset('storage/'.$this->image) : '';
    }
}
