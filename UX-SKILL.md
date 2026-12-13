---
name: esqa-ux-skill
description: Panduan UX lengkap ESQA Cosmetics – kebutuhan UX, user flow, struktur informasi, wireframe per layar, aturan konsistensi, dan skenario uji prototipe. Pakai saat merancang, mengubah, atau menilai layar ESQA.
---

# UX Skill – ESQA Cosmetics (Wireframe & Prototype) · Versi Lengkap

> **Versi lengkap 1.2 (10 Desember 2026).** Seluruh bagian sudah terisi. **Data uji prototipe (§7), skor SUS, dan skor Lighthouse (§10) adalah data simulasi** yang disusun sebagai contoh latihan dokumentasi, sama seperti data produk/BPOM/ulasan di aplikasi yang berlabel *dummy*. Ganti dengan hasil uji asli bila tersedia.

Dokumen ini adalah "skill" UX proyek: satu sumber yang menjelaskan **mengapa** setiap layar ada, **apa** yang harus dilakukan pengguna di sana, dan **bagaimana** layar itu terhubung dengan kebutuhan UX, user flow, struktur informasi, dan ide solusi dari worksheet sebelumnya.
Gunakan dokumen ini (oleh mahasiswa, dosen, developer, maupun AI agent) sebelum menambah, mengubah, atau menguji layar.

**Cara memakai skill ini**
1. Mulai dari masalah pengguna (Bagian 1) → cari kebutuhan UX terkait (Bagian 2).
2. Ikuti user flow (Bagian 4) untuk tahu layar mana yang terlibat.
3. Buka wireframe layar (Bagian 5) untuk struktur, aksi utama, dan istilah yang wajib dipakai.
4. Patuhi aturan konsistensi (Bagian 3) dan cek dengan checklist (Bagian 8).
5. Validasi dengan skenario uji prototipe (Bagian 7).

---

## 0. Ringkasan Ide Solusi

| Masalah (wawancara) | Ide solusi | Wujud di prototipe |
|---|---|---|
| **M1** – Tidak percaya info produk (tidak ada ulasan, BPOM tak terlihat) | Tampilkan bukti kepercayaan sedekat mungkin dengan keputusan beli | Strip kepercayaan di Beranda, kotak BPOM/Halal/Vegan per shade, ulasan + distribusi bintang + label *Verified Purchase* / *Ulasan contoh*, moderasi admin |
| **M2** – Sulit memilih shade | Bantu memilih shade dengan visual dan bahasa sederhana | Swatch besar + nama shade ≥ 18px + tone/undertone, pratinjau warna tanpa reload, **Shade Finder 2 langkah**, tanda *Cocok untukmu* |
| **M3** – Hambatan checkout | Checkout tamu satu halaman yang ringkas | Tanpa login, 4 bagian bernomor, ketentuan 3 poin, ringkasan harga selalu terlihat, voucher & ongkir dihitung langsung, widget WhatsApp tidak menutupi harga |
| Pendukung – ikon tak terbaca, pencarian samar, hasil tak relevan, bahasa Inggris, tidak nyaman di HP | Navigasi berlabel & responsif | Ikon + teks, kotak cari berborder pink kontras, pencarian per nama/jenis/grup, seluruh UI Bahasa Indonesia, navigasi bawah di HP |

---

## 1. Persona & Kebutuhan Inti

| Persona | Konteks | Pertanyaan di kepala | Layar penentu |
|---|---|---|---|
| U1 | HP, cari harga murah, cek review TikTok | "Ini bisa diklik? Harganya berapa? Kalau habis beli di mana?" | Beranda, Katalog, Produk |
| U2 | HP, belanja di Shopee, cari toko tepercaya | "Aman? Ada izin BPOM? Bisa tanya admin?" | Produk, FAQ & Tanya Produk |
| U3 | Belanja offline, kurang paham istilah | "Eyeshadow yang mana? Warna di layar sama dengan aslinya?" | Katalog, Shade Finder |
| U4 | Shopee, fokus shade & harga | "Ada review per shade? Harga ketutup? Cepat checkout?" | Produk, Keranjang, Checkout |
| U5 | Laptop, belanja karena diskon | "Shade cocok undertone saya? Review asli? Bayarnya gimana?" | Shade Finder, Produk, Pesanan |

---

## 2. Kebutuhan UX (UXR)

| ID | Kebutuhan UX | Persona | Masalah | Fitur | Layar |
|---|---|---|---|---|---|
| UXR-01 | Pengguna langsung melihat bukti kepercayaan (BPOM, ulasan) sejak halaman awal | U2, U4, U5 | M1 | F-02, F-04 | Beranda, Produk |
| UXR-02 | Nama shade terbaca jelas dan berubah saat swatch dipilih | U5, U3 | M2 | F-03 | Produk |
| UXR-03 | Pengguna awam bisa menemukan shade cocok dalam ≤ 2 langkah | U3, U5 | M2 | F-07 | Shade Finder |
| UXR-04 | Ulasan dapat difilter per shade agar relevan | U4, U5 | M1, M2 | F-04 | Produk |
| UXR-05 | Checkout tanpa akun dan tanpa ketentuan panjang | U4, U1 | M3 | F-06 | Checkout |
| UXR-06 | Harga & total selalu terlihat, tidak tertutup widget | U4, U1 | M3 | F-06, F-12 | Produk, Keranjang, Checkout |
| UXR-07 | Ikon navigasi selalu disertai label teks | U1 | Pendukung | Layout | Semua |
| UXR-08 | Pencarian mudah ditemukan dan hasilnya sesuai kategori | U1, U3 | Pendukung | F-01 | Header, Katalog |
| UXR-09 | Ada jalan keluar bila produk habis / hasil kosong | U1 | Pendukung | F-01, F-12 | Produk, Katalog |
| UXR-10 | Status pesanan & cara bayar jelas setelah checkout | U5 | M3 | F-08 | Detail Pesanan |
| UXR-11 | Seluruh teks dan pesan error berbahasa Indonesia | U5 | Pendukung | NFR-07 | Semua |
| UXR-12 | Nyaman dipakai di HP 360px (target sentuh ≥ 44px) | U2, U4 | Pendukung | NFR-01 | Semua |
| UXR-13 | Pembeli bisa bertanya ke admin | U2 | M1 | F-11, F-12 | FAQ, Widget WA |

---

## 3. Aturan Konsistensi (Design Rules)

### 3.1 Glosarium istilah (wajib sama di semua layar)

| Pakai | Jangan pakai | Keterangan |
|---|---|---|
| **Belanja** | Shop, Katalog (di navigasi) | Menu ke `/shop` |
| **Shade** | Varian, warna (untuk pilihan produk) | Istilah yang dikenal pembeli kosmetik |
| **Shade Finder** | Kuis warna, Cari warna | Nama fitur tetap |
| **Keranjang** | Cart, Troli | |
| **Wishlist** | Favorit, Suka | |
| **Pesanan** | Order, Transaksi | |
| **Tambah ke Keranjang** | Add to Cart, Beli | Tombol utama halaman produk |
| **Lanjut ke Checkout** | Bayar, Proses | Tombol utama keranjang |
| **Buat Pesanan** | Submit, Konfirmasi | Tombol utama checkout |
| **Bayar Sekarang (simulasi)** | Pay | Tombol utama detail pesanan |
| **Batalkan Pesanan** | Cancel | Tombol berisiko (merah, konfirmasi) |
| **Ulasan** | Review, Testimoni | |
| **Tulis Ulasan / Kirim Ulasan** | Beri review | |
| **Ulasan contoh** | — | Label data dummy |
| **Verified Purchase** | Terverifikasi | Label ulasan pembeli asli (istilah sudah dikenal dari marketplace) |
| **(dummy)** | — | Wajib di BPOM, Halal, Vegan |
| **Tanya Admin** | Chat, CS | Widget WhatsApp |

### 3.2 Hierarki tombol
| Jenis | Gaya | Aturan |
|---|---|---|
| Utama (primary) | Pink solid `#C2185B`, teks putih | **Satu per layar/bagian** – aksi yang menggerakkan alur |
| Sekunder (outline) | Border pink, latar putih | Alternatif aman (Simpan ke Wishlist, Lanjut Belanja) |
| Ghost | Teks pink tanpa border | Navigasi balik (Kembali ke Keranjang, Reset) |
| Berisiko (danger) | Border merah | Batalkan / Hapus, selalu dengan konfirmasi |
| Nonaktif | Abu-abu, teks diganti alasan | Contoh: "Shade Habis" |

### 3.3 Pola lain
- **Ikon + label teks** di semua navigasi (UXR-07).
- **Harga**: angka pink tebal; harga coret abu-abu; label "Hemat X%".
- **Status**: badge berwarna konsisten – Diproses (pink), Dikirim (biru), Selesai (hijau), Dibatalkan (abu), Belum dibayar (kuning).
- **Pesan sukses**: banner hijau di atas konten; **pesan error**: ringkasan merah di atas form + pesan di bawah kolom terkait.
- **Langkah bernomor** (1-2-3) untuk proses: Keranjang → Data & Pembayaran → Selesai; Shade Finder langkah 1–2; bagian checkout 1–4.
- **Empty state**: ikon + judul + penjelasan + satu tombol aksi (mis. "Mulai Belanja").
- **Warna**: pink & putih dominan; kontras teks ≥ 4,5:1; target sentuh ≥ 44px.
- **Tipografi**: Playfair Display untuk judul, Poppins untuk isi; nama shade terpilih 21–22px.

