<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CompanySettingResource\Pages;
use App\Models\CompanySetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;

class CompanySettingResource extends Resource
{
    protected static ?string $model = CompanySetting::class;
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'Company Settings';
    protected static ?string $pluralModelLabel = 'Company Settings';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Tabs::make('Settings')->tabs([
                Forms\Components\Tabs\Tab::make('General')->schema([
                    Forms\Components\TextInput::make('company_name')->required()->maxLength(255),
                    Forms\Components\TextInput::make('phone')->maxLength(50),
                    Forms\Components\TextInput::make('email')->email()->maxLength(255),
                    Forms\Components\FileUpload::make('logo_path')
                        ->disk('public')->directory('logos')
                        ->image()->imageEditor(),
                ]),
                Forms\Components\Tabs\Tab::make('Bank')->schema([
                    Forms\Components\TextInput::make('bank_name')->maxLength(255),
                    Forms\Components\TextInput::make('bank_account_1')->maxLength(255),
                    Forms\Components\TextInput::make('bank_account_2')->maxLength(255),
                    Forms\Components\TextInput::make('swift_code')->maxLength(255),
                ]),
                Forms\Components\Tabs\Tab::make('Defaults')->schema([
                    Forms\Components\TextInput::make('default_prefix')->required()->maxLength(20),
                    Forms\Components\TextInput::make('default_vat_rate')->numeric()->required(),
                ]),
            ]),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('company_name')->searchable(),
                Tables\Columns\TextColumn::make('default_prefix'),
                Tables\Columns\TextColumn::make('default_vat_rate'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->paginated(false);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageCompanySettings::route('/'),
        ];
    }
}
