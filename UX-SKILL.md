---
name: esqa-ux-skill
description: Panduan UX lengkap ESQA Cosmetics – kebutuhan UX, user flow, struktur informasi, wireframe per layar, aturan konsistensi, dan skenario uji prototipe. Pakai saat merancang, mengubah, atau menilai layar ESQA.
---

# UX Skill – ESQA Cosmetics (Wireframe & Prototype)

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
**Tujuan:** kembali ke produk yang disimpan. **Aksi utama:** klik kartu produk. Kartu + tombol *Hapus dari Wishlist*; empty state dengan *Mulai Belanja*.

### 5.10 FAQ & Tanya Produk `/faq`
**Tujuan:** menjawab keraguan umum dan menyediakan cara bertanya (U2). **Aksi utama:** *Kirim Pertanyaan*.
Kelompok FAQ (Belanja & Akun · Keamanan Produk · Pembayaran & Pengiriman) dalam bentuk buka-tutup → form Email + Pertanyaan.

### 5.11 Tentang `/about` & E-Gift Card `/gift-card`
- **Tentang** – membangun kepercayaan merek (aman & transparan, shade inklusif, ulasan jujur). Aksi utama: *Mulai Belanja*.
- **E-Gift Card** – tampilan nominal (Rp50.000/100.000/250.000) dengan info "belum tersedia"; tombol beli dinonaktifkan dengan label *segera hadir* agar ekspektasi jelas.

### 5.12 Admin – Masuk `/admin/login` & Panel `/admin`
**Tujuan:** admin mengelola toko. **Aksi utama:** *Masuk* / *Simpan* per baris / *Setujui*.
```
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

---

## 7. Skenario Uji Prototipe (Usability Test)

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

**Lembar observasi (per peserta)**
| Tugas | Berhasil (Y/T) | Waktu | Jumlah kesalahan | Kutipan / kebingungan | Skor kemudahan (1–5) |
|---|---|---|---|---|---|
| T1 | | | | | |
| … | | | | | |

Setelah tes, ajukan 3 pertanyaan: (1) Bagian mana yang paling membantu memutuskan membeli? (2) Apa yang membuatmu ragu? (3) Apakah kamu akan membeli di web ini dibanding Shopee? Mengapa?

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
