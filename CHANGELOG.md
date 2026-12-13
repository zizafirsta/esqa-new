# Changelog

Semua perubahan penting pada proyek ini dicatat di sini.
Format mengikuti [Keep a Changelog](https://keepachangelog.com/id-ID/1.1.0/) dan proyek memakai [Semantic Versioning](https://semver.org/lang/id/).

## [Unreleased]

## [0.1.0] – 2026-12-13
Rilis pertama prototipe sesuai PRD v1.

### Ditambahkan
- Kerangka Laravel 12 dengan Blade, CSS & JavaScript biasa, Vite 6; tema **pink & putih** (Playfair Display + Poppins).
- **Katalog & pencarian (F-01):** 8 produk per halaman, pencarian nama/jenis/grup, riwayat 5 pencarian terakhir, filter grup/jenis/harga/warna kulit, 5 opsi urutan, 3 produk alternatif saat hasil kosong.
- **Halaman produk (F-02, F-03):** swatch shade tanpa reload (nama ≥ 18px, tone, undertone, stok, BPOM, warna pratinjau), shade habis + tautan Shopee resmi, kandungan/manfaat/cara pakai/isi bersih, badge Halal/Vegan berlabel dummy.
- **Ulasan (F-04):** ringkasan & distribusi bintang, filter shade/rating, urutan, form ulasan tervalidasi, moderasi admin, label *Ulasan contoh* dan *Verified Purchase*.
- **Shade Finder (F-07):** 2 langkah (tone + undertone), rekomendasi beserta alasan, alternatif undertone berbeda, simpan profil di sesi, label *Cocok untukmu* di halaman produk.
- **Keranjang (F-05):** tambah via AJAX dengan toast & badge, batas 1–10 per shade (dan ≤ stok), ubah jumlah, hapus.
- **Checkout tamu (F-06):** satu halaman 4 bagian, validasi server berbahasa Indonesia, voucher `ESQA10`, ongkir reguler/express + gratis ongkir ≥ Rp150.000, ringkasan dinamis, stok dikurangi dalam transaksi DB, nomor `ESQA-yymmdd####`.
- **Pesanan (F-08):** daftar pesanan per sesi, detail dengan status & timeline, pembayaran simulasi, pembatalan dengan pengembalian stok, tautan tulis ulasan.
- **Wishlist (F-09)** berbasis sesi.
- **Panel admin (F-10):** login password `.env` (dibatasi 5 percobaan/menit), kelola status/bayar/resi pesanan, moderasi ulasan, harga & promo, stok shade, pesan masuk.
- **Bantuan (F-11, F-12):** FAQ + form tanya produk, Tentang, E-Gift Card (tampilan), newsletter, widget *Tanya Admin* (WhatsApp) yang tidak tampil di keranjang/checkout dan menyingkir bila menimpa harga, tautan Shopee/Instagram/TikTok di footer.
- Responsif 360–1366px (breakpoint 800px) dengan navigasi bawah di HP.
- Data dummy: 12 produk, 40 shade, ulasan contoh, 1 ulasan menunggu moderasi.
- 16 tes fitur (`tests/Feature/ShopFlowTest.php`) untuk acceptance criteria utama.
- Dokumen: `README.md` (PRD), `UX-SKILL.md`, `AGENT.md`, `docs/prompt-log.md`, tangkapan layar di `docs/screenshots/`.

### Catatan
- Kolom tambahan dibanding PRD: `products.description`, `orders.subtotal`, `orders.promo_discount`.
- Metrik Lighthouse (NFR-03/04) belum diukur.
