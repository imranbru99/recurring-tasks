<?php

namespace App\Filament\Desk;

use App\Filament\Desk\RepeatTaskResource\Pages;
use App\Models\RepeatTask;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RepeatTaskResource extends Resource
{
    protected static ?string $model = RepeatTask::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-path';

    protected static ?string $navigationLabel = 'Repeat';

    protected static ?string $modelLabel = 'Recurring Tasks';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('task')->label('Task')->required()->maxLength(180),
                Forms\Components\Select::make('cadence')->label('Cadence')->options(['daily' => 'Daily', 'weekly' => 'Weekly', 'monthly' => 'Monthly'])->required(),
                Forms\Components\DatePicker::make('last_done')->label('Last done'),
                Forms\Components\DatePicker::make('next_on')->label('Next'),
                Forms\Components\Toggle::make('active')->label('Active'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('task')->label('Task')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('cadence')->label('Cadence')->badge()->searchable(),
                Tables\Columns\TextColumn::make('last_done')->label('Last done')->date()->sortable(),
                Tables\Columns\TextColumn::make('next_on')->label('Next')->date()->sortable(),
                Tables\Columns\IconColumn::make('active')->label('Active')->boolean(),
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
