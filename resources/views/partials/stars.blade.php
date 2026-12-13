@php $r = round((float) ($rating ?? 0), 1); @endphp
<span class="stars" aria-label="Rating {{ number_format($r, 1, ',', '') }} dari 5">
    @for ($i = 1; $i <= 5; $i++)<span @class(['star', 'on' => $i <= round($r)]) aria-hidden="true">★</span>@endfor
</span>
