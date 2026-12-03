<?php

namespace App\Filament\Books;

use App\Filament\Books\BarcodeManufacturingPartyResource\Pages;
use App\Models\BarcodeManufacturingParty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BarcodeManufacturingPartyResource extends Resource
{
    protected static ?string $model = BarcodeManufacturingParty::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts · Barcode Manufacturing';

    protected static ?string $modelLabel = 'Accounts · Barcode Manufacturing';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('account_name')->label('Account')->required()->maxLength(180),
                Forms\Components\TextInput::make('contact_name')->label('Contact')->required()->maxLength(180),
                Forms\Components\TextInput::make('city_name')->label('City')->required()->maxLength(180),
                Forms\Components\Textarea::make('account_note')->label('Account note')->rows(4)->columnSpanFull(),
                Forms\Components\DatePicker::make('due_on')->label('Due'),
                Forms\Components\DateTimePicker::make('window_end')->label('Window end'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('account_name')->label('Account')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('contact_name')->label('Contact')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('city_name')->label('City')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('account_note')->label('Account note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('due_on')->label('Due')->date()->sortable(),
                Tables\Columns\TextColumn::make('window_end')->label('Window end')->date()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
