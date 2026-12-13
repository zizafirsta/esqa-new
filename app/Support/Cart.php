<?php

namespace App\Support;

use App\Models\Shade;
use Illuminate\Support\Collection;

/**
 * Keranjang berbasis session (tanpa login).
 * Disimpan sebagai [shade_id => qty]. Satu baris = satu shade.
 */
class Cart
{
    private const KEY = 'cart';

    public static function raw(): array
    {
        return session(self::KEY, []);
    }

    public static function max(): int
    {
        return (int) config('esqa.max_qty_per_shade', 10);
    }

    /** Tambah qty; hasil dibatasi 1–10 dan tidak melebihi stok (FR-CART-02). */
    public static function add(Shade $shade, int $qty): int
    {
        $cart = self::raw();
        $current = $cart[$shade->id] ?? 0;
        $new = min($current + max(1, $qty), self::max(), $shade->stock);
        $cart[$shade->id] = $new;
        session([self::KEY => $cart]);

        return $new;
    }

    public static function set(int $shadeId, int $qty): void
    {
        $cart = self::raw();
        if (! isset($cart[$shadeId])) {
            return;
        }
        $shade = Shade::find($shadeId);
        $limit = $shade ? min(self::max(), $shade->stock) : self::max();
        $cart[$shadeId] = max(1, min($qty, max(1, $limit)));
        session([self::KEY => $cart]);
    }

    public static function remove(int $shadeId): void
    {
        $cart = self::raw();
        unset($cart[$shadeId]);
        session([self::KEY => $cart]);
    }

    public static function clear(): void
    {
        session()->forget(self::KEY);
    }

    public static function count(): int
    {
        return (int) array_sum(self::raw());
    }

    /** Baris keranjang lengkap dengan data produk dan shade. */
    public static function lines(): Collection
    {
        $raw = self::raw();
        if (! $raw) {
            return collect();
        }
        $shades = Shade::with('product')->whereIn('id', array_keys($raw))->get()->keyBy('id');

        return collect($raw)
            ->filter(fn ($qty, $id) => $shades->has($id))
            ->map(function ($qty, $id) use ($shades) {
                $shade = $shades[$id];
                $product = $shade->product;

                return (object) [
                    'shade' => $shade,
                    'product' => $product,
                    'qty' => (int) $qty,
                    'unit_price' => (int) $product->price,
                    'final_price' => (int) $product->final_price,
                    'line_total' => (int) $product->final_price * (int) $qty,
                    'max_qty' => max(1, min(self::max(), $shade->stock)),
                ];
            })->values();
    }

    /**
     * Hitung ringkasan belanja (FR-CO-03, FR-CO-04).
     * Urutan: subtotal (harga normal) − promo − voucher + ongkir = total.
     */
    public static function summary(Collection $lines, ?string $voucher = null, string $shipping = 'reguler'): array
    {
        $subtotal = $lines->sum(fn ($l) => $l->unit_price * $l->qty);
        $afterPromo = $lines->sum('line_total');
        $promoDiscount = $subtotal - $afterPromo;

        $voucherCode = $voucher ? strtoupper(trim($voucher)) : null;
        $voucherData = $voucherCode ? config("esqa.vouchers.$voucherCode") : null;
        $voucherDiscount = $voucherData ? (int) round($afterPromo * $voucherData['percent'] / 100) : 0;

        $afterDiscount = $afterPromo - $voucherDiscount;
        $shippingCost = (int) config("esqa.shipping.$shipping.cost", 0);
        if ($shipping === 'reguler' && $afterDiscount >= config('esqa.free_shipping_min')) {
            $shippingCost = 0;
        }
        if ($lines->isEmpty()) {
            $shippingCost = 0;
        }

        return [
            'subtotal' => (int) $subtotal,
            'promo_discount' => (int) $promoDiscount,
            'voucher' => $voucherData ? $voucherCode : null,
            'voucher_discount' => (int) $voucherDiscount,
            'shipping' => $shipping,
            'shipping_cost' => $shippingCost,
            'total' => (int) ($afterDiscount + $shippingCost),
        ];
    }
}
