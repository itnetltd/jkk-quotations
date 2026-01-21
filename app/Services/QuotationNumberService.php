<?php

namespace App\Services;

use App\Models\QuotationSequence;
use Illuminate\Support\Facades\DB;

class QuotationNumberService
{
    public function generate(string $prefix, \DateTimeInterface $date): string
    {
        $year = (int) $date->format('Y');
        $yy   = $date->format('y');

        return DB::transaction(function () use ($prefix, $year, $yy) {
            $seq = QuotationSequence::query()->lockForUpdate()->firstOrCreate(
                ['prefix' => $prefix, 'year' => $year],
                ['last_number' => 0]
            );

            $seq->last_number += 1;
            $seq->save();

            $numberPadded = str_pad((string) $seq->last_number, 3, '0', STR_PAD_LEFT);

            return "{$prefix}/{$numberPadded}/{$yy}";
        });
    }
}
