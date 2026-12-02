<?php

namespace App\Http\Controllers;

use App\Models\Bitacora;
use App\Models\Prospecto;
use App\Models\Solicitudes;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    private const STATUS_LABELS = [
        'sin-contacto'    => 'Sin Contacto',
        'en-comunicacion' => 'En Comunicación',
        'en-seguimiento'  => 'En Seguimiento',
        'inscrito'        => 'Inscrito',
        'rechazado'       => 'Rechazado',
    ];

    public function index()
    {
        $user = Auth::user();

        return $user->rol === 'admin'
            ? $this->admin()
            : $this->asesor($user);
    }

    private function admin()
    {
        $statusData = $this->statusBreakdown(Prospecto::query());

        $totalProspectos = $statusData->sum();
        $totalInscritos = $statusData->get('inscrito', 0);
        $tasaConversion = $totalProspectos > 0 ? round($totalInscritos / $totalProspectos * 100, 1) : 0;

        $porMedio = Prospecto::selectRaw('medio_enterado, count(*) as total')
            ->groupBy('medio_enterado')
            ->orderByDesc('total')
            ->get();

        $porCarrera = Prospecto::with('carreraOpcion')
            ->selectRaw('carrera_id, count(*) as total')
            ->whereNotNull('carrera_id')
            ->groupBy('carrera_id')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        $asesores = User::where('rol', 'asesor')
            ->withCount([
                'prospectos',
                'prospectos as inscritos_count' => fn ($q) => $q->where('status', 'inscrito'),
            ])
            ->orderByDesc('prospectos_count')
            ->get();

        $urgentes = Prospecto::urgente()
            ->with(['carreraOpcion', 'asesor'])
            ->orderBy('created_at')
            ->limit(6)
            ->get();

        $solicitudesRecientes = Solicitudes::with('carreraOpcion')->latest()->limit(5)->get();

        return view('dashboardAdmin', [
            'statusLabels'         => self::STATUS_LABELS,
            'statusData'           => $statusData,
            'totalSolicitudes'     => Solicitudes::count(),
            'totalProspectos'      => $totalProspectos,
            'totalInscritos'       => $totalInscritos,
            'tasaConversion'       => $tasaConversion,
            'totalAsesores'        => $asesores->count(),
            'asesoresActivos'      => User::where('rol', 'asesor')->where('status', true)->count(),
            'porMedio'             => $porMedio,
            'porCarrera'           => $porCarrera,
            'asesores'             => $asesores,
            'urgentes'             => $urgentes,
            'solicitudesRecientes' => $solicitudesRecientes,
        ]);
    }

    private function asesor(User $user)
    {
        $misProspectos = Prospecto::where('id_asesor', $user->id);

        $statusData = $this->statusBreakdown(Prospecto::where('id_asesor', $user->id));

        $totalProspectos = $statusData->sum();
        $totalInscritos = $statusData->get('inscrito', 0);
        $tasaConversion = $totalProspectos > 0 ? round($totalInscritos / $totalProspectos * 100, 1) : 0;

        $urgentes = (clone $misProspectos)->urgente()
            ->with('carreraOpcion')
            ->orderBy('created_at')
            ->get();

        $recientes = (clone $misProspectos)
            ->with('carreraOpcion')
            ->latest()
            ->limit(5)
            ->get();

        $actividad = Bitacora::where('asesor_id', $user->id)
            ->with('prospecto')
            ->latest()
            ->limit(6)
            ->get();

        return view('dashboardAsesor', [
            'statusLabels'    => self::STATUS_LABELS,
            'statusData'      => $statusData,
            'totalProspectos' => $totalProspectos,
            'totalInscritos'  => $totalInscritos,
            'tasaConversion'  => $tasaConversion,
            'especialidades'  => $user->especialidades,
            'urgentes'        => $urgentes,
            'recientes'       => $recientes,
            'actividad'       => $actividad,
        ]);
    }

    /**
     * Cuenta de prospectos por status, garantizando las 5 llaves aunque estén en 0.
     */
    private function statusBreakdown($query)
    {
        $conteo = $query->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return collect(self::STATUS_LABELS)->mapWithKeys(
            fn ($label, $key) => [$key => $conteo->get($key, 0)]
        );
    }
}