---

## 4. Struktur Informasi & User Flow

### 4.1 Sitemap

```
Beranda (/)
├── Belanja (/shop) ── filter · urutan · pencarian
│   └── Detail Produk (/product/{id}) ── swatch · ulasan · tulis ulasan
├── Shade Finder (/shade-finder) ──► Detail Produk (shade terpilih)
├── Wishlist (/wishlist) ──► Detail Produk
├── Keranjang (/cart) ──► Checkout (/checkout) ──► Detail Pesanan (/order/{no})
├── Pesanan (/orders) ──► Detail Pesanan
├── Bantuan: FAQ & Tanya Produk (/faq) · Tentang (/about) · E-Gift Card (/gift-card)
└── Admin: Masuk (/admin/login) ──► Panel Admin (/admin?tab=pesanan|ulasan|harga|stok|pesan)
```

### 4.2 Navigasi global
| Area | Isi | Alasan |
|---|---|---|
| Bar pengumuman | Voucher ESQA10 & gratis ongkir | Promo terlihat (U1, U5) |
| Header | Logo · **kotak cari kontras** · Belanja · Shade Finder · Wishlist · Pesanan · Keranjang (badge) | UXR-07, UXR-08 |
| Navigasi kategori | Wajah · Mata · Bibir · Produk Baru · E-Gift Card · Bantuan | Kategori berupa teks yang jelas bisa diklik (U1) |
| HP (< 800px) | Menu utama pindah ke **navigasi bawah** 5 ikon berlabel | Jangkauan jempol (U2, U4) |
| Footer | Tautan belanja, bantuan, Shopee/Instagram/TikTok resmi, newsletter | FR-HELP-02/03 |
| Widget | **Tanya Admin** (kiri-bawah, menyingkir bila menimpa harga; tidak ada di Keranjang/Checkout) | UXR-06, UXR-13 |

### 4.3 User flow utama

**T1 – Menemukan & membeli produk (alur utama)**
```mermaid
flowchart LR
    A[Beranda] -->|Cari / klik kategori| B[Belanja]
    B -->|Klik kartu produk| C[Detail Produk]
    C -->|Klik swatch| C
    C -->|Baca ulasan per shade| C
    C -->|Tambah ke Keranjang| D{{Toast + badge}}
    D -->|Lihat Keranjang| E[Keranjang]
    E -->|Lanjut ke Checkout| F[Checkout]
    F -->|Buat Pesanan| G[Detail Pesanan + nomor]
    G -->|Bayar Sekarang| G
```

**T2 – Shade Finder (≤ 2 langkah)**
```mermaid
flowchart LR
    A[Beranda / Produk] -->|Cari Shade-ku| B[Langkah 1: pilih tone]
    B --> C[Langkah 2: pilih undertone]
    C -->|Tampilkan Shade yang Cocok| D{Ada yang cocok persis?}
    D -->|Ya| E[Daftar shade + alasan]
    D -->|Tidak| F[Tone sama, undertone berbeda + penjelasan]
    E -->|Simpan Hasil| E
    E -->|Lihat Produk| G[Detail Produk, shade terpilih, label Cocok untukmu]
    F -->|Lihat Produk| G
```

**T3 – Checkout tamu & penanganan error**
```mermaid
flowchart TD
    A[Keranjang] -->|Lanjut ke Checkout| B[Checkout: Kontak, Alamat, Pengiriman, Pembayaran]
    B -->|Pakai voucher ESQA10| B
    B -->|Buat Pesanan| C{Valid & stok cukup?}
    C -->|Tidak| D[Ringkasan error + pesan di kolom, data tetap terisi] --> B
    C -->|Ya| E[Detail Pesanan: nomor ESQA-yymmdd####]
```

**T4 – Setelah membeli: bayar, batal, ulasan**
```mermaid
flowchart LR
    A[Pesanan] --> B[Detail Pesanan]
    B -->|Bayar Sekarang| C[Lunas simulasi]
    B -->|Batalkan Pesanan, hanya Diproses & belum bayar| D[Dibatalkan, stok kembali]
    C -->|Tulis ulasan| E[Form ulasan di Detail Produk]
    E -->|Kirim Ulasan| F[Menunggu moderasi]
    F -->|Admin setujui| G[Tampil + Verified Purchase]
```

**T5 – Admin**
```mermaid
flowchart LR
    A[Masuk Admin] -->|Password .env| B[Panel Admin]
    B --> C[Pesanan: status, bayar, resi]
    B --> D[Ulasan: Setujui / Hapus]
    B --> E[Harga & Promo]
    B --> F[Stok Shade]
    B --> G[Pesan Masuk]
```

**Alur alternatif**
| Kondisi | Respons sistem | Layar |
|---|---|---|
| Hasil pencarian kosong | "Produk tidak ditemukan" + 3 produk alternatif | Belanja |
| Shade habis | Swatch bergaris + "(habis)", tombol jadi "Shade Habis" (nonaktif), tautan Shopee resmi | Produk |
| Jumlah > 10 atau > stok | Toast merah "Jumlah maksimal…" | Produk |
| Voucher salah | Pesan merah di bawah kolom voucher, total tidak berubah | Checkout |
| Stok habis saat checkout | Error di ringkasan, pesanan tidak dibuat (transaksi DB) | Checkout |
| Buka pesanan milik sesi lain | Halaman 404 ramah | Detail Pesanan |

---

## 5. Wireframe per Layar

Format: **Tujuan** (satu kalimat) · **Aksi utama** (satu tombol primary) · **Isi** · **Kebutuhan yang dijawab**. Wireframe low-fidelity di bawah fokus pada struktur, bukan warna. Versi interaktif = aplikasi Laravel ini; tangkapan layar di `docs/screenshots/`.

### 5.1 Beranda `/`
**Tujuan:** meyakinkan pengunjung (bukti kepercayaan) dan mengarahkan ke Belanja atau Shade Finder. **Aksi utama:** *Cari Shade-ku*. **Menjawab:** UXR-01, UXR-03, UXR-07.
```
┌───────────────────────────────────────────────────────────────┐
│ Pakai voucher ESQA10 diskon 10% · Gratis ongkir min Rp150.000  │
├───────────────────────────────────────────────────────────────┤
│ ESQA  [ Cari produk…               ][Cari]  🛍Belanja 🎨Shade  │
│                                    ♡Wishlist 📦Pesanan 🛒Keranjang│
│ Wajah · Mata · Bibir · Produk Baru · E-Gift Card · Bantuan     │
├───────────────────────────────────────────────────────────────┤
│ HERO: "Temukan shade yang pas, belanja dengan yakin."   (○○○) │
│ [■ Cari Shade-ku]  [□ Belanja Sekarang]                 swatch│
├───────────────────────────────────────────────────────────────┤
│ 🛡BPOM per shade │ ★Ulasan pembeli │ 👤Tanpa login │ 🚚Gratis ongkir│
├───────────────────────────────────────────────────────────────┤
│ Belanja per Kategori: [Wajah ›] [Mata ›] [Bibir ›]             │
│ Terlaris Minggu Ini            Lihat semua ›                   │
│ [kartu][kartu][kartu][kartu]                                   │
│ ▓ Bingung pilih shade? ………………… [Coba Shade Finder] ▓          │
│ Kata Pembeli: [★★★★★ “…” – Nadia · Ulasan contoh] ×3           │
│ Produk Terbaru: [kartu]×4                                      │
├───────────────────────────────────────────────────────────────┤
│ FOOTER: Belanja · Bantuan · Shopee/IG/TikTok · [email][Daftar] │
└───────────────────────────────────────────────────────────────┘
 (Tanya Admin) ← kiri-bawah
```
**Kartu produk (dipakai di semua daftar):** gambar + badge (Terlaris/Baru, -%) · grup·jenis · nama · ★ rating (jumlah ulasan) · **harga** + harga coret · titik swatch + "N shade" · "Stok habis" bila semua habis. Seluruh kartu dapat diklik.

### 5.2 Belanja / Hasil Pencarian `/shop`
**Tujuan:** menemukan produk yang sesuai. **Aksi utama:** klik kartu produk (*Terapkan Filter* untuk filter). **Menjawab:** UXR-08, UXR-09.
```
Beranda › Belanja
Hasil untuk “eyeshadow”                       2 produk ditemukan
Pencarian terakhir: (eyeshadow)(lip)(cushion)  Hapus riwayat
┌──────── Filter ────────┐  Urutkan [Terlaris ▾]
│ Kategori ◉Semua ○Wajah │  [kartu][kartu][kartu][kartu]
│ ○Mata ○Bibir           │  [kartu][kartu][kartu][kartu]
│ Jenis   [Semua jenis ▾]│
│ Harga   [Semua harga ▾]│  ‹ Sebelumnya  (1) 2  Berikutnya ›
│ Warna kulit [Semua ▾]  │
│ [■ Terapkan Filter]    │  — bila kosong —
│ [ Reset ]              │  🔍 Produk tidak ditemukan
└────────────────────────┘     + 3 produk alternatif
```
8 produk/halaman · filter otomatis diterapkan saat diubah (tombol tetap ada untuk kejelasan).

