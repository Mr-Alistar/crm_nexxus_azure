<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Genero;
use App\Models\Carrera;
use App\Models\Preparatoria;
use App\Models\Prospecto;


class ProspectoSeeder extends Seeder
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

        for ($i = 0; $i < 10; $i++) {
            $generoNombre = fake('es_MX')->randomElement(['Hombre', 'Mujer']);

            // Usando el modelo Prospecto
            Prospecto::create([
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
                'status'         => fake('es_MX')->randomElement(['sin-contacto', 'en-comunicacion']),
                'id_asesor'          => fake()->numberBetween(2, 7),
                'nota'            => fake('es_MX')->optional(0.6)->sentence(8),
                'created_at'      => fake()->dateTimeBetween('-14 days', 'now'),
            ]);
        }
    }
}
