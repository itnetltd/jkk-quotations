<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\QuotationResource;
use App\Models\Quotation;
use Filament\Tables;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class RecentQuotations extends BaseWidget
{
    protected static ?string $heading = 'Recent Quotations';
    protected int|string|array $columnSpan = 'full';

    protected function getTableQuery(): Builder
    {
        // NOTE: don't use limit() here; Filament handles pagination/limits.
        return Quotation::query()
            ->with('client')
            ->orderByDesc('date');
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('number')->label('QTN No')->searchable(),
            Tables\Columns\TextColumn::make('date')->date(),
            Tables\Columns\TextColumn::make('client.name')->label('Client')->searchable(),
            Tables\Columns\TextColumn::make('currency'),
            Tables\Columns\TextColumn::make('grand_total')
                ->label('Total')
                ->formatStateUsing(fn ($state, $record) => number_format((float) $state, 2) . ' ' . $record->currency),
            Tables\Columns\BadgeColumn::make('status')->colors([
                'secondary' => 'draft',
                'warning' => 'pending_approval',
                'success' => ['approved', 'sent', 'accepted'],
                'danger' => ['rejected', 'expired'],
            ]),
        ];
    }

    protected function getTableActions(): array
    {
        return [
            Tables\Actions\Action::make('open')
                ->label('Open')
                ->icon('heroicon-m-arrow-top-right-on-square')
                ->url(fn ($record) => \App\Filament\Resources\QuotationResource::getUrl('edit', ['record' => $record])),

            Tables\Actions\Action::make('pdf')
                ->label('PDF')
                ->url(fn ($record) => route('quotations.pdf', $record))
                ->openUrlInNewTab()
                ->icon('heroicon-m-arrow-down-tray'),
        ];
    }

    public function getDefaultTableRecordsPerPageSelectOption(): int
    {
        return 10;
    }
}
