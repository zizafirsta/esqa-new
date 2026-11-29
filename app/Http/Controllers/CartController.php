<?php
namespace App\Http\Controllers;
use App\Models\{Product, Shade};
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller {
    private function reply(Request $r, string $msg, bool $ok = true, array $extra = []) {
        if ($r->expectsJson()) return response()->json(['ok' => $ok, 'msg' => $msg, 'cart' => Cart::count(), 'wish' => count(session('wish', []))] + $extra, $ok ? 200 : 422);
        return back()->with($ok ? 'ok' : 'err', $msg);
    }
    function index() {
        $items = Cart::items();
        return view('cart', ['items' => $items, 'q' => Cart::quote($items)]);
    }
    function add(Request $r) {
        $s = Shade::with('product')->findOrFail((int) $r->shade_id);
        $qty = max(1, (int) $r->qty);
        if ($s->stock < $qty + (Cart::raw()[$s->id] ?? 0)) return $this->reply($r, 'Stok shade '.$s->name.' tidak mencukupi', false);
        Cart::add($s->id, $qty);
        return $this->reply($r, $s->product->name.' – '.$s->name.' masuk keranjang');
    }
    function update(Request $r) {
        $s = Shade::findOrFail((int) $r->shade_id);
        Cart::set($s->id, min((int) $r->qty, max(1, $s->stock)));
        return back();
    }
    function remove(Request $r) { Cart::remove((int) $r->shade_id); return back()->with('ok', 'Produk dihapus dari keranjang'); }
    function wishlist() {
        return view('wishlist', ['products' => Product::with('shades')->whereIn('id', session('wish', []))->get()]);
    }
    function toggleWish(Request $r, Product $product) {
        $w = session('wish', []); $on = !in_array($product->id, $w);
        session(['wish' => $on ? [...$w, $product->id] : array_values(array_diff($w, [$product->id]))]);
        return $this->reply($r, $on ? 'Ditambahkan ke wishlist' : 'Dihapus dari wishlist', true, ['on' => $on]);
    }
}
