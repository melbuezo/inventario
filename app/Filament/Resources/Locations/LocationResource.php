<?php

namespace App\Filament\Resources\Locations;

use App\Filament\Resources\Locations\Pages\CreateLocation;
use App\Filament\Resources\Locations\Pages\EditLocation;
use App\Filament\Resources\Locations\Pages\ListLocations;
use App\Filament\Resources\Locations\Schemas\LocationForm;
use App\Filament\Resources\Locations\Tables\LocationsTable;
use App\Models\Location;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class LocationResource extends Resource
{
    protected static ?string $model = Location::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return LocationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LocationsTable::configure($table);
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
            'index' => ListLocations::route('/'),
            'create' => CreateLocation::route('/create'),
            'edit' => EditLocation::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Ubicación';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Ubicaciones';
    }

    public static function shouldRegisterNavigation(): bool
    {
        return parent::shouldRegisterNavigation()
            && ! (auth()->user()?->hasRole('bodeguero') ?? false);
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Inventario';
    }

    public static function canViewAny(): bool { return auth()->user()?->hasAnyRole(['administrador', 'supervisor', 'bodeguero']) ?? false; }
    public static function canCreate(): bool { return auth()->user()?->hasAnyRole(['administrador']) ?? false; }
    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool { return auth()->user()?->hasAnyRole(['administrador']) ?? false; }
    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool { return auth()->user()?->hasRole('administrador') ?? false; }
    public static function canDeleteAny(): bool { return auth()->user()?->hasRole('administrador') ?? false; }
}
