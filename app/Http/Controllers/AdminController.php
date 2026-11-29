<?php
namespace App\Http\Controllers;
use App\Models\{Message, Order, Product, Review, Shade};
use Illuminate\Http\Request;

class AdminController extends Controller {
    function login() { return view('admin.login'); }
    function auth(Request $r) {
        if (hash_equals((string) config('esqa.admin_password'), (string) $r->password)) { session(['admin' => true]); return redirect()->route('admin.index'); }
        return back()->with('err', 'Password salah');
    }
    function logout() { session()->forget('admin'); return redirect()->route('home'); }
    function index() {
        return view('admin.index', [
            'orders' => Order::latest()->take(20)->get(), 'revenue' => Order::where('status', '!=', 'Dibatalkan')->sum('total'),
            'pending' => Review::with('product')->where('approved', 0)->latest()->get(),
            'products' => Product::with('shades')->get(), 'messages' => Message::latest()->take(10)->get(),
        ]);
    }
    function order(Request $r, Order $order) {
        $d = $r->validate(['status' => 'required|in:Diproses,Dikirim,Selesai,Dibatalkan', 'payment_status' => 'required', 'tracking' => 'nullable|max:60']);
        $order->update($d);
        return back()->with('ok', 'Pesanan '.$order->number.' diperbarui');
    }
    function approve(Review $review) { $review->update(['approved' => true]); return back()->with('ok', 'Ulasan ditampilkan'); }
    function destroyReview(Review $review) { $review->delete(); return back()->with('ok', 'Ulasan dihapus'); }
    function shade(Request $r, Shade $shade) { $shade->update(['stock' => max(0, (int) $r->stock)]); return back()->with('ok', 'Stok diperbarui'); }
    function product(Request $r, Product $product) {
        $product->update(['price' => max(1000, (int) $r->price), 'promo' => min(90, max(0, (int) $r->promo))]);
        return back()->with('ok', 'Harga & promo diperbarui');
    }
}
