<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;

class HomeController extends Controller
{
    public function index()
    {
        $bestSellers = Product::with('shades')->withRating()->orderByDesc('sold')->take(4)->get();
        $newest = Product::with('shades')->withRating()->orderByDesc('released_at')->take(4)->get();
        $reviews = Review::with('product')->where('approved', true)->latest()->take(3)->get();
        $groups = Product::selectRaw('grp, count(*) as total')->groupBy('grp')->pluck('total', 'grp');

        return view('home', compact('bestSellers', 'newest', 'reviews', 'groups'));
    }
}
