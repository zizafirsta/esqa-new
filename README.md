# ESQA Cosmetics – Product Requirements Document (PRD)

> **Status:** v1 (Draft untuk build) · **Versi kode:** 0.1.0
> **Stack:** Laravel 12 · PHP 8.2 · MySQL · Blade · Vite 6
> **Tujuan produk:** Situs e-commerce resmi kosmetik ESQA yang membantu calon pembeli memilih shade yang cocok dan membeli dengan yakin, lewat informasi produk tepercaya, ulasan, dan checkout sederhana.

> ⚠️ **Prototipe tugas kuliah (Wireframe & Prototype).** Bukan situs resmi ESQA. Seluruh data produk, harga, nomor BPOM, status halal/vegan, dan ulasan awal adalah **dummy** dan diberi label di antarmuka.

**Dokumen pendamping**

| Dokumen | Isi |
|---|---|
| [`UX-SKILL.md`](UX-SKILL.md) | Panduan UX lengkap: kebutuhan UX → user flow → struktur informasi → wireframe per layar → skenario uji prototipe |
| [`AGENT.md`](AGENT.md) | Panduan untuk developer / AI agent yang melanjutkan proyek |
| [`CHANGELOG.md`](CHANGELOG.md) | Riwayat perubahan |
| [`docs/prompt-log.md`](docs/prompt-log.md) | Log prompt pembuatan proyek |
| [`docs/screenshots/`](docs/screenshots) | Tangkapan layar prototipe (desktop 1366px & HP 360px) |

---

