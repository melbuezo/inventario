<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Resources\Products\Schemas\ProductForm;
use App\Filament\Resources\Products\Tables\ProductsTable;
use App\Models\Product;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ProductForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductsTable::configure($table);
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
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Producto';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Productos';
    }

    public static function shouldRegisterNavigation(): bool
    {
        return parent::shouldRegisterNavigation()
            && ! (auth()->user()?->hasRole('bodeguero') ?? false);
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Catálogo';
    }

    public static function canViewAny(): bool { return auth()->user()?->hasAnyRole(['administrador', 'supervisor', 'bodeguero', 'tecnico']) ?? false; }
    public static function canCreate(): bool { return auth()->user()?->hasAnyRole(['administrador']) ?? false; }
    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool { return auth()->user()?->hasAnyRole(['administrador']) ?? false; }
    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
    return static::canDeleteAny();
    }

    public static function canDeleteAny(): bool
    {
    $user = auth()->user();

    return $user !== null
        && $user->hasRole('administrador')
        && ! $user->hasRole('bodeguero');
    }
}
