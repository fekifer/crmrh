<?php

namespace Database\Factories;

use App\Models\Seguridad\TiposSesion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TiposSesion>
 */
class TiposSesionFactory extends Factory
{
    protected $model = TiposSesion::class;

    public function definition(): array
    {
        return [
            'TIPO_SESION' => fake()->unique()->randomElement([
                'web',
                'api',
                'admin',
                'mobile'
            ]),
            'FECHA_CREACION' => now(),
            'FECHA_MODIFICACION' => now(),
            'ID_USUARIO' => 1
        ];
    }
}