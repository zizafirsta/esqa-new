<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * SEMUA DATA DI SINI ADALAH DUMMY untuk keperluan tugas wireframe & prototype.
 * Nama produk, shade, harga, nomor BPOM, status halal/vegan tidak mewakili data resmi.
 */
class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $bpomSeq = 1000;
        $bpom = function () use (&$bpomSeq) {
            return 'NA1823'.str_pad((string) $bpomSeq++, 7, '0', STR_PAD_LEFT);
        };

        foreach ($this->products() as $data) {
            $shades = $data['shades'];
            unset($data['shades']);
            $product = Product::create($data);
            foreach ($shades as [$name, $hex, $tone, $undertone, $stock]) {
                $product->shades()->create([
                    'name' => $name,
                    'hex' => $hex,
                    'tone' => $tone,
                    'undertone' => $undertone,
                    'stock' => $stock,
                    'bpom' => $bpom(),
                ]);
            }
        }
    }

    private function products(): array
    {
        return [
            [
                'name' => 'Flawless Matte Foundation', 'category' => 'Foundation', 'grp' => 'Wajah',
                'price' => 139000, 'promo' => 119000, 'sold' => 1840, 'badge' => 'Terlaris', 'emoji' => '🧴',
                'net_weight' => '30 ml', 'released_at' => '2025-03-10', 'is_halal' => true, 'is_vegan' => false,
                'description' => 'Foundation matte ringan dengan coverage medium-to-full yang tahan hingga 12 jam.',
                'ingredients' => 'Aqua, Cyclopentasiloxane, Titanium Dioxide, Glycerin, Niacinamide, Iron Oxides, Tocopherol.',
                'benefits' => 'Menyamarkan noda dan pori, mengontrol minyak, tidak terasa berat.',
                'tips' => 'Ambil 1–2 pump, ratakan dari tengah wajah ke luar dengan sponge lembap.',
                'shades' => [
                    ['01 Ivory', '#F2D4BE', 'light', 'cool', 25],
                    ['02 Porcelain', '#EFCFB0', 'light', 'neutral', 18],
                    ['03 Natural Beige', '#E2B790', 'medium', 'neutral', 30],
                    ['04 Warm Sand', '#D9A97C', 'medium', 'warm', 22],
                    ['05 Honey', '#C48D5E', 'tan', 'warm', 12],
                    ['06 Caramel', '#A9714A', 'tan', 'neutral', 0],
                    ['07 Mocha', '#82543A', 'deep', 'warm', 9],
                ],
            ],
            [
                'name' => 'Glow Cushion SPF 30', 'category' => 'Cushion', 'grp' => 'Wajah',
                'price' => 159000, 'promo' => null, 'sold' => 960, 'badge' => 'Baru', 'emoji' => '🪞',
                'net_weight' => '15 g', 'released_at' => '2026-10-01', 'is_halal' => true, 'is_vegan' => true,
                'description' => 'Cushion dewy dengan SPF 30 untuk tampilan segar sehari-hari.',
                'ingredients' => 'Water, Zinc Oxide, Hyaluronic Acid, Centella Asiatica Extract, Iron Oxides.',
                'benefits' => 'Melembapkan, melindungi dari sinar UV, hasil akhir glowing natural.',
                'tips' => 'Tepuk-tepuk puff ke kulit secara tipis lalu tambahkan lapisan di area yang perlu.',
                'shades' => [
                    ['C1 Fair', '#F3D9C6', 'light', 'cool', 20],
                    ['C2 Light Beige', '#EAC6A5', 'light', 'warm', 16],
                    ['C3 Natural', '#DDB08A', 'medium', 'neutral', 24],
                    ['C4 Tan', '#BF8A5F', 'tan', 'warm', 10],
                ],
            ],
            [
                'name' => 'Cover Up Concealer', 'category' => 'Concealer', 'grp' => 'Wajah',
                'price' => 89000, 'promo' => 75000, 'sold' => 1320, 'badge' => 'Promo', 'emoji' => '🖌️',
                'net_weight' => '6 ml', 'released_at' => '2025-08-20', 'is_halal' => true, 'is_vegan' => true,
                'description' => 'Concealer full coverage untuk lingkaran hitam dan noda bekas jerawat.',
                'ingredients' => 'Dimethicone, Water, Titanium Dioxide, Caffeine, Iron Oxides, Vitamin E.',
                'benefits' => 'Menutup noda tanpa crease, ringan di area bawah mata.',
                'tips' => 'Aplikasikan bentuk segitiga di bawah mata, baurkan dengan jari manis.',
                'shades' => [
                    ['Vanilla', '#F1D5BD', 'light', 'neutral', 14],
                    ['Almond', '#DFB48D', 'medium', 'warm', 21],
                    ['Hazel', '#C9946A', 'tan', 'neutral', 11],
                    ['Espresso', '#7E5035', 'deep', 'cool', 6],
                ],
            ],
            [
                'name' => 'Silky Loose Powder', 'category' => 'Bedak', 'grp' => 'Wajah',
                'price' => 99000, 'promo' => null, 'sold' => 870, 'badge' => null, 'emoji' => '🌸',
                'net_weight' => '12 g', 'released_at' => '2024-11-05', 'is_halal' => true, 'is_vegan' => false,
                'description' => 'Bedak tabur halus untuk mengunci makeup dan mengurangi kilap.',
                'ingredients' => 'Talc, Silica, Mica, Zinc Stearate, Rice Powder.',
                'benefits' => 'Mengunci makeup, hasil akhir blur, tidak membuat abu-abu.',
                'tips' => 'Gunakan puff, tekan lembut di area T lalu sapu sisa bedak dengan kuas.',
                'shades' => [
                    ['Translucent', '#F6E6DA', 'light', 'neutral', 40],
                    ['Natural', '#E4C09F', 'medium', 'neutral', 28],
                    ['Tan', '#C79670', 'tan', 'warm', 15],
                ],
            ],
            [
                'name' => 'Cheek Pop Blush', 'category' => 'Blush On', 'grp' => 'Wajah',
                'price' => 79000, 'promo' => 69000, 'sold' => 640, 'badge' => null, 'emoji' => '🍑',
                'net_weight' => '5 g', 'released_at' => '2026-02-14', 'is_halal' => true, 'is_vegan' => true,
                'description' => 'Blush bertekstur lembut dengan pigmen buildable.',
                'ingredients' => 'Talc, Mica, Dimethicone, Squalane, Iron Oxides, CI 15850.',
                'benefits' => 'Memberi rona segar alami, mudah dibaurkan.',
                'tips' => 'Senyum, lalu sapukan ke tulang pipi ke arah pelipis.',
                'shades' => [
                    ['Peach Kiss', '#F2A68A', 'light', 'warm', 19],
                    ['Rosy Pink', '#E78AA1', 'medium', 'cool', 23],
                    ['Terracotta', '#C8694F', 'tan', 'warm', 12],
                ],
            ],
            [
                'name' => 'Nude Eyeshadow Palette', 'category' => 'Eyeshadow', 'grp' => 'Mata',
                'price' => 149000, 'promo' => 129000, 'sold' => 1100, 'badge' => 'Terlaris', 'emoji' => '🎨',
                'net_weight' => '9 x 1,2 g', 'released_at' => '2025-06-01', 'is_halal' => true, 'is_vegan' => false,
                'description' => 'Palet 9 warna nude matte dan shimmer untuk tampilan harian hingga pesta.',
                'ingredients' => 'Talc, Mica, Magnesium Stearate, Dimethicone, Iron Oxides, Titanium Dioxide.',
                'benefits' => 'Pigmented, mudah dibaurkan, minim fall-out.',
                'tips' => 'Mulai dari warna terang di seluruh kelopak, gelapkan bagian lipatan mata.',
                'shades' => [
                    ['Warm Nude', '#C99372', 'medium', 'warm', 17],
                    ['Rose Nude', '#C58A8A', 'medium', 'cool', 13],
                ],
            ],
            [
                'name' => 'Pastel Mini Eyeshadow', 'category' => 'Eyeshadow', 'grp' => 'Mata',
                'price' => 69000, 'promo' => null, 'sold' => 410, 'badge' => 'Baru', 'emoji' => '✨',
                'net_weight' => '4 x 1 g', 'released_at' => '2026-11-20', 'is_halal' => false, 'is_vegan' => true,
                'description' => 'Palet mini 4 warna pastel shimmer, praktis dibawa bepergian.',
                'ingredients' => 'Mica, Talc, Synthetic Fluorphlogopite, Caprylyl Glycol.',
                'benefits' => 'Kilau halus, warna pastel cerah.',
                'tips' => 'Gunakan jari untuk hasil shimmer paling maksimal.',
                'shades' => [
                    ['Lilac Dream', '#C7A6D9', 'light', 'cool', 20],
                    ['Peach Glow', '#F3B48E', 'light', 'warm', 15],
                ],
            ],
            [
                'name' => 'Precise Liquid Eyeliner', 'category' => 'Eyeliner', 'grp' => 'Mata',
                'price' => 65000, 'promo' => null, 'sold' => 920, 'badge' => null, 'emoji' => '🖊️',
                'net_weight' => '0,6 ml', 'released_at' => '2024-09-12', 'is_halal' => true, 'is_vegan' => true,
                'description' => 'Eyeliner cair ujung kuas tipis, waterproof dan smudge-proof.',
                'ingredients' => 'Water, Acrylates Copolymer, Black 2, Butylene Glycol.',
                'benefits' => 'Garis tajam, tahan air, cepat kering.',
                'tips' => 'Tarik garis tipis dari sudut dalam ke luar, tebalkan di ujung.',
                'shades' => [
                    ['Jet Black', '#1E1E1E', 'light', 'neutral', 35],
                    ['Brown', '#5A3A2A', 'medium', 'warm', 22],
                ],
            ],
            [
                'name' => 'Volume Up Mascara', 'category' => 'Mascara', 'grp' => 'Mata',
                'price' => 85000, 'promo' => 72000, 'sold' => 780, 'badge' => null, 'emoji' => '👁️',
                'net_weight' => '8 ml', 'released_at' => '2025-12-01', 'is_halal' => true, 'is_vegan' => false,
                'description' => 'Maskara pelentik dan penebal bulu mata, tahan seharian.',
                'ingredients' => 'Water, Beeswax, Carnauba Wax, Black Iron Oxide, Panthenol.',
                'benefits' => 'Melentikkan, menebalkan, tidak menggumpal.',
                'tips' => 'Sapukan zig-zag dari pangkal ke ujung bulu mata.',
                'shades' => [
                    ['Black', '#151515', 'light', 'neutral', 26],
                ],
            ],
            [
                'name' => 'Velvet Lip Matte', 'category' => 'Lip Matte', 'grp' => 'Bibir',
                'price' => 75000, 'promo' => 59000, 'sold' => 2150, 'badge' => 'Terlaris', 'emoji' => '💄',
                'net_weight' => '4,5 g', 'released_at' => '2025-01-15', 'is_halal' => true, 'is_vegan' => true,
                'description' => 'Lip cream matte transferproof dengan tekstur velvet yang tidak membuat bibir kering.',
                'ingredients' => 'Isododecane, Dimethicone, Kaolin, Shea Butter, Vitamin E, CI 77491.',
                'benefits' => 'Warna intens sekali oles, ringan, tahan hingga 8 jam.',
                'tips' => 'Oleskan dari tengah bibir ke luar, tunggu 30 detik hingga set.',
                'shades' => [
                    ['Rose Nude', '#C27C7C', 'light', 'cool', 30],
                    ['Pink Blossom', '#D9668A', 'light', 'cool', 24],
                    ['Brick Red', '#A3453A', 'tan', 'warm', 15],
                    ['Mauve', '#9C5F72', 'medium', 'neutral', 0],
                    ['Chili', '#B23A2E', 'deep', 'warm', 11],
                    ['Caramel Nude', '#B07A5E', 'medium', 'warm', 20],
                ],
            ],
            [
                'name' => 'Juicy Lip Tint', 'category' => 'Lip Tint', 'grp' => 'Bibir',
                'price' => 59000, 'promo' => null, 'sold' => 1250, 'badge' => null, 'emoji' => '🍓',
                'net_weight' => '4 g', 'released_at' => '2026-05-05', 'is_halal' => true, 'is_vegan' => true,
                'description' => 'Lip tint ringan dengan efek bibir segar alami.',
                'ingredients' => 'Water, Glycerin, Propanediol, Strawberry Extract, CI 15985.',
                'benefits' => 'Warna natural, tidak lengket, bisa untuk pipi.',
                'tips' => 'Tap di bagian dalam bibir lalu baurkan untuk efek gradasi.',
                'shades' => [
                    ['Cherry', '#C8324A', 'medium', 'cool', 18],
                    ['Coral', '#E8735E', 'light', 'warm', 22],
                    ['Berry', '#8E2F4F', 'deep', 'cool', 14],
                ],
            ],
            [
                'name' => 'Moist Lip Cream', 'category' => 'Lip Cream', 'grp' => 'Bibir',
                'price' => 69000, 'promo' => null, 'sold' => 530, 'badge' => null, 'emoji' => '💋',
                'net_weight' => '4,2 g', 'released_at' => '2024-07-01', 'is_halal' => true, 'is_vegan' => false,
                'description' => 'Lip cream satin yang melembapkan dengan warna kaya pigmen.',
                'ingredients' => 'Polybutene, Jojoba Oil, Shea Butter, Hyaluronic Acid, CI 45410.',
                'benefits' => 'Melembapkan, hasil satin, nyaman dipakai lama.',
                'tips' => 'Gunakan lip liner dengan warna senada agar lebih rapi.',
                'shades' => [
                    ['Soft Pink', '#E08DA4', 'light', 'cool', 16],
                    ['Nude Peach', '#D99A7E', 'medium', 'warm', 13],
                    ['Plum', '#7D3B57', 'deep', 'neutral', 9],
                ],
            ],
        ];
    }
}
