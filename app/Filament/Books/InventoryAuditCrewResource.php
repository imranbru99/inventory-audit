<?php

namespace App\Filament\Books;

use App\Filament\Books\InventoryAuditCrewResource\Pages;
use App\Models\InventoryAuditCrew;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InventoryAuditCrewResource extends Resource
{
    protected static ?string $model = InventoryAuditCrew::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationLabel = 'Crew · Amsterdam';

    protected static ?string $modelLabel = 'Crew · Amsterdam';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('crew_name')->label('Person')->required()->maxLength(180),
                Forms\Components\TextInput::make('role_title')->label('Role title')->required()->maxLength(180),
                Forms\Components\DatePicker::make('hired_on')->label('Hired'),
                Forms\Components\Toggle::make('active_crew')->label('Active'),
                Forms\Components\TextInput::make('skill_name')->label('Skill')->required()->maxLength(180),
                Forms\Components\TextInput::make('badge_code')->label('Badge')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('crew_name')->label('Person')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('role_title')->label('Role title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('hired_on')->label('Hired')->date()->sortable(),
                Tables\Columns\IconColumn::make('active_crew')->label('Active')->boolean(),
                Tables\Columns\TextColumn::make('skill_name')->label('Skill')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('badge_code')->label('Badge')->searchable()->sortable(),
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
