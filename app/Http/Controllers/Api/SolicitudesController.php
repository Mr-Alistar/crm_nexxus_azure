<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Carrera;
use App\Models\Genero;
use App\Models\Modalidad;
use App\Models\Preparatoria;
// [NUEVO]: Importamos también Prospecto por si la solicitud importada por Excel
// ya fue convertida a prospecto por el Administrador.
use App\Models\Prospecto;
use App\Models\Solicitudes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SolicitudesController extends Controller
{
    public function index()
    {
        $totalSolicitudes = Solicitudes::count();

        return response()->json([
            'SolicitudesTotal' => $totalSolicitudes,
        ], 200);
    }

    /**
     * Recibe los registros desde la app móvil (Flutter), valida que no estén
     * duplicados (por ejemplo, si ya se importaron por Excel) y guarda solo los nuevos.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre'         => 'required|string|max:255',
            'apellido1'      => 'required|string|max:255',
            'apellido2'      => 'nullable|string|max:255',
            'genero'         => 'required|string|max:255',
            'email'          => 'nullable|email|max:255',
            'telefono'       => 'nullable|string|max:20',
            'tel_referencia' => 'nullable|string|max:20',
            'tipo_zona'      => 'required|string|max:255',
            'carrera'        => 'required|string|max:255',
            'modalidad'      => 'required|string|max:255',
            'preparatoria'   => 'required|string|max:255',
            'medio_enterado' => 'required|string|max:255',
            'nota'           => 'nullable|string',
        ]);

        // [NUEVO]: 1. Verificar si el registro ya existe en 'solicitudes' o en 'prospectos'
        // (por ejemplo, si fue importado previamente desde un archivo Excel en el CRM web).
        if ($this->existeDuplicado($datos)) {
            return response()->json([
                'success'   => true,
                'duplicado' => true,
                'message'   => 'El registro ya existe en el CRM y fue omitido para evitar duplicados.',
            ], 200);
        }

        // 2. Resolver catálogos por nombre -> id
        $generoId    = $this->buscarIdPorNombre(Genero::class, $datos['genero']);
        $carreraId   = $this->buscarIdPorNombre(Carrera::class, $datos['carrera']);
        $modalidadId = $this->buscarIdPorNombre(Modalidad::class, $datos['modalidad']);
        $prepaId     = $this->buscarIdPorNombre(Preparatoria::class, $datos['preparatoria']);

        $errores = [];
        if (!$generoId)    $errores['genero']    = "El género '{$datos['genero']}' no existe en el catálogo.";
        if (!$carreraId)   $errores['carrera']   = "La carrera '{$datos['carrera']}' no existe en el catálogo.";
        if (!$modalidadId) $errores['modalidad'] = "La modalidad '{$datos['modalidad']}' no existe en el catálogo.";
        if ($errores) {
            throw ValidationException::withMessages($errores);
        }

        // 3. Validar disponibilidad de modalidad para la carrera elegida
        $modalidadDisponible = DB::table('carrera_modalidad_disponible')
            ->where('carrera_opcion_id', $carreraId)
            ->where('modalidad_opcion_id', $modalidadId)
            ->exists();

        if (!$modalidadDisponible) {
            throw ValidationException::withMessages([
                'modalidad' => 'Esa modalidad no está disponible para la carrera seleccionada.',
            ]);
        }

        // 4. Crear el registro únicamente si es nuevo
        $solicitud = Solicitudes::create([
            'nombre'            => trim($datos['nombre']),
            'apellido1'         => trim($datos['apellido1']),
            'apellido2'         => isset($datos['apellido2']) ? trim($datos['apellido2']) : null,
            'genero_id'         => $generoId,
            'email'             => isset($datos['email']) ? trim($datos['email']) : null,
            'telefono'          => isset($datos['telefono']) ? trim($datos['telefono']) : null,
            'tel_referencia'    => isset($datos['tel_referencia']) ? trim($datos['tel_referencia']) : null,
            'tipo_zona'         => $datos['tipo_zona'],
            'carrera_id'        => $carreraId,
            'modalidad_id'      => $modalidadId,
            'preparatoria_id'   => $prepaId,
            'preparatoria_otro' => $prepaId ? null : $datos['preparatoria'],
            'medio_enterado'    => $datos['medio_enterado'],
            'nota'              => $datos['nota'] ?? null,
        ]);

        $solicitud->load([
            'generoOpcion',
            'carreraOpcion',
            'preparatoriaOpcion',
            'modalidadOpcion',
        ]);

        return response()->json([
            'success'   => true,
            'duplicado' => false, // [NUEVO]: Indica a Flutter que se insertó como registro nuevo
            'message'   => 'Solicitud registrada correctamente.',
            'solicitud' => $solicitud,
        ], 201);
    }

    /**
     * [NUEVO MÉTODO PRIVADO]: existeDuplicado()
     * Revisa si el aspirante ya está registrado en la tabla 'solicitudes' o 'prospectos'
     * comparando por email, teléfono o nombre completo (nombre + apellido1 + apellido2).
     */
    private function existeDuplicado(array $datos): bool
    {
        $email     = isset($datos['email']) ? mb_strtolower(trim($datos['email'])) : '';
        $telefono  = isset($datos['telefono']) ? trim($datos['telefono']) : '';
        $nombre    = mb_strtolower(trim($datos['nombre']));
        $apellido1 = mb_strtolower(trim($datos['apellido1']));
        $apellido2 = isset($datos['apellido2']) ? mb_strtolower(trim($datos['apellido2'])) : '';

        $filtroDuplicado = function ($query) use ($email, $telefono, $nombre, $apellido1, $apellido2) {
            // Coincidencia por email (solo si no viene vacío)
            if ($email !== '') {
                $query->orWhereRaw('LOWER(TRIM(email)) = ?', [$email]);
            }

            // Coincidencia por teléfono (solo si no viene vacío)
            if ($telefono !== '') {
                $query->orWhereRaw('TRIM(telefono) = ?', [$telefono]);
            }

            // Coincidencia por nombre completo exacto
            $query->orWhere(function ($q) use ($nombre, $apellido1, $apellido2) {
                $q->whereRaw('LOWER(TRIM(nombre)) = ?', [$nombre])
                  ->whereRaw('LOWER(TRIM(apellido1)) = ?', [$apellido1])
                  ->whereRaw('LOWER(TRIM(COALESCE(apellido2, ""))) = ?', [$apellido2]);
            });
        };

        // Verificamos tanto en solicitudes pendientes como en prospectos ya asignados
        $enSolicitudes = Solicitudes::where($filtroDuplicado)->exists();
        if ($enSolicitudes) {
            return true;
        }

        return Prospecto::where($filtroDuplicado)->exists();
    }

    private function buscarIdPorNombre(string $modelo, string $nombre): ?int
    {
        $nombre = trim($nombre);

        return $modelo::whereRaw('LOWER(nombre) = ?', [mb_strtolower($nombre)])
            ->value('id');
    }
}