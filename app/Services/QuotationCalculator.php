<?php

namespace App\Services;

use App\Models\Quotation;

class QuotationCalculator
{
    public function recalc(Quotation $quotation): void
    {
        $subtotal = $quotation->items()->sum('line_total');

        $vatAmount = 0;
        if ($quotation->vat_enabled) {
            $vatAmount = round($subtotal * ((float) $quotation->vat_rate / 100), 2);
        }

        $grandTotal = round($subtotal + $vatAmount, 2);

        $quotation->subtotal = $subtotal;
        $quotation->vat_amount = $vatAmount;
        $quotation->grand_total = $grandTotal;
        $quotation->amount_in_words = app(AmountInWords::class)->toWords($grandTotal, $quotation->currency);

        $quotation->save();
    }
}