## Daftar Isi
1. [Latar Belakang](#1-latar-belakang)
2. [Tujuan dan Metrik Sukses](#2-tujuan-dan-metrik-sukses)
3. [Target Pengguna (Persona)](#3-target-pengguna-persona)
4. [User Journey](#4-user-journey)
5. [Ruang Lingkup](#5-ruang-lingkup)
6. [Daftar Fitur dan Prioritas](#6-daftar-fitur-dan-prioritas)
7. [Functional Requirements](#7-functional-requirements)
8. [User Stories dan Acceptance Criteria](#8-user-stories-dan-acceptance-criteria)
9. [Non-Functional Requirements](#9-non-functional-requirements)
10. [Sitemap dan Alur Halaman](#10-sitemap-dan-alur-halaman)
11. [Model Data](#11-model-data)
12. [Tech Stack](#12-tech-stack)
13. [Asumsi dan Batasan](#13-asumsi-dan-batasan)
14. [Risiko](#14-risiko)
15. [Cara Menjalankan Lokal](#15-cara-menjalankan-lokal)
16. [Link Deployment](#16-link-deployment)
17. [Roadmap](#17-roadmap)
18. [Struktur Repo](#18-struktur-repo)
19. [Status Implementasi](#19-status-implementasi)

---

## 1. Latar Belakang

Hasil wawancara 5 responden (U1–U5) menunjukkan tiga masalah utama pada web resmi ESQA:

| # | Masalah | Bukti wawancara |
|---|---|---|
| M1 | **Kepercayaan informasi produk rendah.** Tidak ada review di web resmi; izin BPOM/halal tidak terlihat jelas. | U2, U4 ("web official ini ga ada review… ragu"), U5 ("kayanya ga belanja di sini karena ga ada review") |
| M2 | **Sulit memilih shade.** Nama shade kecil, gambar shade tidak konsisten, tidak ada panduan undertone/skintone. | U1, U3, U5 |
| M3 | **Hambatan checkout.** T&C panjang, wajib login, widget WhatsApp menutupi harga, alur bayar kurang jelas, harga kurang menonjol. | U1, U4, U5 |

**Masalah pendukung:** ikon kategori tidak terlihat bisa diklik (U1), pencarian kurang terlihat (U1), hasil pencarian tidak sesuai kategori (U3), teks berbahasa Inggris (U5), tampilan kurang nyaman di HP (U2, U4).

## 2. Tujuan dan Metrik Sukses

| ID | Tujuan | Metrik | Target (uji prototipe) |
|---|---|---|---|
| G1 | Meningkatkan kepercayaan | Produk dengan BPOM + kandungan + ulasan tampil di halaman produk | 100% produk |
| G2 | Mempercepat pemilihan shade | Waktu menemukan shade cocok (Shade Finder atau swatch) | ≤ 60 detik |
| G3 | Memudahkan checkout | Tingkat penyelesaian checkout pada uji tugas | ≥ 80% responden |
| G4 | Waktu checkout | Dari keranjang sampai nomor pesanan | ≤ 3 menit |
| G5 | Mendorong ulasan | Pembeli dapat mengirim ulasan per shade | Form ulasan tersedia di semua produk |

## 3. Target Pengguna (Persona)

| ID | Ringkasan | Kebutuhan utama |
|---|---|---|
| U1 | Belanja online (harga murah), cek review TikTok/teman, pakai HP | Ikon jelas bisa diklik, pencarian kontras, harga/promo jelas, review seperti Shopee, alternatif ke marketplace |
| U2 | Belanja di Shopee, cek toko terpercaya, pakai HP | Info kualitas dan izin/standar, tampilan nyaman di HP, cara bertanya produk |
| U3 | Belanja offline, pertimbangkan harga, kurang paham istilah makeup | Hasil pencarian sesuai kategori, gambar/shade konsisten, web fungsional |
| U4 | Belanja di Shopee, fokus shade dan harga | Review di halaman produk, add to cart cepat, harga tidak tertutup, responsif |
| U5 | Belanja karena diskon, pakai laptop | Review asli, BPOM, shade cocok skintone/undertone, teks shade jelas, bahasa Indonesia, pembayaran mudah |

## 4. User Journey

| Tahap | Aktivitas | Titik sakit | Peluang |
|---|---|---|---|
| Before | Tahu ESQA dari teman/TikTok, cek review di TikTok/Shopee | Web resmi tidak punya bukti sosial | Tampilkan ulasan dan info BPOM sejak halaman awal |
| During | Cari produk, pilih shade, add to cart, checkout | Ikon tidak terbaca, shade sulit dipilih, T&C panjang, harga tertutup | Navigasi berlabel, swatch + nama shade besar, ketentuan ringkas, harga selalu terlihat |
| After | Bayar, lacak pesanan, beri ulasan | Alur bayar kurang jelas | Halaman pesanan dengan status, resi, dan form ulasan |

**Moment of Truth (MOT):** saat pengguna di halaman produk memutuskan *"shade ini cocok dan produknya terpercaya?"*. Jika tidak yakin, pengguna pindah ke Shopee/Tokopedia/Lazada (U2, U4, U5).

## 5. Ruang Lingkup

**In scope**
- Katalog produk, pencarian + saran, filter, dan pengurutan
- Halaman produk dengan swatch shade, info BPOM/halal/vegan (berlabel dummy), kandungan, ulasan
- Shade Finder (warna kulit + undertone)
- Keranjang, wishlist, checkout tamu (tanpa login), voucher, ongkir, pembayaran simulasi
- Riwayat pesanan per sesi, batal pesanan, ulasan dengan moderasi
- Panel admin sederhana (pesanan, moderasi ulasan, harga/promo, stok shade, pesan masuk)
- Halaman FAQ, About, E-Gift Card (tampilan), kontak/newsletter, widget WhatsApp

**Out of scope**
- Register/login pelanggan, payment gateway asli, tracking kurir nyata
- Tambah/hapus produk dari admin, upload foto ulasan
- Multi-bahasa penuh
- Hosting/deployment (proyek dijalankan lokal)

## 6. Daftar Fitur dan Prioritas

| ID | Fitur | Deskripsi | Prioritas |
|---|---|---|---|
| F-01 | Katalog & Pencarian | Grid produk, filter kategori/jenis/harga/warna kulit, sort, pencarian + riwayat saran | P1 |
| F-02 | Halaman Produk | Detail, harga + promo, stok per shade, info kepercayaan | P1 |
| F-03 | Swatch Shade | Pilih shade dengan swatch warna, nama shade, tone, undertone, BPOM per shade | P1 |
| F-04 | Ulasan | Daftar ulasan, rating, filter per shade, kirim ulasan, moderasi admin, badge Verified | P1 |
| F-05 | Keranjang | Tambah/ubah jumlah/hapus, maks 10 per shade | P1 |
| F-06 | Checkout Tamu | Form alamat, pengiriman, pembayaran, voucher, ringkasan | P1 |
| F-07 | Shade Finder | Rekomendasi shade dari warna kulit + undertone | P2 |
| F-08 | Pesanan | Daftar pesanan, detail, bayar simulasi, batal | P2 |
| F-09 | Wishlist | Simpan produk favorit (sesi) | P3 |
| F-10 | Admin | Login password, kelola pesanan, ulasan, harga/promo, stok | P2 |
| F-11 | Halaman Bantuan | FAQ, About, E-Gift Card, kontak/newsletter | P3 |
| F-12 | Widget WhatsApp & link marketplace | Chat admin dan tautan Shopee resmi | P2 |

## 7. Functional Requirements

### Modul Katalog (CAT)
- **FR-CAT-01:** Sistem menampilkan 8 produk per halaman dengan pagination.
- **FR-CAT-02:** Pencarian mencocokkan nama, kategori, dan grup produk.
- **FR-CAT-03:** Riwayat 5 pencarian terakhir muncul sebagai saran.
- **FR-CAT-04:** Filter: kategori (grup), jenis, harga maksimum, warna kulit; sort: terlaris, terpopuler, terbaru, harga naik/turun.
- **FR-CAT-05:** Jika hasil kosong, tampilkan 3 produk alternatif.

### Modul Produk & Shade (SHADE)
- **FR-SHADE-01:** Halaman produk menampilkan nama shade terpilih, tone, undertone, dan stok.
- **FR-SHADE-02:** Mengganti swatch memperbarui nama, stok, BPOM, dan warna pratinjau tanpa reload.
- **FR-SHADE-03:** Shade stok 0 ditandai "habis" dan tombol Add to Cart nonaktif.
- **FR-SHADE-04:** Shade Finder menerima tone (light/medium/tan/deep) dan undertone (warm/cool/neutral), lalu menampilkan shade yang cocok beserta alasan.
- **FR-SHADE-05:** Jika tidak ada yang cocok, tampilkan shade dengan tone sama dan undertone berbeda.
- **FR-SHADE-06:** Pengguna dapat menyimpan hasil shade di sesi.

### Modul Kepercayaan (TRUST)
- **FR-TRUST-01:** Tiap shade menampilkan nomor BPOM; data dummy diberi label "(dummy)".
- **FR-TRUST-02:** Badge Halal/Vegan hanya tampil bila `is_halal`/`is_vegan` aktif dan diberi label "(dummy)".
- **FR-TRUST-03:** Halaman produk menampilkan kandungan, manfaat, cara pakai, isi bersih.
- **FR-TRUST-04:** Ulasan seed berlabel "Ulasan contoh"; ulasan dari pembeli dengan pesanan produk tersebut berlabel "Verified Purchase".
- **FR-TRUST-05:** Ulasan baru tampil setelah disetujui admin.

### Modul Ulasan (REV)
- **FR-REV-01:** Form: nama (maks 40), shade, rating 1–5, isi (5–500 karakter).
- **FR-REV-02:** Ringkasan rating dan distribusi bintang; filter per shade dan rating; urut terbaru/tertinggi/terendah.

### Modul Keranjang (CART)
- **FR-CART-01:** Tambah ke keranjang via AJAX dengan toast konfirmasi dan badge jumlah.
- **FR-CART-02:** Jumlah per shade dibatasi 1–10.
- **FR-CART-03:** Ubah jumlah dan hapus item.

### Modul Checkout (CO)
- **FR-CO-01:** Checkout tanpa login.
- **FR-CO-02:** Validasi: nama, email, telepon (08…/+62…), alamat, provinsi, kota, kecamatan, kode pos 5 digit, pengiriman, pembayaran, persetujuan ketentuan; pesan error berbahasa Indonesia.
- **FR-CO-03:** Ringkasan menghitung subtotal, promo, voucher (ESQA10 = 10%), ongkir, total secara dinamis.
- **FR-CO-04:** Ongkir reguler Rp15.000, express Rp30.000; reguler gratis jika total setelah diskon ≥ Rp150.000.
- **FR-CO-05:** Cek stok dalam transaksi database; stok berkurang saat pesanan dibuat.
- **FR-CO-06:** Nomor pesanan format `ESQA-yymmdd####`.
- **FR-CO-07:** Pembayaran simulasi (tombol bayar → status "Lunas (simulasi)").
- **FR-CO-08:** Pembatalan hanya saat status Diproses dan belum dibayar; stok dikembalikan.

### Modul Admin (ADM)
- **FR-ADM-01:** Login dengan password dari `.env` (`ADMIN_PASSWORD`).
- **FR-ADM-02:** Ubah status pesanan (Diproses/Dikirim/Selesai/Dibatalkan), status bayar, resi.
- **FR-ADM-03:** Setujui/hapus ulasan; ubah harga dan promo; ubah stok shade; lihat pesan masuk.

### Modul Bantuan (HELP)
- **FR-HELP-01:** Widget WhatsApp tampil di semua halaman kecuali keranjang dan checkout.
- **FR-HELP-02:** Footer memuat tautan Shopee, Instagram, TikTok resmi.
- **FR-HELP-03:** Newsletter menyimpan email ke tabel `messages`.

## 8. User Stories dan Acceptance Criteria

| ID | User story | Acceptance criteria |
|---|---|---|
| US-01 (U5) | Sebagai pembeli, saya ingin melihat nama shade dengan jelas agar bisa memilih tanpa salah. | Nama shade terpilih tampil di dekat swatch; berubah saat swatch diklik tanpa reload; ukuran font ≥ 18px |
| US-02 (U2, U4, U5) | Sebagai pembeli, saya ingin melihat BPOM dan kandungan agar yakin produk aman. | Setiap halaman produk menampilkan BPOM shade terpilih, kandungan, dan label dummy |
| US-03 (U4, U5) | Sebagai pembeli, saya ingin membaca ulasan agar yakin shade cocok. | Halaman produk menampilkan rata-rata rating, jumlah ulasan, dan filter per shade |
| US-04 (U4) | Sebagai pembeli, saya ingin checkout tanpa login agar cepat. | Checkout selesai tanpa membuat akun; nomor pesanan tampil di akhir |
| US-05 (U4) | Sebagai pembeli, saya ingin harga tidak tertutup elemen lain. | Widget WhatsApp tidak menutupi harga pada lebar 360px dan 1366px |
| US-06 (U1) | Sebagai pembeli, saya ingin tahu ikon/menu bisa diklik. | Semua ikon navigasi punya label teks; pencarian punya border kontras |
| US-07 (U3) | Sebagai pembeli, saya ingin hasil pencarian sesuai kategori. | Pencarian "eyeshadow" hanya memuat produk berkategori/nama eyeshadow |
| US-08 (U1) | Sebagai pembeli, saya ingin alternatif jika produk habis. | Shade habis menampilkan label dan tautan marketplace resmi |
| US-09 (U5) | Sebagai pembeli, saya ingin tahu shade cocok dengan skintone saya. | Shade Finder menampilkan rekomendasi + alasan dalam ≤ 2 langkah |
| US-10 (admin) | Sebagai admin, saya ingin moderasi ulasan agar tidak ada ulasan sembarangan. | Ulasan baru tidak tampil sebelum disetujui |

## 9. Non-Functional Requirements

| ID | Kategori | Persyaratan |
|---|---|---|
| NFR-01 | Responsif | Layout nyaman di 360px (HP) hingga 1366px (laptop); breakpoint 800px |
| NFR-02 | Kontras | Teks vs latar minimal rasio 4,5:1 |
| NFR-03 | Performa | Lighthouse Performance ≥ 80 (build lokal) |
| NFR-04 | Aksesibilitas | Lighthouse Accessibility ≥ 90; elemen interaktif berlabel |
| NFR-05 | Keamanan | CSRF aktif, validasi input server-side, admin dilindungi middleware, password admin di `.env` |
| NFR-06 | Privasi | Data pembeli hanya untuk pesanan; tidak ada pelacak pihak ketiga selain font |
| NFR-07 | Bahasa | Pesan UI dan error dalam Bahasa Indonesia |
| NFR-08 | Integritas data | Pembuatan pesanan dalam transaksi DB |

## 10. Sitemap dan Alur Halaman

```
/ (Home) ──► /shop ──► /product/{id} ──► /cart ──► /checkout ──► /order/{no}
   │            ▲            │                                        │
   ├─► /shade-finder ───────┘                                        └─► /orders
   ├─► /wishlist · /faq · /about · /gift-card
   └─► /admin/login ──► /admin (pesanan, ulasan, harga, stok, pesan)
```

| Rute | Halaman |
|---|---|
| `/` | Home |
| `/shop`, `/product/{id}` | Katalog, Detail Produk |
| `/shade-finder` | Shade Finder |
| `/cart`, `/wishlist` | Keranjang, Wishlist |
| `/checkout`, `/orders`, `/order/{no}` | Checkout, Pesanan |
| `/faq`, `/about`, `/gift-card` | Bantuan |
| `/admin/login`, `/admin` | Admin |

Penjelasan alur per tugas pengguna dan wireframe tiap layar ada di [`UX-SKILL.md`](UX-SKILL.md).

## 11. Model Data

| Tabel | Kolom utama |
|---|---|
| products | id, name, category, grp, price, promo, sold, badge, emoji, net_weight, description*, ingredients, benefits, tips, is_halal, is_vegan, released_at |
| shades | id, product_id (FK), name, hex, tone, undertone, stock, bpom |
| reviews | id, product_id (FK), shade_name, reviewer, rating, body, verified, approved, dummy |
| orders | id, number (unik), name, email, phone, address, province, city, district, postal, shipping, shipping_cost, subtotal*, promo_discount*, voucher, discount, total, payment_method, payment_status, status, tracking |
| order_items | id, order_id (FK), product_id, shade_id, product_name, shade_name, price, qty |
| messages | id, type, email, body |

Relasi: `products 1—N shades`, `products 1—N reviews`, `orders 1—N order_items`.
\* Kolom tambahan saat implementasi: `description` (ringkasan produk), `subtotal` & `promo_discount` (agar rincian pesanan bisa ditampilkan ulang persis).

## 12. Tech Stack

| Lapisan | Pilihan |
|---|---|
| Backend | Laravel 12, PHP 8.2 |
| Database | MySQL (migrasi + seeder Laravel) |
| Frontend | Blade, CSS, JavaScript biasa, Vite 6 |
| Font | Playfair Display, Poppins (Google Fonts) |
| Hosting | Tidak ada – dijalankan lokal (Laragon / `php artisan serve`) |

Tema visual: **dominan pink & putih** (`#C2185B` tombol utama, `#AD1457` aksen teks, `#FFF5F8` latar lembut) dengan kontras teks ≥ 4,5:1.

## 13. Asumsi dan Batasan
- Seluruh data produk, BPOM, halal, vegan, dan ulasan awal adalah dummy dan diberi label.
- Pembayaran hanya simulasi; tidak ada payment gateway.
- Sesi (session) menyimpan keranjang, wishlist, dan daftar pesanan pengguna.
- Satu admin dengan password di `.env`.
- Voucher hanya `ESQA10`.

## 14. Risiko

| ID | Risiko | Mitigasi |
|---|---|---|
| R1 | Klaim BPOM/halal/vegan tidak terverifikasi | Label "(dummy)" pada semua data; verifikasi sebelum produksi |
| R2 | Ulasan palsu merusak kepercayaan | Moderasi admin; label "Ulasan contoh" dan "Verified Purchase" |
| R3 | Responden kecil (5 orang) | Hasil dipakai sebagai arah, bukan generalisasi |
| R4 | Stok tidak sinkron | Transaksi DB saat checkout, stok dikembalikan saat batal |

## 15. Cara Menjalankan Lokal

**Prasyarat:** PHP ≥ 8.2 (ekstensi pdo_mysql, mbstring, openssl, fileinfo), Composer, Node.js ≥ 18, MySQL (mis. Laragon).

```bash
composer install
cp .env.example .env          # PowerShell: copy .env.example .env
php artisan key:generate
mysql -uroot -e "CREATE DATABASE IF NOT EXISTS esqa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
php artisan migrate --seed
npm install
npm run build                 # atau: npm run dev (terminal terpisah)
php artisan serve             # http://127.0.0.1:8000
```

**Admin:** http://127.0.0.1:8000/admin/login (password: nilai `ADMIN_PASSWORD` di `.env`, bawaan `esqa-admin-2026` – ganti sebelum dipakai).

**Reset data dummy:** `php artisan migrate:fresh --seed`

**Tanpa MySQL (opsional, untuk uji cepat):** ubah `.env` menjadi `DB_CONNECTION=sqlite` dan hapus baris `DB_DATABASE`, lalu `php artisan migrate --seed` (jawab *yes* bila ditanya membuat file `database/database.sqlite`).

**Menjalankan tes otomatis:** `php artisan test` (16 tes fitur yang memeriksa acceptance criteria utama, memakai SQLite in-memory).

**Skenario demo singkat (≈ 3 menit)**
1. Beranda → **Cari Shade-ku** → pilih *Medium* + *Warm* → **Tampilkan Shade yang Cocok** → **Simpan Hasil**.
2. **Lihat Produk** pada salah satu rekomendasi → swatch bertanda *Cocok untukmu* → **Tambah ke Keranjang** (toast + badge).
3. **Keranjang** → **Lanjut ke Checkout** → isi data, voucher `ESQA10` → **Buat Pesanan** → nomor `ESQA-yymmdd####` tampil.
4. **Bayar Sekarang (simulasi)** → status *Lunas (simulasi)* → **Tulis ulasan** (muncul label *Verified Purchase* setelah disetujui admin).
5. `/admin` → tab **Ulasan** → **Setujui**; tab **Pesanan** → ubah status ke *Dikirim* + isi resi.

## 16. Link Deployment
Tidak ada deployment publik. Proyek dijalankan lokal: http://127.0.0.1:8000.

## 17. Roadmap

| Versi | Rencana |
|---|---|
| v0.2 | Pilihan bahasa (ID/EN), ringkasan T&C yang bisa dibuka-tutup |
| v0.3 | Upload foto ulasan, CRUD produk di admin |
| v0.4 | Login pelanggan (opsional), payment gateway sandbox |
| v1.0 | Verifikasi data BPOM/halal asli, deployment |

## 18. Struktur Repo

```
app/
  Http/Controllers/        Home, Shop, Product, ShadeFinder, Cart, Wishlist, Checkout, Order, Page
  Http/Controllers/Admin/  AdminAuthController, AdminController
  Http/Middleware/         AdminOnly (alias "admin")
  Models/                  Product, Shade, Review, Order, OrderItem, Message
  Support/                 Cart (keranjang berbasis session), helpers.php (rupiah())
config/esqa.php            Aturan bisnis: voucher, ongkir, tone/undertone, tautan resmi
database/migrations, database/seeders   Skema + data dummy berlabel
lang/id/                   Pesan validasi Bahasa Indonesia
resources/views/           Blade (layouts, partials, shop, product, cart, checkout, orders, pages, admin)
resources/css/app.css      Tema pink-putih (CSS biasa)
resources/js/app.js        Interaksi (swatch, AJAX keranjang, ringkasan checkout, dll.)
routes/web.php             Semua rute
tests/Feature/             Tes acceptance criteria
docs/                      Log prompt, screenshot
UX-SKILL.md · AGENT.md · CHANGELOG.md
```

## 19. Status Implementasi

| Area | Status | Catatan |
|---|---|---|
| F-01 – F-12 | ✅ Selesai | Lihat pemetaan FR → file di [`AGENT.md`](AGENT.md#peta-requirement--kode) |
| US-01 – US-10 | ✅ Diuji | `tests/Feature/ShopFlowTest.php` + uji manual (screenshot di `docs/screenshots`) |
| NFR-03/04 (Lighthouse) | ⏳ Perlu diukur | Jalankan Lighthouse di Chrome DevTools pada build lokal (`npm run build`) |
