<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Seguridad\Roles;

class PermisosSeeder extends Seeder
{
    public function run(): void
    {
        $permisos = [
            'seguridad.roles.index',
            'seguridad.roles.store',
            'seguridad.roles.create',
            'seguridad.roles.show',
            'seguridad.roles.update',
            'seguridad.roles.destroy',
            'seguridad.roles.edit'
        ];

        foreach ($permisos as $nombre) {
            Roles::firstOrCreate(
                [
                    'name' => $nombre,
                    'guard_name' => 'web'
                ],
                [
                    'status' => 1,
                    'visible' => 1
                ]
            );
        }
    }
}