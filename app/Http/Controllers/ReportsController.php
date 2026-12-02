<?php

namespace App\Http\Controllers;

use App\Models\Prospecto;
use App\Models\Solicitudes;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportsController extends Controller
{
    private const RANGOS_VALIDOS = ['7', '30', '90', 'all'];

    public function index(Request $request)
    {
        $rango = in_array($request->query('rango'), self::RANGOS_VALIDOS, true) ? $request->query('rango') : '30';
        $dias = $rango === 'all' ? null : (int) $rango;
        $desde = $dias ? now()->copy()->subDays($dias) : null;

        $user = Auth::user();

        return $user->rol === 'admin'
            ? $this->admin($rango, $dias, $desde)
            : $this->asesor($user, $rango, $dias, $desde);
    }

    private function admin(string $rango, ?int $dias, $desde)
    {
        $baseProspectos = fn () => $this->conRango(Prospecto::query(), $desde);

        $solicitudes = $this->conTendencia(fn () => Solicitudes::query(), $desde, $dias);
        $prospectos = $this->conTendencia(fn () => Prospecto::query(), $desde, $dias);
        $enComunicacion = $this->conTendencia(fn () => Prospecto::where('status', 'en-comunicacion'), $desde, $dias);
        $conversion = $this->tasaConversionConTendencia(fn () => Prospecto::query(), $desde, $dias);

        $porPrepa = $baseProspectos()->with('preparatoriaOpcion')
            ->selectRaw('preparatoria_id, count(*) as total')
            ->whereNotNull('preparatoria_id')
            ->groupBy('preparatoria_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $porAsesor = User::where('rol', 'asesor')
            ->withCount(['prospectos' => function ($q) use ($desde) {
                $this->conRango($q, $desde);
            }])
            ->orderByDesc('prospectos_count')
            ->limit(8)
            ->get();

        $porCarrera = $baseProspectos()->with('carreraOpcion')
            ->selectRaw('carrera_id, count(*) as total')
            ->whereNotNull('carrera_id')
            ->groupBy('carrera_id')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        $porZona = $baseProspectos()
            ->selectRaw('tipo_zona, count(*) as total')
            ->groupBy('tipo_zona')
            ->orderByDesc('total')
            ->get();

        $porMedio = $baseProspectos()
            ->selectRaw('medio_enterado, count(*) as total')
            ->groupBy('medio_enterado')
            ->orderByDesc('total')
            ->get();

        return view('reportsAdmin', [
            'rango'                 => $rango,
            'solicitudes'           => $solicitudes,
            'prospectos'            => $prospectos,
            'enComunicacion'        => $enComunicacion,
            'conversion'            => $conversion,
            'porPrepa'              => $porPrepa,
            'porAsesor'             => $porAsesor,
            'porCarrera'            => $porCarrera,
            'porZona'               => $porZona,
            'porMedio'              => $porMedio,
            'totalMedios'           => $porMedio->sum('total'),
            'totalZona'             => $porZona->sum('total'),
            'serieSolicitudes'      => $this->serieDiaria(fn () => Solicitudes::query()),
            'serieProspectos'       => $this->serieDiaria(fn () => Prospecto::query()),
            'serieEnComunicacion'   => $this->serieDiaria(fn () => Prospecto::where('status', 'en-comunicacion')),
            'serieInscritos'        => $this->serieDiaria(fn () => Prospecto::where('status', 'inscrito')),
        ]);
    }

    private function asesor(User $user, string $rango, ?int $dias, $desde)
    {
        $mios = fn () => Prospecto::where('id_asesor', $user->id);
        $baseProspectos = fn () => $this->conRango($mios(), $desde);

        $prospectos = $this->conTendencia($mios, $desde, $dias);
        $enComunicacion = $this->conTendencia(fn () => $mios()->where('status', 'en-comunicacion'), $desde, $dias);
        $conversion = $this->tasaConversionConTendencia($mios, $desde, $dias);
        $rechazados = $this->conTendencia(fn () => $mios()->where('status', 'rechazado'), $desde, $dias);

        $porPrepa = $baseProspectos()->with('preparatoriaOpcion')
            ->selectRaw('preparatoria_id, count(*) as total')
            ->whereNotNull('preparatoria_id')
            ->groupBy('preparatoria_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $porCarrera = $baseProspectos()->with('carreraOpcion')
            ->selectRaw('carrera_id, count(*) as total')
            ->whereNotNull('carrera_id')
            ->groupBy('carrera_id')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        $porZona = $baseProspectos()
            ->selectRaw('tipo_zona, count(*) as total')
            ->groupBy('tipo_zona')
            ->orderByDesc('total')
            ->get();

        $porMedio = $baseProspectos()
            ->selectRaw('medio_enterado, count(*) as total')
            ->groupBy('medio_enterado')
            ->orderByDesc('total')
            ->get();

        return view('reportsAsesor', [
            'rango'          => $rango,
            'prospectos'     => $prospectos,
            'enComunicacion' => $enComunicacion,
            'conversion'     => $conversion,
            'rechazados'     => $rechazados,
            'porPrepa'       => $porPrepa,
            'porCarrera'     => $porCarrera,
            'porZona'        => $porZona,
            'porMedio'       => $porMedio,
            'totalMedios'    => $porMedio->sum('total'),
            'totalZona'      => $porZona->sum('total'),
            'serieDiaria'    => $this->serieDiaria($mios),
        ]);
    }

    /**
     * Acota un query builder al rango de fechas seleccionado (sin límite si $desde es null).
     */
    private function conRango($query, $desde)
    {
        if ($desde) {
            $query->where('created_at', '>=', $desde);
        }

        return $query;
    }

    /**
     * Cuenta registros del periodo actual y su variación % contra el periodo previo de igual duración.
     * Si el rango es "todo el histórico" no hay periodo previo que comparar, así que trend viene null.
     */
    private function conTendencia(\Closure $queryFactory, $desde, ?int $dias): array
    {
        $actual = $this->conRango($queryFactory(), $desde)->count();

        if (!$desde || !$dias) {
            return ['total' => $actual, 'trend' => null];
        }

        $desdeAnterior = $desde->copy()->subDays($dias);
        $anterior = $queryFactory()
            ->where('created_at', '>=', $desdeAnterior)
            ->where('created_at', '<', $desde)
            ->count();

        return ['total' => $actual, 'trend' => $this->variacion($actual, $anterior)];
    }

    private function tasaConversionConTendencia(\Closure $queryFactory, $desde, ?int $dias): array
    {
        $calcular = function ($query) {
            $total = (clone $query)->count();
            $inscritos = (clone $query)->where('status', 'inscrito')->count();
            return $total > 0 ? round($inscritos / $total * 100, 1) : 0.0;
        };

        $actual = $calcular($this->conRango($queryFactory(), $desde));

        if (!$desde || !$dias) {
            return ['total' => $actual, 'trend' => null];
        }

        $desdeAnterior = $desde->copy()->subDays($dias);
        $anterior = $calcular(
            $queryFactory()->where('created_at', '>=', $desdeAnterior)->where('created_at', '<', $desde)
        );

        return ['total' => $actual, 'trend' => $this->variacion($actual, $anterior)];
    }

    private function variacion(float $actual, float $anterior): float
    {
        if ($anterior == 0.0) {
            return $actual > 0 ? 100.0 : 0.0;
        }

        return round((($actual - $anterior) / $anterior) * 100, 1);
    }

    /**
     * Serie de conteos diarios de los últimos 14 días, para la gráfica de evolución/sparklines.
     * Es independiente del filtro de rango: siempre da un vistazo reciente de la actividad.
     */
    private function serieDiaria(\Closure $queryFactory, int $dias = 14): array
    {
        $desde = now()->copy()->subDays($dias - 1)->startOfDay();

        $registros = $queryFactory()
            ->where('created_at', '>=', $desde)
            ->selectRaw('DATE(created_at) as dia, count(*) as total')
            ->groupBy('dia')
            ->pluck('total', 'dia');

        $serie = [];
        for ($i = 0; $i < $dias; $i++) {
            $fecha = $desde->copy()->addDays($i)->toDateString();
            $serie[] = (int) ($registros[$fecha] ?? 0);
        }

        return $serie;
    }
}
