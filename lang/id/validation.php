<?php

// Pesan validasi Bahasa Indonesia (NFR-07). Hanya aturan yang dipakai aplikasi.
return [
    'accepted' => ':Attribute harus disetujui.',
    'between' => [
        'numeric' => ':Attribute harus di antara :min dan :max.',
        'string' => ':Attribute harus berisi :min sampai :max karakter.',
    ],
    'digits' => ':Attribute harus berisi :digits digit angka.',
    'email' => 'Format :attribute tidak valid, contoh: nama@email.com.',
    'exists' => ':Attribute yang dipilih tidak ditemukan.',
    'in' => ':Attribute yang dipilih tidak valid.',
    'integer' => ':Attribute harus berupa angka bulat.',
    'lt' => ['numeric' => ':Attribute harus lebih kecil dari :value.'],
    'max' => [
        'numeric' => ':Attribute maksimal :max.',
        'string' => ':Attribute maksimal :max karakter.',
    ],
    'min' => [
        'numeric' => ':Attribute minimal :min.',
        'string' => ':Attribute minimal :min karakter.',
    ],
    'numeric' => ':Attribute harus berupa angka.',
    'regex' => 'Format :attribute tidak valid.',
    'required' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',

    'attributes' => [
        'name' => 'nama lengkap',
        'email' => 'email',
        'phone' => 'nomor telepon',
        'address' => 'alamat lengkap',
        'province' => 'provinsi',
        'city' => 'kota/kabupaten',
        'district' => 'kecamatan',
        'postal' => 'kode pos',
        'shipping' => 'metode pengiriman',
        'payment_method' => 'metode pembayaran',
        'voucher' => 'kode voucher',
        'agree' => 'persetujuan ketentuan',
        'qty' => 'jumlah',
        'shade_id' => 'shade',
        'rating' => 'rating',
        'password' => 'password',
        'status' => 'status pesanan',
        'payment_status' => 'status pembayaran',
        'tracking' => 'nomor resi',
    ],
];
