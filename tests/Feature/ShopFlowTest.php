<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\Shade;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopFlowTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_semua_halaman_utama_terbuka(): void
    {
        $product = Product::first();
        foreach (['/', '/shop', "/product/{$product->id}", '/shade-finder', '/cart', '/wishlist', '/orders', '/faq', '/about', '/gift-card', '/admin/login'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_katalog_8_produk_per_halaman(): void
    {
        $this->get('/shop')->assertViewHas('products', fn ($p) => $p->count() === 8 && $p->total() === Product::count());
    }

    public function test_pencarian_eyeshadow_hanya_memuat_eyeshadow(): void   // US-07
    {
        $this->get('/shop?q=eyeshadow')->assertViewHas('products', function ($p) {
            return $p->total() === 2 && $p->every(fn ($x) => $x->category === 'Eyeshadow');
        });
    }

    public function test_pencarian_kosong_menampilkan_3_alternatif(): void   // FR-CAT-05
    {
        $this->get('/shop?q=zzzz')->assertViewHas('alternatives', fn ($a) => $a->count() === 3);
    }

    public function test_riwayat_pencarian_maksimal_5(): void   // FR-CAT-03
    {
        foreach (['a1', 'a2', 'a3', 'a4', 'a5', 'a6'] as $q) {
            $this->get('/shop?q='.$q);
        }
        $this->assertSame(['a6', 'a5', 'a4', 'a3', 'a2'], session('search_history'));
    }

    public function test_halaman_produk_menampilkan_bpom_dummy_dan_ulasan(): void   // US-02, US-03
    {
        $product = Product::first();
        $this->get("/product/{$product->id}")
            ->assertSee($product->shades->firstWhere('stock', '>', 0)->bpom)
            ->assertSee('(dummy)')
            ->assertSee('Ulasan contoh')
            ->assertSee('Kandungan');
    }

    public function test_tambah_keranjang_ajax_dan_batas_10(): void   // FR-CART-01/02
    {
        $shade = Shade::where('stock', '>=', 20)->first();
        $this->postJson('/cart', ['shade_id' => $shade->id, 'qty' => 8])->assertOk()->assertJson(['ok' => true, 'count' => 8]);
        $this->postJson('/cart', ['shade_id' => $shade->id, 'qty' => 5])->assertOk()->assertJson(['count' => 10]);
        $this->postJson('/cart', ['shade_id' => $shade->id, 'qty' => 1])->assertStatus(422);
    }

    public function test_shade_habis_tidak_bisa_ditambahkan(): void   // FR-SHADE-03
    {
        $shade = Shade::where('stock', 0)->first();
        $this->postJson('/cart', ['shade_id' => $shade->id])->assertStatus(422);
    }

    public function test_checkout_tamu_membuat_pesanan_dan_mengurangi_stok(): void   // US-04, FR-CO-*
    {
        $shade = Shade::with('product')->where('stock', '>=', 5)->first();
        $stock = $shade->stock;
        $this->postJson('/cart', ['shade_id' => $shade->id, 'qty' => 2]);

        $res = $this->post('/checkout', $this->checkoutData(['voucher' => 'esqa10']));
        $order = Order::first();
        $res->assertRedirect("/order/{$order->number}");

        $this->assertMatchesRegularExpression('/^ESQA-\d{6}\d{4}$/', $order->number);
        $this->assertSame($stock - 2, $shade->fresh()->stock);
        $afterPromo = $shade->product->final_price * 2;
        $this->assertSame((int) round($afterPromo * 0.1), $order->discount);
        $this->get("/order/{$order->number}")->assertOk()->assertSee($order->number);
    }

    public function test_validasi_checkout_berbahasa_indonesia(): void   // FR-CO-02, NFR-07
    {
        $shade = Shade::where('stock', '>', 0)->first();
        $this->postJson('/cart', ['shade_id' => $shade->id]);
        $this->post('/checkout', $this->checkoutData(['phone' => '12345', 'postal' => '123', 'agree' => null]))
            ->assertSessionHasErrors(['phone', 'postal', 'agree']);
        $this->assertStringContainsString('Kode pos', session('errors')->first('postal'));
    }

    public function test_bayar_simulasi_dan_batal_mengembalikan_stok(): void   // FR-CO-07/08
    {
        $shade = Shade::where('stock', '>=', 5)->first();
        $stock = $shade->stock;
        $this->postJson('/cart', ['shade_id' => $shade->id, 'qty' => 3]);
        $this->post('/checkout', $this->checkoutData());
        $order = Order::first();

        $this->post("/order/{$order->number}/cancel");
        $this->assertSame('Dibatalkan', $order->fresh()->status);
        $this->assertSame($stock, $shade->fresh()->stock);

        $this->postJson('/cart', ['shade_id' => $shade->id, 'qty' => 1]);
        $this->post('/checkout', $this->checkoutData());
        $paid = Order::latest('id')->first();
        $this->post("/order/{$paid->number}/pay");
        $this->assertSame('Lunas (simulasi)', $paid->fresh()->payment_status);
        $this->post("/order/{$paid->number}/cancel");
        $this->assertSame('Diproses', $paid->fresh()->status);
    }

    public function test_pesanan_orang_lain_tidak_bisa_dibuka(): void   // NFR-06
    {
        $shade = Shade::where('stock', '>', 0)->first();
        $this->postJson('/cart', ['shade_id' => $shade->id]);
        $this->post('/checkout', $this->checkoutData());
        $number = Order::first()->number;
        $this->flushSession();
        $this->get("/order/{$number}")->assertNotFound();
    }

    public function test_ulasan_baru_menunggu_moderasi_dan_verified(): void   // US-10, FR-TRUST-04
    {
        $shade = Shade::with('product')->where('stock', '>', 0)->first();
        $this->postJson('/cart', ['shade_id' => $shade->id]);
        $this->post('/checkout', $this->checkoutData());

        $this->post("/product/{$shade->product_id}/reviews", [
            'reviewer' => 'Tester', 'shade_name' => $shade->name, 'rating' => 5, 'body' => 'Bagus sekali!',
        ])->assertSessionHasNoErrors();

        $review = Review::where('reviewer', 'Tester')->first();
        $this->assertFalse($review->approved);
        $this->assertTrue($review->verified);
        $this->get("/product/{$shade->product_id}")->assertDontSee('Bagus sekali!');

        $this->withSession(['is_admin' => true])->post("/admin/reviews/{$review->id}/approve");
        $this->get("/product/{$shade->product_id}")->assertSee('Bagus sekali!')->assertSee('Verified Purchase');
    }

    public function test_shade_finder_memberi_rekomendasi_dan_alasan(): void   // US-09
    {
        $this->get('/shade-finder?tone=medium&undertone=warm')
            ->assertOk()->assertSee('Warna dasar sesuai kulit');
        $this->post('/shade-finder/save', ['tone' => 'medium', 'undertone' => 'warm']);
        $this->assertSame(['tone' => 'medium', 'undertone' => 'warm'], session('shade_profile'));
    }

    public function test_admin_dilindungi_password(): void   // FR-ADM-01, NFR-05
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->post('/admin/login', ['password' => 'salah'])->assertSessionHasErrors('password');
        $this->post('/admin/login', ['password' => config('esqa.admin_password')])->assertRedirect('/admin');
        foreach (['pesanan', 'ulasan', 'harga', 'stok', 'pesan'] as $tab) {
            $this->get('/admin?tab='.$tab)->assertOk();
        }
    }

    public function test_widget_whatsapp_tidak_tampil_di_keranjang(): void   // FR-HELP-01
    {
        $this->get('/')->assertSee('wa-widget', false);
        $this->get('/cart')->assertDontSee('wa-widget', false);
    }

    private function checkoutData(array $override = []): array
    {
        return array_merge([
            'name' => 'Sinta Uji', 'email' => 'sinta@example.com', 'phone' => '081234567890',
            'address' => 'Jl. Melati No. 10 RT 02/RW 03', 'province' => 'Jawa Barat', 'city' => 'Bandung',
            'district' => 'Coblong', 'postal' => '40132', 'shipping' => 'reguler', 'payment_method' => 'va', 'agree' => '1',
        ], $override);
    }
}
