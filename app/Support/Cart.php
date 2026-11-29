<?php
namespace App\Support;
use App\Models\Shade;

class Cart {
    static function raw(): array { return session('cart', []); }
    static function count(): int { return array_sum(self::raw()); }
    static function add(int $id, int $q): void { $c = self::raw(); $c[$id] = min(10, ($c[$id] ?? 0) + $q); session(['cart' => $c]); }
    static function set(int $id, int $q): void { $c = self::raw(); $c[$id] = max(1, min(10, $q)); session(['cart' => $c]); }
    static function remove(int $id): void { $c = self::raw(); unset($c[$id]); session(['cart' => $c]); }
    static function clear(): void { session()->forget('cart'); }
    static function items() {
        $c = self::raw();
        return Shade::with('product')->whereIn('id', array_keys($c))->get()
            ->map(fn($s) => (object) ['shade' => $s, 'product' => $s->product, 'qty' => $c[$s->id]]);
    }
    static function quote($items, string $ship = 'reg', ?string $code = null): array {
        $sub = $items->sum(fn($i) => $i->product->price * $i->qty);
        $promo = $items->sum(fn($i) => ($i->product->price - $i->product->final_price) * $i->qty);
        $after = $sub - $promo;
        $vp = strtoupper(trim((string) $code)) === 'ESQA10' ? 10 : 0;
        $vd = (int) round($after * $vp / 100);
        $opt = config('esqa.shipping')[$ship] ?? config('esqa.shipping')['reg'];
        $cost = ($ship === 'reg' && $after - $vd >= 150000) ? 0 : $opt[1];
        return ['sub' => $sub, 'promo' => $promo, 'voucher_ok' => $vp > 0, 'voucher_disc' => $vd, 'ship' => $cost, 'total' => $after - $vd + $cost];
    }
}
