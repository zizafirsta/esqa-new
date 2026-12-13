<ol class="steps" aria-label="Langkah belanja">
    @foreach (['Keranjang', 'Data & Pembayaran', 'Selesai'] as $i => $label)
        <li @class(['done' => $i + 1 < $step, 'current' => $i + 1 === $step]) @if($i + 1 === $step) aria-current="step" @endif>
            <span class="step-no">{{ $i + 1 }}</span>{{ $label }}
        </li>
    @endforeach
</ol>
