<?php

/*
|--------------------------------------------------------------------------
| Konfigurasi bisnis ESQA Cosmetics (prototipe)
|--------------------------------------------------------------------------
| Semua aturan harga, ongkir, voucher, dan tautan resmi dikumpulkan di sini
| agar mudah diubah tanpa menyentuh controller atau view.
*/

return [
    'admin_password' => env('ADMIN_PASSWORD', 'esqa-admin'),

    'per_page' => 8,                 // FR-CAT-01
    'search_history_limit' => 5,     // FR-CAT-03
    'max_qty_per_shade' => 10,       // FR-CART-02

    'vouchers' => [                  // FR-CO-03
        'ESQA10' => ['label' => 'Diskon 10%', 'percent' => 10],
    ],

    'shipping' => [                  // FR-CO-04
        'reguler' => ['label' => 'Reguler (3–5 hari)', 'cost' => 15000],
        'express' => ['label' => 'Express (1–2 hari)', 'cost' => 30000],
    ],
    'free_shipping_min' => 150000,

    'payment_methods' => [           // FR-CO-07 (simulasi)
        'va' => 'Virtual Account Bank',
        'qris' => 'QRIS / E-Wallet',
    ],

    // Jenis produk yang dipakai Shade Finder (produk yang warnanya menyesuaikan kulit).
    'shade_finder' => [
        'base' => ['Foundation', 'Cushion', 'Concealer', 'Bedak'],
        'color' => ['Lip Matte', 'Lip Tint', 'Lip Cream', 'Blush On'],
    ],

    'order_statuses' => ['Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'],
    'payment_statuses' => ['Belum dibayar', 'Lunas (simulasi)'],

    'tones' => [
        'light' => ['label' => 'Light (cerah)', 'hex' => '#F3D7C2', 'hint' => 'Kulit cerah, mudah kemerahan saat terkena matahari.'],
        'medium' => ['label' => 'Medium (kuning langsat)', 'hex' => '#E0B48F', 'hint' => 'Warna kulit paling umum di Indonesia.'],
        'tan' => ['label' => 'Tan (sawo matang)', 'hex' => '#C08A5E', 'hint' => 'Kulit sawo matang, mudah menggelap.'],
        'deep' => ['label' => 'Deep (gelap)', 'hex' => '#8A5A3B', 'hint' => 'Kulit cokelat gelap.'],
    ],
    'undertones' => [
        'warm' => ['label' => 'Warm (hangat)', 'hint' => 'Urat nadi tampak hijau, cocok perhiasan emas.'],
        'cool' => ['label' => 'Cool (dingin)', 'hint' => 'Urat nadi tampak biru/ungu, cocok perhiasan perak.'],
        'neutral' => ['label' => 'Neutral (netral)', 'hint' => 'Urat nadi campuran hijau dan biru, cocok emas & perak.'],
    ],

    // Ganti dengan tautan resmi sebelum dipakai di luar tugas kuliah.
    'links' => [
        'whatsapp' => env('ESQA_WHATSAPP', '6281200000000'),
        'shopee' => env('ESQA_SHOPEE_URL', 'https://shopee.co.id/search?keyword=esqa%20official'),
        'instagram' => env('ESQA_INSTAGRAM_URL', 'https://www.instagram.com/esqacosmetics/'),
        'tiktok' => env('ESQA_TIKTOK_URL', 'https://www.tiktok.com/search?q=esqa%20cosmetics'),
    ],
];
