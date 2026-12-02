<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genero;
use App\Models\Preparatoria;
use App\Models\Carrera;
use App\Models\Modalidad;

class CatalogoSeeder extends Seeder
{
    public function run(): void
    {
        $generos = ['Hombre', 'Mujer', 'Otro'];

        $preparatorias = [
            // Públicas
            'Eva Sámano De López Mateos',
            'Colegio De Bachilleres Uno',
            'Colegio De Bachilleres Dos',
            'Cbtis 253',
            'Cbta 11',
            'Cecyte',
            'Cetmar',
            'Conalep',
            'Cbtis 214',
            // Particulares
            'Instituto Cumbres',
            'Instituto Modelo',
            'Instituto LAMAT',
            'Instituto Educativo WOSNIAK',
            'Centro Educativo Ignacio López Rayón',
            // Ruta 1
            'Telebachillerato Manuel Ávila Camacho',
            'Telebachillerato Ramonal',
            'Telebachillerato Buenavista',
            'Telebachillerato Pantera',
            'Telebachillerato Polyuc',
            'Emsad Chunhuhub',
            'Emsad Vallehermoso',
            // Ruta 2
            'Colegio de Bachilleres Nicolás Bravo',
            'Telebachillerato Francisco Villa',
            'Telebachillerato González Ortega',
            'Telebachillerato Sergio Butrón Casas',
            'Colegios de bachilleres Carlos A Madrazo',
            'Telebachillerato Huay Pix',
            // Ruta 3
            'Colegio de Bachilleres Río Hondo',
            'Telebachillerato Allende',
            'Telebachillerato Juan Sarabia',
            // Ruta 4
            'Emsad Colegio de Bachilleres Mahahual',
            'Emsad Colegio de Bachilleres Limones',
            'Colegio de Bachilleres Bacalar'
        ];

        $carrerasNombres = [
            "Ingeniería en Datos e Inteligencia Artificial",
            "Ingeniería Financiera",
            "Ingeniería en Tecnologías de la Información e Innovación Digital",
            "Ingeniería en Mecatrónica",
            "Licenciatura en Innovación de Negocios y Mercadotecnia",
            "Licenciatura en Gastronomía"
        ];

        foreach ($generos as $nombre) {
            Genero::updateOrCreate(['nombre' => $nombre]);
        }

        foreach ($preparatorias as $nombre) {
            Preparatoria::updateOrCreate(['nombre' => $nombre]);
        }

        $carreras = collect();
        foreach ($carrerasNombres as $nombre) {
            $carreras->push(Carrera::updateOrCreate(['nombre' => $nombre]));
        }

        // Las modalidades ya existen (creadas por la migración de despliegue).
        // Cualquier carrera nueva queda disponible en las 3 modalidades por defecto,
        // igual que hace esa migración para las carreras existentes al momento del deploy.
        $modalidadIds = Modalidad::pluck('id');

        if ($modalidadIds->isNotEmpty()) {
            foreach ($carreras as $carrera) {
                $carrera->modalidadesDisponibles()->syncWithoutDetaching($modalidadIds);
            }
        }
    }
}
