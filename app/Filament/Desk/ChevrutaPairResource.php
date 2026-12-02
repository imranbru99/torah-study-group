<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ChevrutaPairResource\Pages;
use App\Models\ChevrutaPair;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ChevrutaPairResource extends Resource
{
    protected static ?string $model = ChevrutaPair::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Chevruta';

    protected static ?string $modelLabel = 'Torah Study Group';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('pair_name')->label('Pair')->required()->maxLength(180),
                Forms\Components\TextInput::make('text_name')->label('Text')->required()->maxLength(180),
                Forms\Components\DatePicker::make('next_on')->label('Next'),
                Forms\Components\TextInput::make('place_name')->label('Place')->required()->maxLength(180),
                Forms\Components\TextInput::make('daf_or_parasha')->label('Daf or parasha')->required()->maxLength(180),
                Forms\Components\Toggle::make('weekly')->label('Weekly'),
                Forms\Components\Textarea::make('question')->label('Question you left open')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pair_name')->label('Pair')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('text_name')->label('Text')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('next_on')->label('Next')->date()->sortable(),
                Tables\Columns\TextColumn::make('place_name')->label('Place')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('daf_or_parasha')->label('Daf or parasha')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('weekly')->label('Weekly')->boolean(),
                Tables\Columns\TextColumn::make('question')->label('Question you left open')->limit(40)->toggleable(),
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
