<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public const REVIEW_SORTS = [
        'terbaru' => 'Terbaru',
        'tertinggi' => 'Rating tertinggi',
        'terendah' => 'Rating terendah',
    ];

    public function show(Request $request, Product $product)
    {
        $product->load('shades')->loadCount(['approvedReviews as reviews_count'])
            ->loadAvg(['approvedReviews as rating_avg'], 'rating');

        $filters = $request->validate([
            'shade' => ['nullable', 'string', 'max:60'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'sort' => ['nullable', 'in:'.implode(',', array_keys(self::REVIEW_SORTS))],
        ]);
        $sort = $filters['sort'] ?? 'terbaru';

        $reviews = $product->approvedReviews()
            ->when(! empty($filters['shade']), fn ($q) => $q->where('shade_name', $filters['shade']))
            ->when(! empty($filters['rating']), fn ($q) => $q->where('rating', $filters['rating']))
            ->when($sort === 'tertinggi', fn ($q) => $q->orderByDesc('rating')->latest())
            ->when($sort === 'terendah', fn ($q) => $q->orderBy('rating')->latest())
            ->when($sort === 'terbaru', fn ($q) => $q->latest())
            ->get();

        // FR-REV-02: distribusi bintang 5 → 1.
        $distribution = $product->approvedReviews()
            ->selectRaw('rating, count(*) as total')->groupBy('rating')->pluck('total', 'rating');

        $profile = $request->session()->get('shade_profile');
        $selected = $product->shades->firstWhere('id', (int) $request->query('shade_id'))
            ?? ($profile ? $product->shades->first(fn ($s) => $s->tone === $profile['tone'] && $s->undertone === $profile['undertone'] && $s->stock > 0) : null)
            ?? $product->shades->firstWhere('stock', '>', 0)
            ?? $product->shades->first();

        $related = Product::with('shades')->withRating()
            ->where('grp', $product->grp)->where('id', '!=', $product->id)
            ->orderByDesc('sold')->take(4)->get();

        return view('product.show', [
            'product' => $product,
            'selected' => $selected,
            'reviews' => $reviews,
            'distribution' => $distribution,
            'filters' => $filters + ['sort' => $sort],
            'reviewSorts' => self::REVIEW_SORTS,
            'profile' => $profile,
            'inWishlist' => in_array($product->id, $request->session()->get('wishlist', [])),
            'related' => $related,
        ]);
    }

    /** FR-REV-01, FR-TRUST-04, FR-TRUST-05 */
    public function storeReview(Request $request, Product $product)
    {
        $data = $request->validateWithBag('review', [
            'reviewer' => ['required', 'string', 'max:40'],
            'shade_name' => ['required', 'string', Rule::in($product->shades()->pluck('name')->all())],
            'rating' => ['required', 'integer', 'between:1,5'],
            'body' => ['required', 'string', 'min:5', 'max:500'],
        ], [], [
            'reviewer' => 'nama',
            'shade_name' => 'shade',
            'body' => 'isi ulasan',
        ]);

        $orderNumbers = $request->session()->get('orders', []);
        $verified = Order::whereIn('number', $orderNumbers)
            ->where('status', '!=', 'Dibatalkan')
            ->whereHas('items', fn ($q) => $q->where('product_id', $product->id))
            ->exists();

        $product->reviews()->create($data + [
            'verified' => $verified,
            'approved' => false,
            'dummy' => false,
        ]);

        return redirect()->to(route('product.show', $product).'#ulasan')
            ->with('success', 'Terima kasih! Ulasanmu akan tampil setelah disetujui admin.');
    }
}
