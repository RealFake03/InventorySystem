<?php

namespace App\Support;

use Illuminate\Support\Number;

class Currency
{
    /**
     * Format an amount as Philippine peso for display (en_PH).
     */
    public static function format(float $amount): string
    {
        if (extension_loaded('intl')) {
            return Number::currency($amount, 'PHP', 'en_PH');
        }

        return '₱'.number_format($amount, 2, '.', ',');
    }
}
