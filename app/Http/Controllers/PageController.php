<?php
namespace App\Http\Controllers;
use App\Models\Message;
use Illuminate\Http\Request;

class PageController extends Controller {
    function faq() {
        return view('faq', ['faq' => [
            ['Berapa lama pengiriman?', 'Reguler 2–5 hari kerja, Express 1–2 hari kerja. Nomor resi dikirim setelah pesanan diproses.'],
            ['Bagaimana memilih shade?', 'Gunakan halaman Find Your Shade. Hasilnya panduan, bukan jaminan karena pencahayaan dan kondisi kulit berbeda.'],
            ['Apakah harus membuat akun?', 'Tidak. Kamu bisa checkout sebagai tamu.'],
            ['Bagaimana pengembalian produk?', 'Pengajuan maksimal 7 hari setelah barang diterima via WhatsApp dengan video unboxing. Produk yang sudah dipakai tidak dapat dikembalikan.'],
            ['Apakah produk sudah BPOM?', 'Nomor BPOM tertera di setiap halaman produk (data dummy untuk tugas kuliah).'],
            ['Apakah ada gratis ongkir?', 'Ya, pengiriman reguler gratis untuk belanja di atas Rp150.000 (contoh).'],
        ]]);
    }
    function about() { return view('about'); }
    function gift() { return view('gift'); }
    function contact(Request $r) {
        $d = $r->validate(['type' => 'required|in:newsletter,complaint,question', 'email' => 'required|email', 'body' => 'nullable|max:1000'], ['required' => 'Wajib diisi', 'email' => 'Format email belum benar']);
        Message::create($d);
        return back()->with('ok', $d['type'] === 'newsletter' ? 'Terima kasih sudah berlangganan!' : 'Pesanmu sudah kami terima.');
    }
}
