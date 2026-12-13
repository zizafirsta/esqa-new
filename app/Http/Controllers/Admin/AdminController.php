<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\Shade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public const TABS = [
        'pesanan' => 'Pesanan',
        'ulasan' => 'Ulasan',
        'harga' => 'Harga & Promo',
        'stok' => 'Stok Shade',
        'pesan' => 'Pesan Masuk',
    ];

    public function index(Request $request)
    {
        $tab = array_key_exists($request->query('tab'), self::TABS) ? $request->query('tab') : 'pesanan';

        $stats = [
            'orders' => Order::count(),
            'processing' => Order::where('status', 'Diproses')->count(),
            'pending_reviews' => Review::where('approved', false)->count(),
            'low_stock' => Shade::where('stock', '<=', 5)->count(),
            'messages' => Message::count(),
        ];

        $data = match ($tab) {
            'pesanan' => ['orders' => Order::with('items')->latest()->get()],
            'ulasan' => ['reviews' => Review::with('product')->orderBy('approved')->latest()->get()],
            'harga' => ['products' => Product::orderBy('grp')->orderBy('name')->get()],
            'stok' => ['products' => Product::with('shades')->orderBy('grp')->orderBy('name')->get()],
            'pesan' => ['messages' => Message::latest()->get()],
        };

        return view('admin.dashboard', $data + ['tab' => $tab, 'tabs' => self::TABS, 'stats' => $stats]);
    }

    /** FR-ADM-02 */
    public function updateOrder(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(config('esqa.order_statuses'))],
            'payment_status' => ['required', Rule::in(config('esqa.payment_statuses'))],
            'tracking' => ['nullable', 'string', 'max:40'],
        ]);

        DB::transaction(function () use ($order, $data) {
            // Kembalikan stok bila admin membatalkan pesanan yang belum batal.
            if ($data['status'] === 'Dibatalkan' && $order->status !== 'Dibatalkan') {
                foreach ($order->items as $item) {
                    Shade::whereKey($item->shade_id)->increment('stock', $item->qty);
                }
            }
            $order->update($data);
        });

        return back()->with('success', "Pesanan {$order->number} diperbarui.");
    }

    /** FR-ADM-03 */
    public function approveReview(Review $review)
    {
        $review->update(['approved' => true]);

        return back()->with('success', 'Ulasan disetujui dan sekarang tampil di halaman produk.');
    }

    public function deleteReview(Review $review)
    {
        $review->delete();

        return back()->with('success', 'Ulasan dihapus.');
    }

    public function updatePrice(Request $request, Product $product)
    {
        $data = $request->validate([
            'price' => ['required', 'integer', 'min:1000'],
            'promo' => ['nullable', 'integer', 'min:0', 'lt:price'],
        ], ['promo.lt' => 'Harga promo harus lebih kecil dari harga normal.'], ['promo' => 'harga promo', 'price' => 'harga']);

        $product->update(['price' => $data['price'], 'promo' => $data['promo'] ?: null]);

        return back()->with('success', "Harga {$product->name} diperbarui.");
    }

    public function updateStock(Request $request, Shade $shade)
    {
        $data = $request->validate(['stock' => ['required', 'integer', 'min:0', 'max:9999']], [], ['stock' => 'stok']);
        $shade->update($data);

        return back()->with('success', "Stok {$shade->name} diperbarui.");
    }
}
