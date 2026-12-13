<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Shade;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    /** FR-CO-01: checkout tamu tanpa login. */
    public function show()
    {
        $lines = Cart::lines();
        if ($lines->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Keranjangmu masih kosong.');
        }
        $summary = Cart::summary($lines, old('voucher'), old('shipping', 'reguler'));

        return view('checkout.index', compact('lines', 'summary'));
    }

    public function store(Request $request)
    {
        $lines = Cart::lines();
        if ($lines->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Keranjangmu masih kosong.');
        }

        // FR-CO-02: validasi server-side dengan pesan Bahasa Indonesia.
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['required', 'regex:/^(08\d{8,11}|\+628\d{8,11})$/'],
            'address' => ['required', 'string', 'min:10', 'max:255'],
            'province' => ['required', 'string', 'max:60'],
            'city' => ['required', 'string', 'max:60'],
            'district' => ['required', 'string', 'max:60'],
            'postal' => ['required', 'digits:5'],
            'shipping' => ['required', Rule::in(array_keys(config('esqa.shipping')))],
            'payment_method' => ['required', Rule::in(array_keys(config('esqa.payment_methods')))],
            'voucher' => ['nullable', 'string', 'max:20'],
            'agree' => ['accepted'],
        ], [
            'phone.regex' => 'Nomor telepon harus diawali 08 atau +62 dan berisi 10–13 digit.',
            'agree.accepted' => 'Centang persetujuan ketentuan belanja untuk melanjutkan.',
        ]);

        $voucher = trim((string) ($data['voucher'] ?? ''));
        if ($voucher !== '' && ! config('esqa.vouchers.'.strtoupper($voucher))) {
            throw ValidationException::withMessages(['voucher' => 'Kode voucher tidak berlaku. Coba ESQA10.']);
        }

        $summary = Cart::summary($lines, $voucher, $data['shipping']);

        // FR-CO-05, NFR-08: cek & kurangi stok dalam satu transaksi.
        $order = DB::transaction(function () use ($lines, $data, $summary) {
            foreach ($lines as $line) {
                $shade = Shade::whereKey($line->shade->id)->lockForUpdate()->first();
                if (! $shade || $shade->stock < $line->qty) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok {$line->product->name} – {$line->shade->name} tidak cukup (sisa ".($shade->stock ?? 0).'). Ubah jumlah di keranjang.',
                    ]);
                }
                $shade->decrement('stock', $line->qty);
            }

            $order = Order::create([
                'number' => $this->nextNumber(),
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'province' => $data['province'],
                'city' => $data['city'],
                'district' => $data['district'],
                'postal' => $data['postal'],
                'shipping' => $summary['shipping'],
                'shipping_cost' => $summary['shipping_cost'],
                'subtotal' => $summary['subtotal'],
                'promo_discount' => $summary['promo_discount'],
                'voucher' => $summary['voucher'],
                'discount' => $summary['voucher_discount'],
                'total' => $summary['total'],
                'payment_method' => $data['payment_method'],
                'payment_status' => 'Belum dibayar',
                'status' => 'Diproses',
            ]);

            foreach ($lines as $line) {
                $order->items()->create([
                    'product_id' => $line->product->id,
                    'shade_id' => $line->shade->id,
                    'product_name' => $line->product->name,
                    'shade_name' => $line->shade->name,
                    'price' => $line->final_price,
                    'qty' => $line->qty,
                ]);
                $line->product->increment('sold', $line->qty);
            }

            return $order;
        });

        Cart::clear();
        $request->session()->push('orders', $order->number);

        return redirect()->route('order.show', $order)
            ->with('success', "Pesanan {$order->number} berhasil dibuat. Selesaikan pembayaran di bawah ini.");
    }

    /** FR-CO-06: format ESQA-yymmdd#### (urut per hari). */
    private function nextNumber(): string
    {
        $prefix = 'ESQA-'.now()->format('ymd');
        $last = Order::where('number', 'like', $prefix.'%')->lockForUpdate()->orderByDesc('number')->value('number');
        $seq = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
