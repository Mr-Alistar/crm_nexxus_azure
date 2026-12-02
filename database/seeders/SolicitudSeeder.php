<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genero;
use App\Models\Carrera;
use App\Models\Preparatoria;
use App\Models\Solicitudes;

class SolicitudSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $generoIds = Genero::pluck('id', 'nombre');
        $carreraIds = Carrera::pluck('id')->all();
        $preparatoriaIds = Preparatoria::pluck('id')->all();

        $medios = [
            'Redes Sociales',
            'Feria Profesiográfica',
            'Visita a Preparatoria',
            'Recomendación',
            'Página Web',
            'Otro'
        ];

        for ($i = 0; $i < 15; $i++) {
            $generoNombre = fake('es_MX')->randomElement(['Hombre', 'Mujer']);

            Solicitudes::create([
                'nombre'          => fake('es_MX')->firstName($generoNombre == 'Hombre' ? 'male' : 'female'),
                'apellido1'       => fake('es_MX')->lastName,
                'apellido2'       => fake('es_MX')->lastName,
                'genero_id'       => $generoIds[$generoNombre],
                'email'           => fake('es_MX')->unique()->safeEmail,
                'telefono'        => fake('es_MX')->phoneNumber,
                'tel_referencia'  => fake('es_MX')->phoneNumber,
                'tipo_zona'       => fake('es_MX')->randomElement(['Pueblo', 'Ciudad', 'Extranjero']),
                'carrera_id'      => fake()->randomElement($carreraIds),
                'preparatoria_id' => fake()->randomElement($preparatoriaIds),
                'medio_enterado'  => fake('es_MX')->randomElement($medios),
                'nota'            => fake('es_MX')->optional(0.6)->sentence(8),
            ]);
        }
    }
}