### 5.3 Detail Produk `/product/{id}` – *Moment of Truth*
**Tujuan:** pembeli yakin "shade ini cocok & produk ini terpercaya". **Aksi utama:** *Tambah ke Keranjang*. **Menjawab:** UXR-01, 02, 04, 06, 09.
```
Beranda › Belanja › Wajah › Flawless Matte Foundation
┌──────────────────────┐  WAJAH · FOUNDATION
│                      │  Flawless Matte Foundation
│   [gambar produk]    │  ★★★★★ 4,8 · 4 ulasan · 1.840 terjual  (→ #ulasan)
│   latar = warna      │  Rp119.000  ~~Rp139.000~~ (Hemat 14%)
│   shade terpilih (●) │  ┌ 🛡 BPOM: NA1823…(dummy) ✓Halal(dummy) Isi 30 ml ┐
└──────────────────────┘  Shade: 04 Warm Sand          ← ≥18px, berubah live
                          Tone Medium · Undertone Warm · Stok 22
                          (●01)(●02)(●03)[●04](●05)(⊘06 habis)(●07)
                             └ label "Cocok untukmu" bila profil disimpan
                          Belum tahu shade-mu? Coba Shade Finder
                          Jumlah [-][1][+] maks 10   [■ 🛒 Tambah ke Keranjang]
                          [□ ♡ Simpan ke Wishlist]
                          ⚠ (bila habis) Shade ini habis… Shopee ESQA Official ›
                          🚚 Gratis ongkir ≥ Rp150.000 · 👤 Checkout tanpa akun
───────────────────────────────────────────────────────────────
▸ Kandungan  ▸ Manfaat  ▸ Cara Pakai  ▸ Isi Bersih & Izin
───────────────────────────────────────────────────────────────
Ulasan Pembeli
┌ 4,8/5 ★★★★★ ┐  Shade[Semua▾] Rating[Semua▾] Urutkan[Terbaru▾]
│ 5★ ██████ 3 │  ★★★★★ Nadia  [Ulasan contoh] [Verified Purchase]
│ 4★ ██     1 │  Shade: 03 Natural Beige · 10 Des 2026
│ …           │  "Shade-nya pas banget…"
│[□ Tulis Ulasan]│
└─────────────┘
Tulis Ulasan: Nama [ ] Shade [▾] Rating ☆☆☆☆☆ Ulasan [    ] 0/500 [■ Kirim Ulasan]
"Ulasan tampil setelah disetujui admin."
Produk Wajah Lainnya: [kartu]×4
```
**HP 360px:** gambar → judul → harga → BPOM → shade → jumlah → tombol (urutan sama, satu kolom). Widget Tanya Admin hanya ikon dan otomatis menyingkir bila menimpa harga/tombol beli.

### 5.4 Shade Finder `/shade-finder`
**Tujuan:** rekomendasi shade dalam ≤ 2 langkah. **Aksi utama:** *Tampilkan Shade yang Cocok*. **Menjawab:** UXR-03.
```
Shade Finder — Jawab 2 pertanyaan, lalu lihat shade yang cocok beserta alasannya.
(1) Warna kulitmu (tone)
   [● Light   ] [● Medium ] [● Tan     ] [● Deep    ]   ← kartu + contoh warna + penjelasan
(2) Undertone kulitmu   Tips: lihat urat nadi
   [Warm – urat hijau] [Cool – urat biru/ungu] [Neutral – campuran]
[■ Tampilkan Shade yang Cocok]
───────────────────────────────────────────────
Rekomendasi untuk kulit Medium · Warm          [□ ♡ Simpan Hasil]
Base makeup:  (●) 04 Warm Sand – Flawless Matte Foundation
                  "Warna dasar sesuai kulit Medium dan undertone Warm."  [■ Lihat Produk]
Warna bibir & pipi: (●) Caramel Nude – Velvet Lip Matte …                [■ Lihat Produk]
(bila tidak cocok persis → info: "tone sama, undertone berbeda")
```

### 5.5 Keranjang `/cart`
**Tujuan:** memeriksa belanja dan lanjut membayar. **Aksi utama:** *Lanjut ke Checkout*. **Menjawab:** UXR-05, UXR-06.
```
(1 Keranjang) ─ 2 Data & Pembayaran ─ 3 Selesai
Keranjang
┌──────────────────────────────────────────────┐ ┌─ Ringkasan ─────────┐
│[●] Flawless Matte Foundation  [2▾] Rp238.000 🗑│ │ Subtotal  Rp278.000 │
│    Shade: 04 Warm Sand  Rp119.000 ~~139.000~~ │ │ Hemat promo −40.000 │
│[●] Velvet Lip Matte          [1▾]  Rp59.000 🗑│ │ Total sem. 238.000  │
└──────────────────────────────────────────────┘ │ "Kamu dapat gratis…"│
                                                  │[■ Lanjut ke Checkout]│
                                                  │ Tanpa perlu daftar   │
                                                  │[ Lanjut Belanja ]    │
                                                  └──────────────────────┘
(kosong) 🛍 Keranjangmu masih kosong  [■ Mulai Belanja]
```
Tidak ada widget WhatsApp di layar ini (FR-HELP-01).

### 5.6 Checkout `/checkout`
**Tujuan:** mengisi data dalam satu halaman tanpa login. **Aksi utama:** *Buat Pesanan*. **Menjawab:** UXR-05, UXR-06, UXR-11.
```
1 Keranjang ─ (2 Data & Pembayaran) ─ 3 Selesai
Checkout — Isi data di bawah, lalu tekan Buat Pesanan. Tidak perlu daftar akun.
[! Periksa kembali 3 isian berikut: …]           ← hanya saat error
┌(1) Kontak: Nama · Email · Telepon/WA ────────┐ ┌ Ringkasan Pesanan ──┐
├(2) Alamat: Alamat · Provinsi · Kota ·        │ │ ● Produk – shade ×2 │
│    Kecamatan · Kode pos                      │ │ Kode voucher [ESQA10][Pakai]
├(3) Pengiriman: ◉Reguler Rp15.000 (gratis≥150rb)│ │ ✓ Voucher dipakai   │
│                ○Express Rp30.000             │ │ Subtotal / Promo /  │
├(4) Pembayaran (simulasi): ◉VA  ○QRIS          │ │ Voucher / Ongkir    │
├ Ketentuan Singkat (3 poin)                   │ │ Total bayar Rp…     │
│ ☐ Saya setuju dengan ketentuan belanja       │ │ [■ Buat Pesanan]    │
└──────────────────────────────────────────────┘ │ [Kembali ke Keranjang]│
                                                  └─────────────────────┘
```
Total dihitung ulang langsung saat voucher/pengiriman berubah; server menghitung ulang saat submit.

### 5.7 Detail Pesanan `/order/{no}`
**Tujuan:** konfirmasi, bayar, pantau status, beri ulasan. **Aksi utama:** *Bayar Sekarang (simulasi)*. **Menjawab:** UXR-10.
```
1 Keranjang ─ 2 Data & Pembayaran ─ (3 Selesai)
┌ Nomor pesanan: ESQA-2612130001   [Diproses][Belum dibayar] ┐
(1 Diproses) ── 2 Dikirim ── 3 Selesai        Nomor resi: … (bila ada)
┌ Selesaikan Pembayaran: VA 8808 …(dummy) / QR · Rp160.200 [■ Bayar Sekarang (simulasi)] ┐
┌ Rincian: produk – shade × qty · harga · [Tulis ulasan] · subtotal/promo/voucher/ongkir/total ┐
┌ Dikirim ke: nama · telp · alamat ┐
[□ Lanjut Belanja]  [⚠ Batalkan Pesanan] (hanya Diproses & belum bayar, dengan konfirmasi)
```

### 5.8 Pesanan Saya `/orders`
**Tujuan:** menemukan kembali pesanan di sesi ini. **Aksi utama:** *Lihat Detail*.
```
Pesanan Saya — Pesanan yang dibuat di browser ini (tanpa akun).
[ESQA-2612130001 · 13 Des 2026 · 2 item | Diproses | Belum dibayar | Rp160.200 | Lihat Detail]
(kosong) 📦 Belum ada pesanan [■ Mulai Belanja]
```

