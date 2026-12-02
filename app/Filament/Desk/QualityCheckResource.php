<?php

namespace App\Filament\Desk;

use App\Filament\Desk\QualityCheckResource\Pages;
use App\Models\QualityCheck;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class QualityCheckResource extends Resource
{
    protected static ?string $model = QualityCheck::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-badge';

    protected static ?string $navigationLabel = 'Quality';

    protected static ?string $modelLabel = 'Quality Control';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('batch')->label('Batch')->required()->maxLength(180),
                Forms\Components\Select::make('result')->label('Result')->options(['pass' => 'Pass', 'fail' => 'Fail', 'hold' => 'Hold'])->required(),
                Forms\Components\TextInput::make('defect')->label('Defect')->required()->maxLength(180),
                Forms\Components\DatePicker::make('checked_on')->label('Checked'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('batch')->label('Batch')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('result')->label('Result')->badge()->searchable(),
                Tables\Columns\TextColumn::make('defect')->label('Defect')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('checked_on')->label('Checked')->date()->sortable(),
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
