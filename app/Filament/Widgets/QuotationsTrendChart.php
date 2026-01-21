<?php

namespace App\Filament\Widgets;

use App\Models\Quotation;
use Filament\Widgets\ChartWidget;

class QuotationsTrendChart extends ChartWidget
{
    protected static ?string $heading = 'Quotation Value Trend (Last 30 Days)';

    protected function getData(): array
    {
        $days = collect(range(29, 0))->map(fn ($i) => now()->subDays($i)->toDateString());

        $values = $days->map(function ($date) {
            return (float) Quotation::whereDate('date', $date)->sum('grand_total');
        });

        return [
            'datasets' => [
                [
                    'label' => 'Total Value (All currencies mixed)',
                    'data' => $values->toArray(),
                ],
            ],
            'labels' => $days->map(fn ($d) => date('d M', strtotime($d)))->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
