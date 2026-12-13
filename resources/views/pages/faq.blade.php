@extends('layouts.app')
@section('title', 'FAQ & Tanya Produk')

@php
    $faqs = [
        'Belanja & Akun' => [
            'Apakah saya harus daftar akun untuk belanja?' => 'Tidak. Kamu bisa checkout sebagai tamu. Pesanan tersimpan di menu Pesanan selama sesi browser aktif.',
            'Bagaimana cara memilih shade yang cocok?' => 'Gunakan Shade Finder: pilih warna kulit (tone) dan undertone, lalu lihat rekomendasi beserta alasannya. Di halaman produk, nama shade, tone, dan undertone tampil di dekat swatch.',
        ],
        'Keamanan Produk' => [
            'Apakah produk ESQA terdaftar di BPOM?' => 'Nomor BPOM ditampilkan per shade di halaman produk. Pada prototipe ini nomor tersebut adalah data dummy dan diberi label “(dummy)”.',
            'Apa arti label “Verified Purchase” dan “Ulasan contoh”?' => '“Verified Purchase” berarti pengulas pernah memesan produk tersebut. “Ulasan contoh” adalah ulasan dummy untuk keperluan prototipe. Semua ulasan baru dimoderasi admin.',
        ],
        'Pembayaran & Pengiriman' => [
            'Metode pembayaran apa saja yang tersedia?' => 'Virtual Account bank dan QRIS/E-Wallet. Di prototipe ini pembayaran hanya simulasi.',
            'Berapa ongkos kirimnya?' => 'Reguler Rp15.000 (gratis jika total setelah diskon ≥ Rp150.000) dan Express Rp30.000.',
            'Bisakah pesanan dibatalkan?' => 'Bisa, selama status pesanan masih Diproses dan belum dibayar. Buka menu Pesanan lalu tekan Batalkan Pesanan.',
            'Bagaimana jika shade yang saya mau habis?' => 'Shade habis ditandai “Habis”. Kamu bisa memilih shade lain atau membeli di toko Shopee resmi ESQA melalui tautan di halaman produk.',
        ],
    ];
@endphp

@section('content')
{{-- Tujuan layar: menjawab pertanyaan umum dan menyediakan cara bertanya produk (U2). --}}
<div class="container narrow">
    @include('partials.breadcrumb', ['items' => ['FAQ & Tanya Produk' => null]])
    <div class="page-head"><h1>FAQ & Tanya Produk</h1></div>

    @foreach ($faqs as $group => $items)
        <h2 class="h3">{{ $group }}</h2>
        <div class="faq">
            @foreach ($items as $q => $a)
                <details><summary>{{ $q }}</summary><p>{{ $a }}</p></details>
            @endforeach
        </div>
    @endforeach

    <section class="card" id="tanya">
        <h2>Masih ada pertanyaan?</h2>
        <p class="muted">Kirim pertanyaan lewat form ini atau chat admin lewat tombol <strong>Tanya Admin</strong> (WhatsApp).</p>
        @php $cb = $errors->contact; @endphp
        <form action="{{ route('contact') }}" method="POST" novalidate>
            @csrf
            <label class="field">
                <span>Email untuk balasan</span>
                <input type="email" name="email" value="{{ $cb->any() ? old('email') : '' }}" required>
                @if ($cb->has('email'))<span class="field-error">{{ $cb->first('email') }}</span>@endif
            </label>
            <label class="field">
                <span>Pertanyaan</span>
                <textarea name="body" rows="3" required placeholder="mis. Shade 03 cocok untuk kulit sawo matang?">{{ $cb->any() ? old('body') : '' }}</textarea>
                @if ($cb->has('body'))<span class="field-error">{{ $cb->first('body') }}</span>@endif
            </label>
            <button class="btn btn-primary" type="submit">Kirim Pertanyaan</button>
        </form>
    </section>
</div>
@endsection
