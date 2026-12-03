<?php

namespace App\Filament\Books;

use App\Filament\Books\FarmLoyaltyPartyResource\Pages;
use App\Models\FarmLoyaltyParty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FarmLoyaltyPartyResource extends Resource
{
    protected static ?string $model = FarmLoyaltyParty::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts · Farm Loyalty';

    protected static ?string $modelLabel = 'Accounts · Farm Loyalty';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('account_name')->label('Account')->required()->maxLength(180),
                Forms\Components\TextInput::make('contact_name')->label('Contact')->required()->maxLength(180),
                Forms\Components\Textarea::make('account_note')->label('Account note')->rows(4)->columnSpanFull(),
                Forms\Components\DatePicker::make('opened_on')->label('Opened'),
                Forms\Components\TextInput::make('location_name')->label('Location')->required()->maxLength(180),
                Forms\Components\TextInput::make('source_name')->label('Source')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('account_name')->label('Account')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('contact_name')->label('Contact')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('account_note')->label('Account note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('opened_on')->label('Opened')->date()->sortable(),
                Tables\Columns\TextColumn::make('location_name')->label('Location')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('source_name')->label('Source')->searchable()->sortable(),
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
