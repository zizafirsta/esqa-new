<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Shade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /** FR-08: daftar pesanan milik sesi ini (tanpa akun). */
    public function index(Request $request)
    {
        $numbers = $request->session()->get('orders', []);
        $orders = Order::withCount('items')->whereIn('number', $numbers)->latest()->get();

        return view('orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order)
    {
        $this->authorizeOrder($request, $order);
        $order->load('items');

        return view('orders.show', compact('order'));
    }

    /** FR-CO-07: pembayaran simulasi. */
    public function pay(Request $request, Order $order)
    {
        $this->authorizeOrder($request, $order);
        if (! $order->canPay()) {
            return back()->with('error', 'Pesanan ini tidak dapat dibayar.');
        }
        $order->update(['payment_status' => 'Lunas (simulasi)']);

        return back()->with('success', 'Pembayaran berhasil (simulasi). Pesananmu segera diproses.');
    }

    /** FR-CO-08: batal hanya saat Diproses & belum dibayar; stok dikembalikan. */
    public function cancel(Request $request, Order $order)
    {
        $this->authorizeOrder($request, $order);
        if (! $order->canCancel()) {
            return back()->with('error', 'Pesanan hanya bisa dibatalkan saat berstatus Diproses dan belum dibayar.');
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                Shade::whereKey($item->shade_id)->increment('stock', $item->qty);
            }
            $order->update(['status' => 'Dibatalkan']);
        });

        return back()->with('success', 'Pesanan dibatalkan dan stok dikembalikan.');
    }

    /** NFR-06: pesanan hanya bisa dibuka oleh sesi pembuatnya (atau admin). */
    private function authorizeOrder(Request $request, Order $order): void
    {
        $mine = in_array($order->number, $request->session()->get('orders', []), true);
        abort_unless($mine || $request->session()->get('is_admin'), 404);
    }
}
