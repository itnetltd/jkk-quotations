<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\Quotation;
use Barryvdh\DomPDF\Facade\Pdf;

class QuotationPdfController extends Controller
{
    public function download(Quotation $quotation)
    {
        $quotation->load(['client', 'items']);
        $settings = CompanySetting::current();

        $pdf = Pdf::loadView('pdf.quotation', [
            'q' => $quotation,
            's' => $settings,
        ])->setPaper('a4');

        $safeNumber = str_replace(['/', '\\'], '-', $quotation->number);
return $pdf->download("Quotation-{$safeNumber}.pdf");

    }
}