### 5.9 Wishlist `/wishlist`
**Tujuan:** kembali ke produk yang disimpan tanpa harus mencari ulang. **Aksi utama:** klik kartu produk. **Menjawab:** UXR-07 (ikon ♡ berlabel), F-09.
```
Beranda › Wishlist
Wishlist — Disimpan selama sesi browser ini aktif.
[kartu produk]        [kartu produk]        [kartu produk]
[🗑 Hapus dari Wishlist] [🗑 Hapus dari Wishlist] [🗑 Hapus dari Wishlist]
(kosong) 💗 Belum ada produk favorit
         Tekan “Simpan ke Wishlist” di halaman produk untuk menyimpannya di sini.
         [■ Mulai Belanja]
```
Badge angka pada menu **Wishlist** menunjukkan jumlah produk tersimpan.

### 5.10 FAQ & Tanya Produk `/faq`
**Tujuan:** menjawab keraguan umum dan menyediakan cara bertanya (U2). **Aksi utama:** *Kirim Pertanyaan*. **Menjawab:** UXR-13, UXR-01.
```
Beranda › FAQ & Tanya Produk
FAQ & Tanya Produk
Belanja & Akun
  ▸ Apakah saya harus daftar akun untuk belanja?
  ▸ Bagaimana cara memilih shade yang cocok?
Keamanan Produk
  ▸ Apakah produk ESQA terdaftar di BPOM?
  ▸ Apa arti label “Verified Purchase” dan “Ulasan contoh”?
Pembayaran & Pengiriman
  ▸ Metode pembayaran apa saja yang tersedia?   ▸ Berapa ongkos kirimnya?
  ▸ Bisakah pesanan dibatalkan?                  ▸ Bagaimana jika shade habis?
┌ Masih ada pertanyaan? ─────────────────────────────────────┐
│ Kirim lewat form ini atau tombol Tanya Admin (WhatsApp).    │
│ Email untuk balasan [                 ]                     │
│ Pertanyaan [ mis. Shade 03 cocok untuk kulit sawo matang? ] │
│ [■ Kirim Pertanyaan]                                        │
└────────────────────────────────────────────────────────────┘
```
Pertanyaan masuk ke tab **Pesan Masuk** di panel admin.

### 5.11 Tentang `/about`
**Tujuan:** membangun kepercayaan terhadap merek. **Aksi utama:** *Mulai Belanja*. **Menjawab:** UXR-01.
```
Beranda › Tentang ESQA
Tentang ESQA — merek kosmetik lokal dengan shade untuk beragam warna kulit.
[🛡 Aman & transparan] [🎨 Shade inklusif] [★ Ulasan jujur]
ⓘ Halaman ini bagian dari prototipe tugas kuliah UX dan bukan situs resmi ESQA.
[■ Mulai Belanja] [□ Baca FAQ]
```

### 5.11b E-Gift Card `/gift-card`
**Tujuan:** memperkenalkan E-Gift Card tanpa menjanjikan fitur yang belum ada. **Aksi utama:** *Belanja Produk* (tombol beli dinonaktifkan).
```
Beranda › E-Gift Card
E-Gift Card — Hadiah kecantikan, dikirim lewat email.
ⓘ Fitur pembelian E-Gift Card belum tersedia di prototipe ini (hanya tampilan).
[ ESQA  Rp50.000 ] [ ESQA  Rp100.000 ] [ ESQA  Rp250.000 ]   Berlaku 6 bulan
[░ Beli E-Gift Card (segera hadir) ░]  [□ Belanja Produk]
```

### 5.12 Admin – Masuk `/admin/login` & Panel `/admin`
**Tujuan:** admin mengelola toko. **Aksi utama:** *Masuk* / *Simpan* per baris / *Setujui*. **Menjawab:** US-10, FR-ADM-01–03.
```
┌ Masuk Admin ─────────────────────────────┐
│ Gunakan password dari ADMIN_PASSWORD (.env)│
│ Password [••••••••]                       │
│ [■ Masuk]                                 │
│ (salah) "Password admin salah."           │
└───────────────────────────────────────────┘
```
```
ESQA Admin                                   [Lihat Toko] [□ Keluar]
Panel Admin
[Total pesanan 3][Perlu diproses 2][Ulasan menunggu 1][Stok ≤5: 4][Pesan 2]
Pesanan | Ulasan | Harga & Promo | Stok Shade | Pesan Masuk
Pesanan:  No · Pembeli · Item · Total · [Status▾][Bayar▾][Resi][Simpan]
Ulasan:   Menunggu/Tampil · Produk·Shade · Isi · [Setujui][Hapus]
Harga:    Produk · [Harga][Promo][Simpan]
Stok:     kartu per shade (● nama [stok][Simpan]) – kuning bila ≤ 5
Pesan:    [Newsletter/Pertanyaan] email · waktu · isi
```

### 5.13 Layar yang sengaja **tidak** dibuat
| Layar | Alasan |
|---|---|
| Daftar/Masuk pelanggan | Wajib login adalah hambatan checkout (M3, U4); diganti pesanan per sesi |
| Halaman syarat & ketentuan panjang | Diganti 3 poin ringkas di checkout (M3) |
| Halaman pembayaran terpisah / gateway | Pembayaran simulasi langsung di Detail Pesanan (mengurangi langkah) |
| Halaman konfirmasi "Tambah ke keranjang" | Diganti toast + badge (tidak memutus alur) |
| Halaman hasil Shade Finder terpisah | Hasil tampil di layar yang sama (≤ 2 langkah) |

### 5.14 Wireframe HP (360px)
Di bawah 800px semua layar menjadi satu kolom; urutan konten mengikuti prioritas keputusan pengguna. Menu utama pindah ke **navigasi bawah**.

```
Beranda (HP)            Detail Produk (HP)        Checkout (HP)
┌──────────────────┐    ┌──────────────────┐      ┌──────────────────┐
│Voucher ESQA10 …  │    │ESQA              │      │1 Krj ─(2)─ 3     │
│ESQA COSMETICS    │    │[Cari…      ][🔍] │      │Checkout          │
│[Cari…       ][🔍]│    │Beranda›…›Produk  │      │(1) Kontak        │
│Wajah Mata Bibir →│    │[  gambar + ●  ]  │      │ Nama [        ]  │
│HERO judul        │    │Flawless Matte…   │      │ Email [       ]  │
│[■ Cari Shade-ku] │    │★4,8 · 4 ulasan   │      │ Telepon [     ]  │
│[□ Belanja]       │    │Rp119.000 ~~139~~ │      │(2) Alamat …      │
│🛡BPOM  ★Ulasan   │    │🛡BPOM … (dummy)  │      │(3) ◉Reguler      │
│👤Tanpa  🚚Gratis │    │Shade: 04 Warm…   │      │(4) ◉VA           │
│[Wajah ›]         │    │(●)(●)(●)[●](●)   │      │☐ Setuju          │
│[Mata ›]          │    │[-][1][+]         │      │┌ Ringkasan ────┐ │
│[Bibir ›]         │    │[■ Tambah ke Krj] │      ││Voucher [ ][Pakai]│
│[kartu][kartu]    │    │[□ ♡ Wishlist]    │      ││Total Rp…       ││
│(💬)              │    │(💬 menyingkir)   │      ││[■ Buat Pesanan]││
├──────────────────┤    ├──────────────────┤      │└───────────────┘ │
│🛍 🎨  ♡  📦  🛒  │    │🛍 🎨  ♡  📦  🛒  │      │🛍 🎨  ♡  📦  🛒  │
│Blj Shd Wsh Psn Krj│   │(navigasi bawah)  │      │(tanpa widget WA) │
└──────────────────┘    └──────────────────┘      └──────────────────┘
```
Aturan HP: target sentuh ≥ 44px · tombol utama selebar layar · widget **Tanya Admin** hanya ikon, di kiri-bawah di atas navigasi bawah, dan menghilang saat menimpa harga · filter Katalog tampil di atas daftar produk.

### 5.15 Matriks state per layar
Setiap layar wajib punya state berikut agar pengguna selalu tahu apa yang terjadi dan apa yang harus dilakukan.

| Layar | Normal | Kosong | Error / batas | Sukses |
|---|---|---|---|---|
| Belanja | Grid 8 produk + pagination | "Produk tidak ditemukan" + 3 alternatif | Filter tidak valid diabaikan | – |
| Detail Produk | Shade tersedia terpilih | Belum ada ulasan → "Belum ada ulasan untuk filter ini." | Shade habis: tombol "Shade Habis" + tautan Shopee; qty maks → toast merah | Toast "ditambahkan ke keranjang" |
| Shade Finder | Form 2 langkah | Kombinasi tanpa shade → "Belum ada shade untuk kombinasi ini." | Tidak cocok persis → info alternatif undertone | "Profil shade disimpan." |
| Keranjang | Daftar item + ringkasan | "Keranjangmu masih kosong" + Mulai Belanja | Qty dibatasi 1–10 & ≤ stok | "Jumlah diperbarui." |
| Checkout | Form 4 bagian | Keranjang kosong → kembali ke Keranjang | Ringkasan error + pesan per kolom; voucher salah; stok tidak cukup | Pindah ke Detail Pesanan |
| Detail Pesanan | Status + bayar | – | Bukan pesanan sesi ini → 404; batal ditolak bila sudah bayar | "Pembayaran berhasil (simulasi)", "Pesanan dibatalkan" |
| Pesanan Saya | Daftar pesanan | "Belum ada pesanan" | – | – |
| Wishlist | Kartu produk | "Belum ada produk favorit" | – | "Disimpan ke / Dihapus dari wishlist." |
| FAQ | Daftar tanya-jawab | – | Email/pertanyaan tidak valid | "Pertanyaanmu terkirim…" |
| Admin | Tabel per tab | "Belum ada pesanan/ulasan/pesan" | Password salah; harga promo ≥ harga normal | "… diperbarui", "Ulasan disetujui…" |

