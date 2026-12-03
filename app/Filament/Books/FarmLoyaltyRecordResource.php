<?php

namespace App\Filament\Books;

use App\Filament\Books\FarmLoyaltyRecordResource\Pages;
use App\Models\FarmLoyaltyRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FarmLoyaltyRecordResource extends Resource
{
    protected static ?string $model = FarmLoyaltyRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Farm Loyalty';

    protected static ?string $modelLabel = 'Farm Loyalty';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('member_code')->label('Member code')->required()->maxLength(180),
                Forms\Components\TextInput::make('points_balance')->label('Points')->numeric(),
                Forms\Components\DatePicker::make('joined_on')->label('Joined'),
                Forms\Components\Textarea::make('field_note')->label('Field note')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('money_amount')->label('Amount')->numeric(),
                Forms\Components\TextInput::make('balance_due')->label('Balance')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('member_code')->label('Member code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('points_balance')->label('Points')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('joined_on')->label('Joined')->date()->sortable(),
                Tables\Columns\TextColumn::make('field_note')->label('Field note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('money_amount')->label('Amount')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('balance_due')->label('Balance')->searchable()->sortable(),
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
