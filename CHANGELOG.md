# Changelog – ESQA Cosmetics (versi lengkap)

Semua perubahan penting pada proyek ini dicatat di sini.
Format mengikuti [Keep a Changelog](https://keepachangelog.com/id-ID/1.1.0/) dan proyek memakai [Semantic Versioning](https://semver.org/lang/id/).

> Riwayat ini disusun untuk dokumentasi tugas (periode 21 November – 10 Desember 2026). Hasil uji prototipe yang dirujuk (TM-xx, SUS, Lighthouse) adalah **data simulasi**. Detailnya ada di `UX-SKILL-lengkap.md` §7 dan §10.

## [Unreleased]

### Direncanakan (v0.2 – dari temuan uji prototipe)
- **Prioritas:** menghapus spasi/tanda hubung pada nomor telepon sebelum validasi dan menampilkan contoh format di bawah kolom (TM-03).
- Menerapkan voucher otomatis saat kolom voucher ditinggalkan (TM-02).
- Opsi "Tidak yakin" dan ilustrasi urat nadi di Shade Finder (TM-04).
- Cuplikan 2 ulasan teratas di dekat tombol beli (TM-05).
- Kotak "Selesaikan Pembayaran" di posisi paling atas Detail Pesanan (TM-06).
- Bar total + tombol Buat Pesanan yang menempel di bawah layar pada Checkout versi HP (TM-07).
- Keterangan contoh produk pada menu kategori (TM-08).
- Tombol "Salin" untuk nomor Virtual Account (TM-09).
- Preload font Poppins dan warna placeholder yang lebih gelap untuk menaikkan skor Lighthouse Detail Produk (Performance 79) dan Checkout (Accessibility 88).
- Pilihan bahasa ID/EN dan ringkasan ketentuan yang bisa dibuka-tutup (Roadmap PRD v0.2).

## [0.1.2] – 2026-12-10
### Ditambahkan
- `UX-SKILL.md` v1.2 (versi lengkap): wireframe Wishlist, FAQ, Tentang, E-Gift Card, Masuk Admin; wireframe HP 360px; matriks state per layar; peta hotspot; katalog microcopy; temuan & rekomendasi final; spesifikasi aksesibilitas; panduan presentasi & checklist pengumpulan.
- Riwayat versi dokumen UX.

## [0.1.1] – 2026-12-09
### Ditambahkan
- 8 screenshot baru di `docs/screenshots/` (13–20): Wishlist, FAQ, Tentang, E-Gift Card, Pesanan Saya, Shade Finder HP, Checkout HP, Masuk Admin.
- Hasil pengukuran Lighthouse (8 Des 2026) di `UX-SKILL.md` §10.

### Diperbaiki
- Widget **Tanya Admin** menutupi harga saat scroll di HP. Sekarang widget hanya berupa ikon di HP dan otomatis menyingkir bila menimpa harga atau tombol beli (TM-01, 6 Des).
- Label "Shade Finder" di navigasi bawah HP turun dua baris. Sekarang tampil satu baris (TM-10, 7 Des).
- Teks ongkir berkurung ganda di Detail Pesanan menjadi "Ongkir · Reguler (3–5 hari)" (TM-11, 7 Des).

## [0.1.0] – 2026-12-01
Rilis prototipe untuk uji pengguna (uji dilakukan 2–4 Desember 2026 dengan 5 responden; data simulasi).

### Ditambahkan
- **Panel admin (F-10):** login password `.env` dengan batas 5 percobaan/menit; kelola status, status bayar, dan resi pesanan; moderasi ulasan; harga & promo; stok shade; pesan masuk.
- **Bantuan (F-11, F-12):** FAQ + form tanya produk, halaman Tentang, E-Gift Card (tampilan), newsletter, widget *Tanya Admin* (WhatsApp) yang tidak tampil di keranjang/checkout, tautan Shopee/Instagram/TikTok di footer.
- Halaman 404 dan 419 berbahasa Indonesia.
- 16 tes fitur (`tests/Feature/ShopFlowTest.php`) untuk acceptance criteria US-01 – US-10.
- `AGENT.md` untuk developer dan AI agent.
- 12 screenshot awal di `docs/screenshots/` (01–12).

### Keamanan
- Halaman admin dilindungi middleware `admin`; pesanan hanya bisa dibuka oleh sesi pembuatnya (NFR-05, NFR-06).

## [0.0.5] – 2026-11-29
### Ditambahkan
- **Keranjang (F-05):** tambah via AJAX dengan toast & badge, batas 1–10 per shade (dan tidak melebihi stok), ubah jumlah, hapus.
- **Checkout tamu (F-06):** satu halaman 4 bagian bernomor, validasi server berbahasa Indonesia, voucher `ESQA10`, ongkir reguler/express dengan gratis ongkir ≥ Rp150.000, ringkasan yang dihitung ulang langsung.
- Pengurangan stok dan pembuatan pesanan dalam satu transaksi database; nomor pesanan `ESQA-yymmdd####`.
- **Pesanan (F-08):** daftar pesanan per sesi, detail dengan timeline status, pembayaran simulasi, pembatalan yang mengembalikan stok.
- **Wishlist (F-09)** berbasis sesi.
- Indikator langkah Keranjang → Data & Pembayaran → Selesai.

### Diubah
- `UX-SKILL.md` v1.0.1: wireframe Keranjang, Checkout, dan Detail Pesanan disesuaikan dengan prototipe; matriks keterlacakan ditambahkan.

## [0.0.4] – 2026-11-27
### Ditambahkan
- **Halaman produk (F-02, F-03):** swatch shade tanpa reload (nama shade ≥ 18px, tone, undertone, stok, BPOM, warna pratinjau), navigasi swatch dengan tombol panah, shade habis dengan tautan Shopee resmi, kandungan/manfaat/cara pakai/isi bersih, badge Halal/Vegan berlabel *(dummy)*.
- **Ulasan (F-04):** rata-rata & distribusi bintang, filter shade/rating, urutan, form ulasan tervalidasi, label *Ulasan contoh* dan *Verified Purchase*, ulasan baru menunggu moderasi.
- **Shade Finder (F-07):** 2 langkah (tone + undertone), rekomendasi beserta alasan, alternatif undertone berbeda, simpan profil di sesi, label *Cocok untukmu* di halaman produk.

## [0.0.3] – 2026-11-25
### Ditambahkan
- **Beranda:** hero dengan tombol *Cari Shade-ku*, strip kepercayaan, kartu kategori berlabel, produk terlaris & terbaru, ulasan pembeli.
- **Katalog & pencarian (F-01):** 8 produk per halaman, pencarian nama/jenis/grup, riwayat 5 pencarian terakhir, filter grup/jenis/harga/warna kulit, 5 opsi urutan, 3 produk alternatif saat hasil kosong.
- Header dengan kotak cari berborder kontras dan ikon navigasi berlabel teks; navigasi bawah di HP (< 800px).
- `UX-SKILL.md` v1.0: ide solusi, persona, kebutuhan UX, glosarium istilah, sitemap, user flow, wireframe layar utama.

## [0.0.2] – 2026-11-23
### Ditambahkan
- Migrasi tabel `products`, `shades`, `reviews`, `orders`, `order_items`, `messages`.
- Model Eloquent beserta relasinya dan perhitungan harga promo & rating.
- Seeder data dummy: 12 produk, 40 shade dengan nomor BPOM *(dummy)*, ulasan contoh, dan 1 ulasan yang menunggu moderasi.
- Pesan validasi Bahasa Indonesia di `lang/id/validation.php`.

## [0.0.1] – 2026-11-21
### Ditambahkan
- Kerangka Laravel 12 (PHP 8.2, MySQL, Blade, Vite 6) tanpa framework CSS/JS.
- Tema dasar **pink & putih** dengan variabel CSS (kontras teks ≥ 4,5:1), font Playfair Display + Poppins.
- `config/esqa.php` untuk aturan bisnis (voucher, ongkir, batas jumlah, tone/undertone, tautan resmi).
- `README.md` berisi PRD v1 dan cara menjalankan lokal.
- Repo git dan `.env.example` (database `esqa`, `ADMIN_PASSWORD`).

[Unreleased]: https://github.com/zizafirsta/esqa-new/compare/v0.1.2...HEAD
[0.1.2]: https://github.com/zizafirsta/esqa-new/compare/v0.1.1...v0.1.2
[0.1.1]: https://github.com/zizafirsta/esqa-new/compare/v0.1.0...v0.1.1
[0.1.0]: https://github.com/zizafirsta/esqa-new/compare/v0.0.5...v0.1.0
[0.0.5]: https://github.com/zizafirsta/esqa-new/compare/v0.0.4...v0.0.5
[0.0.4]: https://github.com/zizafirsta/esqa-new/compare/v0.0.3...v0.0.4
[0.0.3]: https://github.com/zizafirsta/esqa-new/compare/v0.0.2...v0.0.3
[0.0.2]: https://github.com/zizafirsta/esqa-new/compare/v0.0.1...v0.0.2
[0.0.1]: https://github.com/zizafirsta/esqa-new/releases/tag/v0.0.1
