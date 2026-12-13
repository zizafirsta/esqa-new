<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Ulasan contoh (dummy) – ditandai dummy=true dan tampil dengan label "Ulasan contoh" (FR-TRUST-04).
 */
class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $names = ['Nadia', 'Putri A.', 'Rina', 'Salsa', 'Dewi K.', 'Ayu', 'Mega', 'Fitri', 'Tasya', 'Lala'];
        $bodies = [
            5 => ['Shade-nya pas banget di kulitku, tidak abu-abu. Bakal beli lagi!', 'Teksturnya ringan, nyaman dipakai seharian di kampus.', 'Warnanya sama persis dengan swatch di web, suka!'],
            4 => ['Bagus dan awet, cuma perlu dibaurkan cepat.', 'Hasilnya natural, sesuai harga. Pengiriman juga cepat.', 'Cocok untuk kulit berminyak, tapi kemasannya agak kecil.'],
            3 => ['Lumayan, tapi warnanya sedikit lebih gelap dari dugaan.', 'Oke untuk harian, untuk acara perlu touch up.'],
        ];

        $i = 0;
        foreach (Product::with('shades')->get() as $product) {
            $count = 3 + ($product->id % 3);
            for ($n = 0; $n < $count; $n++, $i++) {
                $rating = [5, 5, 4, 5, 3, 4][$i % 6];
                $shade = $product->shades[$n % $product->shades->count()];
                $list = $bodies[$rating];
                $product->reviews()->create([
                    'shade_name' => $shade->name,
                    'reviewer' => $names[$i % count($names)],
                    'rating' => $rating,
                    'body' => $list[$i % count($list)],
                    'verified' => false,
                    'approved' => true,
                    'dummy' => true,
                    'created_at' => now()->subDays(3 + $i * 2),
                    'updated_at' => now()->subDays(3 + $i * 2),
                ]);
            }
        }

        // Satu ulasan menunggu moderasi agar fitur admin dapat didemokan (FR-TRUST-05).
        Product::first()?->reviews()->create([
            'shade_name' => '03 Natural Beige',
            'reviewer' => 'Pengunjung Uji',
            'rating' => 4,
            'body' => 'Ulasan ini menunggu persetujuan admin (contoh moderasi).',
            'verified' => false,
            'approved' => false,
            'dummy' => true,
        ]);
    }
}