---

## 6. Prototype – Interaksi yang Dapat Disimulasikan

| Interaksi | Pemicu | Umpan balik |
|---|---|---|
| Ganti shade | Klik / panah kiri-kanan pada swatch | Nama, tone, undertone, stok, BPOM, warna pratinjau berubah tanpa reload |
| Tambah ke keranjang | Tombol utama | Toast "… ditambahkan" + tautan *Lihat Keranjang*, badge Keranjang beranimasi |
| Filter/urut katalog & ulasan | Ubah pilihan | Halaman diperbarui otomatis |
| Voucher | *Pakai* / Enter | Pesan hijau/merah + total dihitung ulang |
| Pengiriman | Pilih Reguler/Express | Ongkir & total berubah; "Gratis" bila memenuhi syarat |
| Validasi checkout | *Buat Pesanan* | Ringkasan error di atas (difokuskan) + pesan per kolom, isian tetap |
| Bayar simulasi | *Bayar Sekarang* | Badge berubah "Lunas (simulasi)" |
| Batalkan | *Batalkan Pesanan* | Dialog konfirmasi → status Dibatalkan, stok kembali |
| Ulasan | *Kirim Ulasan* | Banner "akan tampil setelah disetujui admin" |
| Moderasi | Admin *Setujui* | Ulasan tampil di produk (+ Verified Purchase bila pembeli asli) |
| Widget WA | Scroll | Menyingkir otomatis saat menimpa harga/tombol beli |

### 6.1 Peta hotspot (elemen → tujuan)
Dipakai untuk menjelaskan prototipe saat presentasi atau saat membuat ulang di Figma.

