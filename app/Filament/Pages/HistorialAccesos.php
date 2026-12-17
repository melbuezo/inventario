<?php

namespace App\Filament\Pages;

use App\Models\AccessEvent;
use Carbon\CarbonImmutable;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;

class HistorialAccesos extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $title = 'Historial de accesos';
    protected static string|\UnitEnum|null $navigationGroup = 'Administración';
    protected static ?int $navigationSort = 30;
    protected const SUCCESSFUL = true;
    protected string $view = 'filament.access-events';

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole('administrador') ?? false;
    }

    public function table(Table $table): Table
    {
        abort_unless(static::canAccess(), 403);
        $columns = [
            TextColumn::make('occurred_at')->label('Fecha y hora (Guatemala)')
                ->formatStateUsing(fn (string $state) => CarbonImmutable::parse($state, 'UTC')
                    ->setTimezone('America/Guatemala')->format('d/m/Y H:i:s'))->sortable(),
            TextColumn::make('ip')->label('Dirección IP')->searchable(),
        ];

        if (static::SUCCESSFUL) {
            $columns[] = TextColumn::make('user.name')->label('Usuario')->searchable()->placeholder('Sin cuenta activa');
            $columns[] = TextColumn::make('user_id')->label('ID de usuario');
        } else {
            $columns[] = TextColumn::make('reference')->label('Referencia de correo e IP')->searchable();
            $columns[] = TextColumn::make('attempts')->label('Intento')->badge()
                ->color(fn ($state) => $state >= 5 ? 'danger' : 'warning')
                ->formatStateUsing(fn ($state) => $state >= 5 ? '5 · Bloqueo de 15 min' : $state.' de 5');
        }

        return $table
            ->query(AccessEvent::query()->where('successful', static::SUCCESSFUL))
            ->columns($columns)->defaultSort('id', 'desc')
            ->emptyStateHeading(static::SUCCESSFUL ? 'Sin accesos registrados' : 'Sin intentos fallidos registrados');
    }
}
