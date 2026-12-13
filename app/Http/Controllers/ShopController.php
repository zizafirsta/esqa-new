<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public const SORTS = [
        'terlaris' => 'Terlaris',
        'terpopuler' => 'Terpopuler (ulasan)',
        'terbaru' => 'Terbaru',
        'harga_naik' => 'Harga terendah',
        'harga_turun' => 'Harga tertinggi',
    ];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:60'],
            'grp' => ['nullable', 'string', 'max:30'],
            'category' => ['nullable', 'string', 'max:60'],
            'max_price' => ['nullable', 'integer', 'min:0'],
            'tone' => ['nullable', 'in:light,medium,tan,deep'],
            'sort' => ['nullable', 'in:'.implode(',', array_keys(self::SORTS))],
        ]);

        $q = trim($filters['q'] ?? '');
        if ($q !== '') {
            $this->rememberSearch($request, $q);
        }

        $query = Product::with('shades')->withRating();

        // FR-CAT-02: cocokkan nama, kategori (jenis), dan grup.
        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                    ->orWhere('category', 'like', "%{$q}%")
                    ->orWhere('grp', 'like', "%{$q}%");
            });
        }
        if (! empty($filters['grp'])) {
            $query->where('grp', $filters['grp']);
        }
        if (! empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }
        if (! empty($filters['max_price'])) {
            $query->whereRaw('COALESCE(promo, price) <= ?', [(int) $filters['max_price']]);
        }
        if (! empty($filters['tone'])) {
            $query->whereHas('shades', fn ($s) => $s->where('tone', $filters['tone']));
        }

        $sort = $filters['sort'] ?? 'terlaris';
        match ($sort) {
            'terpopuler' => $query->orderByDesc('reviews_count')->orderByDesc('rating_avg'),
            'terbaru' => $query->orderByDesc('released_at'),
            'harga_naik' => $query->orderByRaw('COALESCE(promo, price) asc'),
            'harga_turun' => $query->orderByRaw('COALESCE(promo, price) desc'),
            default => $query->orderByDesc('sold'),
        };

        $products = $query->paginate(config('esqa.per_page'))->withQueryString();

        // FR-CAT-05: hasil kosong → 3 produk alternatif.
        $alternatives = $products->isEmpty()
            ? Product::with('shades')->withRating()->orderByDesc('sold')->take(3)->get()
            : collect();

        $groups = Product::query()->distinct()->orderBy('grp')->pluck('grp');
        $categories = Product::query()
            ->when(! empty($filters['grp']), fn ($w) => $w->where('grp', $filters['grp']))
            ->distinct()->orderBy('category')->pluck('category');

        return view('shop.index', [
            'products' => $products,
            'alternatives' => $alternatives,
            'groups' => $groups,
            'categories' => $categories,
            'filters' => $filters + ['q' => $q, 'sort' => $sort],
            'sorts' => self::SORTS,
            'history' => $request->session()->get('search_history', []),
        ]);
    }

    public function clearHistory(Request $request)
    {
        $request->session()->forget('search_history');

        return back()->with('success', 'Riwayat pencarian dihapus.');
    }

    /** FR-CAT-03: simpan 5 pencarian terakhir (unik, terbaru di depan). */
    private function rememberSearch(Request $request, string $q): void
    {
        $history = collect($request->session()->get('search_history', []))
            ->reject(fn ($h) => mb_strtolower($h) === mb_strtolower($q))
            ->prepend($q)
            ->take(config('esqa.search_history_limit'))
            ->values()->all();
        $request->session()->put('search_history', $history);
    }
}
