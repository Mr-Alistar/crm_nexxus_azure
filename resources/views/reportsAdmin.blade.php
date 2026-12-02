@extends('layouts.app')

@push('styles')
    @vite(['resources/css/reports.css'])
@endpush

@section('content')
    @php
        $paleta = ['#3b82f6', '#10b981', '#f59e0b', '#7c3aed', '#0ea5e9', '#ec4899', '#6b7280'];
        $canalIconos = ['blue', 'pink', 'gray', 'green', 'amber'];

        $trendClase = fn ($t) => is_null($t) ? 'neutral' : ($t > 0 ? 'positive' : ($t < 0 ? 'negative' : 'neutral'));
        $trendIcono = fn ($t) => is_null($t) ? 'bi-dash' : ($t > 0 ? 'bi-arrow-up-right' : ($t < 0 ? 'bi-arrow-down-right' : 'bi-dash'));
        $trendTexto = fn ($t) => is_null($t) ? 'Todo el histórico' : (($t > 0 ? '+' : '') . $t . '%');
    @endphp

    <div class="dashboard-header">
        <div class="header-content">
            <div class="header-text">
                <div class="d-flex align-items-center mb-2">
                    <div class="bg-teal-subtle text-teal rounded-3 d-flex align-items-center justify-content-center me-2"
                        style="width: 36px; height: 36px; background-color: #ccfbf1 !important; color: #0d9488 !important;">
                        <i class="bi bi-bar-chart-line-fill fs-5"></i>
                    </div>
                    <h1 class="dashboard-title m-0">Reportes Institucionales</h1>
                </div>
                <p class="dashboard-subtitle">Análisis de captación, asignación de asesores y estatus de prospectos</p>
            </div>
            <div class="header-actions">
                <form method="GET" action="{{ route('reports') }}" class="date-filter">
                    <i class="bi bi-calendar3"></i>
                    <select name="rango" onchange="this.form.submit()">
                        <option value="7" @selected($rango === '7')>Últimos 7 días</option>
                        <option value="30" @selected($rango === '30')>Últimos 30 días</option>
                        <option value="90" @selected($rango === '90')>Últimos 90 días</option>
                        <option value="all" @selected($rango === 'all')>Todo el histórico</option>
                    </select>
                </form>
                <button class="btn-export" onclick="window.print()">
                    <i class="bi bi-download"></i> Exportar
                </button>
            </div>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-file-earmark-text"></i></div>
            <div class="stat-info">
                <span class="stat-label">Total Solicitudes</span>
                <div class="stat-value-row">
                    <span class="stat-value">{{ $solicitudes['total'] }}</span>
                    <span class="stat-trend {{ $trendClase($solicitudes['trend']) }}"><i class="bi {{ $trendIcono($solicitudes['trend']) }}"></i> {{ $trendTexto($solicitudes['trend']) }}</span>
                </div>
            </div>
            <div class="stat-sparkline"><canvas id="sparkSolicitudes" width="80" height="30"></canvas></div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-person-check"></i></div>
            <div class="stat-info">
                <span class="stat-label">Prospectos Asignados</span>
                <div class="stat-value-row">
                    <span class="stat-value">{{ $prospectos['total'] }}</span>
                    <span class="stat-trend {{ $trendClase($prospectos['trend']) }}"><i class="bi {{ $trendIcono($prospectos['trend']) }}"></i> {{ $trendTexto($prospectos['trend']) }}</span>
                </div>
            </div>
            <div class="stat-sparkline"><canvas id="sparkProspectos" width="80" height="30"></canvas></div>
        </div>

        <div class="stat-card">
            <div class="stat-icon amber"><i class="bi bi-telephone-outbound"></i></div>
            <div class="stat-info">
                <span class="stat-label">En Comunicación</span>
                <div class="stat-value-row">
                    <span class="stat-value">{{ $enComunicacion['total'] }}</span>
                    <span class="stat-trend {{ $trendClase($enComunicacion['trend']) }}"><i class="bi {{ $trendIcono($enComunicacion['trend']) }}"></i> {{ $trendTexto($enComunicacion['trend']) }}</span>
                </div>
            </div>
            <div class="stat-sparkline"><canvas id="sparkComunicacion" width="80" height="30"></canvas></div>
        </div>

        <div class="stat-card">
            <div class="stat-icon cyan"><i class="bi bi-graph-up-arrow"></i></div>
            <div class="stat-info">
                <span class="stat-label">Tasa de Conversión</span>
                <div class="stat-value-row">
                    <span class="stat-value">{{ $conversion['total'] }}%</span>
                    <span class="stat-trend {{ $trendClase($conversion['trend']) }}"><i class="bi {{ $trendIcono($conversion['trend']) }}"></i> {{ $trendTexto($conversion['trend']) }}</span>
                </div>
            </div>
            <div class="stat-sparkline"><canvas id="sparkConversion" width="80" height="30"></canvas></div>
        </div>
    </div>

    <div class="charts-row">
        <div class="chart-card large">
            <div class="chart-header">
                <div class="chart-title-section">
                    <h3 class="chart-title">Origen de Prospectos</h3>
                    <span class="chart-subtitle">Principales preparatorias de procedencia</span>
                </div>
            </div>
            @if ($porPrepa->isNotEmpty())
                <div class="chart-body"><canvas id="chartPrepas"></canvas></div>
            @else
                <div class="empty-state"><i class="bi bi-building"></i>Sin datos de preparatorias en este periodo.</div>
            @endif
        </div>
    </div>

    <div class="charts-row two-col">
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title-section">
                    <h3 class="chart-title">Productividad por Asesor</h3>
                    <span class="chart-subtitle">Prospectos asignados por asesor</span>
                </div>
            </div>
            @if ($porAsesor->isNotEmpty())
                <div class="chart-body"><canvas id="chartAsesores"></canvas></div>
            @else
                <div class="empty-state"><i class="bi bi-people"></i>No hay asesores registrados.</div>
            @endif
        </div>

        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title-section">
                    <h3 class="chart-title">Demanda por Carrera</h3>
                    <span class="chart-subtitle">Distribución de preferencias</span>
                </div>
            </div>
            @if ($porCarrera->isNotEmpty())
                <div class="chart-body"><canvas id="chartCarreras"></canvas></div>
            @else
                <div class="empty-state"><i class="bi bi-mortarboard"></i>Sin datos de carreras en este periodo.</div>
            @endif
        </div>
    </div>

    <div class="charts-row two-col">
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title-section">
                    <h3 class="chart-title">Segmentación por Zona</h3>
                    <span class="chart-subtitle">Origen geográfico de prospectos</span>
                </div>
            </div>
            @if ($totalZona > 0)
                <div class="chart-body donut-container">
                    <canvas id="chartZona"></canvas>
                    <div class="donut-center">
                        <span class="donut-value">{{ $totalZona }}</span>
                        <span class="donut-label">Total</span>
                    </div>
                </div>
                <div class="donut-legend">
                    @foreach ($porZona as $i => $zona)
                        <div class="donut-legend-item">
                            <span class="donut-legend-dot" style="background: {{ $paleta[$i % count($paleta)] }};"></span>
                            <span class="donut-legend-text">{{ $zona->tipo_zona }}</span>
                            <span class="donut-legend-value">{{ $zona->total }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state"><i class="bi bi-geo-alt"></i>Sin datos de zona en este periodo.</div>
            @endif
        </div>

        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title-section">
                    <h3 class="chart-title">Medios de Captación</h3>
                    <span class="chart-subtitle">Efectividad de canales de difusión</span>
                </div>
            </div>
            @if ($totalMedios > 0)
                <div class="chart-body">
                    <div class="channel-list">
                        @foreach ($porMedio as $i => $medio)
                            @php $pct = round($medio->total / $totalMedios * 100, 1); @endphp
                            <div class="channel-item">
                                <div class="channel-info">
                                    <div class="d-flex align-items-center">
                                        <div class="channel-icon {{ $canalIconos[$i % count($canalIconos)] }}">
                                            <i class="bi bi-broadcast"></i>
                                        </div>
                                        <div class="channel-details">
                                            <span class="channel-name">{{ $medio->medio_enterado }}</span>
                                            <span class="channel-count">{{ $medio->total }} prospectos</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="channel-progress">
                                    <div class="progress-bar">
                                        <div class="progress-fill {{ $canalIconos[$i % count($canalIconos)] }}" style="width: {{ $pct }}%;"></div>
                                    </div>
                                    <span class="progress-value">{{ $pct }}%</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="empty-state"><i class="bi bi-megaphone"></i>Sin datos de medios en este periodo.</div>
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const colors = {
            blue: '#3b82f6', green: '#10b981', amber: '#f59e0b',
            cyan: '#0ea5e9', purple: '#7c3aed', pink: '#ec4899',
            gray: '#6b7280', gridLine: '#e2e8f0'
        };

        Chart.defaults.font.family = "'Inter', system-ui, -apple-system, sans-serif";
        Chart.defaults.font.color = '#475569';

        const initSparkline = (canvasId, dataPoints, color) => {
            const el = document.getElementById(canvasId);
            if (!el) return;
            new Chart(el.getContext('2d'), {
                type: 'line',
                data: {
                    labels: dataPoints.map((_, i) => i),
                    datasets: [{ data: dataPoints, borderColor: color, borderWidth: 1.5, pointRadius: 0, tension: 0.3, fill: false }]
                },
                options: {
                    responsive: false, maintainAspectRatio: false,
                    plugins: { legend: { display: false }, tooltip: { enabled: false } },
                    scales: { x: { display: false }, y: { display: false } }
                }
            });
        };

        initSparkline('sparkSolicitudes', @json($serieSolicitudes), colors.blue);
        initSparkline('sparkProspectos', @json($serieProspectos), colors.green);
        initSparkline('sparkComunicacion', @json($serieEnComunicacion), colors.amber);
        initSparkline('sparkConversion', @json($serieInscritos), colors.cyan);

        @if ($porPrepa->isNotEmpty())
            new Chart(document.getElementById('chartPrepas'), {
                type: 'bar',
                data: {
                    labels: @json($porPrepa->pluck('preparatoriaOpcion.nombre')),
                    datasets: [{ data: @json($porPrepa->pluck('total')), backgroundColor: colors.blue, borderRadius: 6, barThickness: 24 }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: colors.gridLine } },
                        x: { grid: { display: false } }
                    }
                }
            });
        @endif

        @if ($porAsesor->isNotEmpty())
            new Chart(document.getElementById('chartAsesores'), {
                type: 'bar',
                data: {
                    labels: @json($porAsesor->map(fn($a) => $a->nombre . ' ' . $a->apellido1)),
                    datasets: [{ data: @json($porAsesor->pluck('prospectos_count')), backgroundColor: colors.cyan, borderRadius: 4, barThickness: 16 }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false, indexAxis: 'y',
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: colors.gridLine } },
                        y: { grid: { display: false } }
                    }
                }
            });
        @endif

        @if ($porCarrera->isNotEmpty())
            new Chart(document.getElementById('chartCarreras'), {
                type: 'bar',
                data: {
                    labels: @json($porCarrera->pluck('carreraOpcion.nombre')),
                    datasets: [{ data: @json($porCarrera->pluck('total')), backgroundColor: @json($paleta), borderRadius: 6, barThickness: 20 }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: colors.gridLine } },
                        x: { grid: { display: false } }
                    }
                }
            });
        @endif

        @if ($totalZona > 0)
            new Chart(document.getElementById('chartZona'), {
                type: 'doughnut',
                data: {
                    labels: @json($porZona->pluck('tipo_zona')),
                    datasets: [{ data: @json($porZona->pluck('total')), backgroundColor: @json($paleta), borderWidth: 0, cutout: '75%' }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
            });
        @endif
    </script>
@endsection
