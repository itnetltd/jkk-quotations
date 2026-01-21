<?php

namespace App\Filament\Resources\CompanySettingResource\Pages;

use App\Filament\Resources\CompanySettingResource;
use App\Models\CompanySetting;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Database\Eloquent\Builder;

class ManageCompanySettings extends ManageRecords
{
    protected static string $resource = CompanySettingResource::class;

    protected function getHeaderActions(): array
    {
        return []; // remove Create button
    }

    protected function getTableQuery(): ?Builder
    {
        // Ensure one record exists, then show it in the table
        CompanySetting::current();

        return parent::getTableQuery();
    }
}
