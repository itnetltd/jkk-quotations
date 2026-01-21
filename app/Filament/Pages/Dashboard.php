<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    public function getWidgets(): array
    {
        return [
            \App\Filament\Widgets\QuickActionsWidget::class,
            \App\Filament\Widgets\QuotationsStats::class,
            \App\Filament\Widgets\QuotationsTrendChart::class,
            \App\Filament\Widgets\QuotationsByStatusChart::class,
            \App\Filament\Widgets\RecentQuotations::class,
        ];
    }

    public function getColumns(): int|array
    {
        return 2; // clean 2-column layout
    }
}
