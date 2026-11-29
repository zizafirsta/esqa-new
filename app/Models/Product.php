<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Product extends Model {
    protected $guarded = [];
    protected $casts = ['released_at' => 'datetime', 'is_halal' => 'boolean', 'is_vegan' => 'boolean'];
    function shades() { return $this->hasMany(Shade::class); }
    function reviews() { return $this->hasMany(Review::class); }
    function getFinalPriceAttribute(): int { return (int) round($this->price * (100 - $this->promo) / 100); }
    function getInStockAttribute(): bool { return $this->shades->sum('stock') > 0; }
}
