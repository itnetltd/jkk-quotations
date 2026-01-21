<?php

namespace App\Filament\Widgets;

use App\Models\Quotation;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class QuotationsStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $startMonth = now()->startOfMonth();
        $endMonth   = now()->endOfMonth();

        $thisMonthCount = Quotation::whereBetween('date', [$startMonth, $endMonth])->count();
        $draftCount     = Quotation::where('status', 'draft')->count();
        $sentCount      = Quotation::where('status', 'sent')->count();
        $approvedCount  = Quotation::where('status', 'approved')->count();

        $monthTotalUsd = Quotation::whereBetween('date', [$startMonth, $endMonth])
            ->where('currency', 'USD')
            ->sum('grand_total');

        $monthTotalEur = Quotation::whereBetween('date', [$startMonth, $endMonth])
            ->where('currency', 'EUR')
            ->sum('grand_total');

        $monthTotalRwf = Quotation::whereBetween('date', [$startMonth, $endMonth])
            ->where('currency', 'RWF')
            ->sum('grand_total');

        return [
            Stat::make('This Month (Quotations)', $thisMonthCount)
                ->description('Created this month')
                ->descriptionIcon('heroicon-m-document-text'),

            Stat::make('Draft', $draftCount)
                ->description('Needs review')
                ->descriptionIcon('heroicon-m-pencil-square'),

            Stat::make('Approved', $approvedCount)
                ->description('Locked & ready to send')
                ->descriptionIcon('heroicon-m-check-circle'),

            Stat::make('Sent', $sentCount)
                ->description('Sent to clients')
                ->descriptionIcon('heroicon-m-paper-airplane'),

            Stat::make('Total (USD)', number_format((float) $monthTotalUsd, 2)),
            Stat::make('Total (EUR)', number_format((float) $monthTotalEur, 2)),
            Stat::make('Total (RWF)', number_format((float) $monthTotalRwf, 2)),
        ];
    }
}
