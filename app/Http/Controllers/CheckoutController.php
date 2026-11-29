<?php
namespace App\Http\Controllers;
use App\Models\Order;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller {
    const MSG = ['required' => 'Wajib diisi', 'email' => 'Format email belum benar', 'regex' => 'Format belum benar', 'min' => 'Terlalu singkat', 'max' => 'Terlalu panjang', 'digits' => 'Harus :digits digit', 'accepted' => 'Setujui ketentuan untuk melanjutkan', 'in' => 'Pilihan tidak valid'];
    function show() {
        $items = Cart::items();
        if ($items->isEmpty()) return redirect()->route('cart')->with('err', 'Keranjang masih kosong');
        return view('checkout', ['items' => $items, 'q' => Cart::quote($items)]);
    }
    function quote(Request $r) {
        return response()->json(Cart::quote(Cart::items(), (string) $r->shipping, $r->voucher));
    }
    function store(Request $r) {
        $d = $r->validate([
            'name' => 'required|min:3|max:80', 'email' => 'required|email', 'phone' => ['required', 'regex:/^(\+62|0)\d{8,13}$/'],
            'address' => 'required|min:8', 'province' => 'required', 'city' => 'required', 'district' => 'required', 'postal' => 'required|digits:5',
            'shipping' => 'required|in:reg,exp', 'payment_method' => 'required|in:Transfer Bank,E-Wallet', 'tc' => 'accepted',
        ], self::MSG);
        $items = Cart::items();
        if ($items->isEmpty()) return redirect()->route('cart');
        $q = Cart::quote($items, $d['shipping'], $r->voucher);
        $order = DB::transaction(function () use ($d, $items, $q, $r) {
            foreach ($items as $i) {
                if ($i->shade->fresh()->stock < $i->qty) abort(422, 'Stok '.$i->product->name.' ('.$i->shade->name.') tidak mencukupi');
            }
            $o = Order::create([
                'number' => 'ESQA-'.date('ymd').random_int(1000, 9999), 'name' => $d['name'], 'email' => $d['email'], 'phone' => $d['phone'],
                'address' => $d['address'], 'province' => $d['province'], 'city' => $d['city'], 'district' => $d['district'], 'postal' => $d['postal'],
                'shipping' => config('esqa.shipping')[$d['shipping']][0], 'shipping_cost' => $q['ship'], 'voucher' => $q['voucher_ok'] ? strtoupper($r->voucher) : null,
                'discount' => $q['voucher_disc'], 'total' => $q['total'], 'payment_method' => $d['payment_method'],
            ]);
            foreach ($items as $i) {
                $o->items()->create(['product_id' => $i->product->id, 'shade_id' => $i->shade->id, 'product_name' => $i->product->name,
                    'shade_name' => $i->shade->name, 'price' => $i->product->final_price, 'qty' => $i->qty]);
                $i->shade->decrement('stock', $i->qty);
                $i->product->increment('sold', $i->qty);
            }
            return $o;
        });
        Cart::clear();
        session(['orders' => [...session('orders', []), $order->number]]);
        return redirect()->route('order.show', $order->number)->with('ok', 'Pesanan berhasil dibuat!');
    }
    function order(string $number) {
        abort_unless(in_array($number, session('orders', [])) || session('admin'), 403, 'Pesanan hanya dapat dilihat di perangkat yang membuatnya');
        return view('order', ['o' => Order::with('items')->where('number', $number)->firstOrFail()]);
    }
    function orders() { return view('orders', ['orders' => Order::whereIn('number', session('orders', []))->latest()->get()]); }
    function pay(string $number) {
        $o = Order::where('number', $number)->whereIn('number', session('orders', []))->firstOrFail();
        if ($o->status !== 'Dibatalkan') $o->update(['payment_status' => 'Lunas (simulasi)']);
        return back()->with('ok', 'Pembayaran disimulasikan berhasil');
    }
    function cancel(string $number) {
        $o = Order::with('items')->where('number', $number)->whereIn('number', session('orders', []))->firstOrFail();
        if ($o->status === 'Diproses' && str_starts_with($o->payment_status, 'Menunggu')) {
            foreach ($o->items as $i) \App\Models\Shade::where('id', $i->shade_id)->increment('stock', $i->qty);
            $o->update(['status' => 'Dibatalkan']);
            return back()->with('ok', 'Pesanan dibatalkan');
        }
        return back()->with('err', 'Pesanan ini tidak dapat dibatalkan');
    }
}
