<?php

namespace App\Filament\Widgets;

use App\Models\Quotation;
use Filament\Widgets\ChartWidget;

class QuotationsByStatusChart extends ChartWidget
{
    protected static ?string $heading = 'Quotations by Status';

    protected function getData(): array
    {
        $statuses = ['draft','pending_approval','approved','sent','accepted','rejected','expired'];

        $counts = collect($statuses)->map(fn ($s) => Quotation::where('status', $s)->count());

        return [
            'datasets' => [
                [
                    'label' => 'Count',
                    'data' => $counts->toArray(),
                ],
            ],
            'labels' => collect($statuses)->map(fn ($s) => strtoupper(str_replace('_',' ', $s)))->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
