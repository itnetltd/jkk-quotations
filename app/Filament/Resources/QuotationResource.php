<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuotationResource\Pages;
use App\Models\Client;
use App\Models\CompanySetting;
use App\Models\Quotation;
use App\Services\QuotationCalculator;
use App\Services\QuotationNumberService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

class QuotationResource extends Resource
{
    protected static ?string $model = Quotation::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Quotations';

    public static function form(Form $form): Form
    {
        $settings = CompanySetting::current();

        return $form->schema([
            Forms\Components\Section::make('Quotation Details')
                ->columns(3)
                ->schema([
                    Forms\Components\Select::make('client_id')
                        ->label('Client')
                        ->relationship('client', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\TextInput::make('prefix')
                        ->default($settings->default_prefix)
                        ->required()
                        ->maxLength(20)
                        ->helperText('Example: HN, JKK, etc.'),

                    Forms\Components\DatePicker::make('date')
                        ->default(now())
                        ->required(),

                    Forms\Components\TextInput::make('to_label')
                        ->label('TO')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('attn')
                        ->label('ATTN')
                        ->maxLength(255),

                    Forms\Components\TextInput::make('ref')
                        ->label('REF')
                        ->maxLength(255),

                    Forms\Components\Select::make('currency')
                        ->options(['USD' => 'USD', 'RWF' => 'RWF', 'EUR' => 'EUR'])
                        ->default('USD')
                        ->required(),

                    Forms\Components\Toggle::make('vat_enabled')
                        ->default(true),

                    Forms\Components\TextInput::make('vat_rate')
                        ->numeric()
                        ->default($settings->default_vat_rate)
                        ->required(),
                ]),

            Forms\Components\Section::make('Items')
                ->schema([
                    Forms\Components\Repeater::make('items')
                        ->relationship()
                        ->defaultItems(1)
                        ->columns(12)
                        ->schema([
                            Forms\Components\TextInput::make('line_no')
                                ->numeric()
                                ->default(fn ($get) => 1)
                                ->disabled()
                                ->dehydrated()
                                ->columnSpan(1),

                            Forms\Components\Textarea::make('description')
                                ->required()
                                ->columnSpan(6),

                            Forms\Components\TextInput::make('qty')
                                ->numeric()
                                ->default(1)
                                ->required()
                                ->live(onBlur: true)
                                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                    $unit = (float) $get('unit_price');
                                    $set('line_total', round(((float)$state) * $unit, 2));
                                })
                                ->columnSpan(2),

                            Forms\Components\TextInput::make('unit_price')
                                ->numeric()
                                ->default(0)
                                ->required()
                                ->live(onBlur: true)
                                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                    $qty = (float) $get('qty');
                                    $set('line_total', round($qty * ((float)$state), 2));
                                })
                                ->columnSpan(2),

                            Forms\Components\TextInput::make('line_total')
                                ->numeric()
                                ->disabled()
                                ->dehydrated()
                                ->columnSpan(1),
                        ])
                        ->mutateRelationshipDataBeforeCreateUsing(function (array $data, $record) {
                            // ensure line_total correct
                            $data['line_total'] = round(((float)$data['qty']) * ((float)$data['unit_price']), 2);
                            return $data;
                        })
                        ->mutateRelationshipDataBeforeSaveUsing(function (array $data) {
                            $data['line_total'] = round(((float)$data['qty']) * ((float)$data['unit_price']), 2);
                            return $data;
                        }),
                ]),

            Forms\Components\Section::make('Totals')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('subtotal')->disabled()->dehydrated(),
                    Forms\Components\TextInput::make('vat_amount')->disabled()->dehydrated(),
                    Forms\Components\TextInput::make('grand_total')->disabled()->dehydrated(),
                    Forms\Components\Textarea::make('amount_in_words')->disabled()->dehydrated()->columnSpanFull(),
                ]),
        ])->disabled(fn (?Quotation $record) => $record?->isLocked() ?? false);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('number')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('date')->date()->sortable(),
            Tables\Columns\TextColumn::make('client.name')->label('Client')->searchable(),
            Tables\Columns\TextColumn::make('currency')->sortable(),
            Tables\Columns\TextColumn::make('grand_total')->money(fn ($record) => $record->currency)->sortable(),
            Tables\Columns\BadgeColumn::make('status')->colors([
                'secondary' => 'draft',
                'warning' => 'pending_approval',
                'success' => ['approved', 'sent', 'accepted'],
                'danger' => ['rejected', 'expired'],
            ]),
        ])
        ->actions([
            Tables\Actions\ViewAction::make(),

            Tables\Actions\Action::make('pdf')
                ->label('Download PDF')
                ->icon('heroicon-o-arrow-down-tray')
                ->url(fn (Quotation $record) => route('quotations.pdf', $record))
                ->openUrlInNewTab(),

            Tables\Actions\Action::make('approve')
                ->label('Approve')
                ->icon('heroicon-o-check-circle')
                ->requiresConfirmation()
                ->visible(fn (Quotation $record) => !$record->isLocked())
                ->action(function (Quotation $record) {
                    $record->status = 'approved';
                    $record->locked_at = now();
                    $record->save();
                }),

            Tables\Actions\Action::make('send_email')
                ->label('Send Email')
                ->icon('heroicon-o-envelope')
                ->form([
                    Forms\Components\TextInput::make('email')
                        ->email()
                        ->required()
                        ->default(fn (Quotation $record) => $record->client->email),
                    Forms\Components\TextInput::make('subject')
                        ->required()
                        ->default(fn (Quotation $record) => "Quotation {$record->number} - JKK INTERNATIONAL AFRICA LTD"),
                    Forms\Components\Textarea::make('message')
                        ->rows(6)
                        ->default("Dear Customer,\n\nPlease find attached our quotation.\n\nRegards,\nJKK INTERNATIONAL AFRICA LTD"),
                ])
                ->action(function (array $data, Quotation $record) {
                    // Simple email with PDF attachment
                    $pdfUrl = route('quotations.pdf', $record);
                    // We generate PDF in-memory to attach:
                    $record->load(['client','items']);
                    $settings = CompanySetting::current();

                    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.quotation', [
                        'q' => $record,
                        's' => $settings,
                    ])->setPaper('a4');

                    Mail::raw($data['message'], function ($message) use ($data, $record, $pdf) {
                        $message->to($data['email'])
                            ->subject($data['subject'])
                            ->attachData($pdf->output(), "Quotation-{$record->number}.pdf");
                    });

                    $record->status = 'sent';
                    $record->save();
                }),
        ])
        ->defaultSort('date', 'desc');
    }

    public static function getPages(): array
{
    return [
        'index' => Pages\ListQuotations::route('/'),
        'create' => Pages\CreateQuotation::route('/create'),
        'edit' => Pages\EditQuotation::route('/{record}/edit'),
    ];
}

}
