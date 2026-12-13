<?php

namespace App\Http\Controllers;

use App\Models\Shade;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $lines = Cart::lines();
        $summary = Cart::summary($lines);

        return view('cart.index', compact('lines', 'summary'));
    }

    /** FR-CART-01: dipanggil via AJAX (fetch) – juga bekerja tanpa JS. */
    public function add(Request $request)
    {
        $data = $request->validate([
            'shade_id' => ['required', 'integer', 'exists:shades,id'],
            'qty' => ['nullable', 'integer', 'between:1,10'],
        ]);
        $shade = Shade::with('product')->findOrFail($data['shade_id']);

        if ($shade->stock < 1) {
            return $this->respond($request, false, "Shade {$shade->name} sedang habis.", 422);
        }

        $before = Cart::raw()[$shade->id] ?? 0;
        $now = Cart::add($shade, (int) ($data['qty'] ?? 1));

        if ($now === $before) {
            return $this->respond($request, false, 'Jumlah maksimal untuk shade ini sudah tercapai (maks. '.min(Cart::max(), $shade->stock).').', 422);
        }

        return $this->respond($request, true, "{$shade->product->name} – {$shade->name} ditambahkan ke keranjang.");
    }

    public function update(Request $request, int $shadeId)
    {
        $data = $request->validate(['qty' => ['required', 'integer', 'between:1,10']]);
        Cart::set($shadeId, (int) $data['qty']);

        return back()->with('success', 'Jumlah diperbarui.');
    }

    public function remove(int $shadeId)
    {
        Cart::remove($shadeId);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    private function respond(Request $request, bool $ok, string $message, int $status = 200)
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => $ok, 'message' => $message, 'count' => Cart::count()], $status);
        }

        return back()->with($ok ? 'success' : 'error', $message);
    }
}
