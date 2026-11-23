<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['administrador', 'supervisor', 'bodeguero', 'tecnico'] as $rol) {
            Role::findOrCreate($rol, 'web');
        }
    }
}
