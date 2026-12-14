<?php

namespace App\Support;

class Format
{
    /** 6000 -> "Rp 6.000" */
    public static function rupiah(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }
}
