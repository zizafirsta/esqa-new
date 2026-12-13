# AGENT.md – Panduan untuk Developer & AI Agent

Dokumen ini untuk siapa pun (manusia atau AI coding agent) yang melanjutkan proyek **ESQA Cosmetics**. Baca bersama [`README.md`](README.md) (PRD) dan [`UX-SKILL.md`](UX-SKILL.md) (aturan UX).

## Konteks singkat
- Prototipe e-commerce kosmetik untuk tugas kuliah *Wireframe & Prototype*. **Bukan situs resmi ESQA.**
- Laravel 12 · PHP 8.2 · MySQL · Blade · CSS & JavaScript biasa · Vite 6. Tanpa Tailwind, tanpa framework JS.
- Tidak ada akun pelanggan: keranjang, wishlist, profil shade, riwayat pencarian, dan daftar pesanan disimpan di **session**.

## Perintah penting
| Tujuan | Perintah |
|---|---|
| Instal | `composer install && npm install` |
| Siapkan env | `cp .env.example .env && php artisan key:generate` |
| Database + data dummy | `php artisan migrate --seed` (reset: `php artisan migrate:fresh --seed`) |
| Jalankan | `npm run build` lalu `php artisan serve` (atau `npm run dev` di terminal lain) |
| Tes | `php artisan test` (SQLite in-memory, tidak menyentuh MySQL) |
| Format kode PHP | `./vendor/bin/pint` |

## Aturan wajib (jangan dilanggar)
1. **Bahasa Indonesia** untuk semua teks UI, pesan flash, dan pesan validasi (NFR-07). Tambahkan atribut baru di `lang/id/validation.php`.
2. **Data dummy selalu berlabel**: BPOM, Halal, Vegan → "(dummy)"; ulasan seed → "Ulasan contoh". Jangan pernah menampilkan klaim tanpa label (R1).
3. **Istilah & tombol konsisten** sesuai glosarium di `UX-SKILL.md` §3.1 (mis. "Tambah ke Keranjang", "Lanjut ke Checkout", "Buat Pesanan"). Satu tombol utama (`.btn-primary`) per bagian.
4. **Setiap layar punya tujuan**: tulis komentar Blade `{{-- Tujuan layar: … --}}` di atas konten, dan jangan menambah layar yang tidak ada di user flow tanpa memperbarui `UX-SKILL.md`.
5. **Ikon selalu dengan label teks** (US-06). Pakai `@include('partials.icon', ['name' => '…'])`.
6. **Harga tidak boleh tertutup**: widget WhatsApp tidak tampil di `cart`/`checkout`, dan JS memindahkannya bila menimpa elemen `.price*`, `.buy-box`, `.summary`, `.pay-box`.
7. **Aturan bisnis di `config/esqa.php`** (voucher, ongkir, batas qty, tone/undertone, tautan). Jangan hard-code angka di controller/view.
8. **Stok & pesanan selalu dalam transaksi DB** (`DB::transaction` + `lockForUpdate`) – NFR-08.
9. **Validasi di server** walaupun ada validasi/kalkulasi di JS (NFR-05). Total checkout selalu dihitung ulang oleh `App\Support\Cart::summary()`.
10. **Tema pink-putih** memakai variabel CSS di `resources/css/app.css` (`--pink-600` tombol, `--pink-700` teks aksen). Cek kontras ≥ 4,5:1 bila menambah warna.
11. Progressive enhancement: fitur harus tetap jalan tanpa JS (form biasa), JS hanya mempercepat.
12. Perbarui `CHANGELOG.md` di bagian *Unreleased* untuk setiap perubahan.

## Peta requirement → kode
| Requirement | Lokasi |
|---|---|
| FR-CAT-01–05 | `app/Http/Controllers/ShopController.php`, `resources/views/shop/index.blade.php` |
| FR-SHADE-01–03, US-01 | `resources/views/product/show.blade.php` (swatch), `resources/js/app.js` (§ Pilih shade) |
| FR-SHADE-04–06, US-09 | `app/Http/Controllers/ShadeFinderController.php`, `resources/views/shade-finder.blade.php`, `config/esqa.php` (`shade_finder`) |
| FR-TRUST-01–05 | `product/show.blade.php`, `ProductController@storeReview`, `database/seeders/*` |
| FR-REV-01–02 | `ProductController@show/storeReview` |
| FR-CART-01–03 | `app/Support/Cart.php`, `CartController`, `app.js` (§ AJAX keranjang) |
| FR-CO-01–08 | `CheckoutController`, `OrderController`, `Cart::summary()`, `app.js` (§ Ringkasan checkout) |
| FR-ADM-01–03 | `Admin/AdminAuthController`, `Admin/AdminController`, `Http/Middleware/AdminOnly`, `views/admin/*` |
| FR-HELP-01–03 | `layouts/app.blade.php` (widget, footer), `PageController` |
| NFR-01/02 | `resources/css/app.css` (breakpoint 800px, variabel warna) |
| NFR-05 | CSRF bawaan Laravel, `throttle:5,1` di login admin, middleware `admin` |
| NFR-06 | `OrderController::authorizeOrder()` – pesanan hanya bisa dibuka sesi pembuatnya |

## Kunci session
| Kunci | Isi |
|---|---|
| `cart` | `[shade_id => qty]` |
| `wishlist` | `[product_id, …]` |
| `orders` | `[nomor_pesanan, …]` |
| `search_history` | 5 kata kunci terakhir |
| `shade_profile` | `['tone' => …, 'undertone' => …]` |
| `is_admin` | `true` setelah login admin |

## Cara menambah sesuatu
- **Produk/shade dummy baru** → `database/seeders/ProductSeeder.php` (BPOM dibuat otomatis), lalu `migrate:fresh --seed`.
- **Voucher baru** → `config/esqa.php` → `vouchers` (`'KODE' => ['label' => …, 'percent' => …]`). Perbarui teks di README §13 & FAQ.
- **Halaman baru** → rute di `routes/web.php`, view `@extends('layouts.app')` dengan breadcrumb, tujuan layar, satu aksi utama; tambahkan ke sitemap & wireframe di `UX-SKILL.md`; tambahkan tes di `tests/Feature`.
- **Kolom DB baru** → buat migrasi baru (jangan mengubah migrasi lama setelah dibagikan), perbarui README §11.

## Sebelum menyerahkan perubahan
- [ ] `php artisan test` lulus
- [ ] `npm run build` sukses
- [ ] Cek di lebar 360px dan 1366px (DevTools)
- [ ] Teks baru berbahasa Indonesia & sesuai glosarium
- [ ] `CHANGELOG.md` diperbarui
