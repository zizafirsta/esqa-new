<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shade extends Model
{
    protected $guarded = ['id'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getToneLabelAttribute(): string
    {
        return config("esqa.tones.{$this->tone}.label", ucfirst($this->tone));
    }

    public function getUndertoneLabelAttribute(): string
    {
        return config("esqa.undertones.{$this->undertone}.label", ucfirst($this->undertone));
    }
}
