<?php

namespace App\Filament\Resources\QuotationResource\Pages;

use App\Filament\Resources\QuotationResource;
use App\Models\CompanySetting;
use App\Services\QuotationCalculator;
use App\Services\QuotationNumberService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Carbon;

class CreateQuotation extends CreateRecord
{
    protected static string $resource = QuotationResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $settings = CompanySetting::current();

        $prefix = $data['prefix'] ?? $settings->default_prefix;
        $date = Carbon::parse($data['date'] ?? now());

        $data['number'] = app(QuotationNumberService::class)->generate($prefix, $date);

        // initialize totals; calculator will finalize after items saved
        $data['subtotal'] = 0;
        $data['vat_amount'] = 0;
        $data['grand_total'] = 0;

        return $data;
    }

    protected function afterCreate(): void
    {
        app(QuotationCalculator::class)->recalc($this->record);
    }
}
