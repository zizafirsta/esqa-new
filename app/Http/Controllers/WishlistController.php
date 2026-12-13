<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $ids = $request->session()->get('wishlist', []);
        $products = Product::with('shades')->withRating()->whereIn('id', $ids)->get();

        return view('wishlist', compact('products'));
    }

    public function toggle(Request $request, Product $product)
    {
        $ids = collect($request->session()->get('wishlist', []));
        if ($ids->contains($product->id)) {
            $ids = $ids->reject(fn ($id) => $id === $product->id);
            $message = 'Dihapus dari wishlist.';
        } else {
            $ids->push($product->id);
            $message = 'Disimpan ke wishlist.';
        }
        $request->session()->put('wishlist', $ids->values()->all());

        return back()->with('success', $message);
    }
}
