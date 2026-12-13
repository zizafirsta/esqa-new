<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $guarded = ['id'];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getRouteKeyName(): string
    {
        return 'number';
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'Lunas (simulasi)';
    }

    /** FR-CO-08: batal hanya saat Diproses dan belum dibayar. */
    public function canCancel(): bool
    {
        return $this->status === 'Diproses' && ! $this->isPaid();
    }

    public function canPay(): bool
    {
        return $this->status !== 'Dibatalkan' && ! $this->isPaid();
    }

    public function getShippingLabelAttribute(): string
    {
        return config("esqa.shipping.{$this->shipping}.label", $this->shipping);
    }

    public function getPaymentLabelAttribute(): string
    {
        return config("esqa.payment_methods.{$this->payment_method}", $this->payment_method);
    }
}
