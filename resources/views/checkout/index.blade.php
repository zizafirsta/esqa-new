@extends('layouts.app')
@section('title', 'Checkout')

@php
    $afterPromo = $summary['subtotal'] - $summary['promo_discount'];
    $calc = [
        'subtotal' => $summary['subtotal'],
        'promo' => $summary['promo_discount'],
        'vouchers' => config('esqa.vouchers'),
        'shipping' => collect(config('esqa.shipping'))->map(fn ($s) => $s['cost']),
        'freeMin' => config('esqa.free_shipping_min'),
    ];
    $field = function ($name) use ($errors) { return $errors->has($name) ? 'aria-invalid=true aria-describedby=err-'.$name : ''; };
@endphp

@section('content')
{{-- Tujuan layar: mengisi data pengiriman & pembayaran dalam satu halaman, tanpa login (US-04). --}}
<div class="container">
    @include('partials.checkout-steps', ['step' => 2])
    <h1>Checkout</h1>
    <p class="muted">Isi data di bawah, lalu tekan <strong>Buat Pesanan</strong>. Tidak perlu daftar akun.</p>

    @if ($errors->any())
        <div class="alert alert-error" role="alert" tabindex="-1" data-focus>
            <strong>Periksa kembali {{ $errors->count() }} isian berikut:</strong>
            <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('checkout.store') }}" method="POST" class="checkout-layout" data-checkout data-calc='@json($calc)' novalidate>
        @csrf
        <div class="checkout-main">
            <fieldset class="card form-section">
                <legend><span class="step-no">1</span> Kontak</legend>
                <div class="form-grid">
                    <label class="field">
                        <span>Nama lengkap</span>
                        <input name="name" value="{{ old('name') }}" autocomplete="name" required {!! $field('name') !!}>
                        @error('name')<span class="field-error" id="err-name">{{ $message }}</span>@enderror
                    </label>
                    <label class="field">
                        <span>Email</span>
                        <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="nama@email.com" required {!! $field('email') !!}>
                        @error('email')<span class="field-error" id="err-email">{{ $message }}</span>@enderror
                    </label>
                    <label class="field">
                        <span>Nomor telepon / WhatsApp</span>
                        <input type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" placeholder="08xxxxxxxxxx atau +628…" required {!! $field('phone') !!}>
                        @error('phone')<span class="field-error" id="err-phone">{{ $message }}</span>@enderror
                    </label>
                </div>
            </fieldset>

            <fieldset class="card form-section">
                <legend><span class="step-no">2</span> Alamat Pengiriman</legend>
                <label class="field">
                    <span>Alamat lengkap</span>
                    <textarea name="address" rows="2" autocomplete="street-address" placeholder="Nama jalan, nomor rumah, RT/RW, patokan" required {!! $field('address') !!}>{{ old('address') }}</textarea>
                    @error('address')<span class="field-error" id="err-address">{{ $message }}</span>@enderror
                </label>
                <div class="form-grid">
                    @foreach (['province' => ['Provinsi', 'mis. Jawa Barat'], 'city' => ['Kota/Kabupaten', 'mis. Bandung'], 'district' => ['Kecamatan', 'mis. Coblong'], 'postal' => ['Kode pos', '5 digit']] as $n => [$label, $ph])
                        <label class="field">
                            <span>{{ $label }}</span>
                            <input name="{{ $n }}" value="{{ old($n) }}" placeholder="{{ $ph }}" required
                                   @if($n === 'postal') inputmode="numeric" maxlength="5" pattern="\d{5}" autocomplete="postal-code" @endif {!! $field($n) !!}>
                            @error($n)<span class="field-error" id="err-{{ $n }}">{{ $message }}</span>@enderror
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <fieldset class="card form-section">
                <legend><span class="step-no">3</span> Pengiriman</legend>
                <div class="option-grid two">
                    @foreach (config('esqa.shipping') as $key => $s)
                        <label class="option-card">
                            <input type="radio" name="shipping" value="{{ $key }}" @checked(old('shipping', 'reguler') === $key) required>
                            <strong>{{ $s['label'] }}</strong>
                            <small>{{ rupiah($s['cost']) }}@if($key === 'reguler') · gratis jika total ≥ {{ rupiah(config('esqa.free_shipping_min')) }}@endif</small>
                        </label>
                    @endforeach
                </div>
                @error('shipping')<span class="field-error">{{ $message }}</span>@enderror
            </fieldset>

            <fieldset class="card form-section">
                <legend><span class="step-no">4</span> Pembayaran <small class="muted">(simulasi)</small></legend>
                <div class="option-grid two">
                    @foreach (config('esqa.payment_methods') as $key => $label)
                        <label class="option-card">
                            <input type="radio" name="payment_method" value="{{ $key }}" @checked(old('payment_method', 'va') === $key) required>
                            <strong>{{ $label }}</strong>
                            <small>{{ $key === 'va' ? 'Nomor VA muncul setelah pesanan dibuat' : 'Kode QR muncul setelah pesanan dibuat' }}</small>
                        </label>
                    @endforeach
                </div>
                @error('payment_method')<span class="field-error">{{ $message }}</span>@enderror
            </fieldset>

            <div class="card form-section terms">
                <h2 class="h3">Ketentuan Singkat</h2>
                <ul>
                    <li>Pesanan dapat dibatalkan selama berstatus <strong>Diproses</strong> dan belum dibayar.</li>
                    <li>Pembayaran di prototipe ini hanya <strong>simulasi</strong>; tidak ada uang yang ditarik.</li>
                    <li>Data kamu hanya dipakai untuk memproses pesanan ini.</li>
                </ul>
                <label class="check">
                    <input type="checkbox" name="agree" value="1" @checked(old('agree')) required {!! $field('agree') !!}>
                    Saya setuju dengan ketentuan belanja di atas.
                </label>
                @error('agree')<span class="field-error" id="err-agree">{{ $message }}</span>@enderror
            </div>
        </div>

        <aside class="summary card" aria-label="Ringkasan pesanan">
            <h2>Ringkasan Pesanan</h2>
            @error('cart')<p class="field-error">{{ $message }}</p>@enderror
            <ul class="summary-items">
                @foreach ($lines as $line)
                    <li><span class="dot" style="background: {{ $line->shade->hex }}"></span><span>{{ $line->product->name }}<small>{{ $line->shade->name }} × {{ $line->qty }}</small></span><b>{{ rupiah($line->line_total) }}</b></li>
                @endforeach
            </ul>

            <div class="voucher">
                <label for="voucher">Kode voucher</label>
                <div class="inline-field">
                    <input id="voucher" name="voucher" value="{{ old('voucher') }}" placeholder="mis. ESQA10" data-voucher {!! $field('voucher') !!}>
                    <button type="button" class="btn btn-outline" data-voucher-apply>Pakai</button>
                </div>
                <p class="small" data-voucher-msg aria-live="polite">@error('voucher'){{ $message }}@enderror</p>
            </div>

            <dl>
                <div><dt>Subtotal</dt><dd data-sum="subtotal">{{ rupiah($summary['subtotal']) }}</dd></div>
                <div class="discount" @if(!$summary['promo_discount']) hidden @endif><dt>Hemat promo</dt><dd data-sum="promo">−{{ rupiah($summary['promo_discount']) }}</dd></div>
                <div class="discount" data-row="voucher" @if(!$summary['voucher_discount']) hidden @endif><dt>Voucher</dt><dd data-sum="voucher">−{{ rupiah($summary['voucher_discount']) }}</dd></div>
                <div><dt>Ongkir</dt><dd data-sum="shipping">{{ $summary['shipping_cost'] ? rupiah($summary['shipping_cost']) : 'Gratis' }}</dd></div>
                <div class="total"><dt>Total bayar</dt><dd data-sum="total">{{ rupiah($summary['total']) }}</dd></div>
            </dl>
            <button type="submit" class="btn btn-primary btn-lg btn-block">Buat Pesanan</button>
            <a href="{{ route('cart') }}" class="btn btn-ghost btn-block">Kembali ke Keranjang</a>
        </aside>
    </form>
</div>
@endsection