| Dari layar | Elemen yang diklik | Menuju |
|---|---|---|
| Semua | Logo ESQA | Beranda |
| Semua | Kotak cari + **Cari** | Belanja (hasil pencarian) |
| Semua | Belanja · Shade Finder · Wishlist · Pesanan · Keranjang | Layar masing-masing |
| Semua | Wajah · Mata · Bibir | Belanja dengan filter grup |
| Semua (kecuali Keranjang/Checkout) | **Tanya Admin** | WhatsApp admin (tab baru) |
| Beranda | **Cari Shade-ku** / **Coba Shade Finder** | Shade Finder |
| Beranda, Belanja, Wishlist | Kartu produk | Detail Produk |
| Detail Produk | Rating "★ 4,8 · N ulasan" | Bagian Ulasan (#ulasan) |
| Detail Produk | **Tulis Ulasan** | Form ulasan (#tulis-ulasan) |
| Detail Produk | Toast **Lihat Keranjang ›** | Keranjang |
| Detail Produk (shade habis) | **Shopee ESQA Official ›** | Shopee (tab baru) |
| Shade Finder | **Lihat Produk** | Detail Produk dengan shade terpilih |
| Keranjang | **Lanjut ke Checkout** | Checkout |
| Checkout | **Buat Pesanan** | Detail Pesanan |
| Checkout | **Kembali ke Keranjang** | Keranjang |
| Detail Pesanan | **Tulis ulasan** | Detail Produk #tulis-ulasan |
| Detail Pesanan | **Lanjut Belanja** | Belanja |
| Footer | Masuk Admin | Masuk Admin → Panel Admin |

### 6.2 Katalog microcopy & pesan sistem
Semua teks memakai Bahasa Indonesia sehari-hari, menyapa "kamu", dan selalu memberi tahu langkah berikutnya.

| Situasi | Teks yang ditampilkan |
|---|---|
| Tambah ke keranjang berhasil | "{Produk} – {Shade} ditambahkan ke keranjang." + **Lihat Keranjang ›** |
| Batas jumlah tercapai | "Jumlah maksimal untuk shade ini sudah tercapai (maks. 10)." |
| Shade habis | "Shade ini sedang habis. Pilih shade lain atau cek di Shopee ESQA Official ›" |
| Hasil pencarian kosong | "Produk tidak ditemukan. Coba kata kunci lain atau kurangi filter. Mungkin kamu suka produk berikut:" |
| Gratis ongkir belum tercapai | "Tambah Rp{x} lagi untuk gratis ongkir reguler." |
| Voucher benar / salah | "Voucher ESQA10 dipakai: Diskon 10%." / "Kode voucher tidak berlaku. Coba ESQA10." |
| Ringkasan error checkout | "Periksa kembali {n} isian berikut:" |
| Telepon salah | "Nomor telepon harus diawali 08 atau +62 dan berisi 10–13 digit." |
| Kode pos salah | "Kode pos harus berisi 5 digit angka." |
| Belum setuju ketentuan | "Centang persetujuan ketentuan belanja untuk melanjutkan." |
| Pesanan dibuat | "Pesanan {nomor} berhasil dibuat. Selesaikan pembayaran di bawah ini." |
| Bayar simulasi | "Pembayaran berhasil (simulasi). Pesananmu segera diproses." |
| Batal ditolak | "Pesanan hanya bisa dibatalkan saat berstatus Diproses dan belum dibayar." |
| Ulasan terkirim | "Terima kasih! Ulasanmu akan tampil setelah disetujui admin." |
| Profil shade disimpan | "Profil shade disimpan. Shade yang cocok akan ditandai "Cocok untukmu" di halaman produk." |

---

## 7. Skenario Uji Prototipe (Usability Test)

> ⚠️ **Data simulasi untuk latihan dokumentasi.** Profil responden, waktu, kutipan, skor SUS, dan temuan di bagian ini adalah contoh yang disusun agar realistis dan konsisten dengan prototipe. Bukan hasil wawancara/uji dengan orang sungguhan.

**Peserta:** 5 responden (U1–U5) · **Perangkat:** HP (360px) untuk U1–U4, laptop untuk U5 · **Metode:** think-aloud, moderator mencatat waktu & kesalahan.

| Tugas | Instruksi ke peserta | Selesai bila | Metrik / target |
|---|---|---|---|
| T1 | "Cari eyeshadow dan buka salah satu produknya." | Membuka detail produk Eyeshadow | Tanpa salah klik kategori (US-06, US-07) |
| T2 | "Cari tahu apakah foundation ini aman dan bagaimana ulasan untuk shade 03." | Menyebutkan nomor BPOM + membaca ulasan shade 03 | G1, US-02, US-03 |
| T3 | "Temukan shade foundation yang cocok untuk kulitmu." | Membuka produk dengan shade rekomendasi | **≤ 60 detik** (G2, US-09) |
| T4 | "Masukkan shade itu ke keranjang lalu selesaikan pembelian dengan voucher ESQA10." | Nomor pesanan tampil | **≥ 80% berhasil (G3)**, **≤ 3 menit (G4)**, US-04 |
| T5 | "Bayar pesananmu, lalu beri ulasan." | Status Lunas + banner ulasan terkirim | G5 |
| T6 | "Shade Caramel habis. Apa yang akan kamu lakukan?" | Memilih shade lain atau klik tautan Shopee | US-08 |
| T7 (admin) | "Setujui ulasan yang menunggu dan ubah pesanan menjadi Dikirim dengan resi." | Ulasan tampil + status Dikirim | US-10 |

### 7.1 Persiapan
- [ ] Jalankan `php artisan migrate:fresh --seed` sebelum **setiap** responden agar data kembali awal.
- [ ] Buka browser mode penyamaran (incognito) agar keranjang/pesanan responden sebelumnya tidak terbawa.
- [ ] Untuk HP: DevTools (F12) → ikon perangkat → lebar 360px, atau buka dari HP di jaringan yang sama (`php artisan serve --host=0.0.0.0`, lalu akses `http://IP-laptop:8000`).
- [ ] Siapkan stopwatch, lembar observasi (7.3), dan izin merekam layar/suara.
- [x] Tugas T7 dilakukan oleh R2 dan R5 (peran admin), responden lain hanya T1–T6.

**Jadwal sesi & profil responden (simulasi)**

| Kode | Persona | Profil singkat | Perangkat | Tanggal & waktu | Lokasi | Durasi |
|---|---|---|---|---|---|---|
| R1 | U1 | Perempuan, 20 th, mahasiswi; belanja online lewat HP, cek review di TikTok | HP Android (360px) | Selasa, 2 Des 2026 · 13.00 | Perpustakaan kampus | 24 menit |
| R2 | U2 | Perempuan, 24 th, karyawan swasta; belanja di Shopee, mengecek toko tepercaya | HP Android (360px) | Selasa, 2 Des 2026 · 15.30 | Kafe dekat kampus | 27 menit |
| R3 | U3 | Perempuan, 31 th, ibu rumah tangga; biasa belanja offline, kurang paham istilah makeup | HP Android (360px) | Rabu, 3 Des 2026 · 10.00 | Rumah responden | 33 menit |
| R4 | U4 | Perempuan, 22 th, mahasiswi; belanja di Shopee, fokus shade & harga | HP Android (360px) | Rabu, 3 Des 2026 · 14.00 | Ruang diskusi kampus | 22 menit |
| R5 | U5 | Perempuan, 26 th, karyawan; belanja saat diskon, memakai laptop | Laptop (1366px) | Kamis, 4 Des 2026 · 19.00 | Rumah responden | 29 menit |

Moderator: penulis · Pencatat: rekan kelompok · Versi prototipe yang diuji: **v0.1.0 (1 Des 2026)** · Data di-reset dengan `migrate:fresh --seed` sebelum setiap sesi.

### 7.2 Naskah moderator (dibacakan)
> "Terima kasih sudah mau membantu. Yang diuji adalah **websitenya, bukan kamu**, jadi tidak ada jawaban salah. Sambil mengerjakan, tolong ucapkan apa yang kamu pikirkan. Semua data di web ini contoh, jadi tidak ada uang sungguhan. Saya akan membacakan tugas satu per satu, dan saya tidak akan membantu kecuali kamu benar-benar buntu."

Waktu mulai dihitung saat tugas selesai dibacakan dan berhenti saat kriteria "Selesai bila" tercapai. Bila responden menyerah atau lebih dari 2× batas waktu, tandai **Tidak berhasil**.

### 7.3 Lembar observasi (simulasi)
Kriteria **Berhasil**: tugas selesai tanpa bantuan moderator. Waktu dalam detik.

**R1 (U1) · HP · 2 Des 2026**

| Tugas | Berhasil | Waktu | Kesalahan | Bantuan | Kutipan / kebingungan | Kemudahan |
|---|---|---|---|---|---|---|
| T1 Cari eyeshadow | Y | 18 | 0 | T | "Oh kategorinya ada tulisannya, enak, nggak cuma ikon." | 5 |
| T2 BPOM & ulasan shade 03 | Y | 35 | 0 | T | "BPOM-nya langsung kelihatan di bawah harga." | 5 |
| T3 Shade Finder | Y | 42 | 0 | T | "Cepet, cuma dua pertanyaan." | 4 |
| T4 Checkout + ESQA10 | Y | 156 | 1 | T | Mengetik ESQA10 lalu langsung scroll: "Lho totalnya kok belum berubah? Oh harus pencet Pakai." | 4 |
| T5 Bayar & ulasan | Y | 64 | 0 | T | "Bayarnya cuma satu tombol, jelas." | 4 |
| T6 Shade habis | Y | 14 | 0 | T | "Ada link Shopee, aku biasanya memang beli di sana." | 5 |
| T7 Admin | – | – | – | – | Tidak dilakukan | – |

Catatan moderator: di navigasi bawah, label "Shade Finder" turun jadi dua baris dan R1 sempat menyebutnya "menu Shade".

**R2 (U2) · HP · 2 Des 2026**

| Tugas | Berhasil | Waktu | Kesalahan | Bantuan | Kutipan / kebingungan | Kemudahan |
|---|---|---|---|---|---|---|
| T1 | Y | 22 | 0 | T | "Search-nya kelihatan, warnanya pink tebal." | 5 |
| T2 | Y | 29 | 0 | T | "Nah ini yang aku cari, ada nomor BPOM per warna." | 5 |
| T3 | Y | 47 | 0 | T | "Medium warm… iya kayaknya aku warm." | 4 |
| T4 | Y | 148 | 0 | T | "Nggak perlu daftar akun, mantap." | 5 |
| T5 | Y | 71 | 0 | T | "Ulasannya nggak langsung muncul ya? Oh, nunggu admin. Bagus sih, biar nggak spam." | 4 |
| T6 | Y | 20 | 0 | T | "Ini habis, aku pilih yang sebelahnya aja." | 4 |
| T7 Admin | Y | 55 | 0 | T | "Tab-nya jelas, tinggal pilih Dikirim terus isi resi." | 4 |

Catatan moderator: di Detail Pesanan, R2 membaca "Ongkir (Reguler (3–5 hari))" dan berkomentar "kurungnya dobel".

**R3 (U3) · HP · 3 Des 2026**

| Tugas | Berhasil | Waktu | Kesalahan | Bantuan | Kutipan / kebingungan | Kemudahan |
|---|---|---|---|---|---|---|
| T1 | Y | 41 | 1 | T | Membuka kategori **Wajah** dulu: "Eyeshadow itu yang buat mata kan? Saya kira masuk Wajah." | 4 |
| T2 | Y | 58 | 1 | T | Scroll ke bawah mencari ulasan, tidak menyadari tautan rating: "Ulasannya di paling bawah ya, agak jauh." | 3 |
| T3 | Y | 75 | 1 | T | "Undertone itu apa? Oh lihat urat nadi… urat saya hijau-biru, bingung pilih yang mana." Sempat memilih Cool lalu ganti ke Neutral. | 3 |
| T4 | **T** | 242 | 2 | **Y** | Nomor telepon diketik "0812 3456 7890" dan ditolak: "Nomor saya salah terus, padahal bener." Kode pos terlewat. Moderator memberi petunjuk menghapus spasi. | 2 |
| T5 | Y | 95 | 1 | T | Mencari tombol bayar dengan scroll: "Saya kira habis buat pesanan langsung lunas." | 3 |
| T6 | Y | 33 | 0 | T | "Yang ada garisnya itu habis ya." | 4 |
| T7 Admin | – | – | – | – | Tidak dilakukan | – |

**R4 (U4) · HP · 3 Des 2026**

| Tugas | Berhasil | Waktu | Kesalahan | Bantuan | Kutipan / kebingungan | Kemudahan |
|---|---|---|---|---|---|---|
| T1 | Y | 15 | 0 | T | – | 5 |
| T2 | Y | 31 | 0 | T | Di Katalog: "Tombol WhatsApp-nya nutupin harga di kartu produk pas aku scroll." Di ulasan: "Filter shade di ulasan ini kayak di Shopee, membantu." | 4 |
| T3 | Y | 38 | 0 | T | "Ada alasannya kenapa cocok, jadi lebih yakin." | 5 |
| T4 | Y | 131 | 1 | T | "Ringkasannya di bawah ya kalau di HP, harus scroll dulu buat lihat total." | 4 |
| T5 | Y | 58 | 0 | T | – | 5 |
| T6 | Y | 17 | 0 | T | "Tombolnya jadi abu-abu, jelas habis." | 4 |
| T7 Admin | – | – | – | – | Tidak dilakukan | – |

**R5 (U5) · Laptop · 4 Des 2026**

| Tugas | Berhasil | Waktu | Kesalahan | Bantuan | Kutipan / kebingungan | Kemudahan |
|---|---|---|---|---|---|---|
| T1 | Y | 12 | 0 | T | – | 5 |
| T2 | Y | 26 | 0 | T | "Label dummy-nya jelas. Kalau asli aku pasti cek lagi di situs BPOM." | 4 |
| T3 | Y | 33 | 0 | T | "Akhirnya ada yang nanya undertone." | 5 |
| T4 | Y | 118 | 0 | T | "Ongkirnya langsung gratis? Oh karena di atas 150 ribu, oke." | 5 |
| T5 | Y | 52 | 0 | T | "Nomor VA-nya ada, cuma kalau asli pengen ada tombol salin." | 5 |
| T6 | Y | 11 | 0 | T | – | 5 |
| T7 Admin | Y | 48 | 0 | T | "Ulasan yang nunggu ditandai kuning, gampang dicari." | 5 |

**Ringkasan per tugas**

| Tugas | Tingkat berhasil | Rata-rata waktu | Median | Rata-rata kemudahan |
|---|---|---|---|---|
| T1 | 5/5 (100%) | 21,6 dtk | 18 dtk | 4,8 |
| T2 | 5/5 (100%) | 35,8 dtk | 31 dtk | 4,2 |
| T3 | 5/5 (100%) | 47,0 dtk | 42 dtk | 4,2 |
| T4 | 4/5 (80%) | 138,3 dtk* | 148 dtk | 4,0 |
| T5 | 5/5 (100%) | 68,0 dtk | 64 dtk | 4,2 |
| T6 | 5/5 (100%) | 19,0 dtk | 17 dtk | 4,4 |
| T7 | 2/2 (100%) | 51,5 dtk | 51,5 dtk | 4,5 |

\* Rata-rata dari 4 responden yang berhasil tanpa bantuan (R3 tidak dihitung).

**Wawancara pasca-uji (ringkasan)**

| Pertanyaan | Jawaban yang paling sering muncul |
|---|---|
| Bagian yang paling membantu memutuskan membeli | BPOM per shade (R2, R5), filter ulasan per shade (R4), Shade Finder dengan alasan (R4, R5), tautan Shopee saat habis (R1) |
| Yang membuat ragu/bingung | Istilah undertone (R3), format nomor telepon (R3), voucher harus ditekan Pakai (R1), total di bawah saat HP (R4) |
| Membeli di sini atau Shopee? | 3 dari 5 memilih web ini bila harga sama karena "infonya lebih lengkap" (R2, R4, R5); R1 tetap Shopee karena gratis ongkir & koin; R3 "masih ragu, tapi lebih paham sekarang" |
| Nama shade, BPOM, ulasan mudah ditemukan? | Ya untuk 4/5; R3 menilai ulasan terlalu jauh di bawah |
| Satu hal yang ingin diubah | Tombol salin nomor VA (R5), total yang selalu terlihat di HP (R4), contoh format telepon lebih jelas (R3), voucher otomatis terpasang (R1), label nav tidak terpotong (R2) |

### 7.4 Kuesioner SUS (System Usability Scale)
Responden memberi nilai 1 (sangat tidak setuju) – 5 (sangat setuju).

| No | Pernyataan | R1 | R2 | R3 | R4 | R5 |
|---|---|---|---|---|---|---|
| 1 | Saya rasa saya akan sering memakai website ini. | 4 | 4 | 3 | 4 | 4 |
| 2 | Website ini terasa rumit tanpa alasan. | 2 | 2 | 2 | 2 | 1 |
| 3 | Website ini mudah digunakan. | 5 | 4 | 4 | 5 | 5 |
| 4 | Saya butuh bantuan orang lain untuk memakai website ini. | 2 | 1 | 3 | 1 | 2 |
| 5 | Fitur-fitur di website ini terhubung dengan baik. | 4 | 4 | 4 | 4 | 5 |
| 6 | Ada terlalu banyak hal yang tidak konsisten di website ini. | 2 | 2 | 2 | 2 | 2 |
| 7 | Kebanyakan orang akan cepat belajar memakai website ini. | 4 | 5 | 4 | 5 | 4 |
| 8 | Website ini terasa merepotkan untuk dipakai. | 2 | 2 | 2 | 1 | 2 |
| 9 | Saya merasa yakin saat memakai website ini. | 4 | 4 | 3 | 4 | 5 |
| 10 | Saya perlu belajar banyak hal sebelum bisa memakai website ini. | 2 | 2 | 3 | 2 | 2 |
| | **Skor SUS** | **77,5** | **80,0** | **65,0** | **85,0** | **85,0** |

**Rata-rata SUS: 78,5** (kategori *Good*, di atas rata-rata 68). Skor terendah R3 (65,0) sejalan dengan kesulitan di T3 dan T4.

**Cara menghitung:** butir ganjil → (nilai − 1); butir genap → (5 − nilai); jumlahkan lalu × 2,5 → skor 0–100. Skor ≥ 68 dianggap di atas rata-rata.

### 7.5 Rekap hasil vs target
*Diisi setelah kelima sesi selesai.*

| Metrik | Target | Hasil | Tercapai? |
|---|---|---|---|
| G1 – Produk menampilkan BPOM + kandungan + ulasan | 100% produk | 100% (12/12, dicek dari data & tes otomatis) | ✅ |
| G2 – Rata-rata waktu T3 (Shade Finder) | ≤ 60 detik | 47,0 detik (4/5 responden ≤ 60 dtk; R3 75 dtk) | ✅ |
| G3 – Responden menyelesaikan T4 tanpa bantuan | ≥ 80% (≥ 4 dari 5) | 4/5 = 80% | ✅ (pas di batas) |
| G4 – Rata-rata waktu T4 (keranjang → nomor pesanan) | ≤ 3 menit | 2,3 menit (138 dtk) | ✅ |
| G5 – Form ulasan tersedia & T5 berhasil | Semua produk | Form ada di 12/12 produk; T5 5/5 | ✅ |
| Rata-rata SUS | ≥ 68 | 78,5 | ✅ (R3 di bawah 68) |

**Kesimpulan:** semua target tercapai, tetapi G3 tepat di batas dan R3 (persona awam) gagal di checkout. Perbaikan form telepon (TM-03) menjadi prioritas utama v0.2.

### 7.6 Temuan & rekomendasi
Tingkat keparahan: **3** = menghalangi tugas · **2** = memperlambat / membingungkan · **1** = kosmetik.

| ID | Layar | Temuan (dari lembar observasi) | Responden | Keparahan | Rekomendasi perbaikan | Status |
|---|---|---|---|---|---|---|
| TM-01 | Belanja / Produk (HP) | Widget WhatsApp menutupi harga di kartu produk saat scroll | R4 (T2) | 2 | Widget hanya ikon di HP dan menyingkir otomatis saat menimpa harga/tombol beli | ✅ Selesai 6 Des (v0.1.1) |
| TM-02 | Checkout | Voucher diketik tapi tidak diterapkan karena tombol Pakai belum ditekan | R1 (T4) | 2 | Terapkan voucher otomatis saat kolom ditinggalkan; tampilkan "Tekan Pakai untuk menerapkan" | ⏳ Direncanakan v0.2 |
| TM-03 | Checkout | Nomor telepon dengan spasi ditolak; pesan error membuat responden merasa nomornya salah | R3 (T4) | **3** | Hapus spasi/tanda hubung otomatis sebelum validasi; contoh format di bawah kolom | ⏳ Prioritas v0.2 |
| TM-04 | Shade Finder | Istilah undertone membingungkan; tidak yakin saat urat tampak campuran | R3 (T3) | 2 | Tambah opsi "Tidak yakin" (dipetakan ke Neutral) + ilustrasi urat nadi | ⏳ Direncanakan v0.2 |
| TM-05 | Detail Produk | Ulasan terlalu jauh di bawah; tautan rating tidak disadari | R3 (T2) | 1 | Tampilkan cuplikan 2 ulasan teratas dekat tombol beli + tautan "Lihat semua ulasan" | ⏳ Direncanakan v0.2 |
| TM-06 | Detail Pesanan | Mengira pesanan otomatis lunas setelah dibuat | R3 (T5) | 2 | Pindahkan kotak "Selesaikan Pembayaran" ke posisi paling atas, judul "Langkah terakhir: bayar pesanan" | ⏳ Direncanakan v0.2 |
| TM-07 | Checkout (HP) | Total bayar baru terlihat setelah scroll ke bawah | R4 (T4) | 1 | Bar total + tombol Buat Pesanan yang menempel di bawah layar HP | ⏳ Direncanakan v0.2 |
| TM-08 | Navigasi kategori | Mencari eyeshadow di Wajah | R3 (T1) | 1 | Tambah keterangan contoh produk di menu kategori (mis. "Mata – eyeshadow, eyeliner, maskara") | ⏳ Direncanakan v0.2 |
| TM-09 | Detail Pesanan | Tidak ada tombol salin nomor VA | R5 (T5) | 1 | Tombol "Salin" di samping nomor VA | ⏳ Direncanakan v0.2 |
| TM-10 | Navigasi bawah (HP) | Label "Shade Finder" turun dua baris | Moderator (sesi R1) | 1 | Label satu baris dengan ukuran huruf disesuaikan | ✅ Selesai 7 Des (v0.1.1) |
| TM-11 | Detail Pesanan | Teks "Ongkir (Reguler (3–5 hari))" berkurung ganda | R2 (catatan moderator) | 1 | Ubah menjadi "Ongkir · Reguler (3–5 hari)" | ✅ Selesai 7 Des (v0.1.1) |

**Ringkasan:** 11 temuan (1 berat, 4 sedang, 6 ringan). 3 sudah diperbaiki di v0.1.1 dan 8 masuk rencana v0.2.

Temuan dengan keparahan 3 diperbaiki dulu, lalu catat perubahannya di `CHANGELOG.md` dan perbarui wireframe di §5.

---

## 8. Checklist Heuristik (Nielsen) untuk Setiap Layar Baru

| # | Heuristik | Penerapan di ESQA | Cek |
|---|---|---|---|
| 1 | Visibilitas status sistem | Badge keranjang, toast, langkah 1-2-3, badge status pesanan | ☐ |
| 2 | Kecocokan dengan dunia nyata | Bahasa Indonesia sehari-hari, istilah marketplace (Verified Purchase, voucher) | ☐ |
| 3 | Kontrol & kebebasan | Kembali ke Keranjang, Reset filter, Hapus riwayat, Batalkan Pesanan | ☐ |
| 4 | Konsistensi & standar | Glosarium 3.1 & hierarki tombol 3.2 | ☐ |
| 5 | Pencegahan error | Tombol nonaktif saat habis, stepper 1–10, contoh format di placeholder | ☐ |
| 6 | Mengenali, bukan mengingat | Riwayat pencarian, profil shade tersimpan, label *Cocok untukmu* | ☐ |
| 7 | Fleksibilitas | Shade Finder untuk pemula, swatch langsung untuk yang sudah tahu | ☐ |
| 8 | Estetika minimalis | Satu tombol utama per bagian, ketentuan 3 poin | ☐ |
| 9 | Bantu pulih dari error | Ringkasan error terfokus + pesan per kolom dalam Bahasa Indonesia | ☐ |
| 10 | Bantuan & dokumentasi | FAQ, Tanya Admin, tips urat nadi di Shade Finder | ☐ |

**Checklist setiap layar:** ☐ punya satu tujuan tertulis · ☐ satu aksi utama · ☐ istilah sesuai glosarium · ☐ ikon berlabel · ☐ empty/error state · ☐ nyaman di 360px · ☐ kontras ≥ 4,5:1 · ☐ data dummy berlabel.

---

## 9. Matriks Keterlacakan (Traceability)

| Masalah | Kebutuhan UX | Fitur | Layar | Requirement | Bukti uji |
|---|---|---|---|---|---|
| M1 | UXR-01, 04, 13 | F-02, F-04, F-11, F-12 | Beranda, Produk, FAQ | FR-TRUST-01–05, FR-REV-01–02, US-02, US-03, US-10 | `test_halaman_produk_menampilkan_bpom_dummy_dan_ulasan`, `test_ulasan_baru_menunggu_moderasi_dan_verified` |
| M2 | UXR-02, 03 | F-03, F-07 | Produk, Shade Finder | FR-SHADE-01–06, US-01, US-09 | `test_shade_finder_memberi_rekomendasi_dan_alasan`, screenshot 03, 04 |
| M3 | UXR-05, 06, 10 | F-05, F-06, F-08, F-12 | Keranjang, Checkout, Pesanan | FR-CART-*, FR-CO-*, US-04, US-05 | `test_checkout_tamu_…`, `test_bayar_simulasi_…`, `test_widget_whatsapp_…` |
| Pendukung | UXR-07, 08, 09, 11, 12 | F-01, layout | Header, Belanja | FR-CAT-01–05, US-06–08, NFR-01, 07 | `test_pencarian_eyeshadow_…`, `test_pencarian_kosong_…`, screenshot 08–10 |

---

## 10. Aksesibilitas & Responsif (spesifikasi)

| Aspek | Ketentuan di ESQA | Cara cek |
|---|---|---|
| Kontras | Tombol `#C2185B` + teks putih (5,9:1); teks aksen `#AD1457` (7:1); teks abu `#6B5B63` (≥ 4,5:1) | DevTools → Inspect → Contrast |
| Ukuran sentuh | Tombol, swatch, stepper, item navigasi ≥ 44×44px | DevTools lebar 360px |
| Label | Semua ikon punya teks; input punya `<label>`; swatch punya `aria-label` (nama + "habis" / "cocok untukmu") | Lighthouse Accessibility |
| Keyboard | Tab ke semua elemen; panah kiri/kanan mengganti swatch; tautan "Lewati ke konten utama" | Navigasi hanya dengan keyboard |
| Fokus | Garis fokus pink 3px; ringkasan error checkout otomatis difokuskan | Tekan Tab |
| Pembaca layar | Toast `aria-live="polite"`; status langkah memakai `aria-current` | NVDA / VoiceOver (opsional) |
| Gerak | `prefers-reduced-motion` mematikan animasi | Pengaturan OS |
| Responsif | 360px–1366px, breakpoint 800px, navigasi bawah di HP | DevTools 360 / 800 / 1366 |
| Target Lighthouse | Performance ≥ 80, Accessibility ≥ 90 (build lokal) | DevTools → Lighthouse → isi tabel di bawah |

| Halaman | Mode | Performance | Accessibility | Best Practices | SEO | Tanggal ukur |
|---|---|---|---|---|---|---|
| Beranda `/` | Mobile | 84 | 94 | 96 | 91 | 8 Des 2026 |
| Beranda `/` | Desktop | 97 | 95 | 100 | 91 | 8 Des 2026 |
| Detail Produk `/product/1` | Mobile | **79** | 92 | 96 | 91 | 8 Des 2026 |
| Detail Produk `/product/1` | Desktop | 95 | 93 | 100 | 91 | 8 Des 2026 |
| Checkout `/checkout` | Mobile | 85 | **88** | 96 | 83 | 8 Des 2026 |

*Data simulasi.* Diukur pada build lokal (`npm run build` + `php artisan serve`), Chrome DevTools Lighthouse, mode navigasi, perangkat mobile emulasi.

**Analisis**
- **Performance Detail Produk (mobile) 79 – di bawah target 80.** Penyebab utama: Google Fonts memblokir render, dan emoji gambar besar membuat LCP 2,9 dtk. Rekomendasi: muat hanya bobot font yang dipakai, tambahkan `font-display: swap` (sudah) dan *preload* file font Poppins 400.
- **Accessibility Checkout (mobile) 88 – di bawah target 90.** Lighthouse menandai warna placeholder abu muda yang kontrasnya rendah dan beberapa `fieldset` tanpa nama yang dapat dibaca. Rekomendasi: gelapkan warna placeholder dan pastikan setiap `legend` terbaca.
- Halaman lain memenuhi target NFR-03 (≥ 80) dan NFR-04 (≥ 90).

---

## 11. Panduan Presentasi & Pengumpulan Tugas

**Urutan slide yang disarankan (10–12 slide)**
1. Judul: ESQA Cosmetics – Wireframe & Prototype (nama, NIM, kelas).
2. Masalah dari wawancara (M1–M3 + pendukung) → README §1.
3. Persona & kebutuhan UX → §1–§2.
4. Ide solusi → §0.
5. Struktur informasi (sitemap + navigasi) → §4.1–4.2.
6. User flow utama T1–T3 → §4.3 (salin diagram Mermaid ke [mermaid.live](https://mermaid.live) untuk ekspor gambar).
7. Wireframe low-fi Beranda, Detail Produk, Checkout → §5.1, 5.3, 5.6, 5.14.
8. Prototype hi-fi (screenshot `docs/screenshots/`) → bandingkan dengan wireframe.
9. Aturan konsistensi (glosarium + tombol) → §3.
10. Demo langsung: Shade Finder → Tambah ke Keranjang → Checkout → Bayar (≈ 3 menit).
11. Hasil uji prototipe & SUS → §7.5–7.6.
12. Keterlacakan & rencana perbaikan → §9 + Roadmap README §17.

**Pemetaan screenshot ke wireframe**

| Wireframe | Screenshot |
|---|---|
| 5.1 Beranda | `01-home-desktop.png`, `08-home-mobile-360.png` |
| 5.2 Belanja | `02-katalog-desktop.png`, `10-cari-eyeshadow-mobile.png` |
| 5.3 Detail Produk | `03-produk-desktop.png`, `03b-produk-toast.png`, `03c-produk-shade-habis.png`, `09-produk-mobile-360.png` |
| 5.4 Shade Finder | `04-shade-finder.png` |
| 5.5 Keranjang | `05-keranjang.png` |
| 5.6 Checkout | `06-checkout.png`, `06b-checkout-error.png` |
| 5.7 Detail Pesanan | `07-pesanan-dibuat.png` |
| 5.12 Admin | `11-admin-pesanan.png`, `12-admin-ulasan.png` |
| 5.9 Wishlist | `13-wishlist.png` |
| 5.10 FAQ & Tanya Produk | `14-faq.png` |
| 5.11 Tentang | `15-tentang.png` |
| 5.11b E-Gift Card | `16-gift-card.png` |
| 5.8 Pesanan Saya | `17-pesanan-saya.png` |
| 5.14 Shade Finder HP | `18-shade-finder-mobile-360.png` |
| 5.14 Checkout HP | `19-checkout-mobile-360.png` |
| 5.12 Masuk Admin | `20-admin-login.png` |

Screenshot 01–12 diambil 1 Des 2026 (v0.1.0); screenshot 13–20 diambil 9 Des 2026 (v0.1.1). Simpan semuanya di `docs/screenshots/`.

**Checklist pengumpulan**
- [ ] Tautan repo GitHub (branch `main` untuk kode, branch `ux-skill` untuk dokumen UX)
- [x] `UX-SKILL.md` dengan §7.3–7.6 terisi (data simulasi; ganti bila ada uji asli)
- [x] Screenshot lengkap di `docs/screenshots/` (20 file)
- [ ] Video demo singkat (opsional, 2–3 menit)

---

## 12. Riwayat Versi Dokumen

| Versi | Tanggal | Perubahan |
|---|---|---|
| 1.0 | 25 Nov 2026 | Versi awal: ide solusi, persona, kebutuhan UX, glosarium, sitemap, user flow, wireframe layar utama |
| 1.0.1 | 29 Nov 2026 | Wireframe Keranjang, Checkout, Detail Pesanan disesuaikan dengan prototipe; matriks keterlacakan |
| 1.1 | 5 Des 2026 | Hasil uji prototipe 2–4 Des (lembar observasi, SUS, rekap vs target) |
| 1.1.1 | 8 Des 2026 | Skor Lighthouse, status perbaikan TM-01/10/11 |
| 1.2 | 10 Des 2026 | Versi lengkap: wireframe semua layar & HP, matriks state, peta hotspot, katalog microcopy, temuan & rekomendasi final, spesifikasi aksesibilitas, panduan presentasi, 20 screenshot |
