<?php

namespace Database\Seeders;

use App\Models\Carrera;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Los catálogos (carreras, género, preparatorias) deben existir antes de
        // poder vincular especialidades a los usuarios.
        $this->call([
            CatalogoSeeder::class,
        ]);

        $carreraIds = Carrera::pluck('id', 'nombre');

        // Lista de especialidades (carreras) por nombre oficial del catálogo
        $todasLasEspecialidades = [
            "Ingeniería en Tecnologías de la Información e Innovación Digital",
            "Licenciatura en Innovación de Negocios y Mercadotecnia",
            "Ingeniería en Mecatrónica",
            "Licenciatura en Gastronomía"
        ];

        // Usuarios reales del sistema.
        // Cherriz es administrador; el resto son asesores.
        // Todos reciben todas las especialidades del catálogo.
        $usuarios = [
            [
                'nombre' => 'Jonathan Alexis', 'apellido1' => 'Cherriz', 'apellido2' => 'Solis',
                'rol' => 'admin', 'email' => 'jonathanalexischerrizsolis@gmail.com',
                'password' => 'passwordSeguroCherriz2026', 'telefono' => '9831200824',
            ],
            [
                'nombre' => 'Pedro Rolando', 'apellido1' => 'Dzul', 'apellido2' => 'Alejandro',
                'rol' => 'asesor', 'email' => 'cybor370@gmail.com',
                'password' => 'passwordSeguroPedro2026', 'telefono' => '9831152463',
            ],
            [
                'nombre' => 'Ali Anderson', 'apellido1' => 'Cop', 'apellido2' => 'Alejandro',
                'rol' => 'asesor', 'email' => 'cobalejandroalianderson@gmail.com',
                'password' => 'passwordSeguroAli2026', 'telefono' => '9831346421',
            ],
            [
                'nombre' => 'Steven Jaid', 'apellido1' => 'Ku', 'apellido2' => null,
                'rol' => 'asesor', 'email' => '23stevenku@gmail.com',
                'password' => 'passwordSeguroSteven2026', 'telefono' => '9999026237',
            ],
            [
                'nombre' => 'Ángel Gerardo', 'apellido1' => 'Uitzil', 'apellido2' => 'Tun',
                'rol' => 'asesor', 'email' => 'angelgerardouitziltun@gmail.com',
                'password' => 'passwordSeguroAngel2026', 'telefono' => '9831347791',
            ],
            [
                'nombre' => 'Adhara Michelle', 'apellido1' => 'Valdez', 'apellido2' => 'Cheluja',
                'rol' => 'asesor', 'email' => 'adharacheluja@gmail.com',
                'password' => 'passwordSeguroAdhara2026', 'telefono' => '9838367483',
            ],
        ];

        foreach ($usuarios as $data) {
            $usuario = User::create([
                'nombre' => $data['nombre'],
                'apellido1' => $data['apellido1'],
                'apellido2' => $data['apellido2'],
                'rol' => $data['rol'],
                'status' => true,
                'telefono' => $data['telefono'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);
            $usuario->especialidades()->attach($carreraIds->only($todasLasEspecialidades)->values());
        }

        // --- Datos de prueba (solo en local) ---
        // Estos seeders usan Faker (fakerphp/faker), que es una dependencia de
        // desarrollo. En producción se instala con --no-dev, por lo que fake()
        // no existe y fallarían. Por eso solo se ejecutan en entorno local.
        if (app()->environment('local')) {
            $this->call([
                ProspectoSeeder::class,
                SolicitudSeeder::class,
            ]);
        }
    }
}