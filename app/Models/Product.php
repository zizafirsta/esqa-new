<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'is_halal' => 'boolean',
        'is_vegan' => 'boolean',
        'released_at' => 'date',
    ];

    public function shades(): HasMany
    {
        return $this->hasMany(Shade::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('approved', true);
    }

    /** Harga yang dibayar pembeli (promo bila ada). */
    public function getFinalPriceAttribute(): int
    {
        return $this->hasPromo() ? (int) $this->promo : (int) $this->price;
    }

    public function hasPromo(): bool
    {
        return $this->promo !== null && $this->promo > 0 && $this->promo < $this->price;
    }

    public function getDiscountPercentAttribute(): int
    {
        return $this->hasPromo() ? (int) round(100 - ($this->promo / $this->price * 100)) : 0;
    }

    public function getTotalStockAttribute(): int
    {
        return (int) $this->shades->sum('stock');
    }

    /** Tambahkan rata-rata rating dan jumlah ulasan yang sudah disetujui. */
    public function scopeWithRating(Builder $query): Builder
    {
        return $query
            ->withCount(['reviews as reviews_count' => fn ($q) => $q->where('approved', true)])
            ->withAvg(['reviews as rating_avg' => fn ($q) => $q->where('approved', true)], 'rating');
    }
}
