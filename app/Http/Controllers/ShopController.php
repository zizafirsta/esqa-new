<?php
namespace App\Http\Controllers;
use App\Models\{Product, Review, Order, OrderItem};
use Illuminate\Http\Request;

class ShopController extends Controller {
    function home() {
        return view('home', [
            'best' => Product::with('shades')->orderByDesc('sold')->take(4)->get(),
            'new' => Product::with('shades')->orderByDesc('released_at')->take(4)->get(),
            'reviews' => Review::with('product')->where('approved', 1)->latest()->take(3)->get(),
        ]);
    }
    function index(Request $r) {
        $q = Product::with('shades');
        if ($r->g) $q->where('grp', $r->g);
        if ($r->t) $q->where('category', $r->t);
        if ($s = trim((string) $r->q)) {
            $q->where(fn($w) => $w->where('name', 'like', "%$s%")->orWhere('category', 'like', "%$s%")->orWhere('grp', 'like', "%$s%"));
            session(['hist' => array_slice(array_values(array_unique([$s, ...session('hist', [])])), 0, 5)]);
        }
        if ($m = (int) $r->max) $q->whereRaw('price*(100-promo)/100 <= ?', [$m]);
        if ($r->tone) $q->whereHas('shades', fn($w) => $w->where('tone', $r->tone));
        match ($r->sort) {
            'best', 'pop' => $q->orderByDesc('sold'), 'new' => $q->orderByDesc('released_at'),
            'lo' => $q->orderByRaw('price*(100-promo)'), 'hi' => $q->orderByRaw('price*(100-promo) desc'),
            default => $q->orderBy('id'),
        };
        $total = (clone $q)->count();
        return view('shop', ['products' => $q->simplePaginate(8)->withQueryString(), 'total' => $total,
            'alt' => $total ? collect() : Product::with('shades')->take(3)->get(),
            'types' => Product::distinct()->pluck('category')]);
    }
    function show(Product $product, Request $r) {
        $product->load('shades');
        $shade = $product->shades->firstWhere('id', (int) $r->shade) ?? $product->shades->first();
        $all = $product->reviews()->where('approved', 1)->get();
        $rq = $product->reviews()->where('approved', 1);
        if ($r->rshade) $rq->where('shade_name', $r->rshade);
        if ($r->rrate) $rq->where('rating', (int) $r->rrate);
        match ($r->rsort) { 'high' => $rq->orderByDesc('rating'), 'low' => $rq->orderBy('rating'), default => $rq->latest() };
        $ids = array_values(array_unique([$product->id, ...session('recent', [])]));
        session(['recent' => array_slice($ids, 0, 6)]);
        return view('product', [
            'p' => $product, 'shade' => $shade, 'reviews' => $rq->get(), 'avg' => $all->avg('rating'), 'count' => $all->count(), 'dist' => $all->countBy('rating'),
            'related' => Product::with('shades')->where('grp', $product->grp)->where('id', '!=', $product->id)->take(4)->get(),
            'recent' => Product::with('shades')->whereIn('id', array_slice($ids, 1))->get(),
        ]);
    }
    function suggest(Request $r) {
        $s = trim((string) $r->q);
        return response()->json(Product::where('name', 'like', "%$s%")->orWhere('category', 'like', "%$s%")->limit(8)->pluck('name')->unique()->values());
    }
    function review(Request $r, Product $product) {
        $d = $r->validate(['reviewer' => 'required|max:40', 'shade_name' => 'required', 'rating' => 'required|integer|between:1,5', 'body' => 'required|min:5|max:500'], ['required' => 'Wajib diisi', 'min' => 'Terlalu pendek', 'max' => 'Terlalu panjang', 'between' => 'Rating 1–5', 'integer' => 'Tidak valid']);
        $ids = Order::whereIn('number', session('orders', []))->pluck('id');
        $verified = OrderItem::whereIn('order_id', $ids)->where('product_id', $product->id)->exists();
        $product->reviews()->create($d + ['verified' => $verified, 'approved' => false]);
        return back()->with('ok', 'Terima kasih! Ulasanmu menunggu moderasi admin.');
    }
}
