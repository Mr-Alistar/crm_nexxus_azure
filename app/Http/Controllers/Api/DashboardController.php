<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Carrera;
use App\Models\Modalidad;
use App\Models\Preparatoria;
use App\Models\Prospecto;
use App\Models\Solicitudes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $esAdmin = $user->rol === 'admin';

        // Admin: todos los prospectos. Asesor: solo los suyos (id_asesor).
        $base = fn () => $esAdmin
            ? Prospecto::query()
            : Prospecto::where('id_asesor', $user->id);

        return response()->json([
            'usuario' => [
                'id'     => $user->id,
                'nombre' => $user->nombre,
                'rol'    => $user->rol,
            ],
            'total_prospectos'   => $base()->count(),
            // La tabla solicitudes no tiene asesor: el conteo es global para ambos roles.
            'solicitudes_semana' => Solicitudes::where('created_at', '>=', now()->subDays(7))->count(),
            'por_carrera'        => $this->agrupar($base(), 'carrera_id', Carrera::class, 'Sin especificar'),
            'por_preparatoria'   => $this->agrupar($base(), 'preparatoria_id', Preparatoria::class, 'Otra'),
            'por_modalidad'      => $this->agrupar($base(), 'modalidad_id', Modalidad::class, 'Sin especificar'),
        ]);
    }

    /**
     * Cuenta prospectos agrupados por una columna de catálogo y resuelve el nombre.
     * withTrashed() conserva el nombre de opciones eliminadas (igual que los modelos).
     */
    private function agrupar(Builder $query, string $columna, string $modelo, string $etiquetaNull): array
    {
        $conteos = $query->selectRaw("$columna as opcion_id, count(*) as total")
            ->groupBy($columna)
            ->orderByDesc('total')
            ->get();

        $nombres = $modelo::withTrashed()
            ->whereIn('id', $conteos->pluck('opcion_id')->filter())
            ->pluck('nombre', 'id');

        return $conteos->map(fn ($fila) => [
            'id'     => $fila->opcion_id,
            'nombre' => $fila->opcion_id
                ? ($nombres[$fila->opcion_id] ?? 'Desconocido')
                : $etiquetaNull,
            'total'  => (int) $fila->total,
        ])->values()->all();
    }
}