<?php
namespace Database\Seeders;
use App\Models\{Product, Review};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        $L = [['Ivory','#f6dcc8','light','neutral'],['Beige','#ecc3a3','light','warm'],['Rose','#e8b4a8','light','cool']];
        $M = [['Natural','#d8a47f','medium','neutral'],['Sand','#c98f63','medium','warm'],['Mauve','#c79488','medium','cool',0]];
        $T = [['Honey','#b87a4b','tan','warm'],['Cocoa','#9a6240','deep','neutral']];
        $info = [
         'Face'=>['8 g','Talc-free base, Mica, Silica, Dimethicone, Vitamin E, CI 77891, CI 77492 (data dummy)','Menyamarkan tampilan pori dan noda, hasil akhir natural, nyaman seharian.','Ratakan tipis dengan spons atau kuas dari tengah wajah ke luar.'],
         'Eyes'=>['4 g','Mica, Fluorphlogopite, Squalane, Caprylic Triglyceride, Vitamin E, CI 77891 (data dummy)','Pigmen tinggi, mudah diblend, tahan hingga 8 jam.','Aplikasikan dengan kuas, mulai dari warna terang lalu blend warna gelap di lipatan.'],
         'Cheeks'=>['5 g','Mica, Silica, Zinc Stearate, Jojoba Ester, Vitamin E, CI 15850 (data dummy)','Warna segar dan buildable, tekstur ringan.','Senyum, aplikasikan pada apel pipi lalu blend ke arah pelipis.'],
         'Lips'=>['3.5 ml','Isododecane, Jojoba Oil, Shea Butter, Vitamin E, Hyaluronic Acid, CI 15850 (data dummy)','Warna intens, terasa ringan, melembapkan bibir.','Oleskan dari tengah bibir lalu ratakan ke sudut.'],
         'Bundles'=>['Paket 2 produk','Lihat rincian masing-masing produk dalam paket (data dummy)','Paket hemat dengan kombinasi warna serasi.','Gunakan sesuai petunjuk masing-masing produk.'],
        ];
        $rows = [
         ['Powder Foundation','Powder Foundation','Face',89000,0,900,'Best Seller','🧴',30,[...$L,...$M,...$T]],
         ['Setting Powder','Setting Powder','Face',79000,0,700,null,'☁️',20,[...$L,...$M]],
         ['Concealer','Concealer','Face',69000,0,500,null,'🖌',25,[...$L,...$M,...$T]],
         ['Skin Tint','Skin Tint','Face',85000,0,100,'New','💧',2,[...$L,...$M]],
         ['Eyeshadow Palette','Eyeshadow','Eyes',99000,0,400,null,'👁',40,[['Nude','#c9a28f','medium','warm'],['Berry','#a8506a','medium','cool']]],
         ['Brow Pencil','Brow Pencil','Eyes',49000,0,300,null,'✏️',50,[['Brown','#6b4a3a','medium','neutral'],['Dark','#3d2b25','deep','neutral']]],
         ['Blush','Blush','Cheeks',69000,0,850,'Best Seller','🌸',35,[['Peach','#f4a58a','light','warm'],['Pink','#f08aa8','light','cool'],['Coral','#e8735c','medium','warm'],['Plum','#a24a6b','deep','cool']]],
         ['Highlighter','Highlighter','Cheeks',75000,0,150,'New','✨',3,[['Champagne','#f0d9b5','light','neutral'],['Gold','#d9a84a','tan','warm']]],
         ['Matte Lip Liquid','Matte Lip Liquid','Lips',65000,15,950,'Best Seller','💋',45,[['Nude','#c98b7a','medium','warm'],['Rosewood','#a85a68','medium','cool'],['Red','#c4203f','deep','cool']]],
         ['Lip Tint','Lip Tint','Lips',55000,0,600,null,'🍒',28,[['Cherry','#e0405e','light','cool'],['Peachy','#f29a82','light','warm']]],
         ['Lip Balm','Lip Balm','Lips',45000,0,200,null,'🫧',15,[['Clear','#f8d5dc','light','neutral']]],
         ['Glow Bundle (Blush + Lip Tint)','Bundles','Bundles',110000,10,120,'Sale','🎀',10,[['Peach Set','#f4a58a','light','warm'],['Pink Set','#f08aa8','light','cool']]],
        ];
        foreach ($rows as [$n,$c,$g,$pr,$promo,$sold,$badge,$em,$ago,$shades]) {
            $p = Product::create(['name'=>$n,'category'=>$c,'grp'=>$g,'price'=>$pr,'promo'=>$promo,'sold'=>$sold,'badge'=>$badge,'emoji'=>$em,
                'net_weight'=>$info[$g][0],'ingredients'=>$info[$g][1],'benefits'=>$info[$g][2],'tips'=>$info[$g][3],
                'is_halal'=>true,'is_vegan'=>true,'released_at'=>now()->subDays($ago)]);
            foreach ($shades as $i => $s) {
                $p->shades()->create(['name'=>$s[0],'hex'=>$s[1],'tone'=>$s[2],'undertone'=>$s[3],'stock'=>$s[4] ?? 25,
                    'bpom'=>'NA18'.sprintf('%09d', $p->id * 1000 + $i).' (dummy)']);
            }
        }
        $rv = [[1,'Natural','Aulia R.',5,'Shade Natural pas banget di kulit sawo matangku, tidak patchy dan tahan seharian.'],
         [1,'Ivory','Dinda S.',4,'Hasilnya halus, cuma agak cepat habis kalau dipakai tiap hari.'],
         [7,'Coral','Maya P.',5,'Pigmennya bagus, warnanya segar dan mudah di-blend.'],
         [7,'Peach','Salsa A.',5,'Cantik di kulit light warm, jadi favorit sehari-hari.'],
         [9,'Nude','Rina K.',4,'Matte tapi tidak bikin bibir kering, warna nude-nya cantik.'],
         [9,'Red','Tiara W.',5,'Merah klasik yang tahan lama, tidak transfer berlebihan.'],
         [10,'Cherry','Putri N.',4,'Ringan dan natural, cocok buat ke kampus.'],
         [3,'Beige','Nabila F.',5,'Coverage-nya pas untuk menutup noda tanpa terlihat tebal.']];
        foreach ($rv as $i => [$pid,$sh,$nm,$r,$tx]) {
            Review::create(['product_id'=>$pid,'shade_name'=>$sh,'reviewer'=>$nm,'rating'=>$r,'body'=>$tx,'approved'=>true,'dummy'=>true,'created_at'=>now()->subDays(20 - $i * 2)]);
        }
    }
}
