<?php

namespace App\Filament\Resources\EquipmentUnits;

use App\Filament\Resources\EquipmentUnits\Pages\CreateEquipmentUnit;
use App\Filament\Resources\EquipmentUnits\Pages\EditEquipmentUnit;
use App\Filament\Resources\EquipmentUnits\Pages\ListEquipmentUnits;
use App\Filament\Resources\EquipmentUnits\Schemas\EquipmentUnitForm;
use App\Filament\Resources\EquipmentUnits\Tables\EquipmentUnitsTable;
use App\Models\EquipmentUnit;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EquipmentUnitResource extends Resource
{
    protected static ?string $model = EquipmentUnit::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return EquipmentUnitForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EquipmentUnitsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEquipmentUnits::route('/'),
            'create' => CreateEquipmentUnit::route('/create'),
            'edit' => EditEquipmentUnit::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Equipo con serie';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Equipos con serie';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Inventario';
    }
}
