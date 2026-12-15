<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Seguridad\TiposSesion;

class TiposSesionSeeder extends Seeder
{
    public function run(): void
    {
        $tiposSesion = [
            'web',
            'api',
            'web service',
        ];

        foreach ($tiposSesion as $tipo) {

            TiposSesion::firstOrCreate(
                [
                    'TIPO_SESION' => $tipo
                ],
                [
                    'FECHA_CREACION' => now(),
                    'FECHA_MODIFICACION' => now(),
                    'ID_USUARIO' => 1
                ]
            );
        }
    }
}
