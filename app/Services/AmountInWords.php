<?php

namespace App\Services;

use NumberFormatter;

class AmountInWords
{
    public function toWords(float $amount, string $currency): string
    {
        $fmt = new NumberFormatter('en', NumberFormatter::SPELLOUT);

        $integer = (int) floor($amount);
        $cents   = (int) round(($amount - $integer) * 100);

        $words = strtoupper($fmt->format($integer));

        $currencyLabel = match ($currency) {
            'USD' => 'US DOLLARS',
            'EUR' => 'EUROS',
            'RWF' => 'RWF',
            default => $currency,
        };

        if ($cents > 0) {
            $centWords = strtoupper($fmt->format($cents));
            return "{$words} {$currencyLabel} AND {$centWords} CENTS ONLY";
        }

        return "{$words} {$currencyLabel} ONLY";
    }
}
