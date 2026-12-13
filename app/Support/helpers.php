<?php

if (! function_exists('rupiah')) {
    /** Format angka menjadi Rupiah, mis. 125000 → "Rp125.000". */
    function rupiah(int|float|null $value): string
    {
        return 'Rp'.number_format((int) $value, 0, ',', '.');
    }
}
