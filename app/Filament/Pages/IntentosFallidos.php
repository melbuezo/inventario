<?php

namespace App\Filament\Pages;

class IntentosFallidos extends HistorialAccesos
{
    protected static ?string $title = 'Intentos fallidos';
    protected static ?int $navigationSort = 31;
    protected const SUCCESSFUL = false;
}
