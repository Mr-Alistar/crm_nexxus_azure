@extends('layouts.app')

@push('styles')
    @vite(['resources/css/dashboard.css'])
@endpush

@section('content')
    @php
        $statusColors = [
            'sin-contacto'    => '#6b7280',
            'en-comunicacion' => '#0d6efd',
            'en-seguimiento'  => '#7c3aed',
            'inscrito'        => '#198754',
            'rechazado'       => '#dc3545',
        ];
        $paleta = ['#0d6efd', '#10b981', '#f59e0b', '#7c3aed', '#0ea5e9', '#ec4899', '#6b7280'];
    @endphp

    <div class="mb-4">
        <div class="d-flex align-items-center mb-2">
            <div class="bg-teal-subtle text-teal rounded-3 d-flex align-items-center justify-content-center me-2"
                style="width: 36px; height: 36px; background-color: #ccfbf1 !important; color: #0d9488 !important;">
                <i class="bi bi-bar-chart-line-fill fs-5"></i>
            </div>
            <h3 class="fw-bold m-0 text-dark">Panel de Control</h3>
        </div>
        <p class="text-muted m-0" style="font-size: 0.95rem;">Vista general del proceso de admisión &bull; {{ now()->locale('es')->translatedFormat('d \d\e F, Y') }}</p>
    </div>

    {{-- KPIs --}}
    <div class="stats-grid mb-4">
        <div class="stat-card">
            <div class="stat-icon amber"><i class="bi bi-inbox-fill"></i></div>
            <div class="stat-info">
                <span class="stat-label">Solicitudes Pendientes</span>
                <span class="stat-value">{{ $totalSolicitudes }}</span>
                <span class="stat-sub">Por asignar a un asesor</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-people-fill"></i></div>
            <div class="stat-info">
                <span class="stat-label">Prospectos</span>
                <span class="stat-value">{{ $totalProspectos }}</span>
                <span class="stat-sub">En todo el embudo</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-patch-check-fill"></i></div>
            <div class="stat-info">
                <span class="stat-label">Inscritos</span>
                <span class="stat-value">{{ $totalInscritos }}</span>
                <span class="stat-sub">Tasa de conversión: {{ $tasaConversion }}%</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon purple"><i class="bi bi-person-badge-fill"></i></div>
            <div class="stat-info">
                <span class="stat-label">Asesores Activos</span>
                <span class="stat-value">{{ $asesoresActivos }}/{{ $totalAsesores }}</span>
                <span class="stat-sub">Recibiendo asignaciones</span>
            </div>
        </div>
    </div>

    {{-- Charts fila 1 --}}
    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-5">
            <div class="chart-card">
                <h5>Estatus de Prospectos</h5>
                <span class="chart-subtitle">Distribución actual del embudo</span>
                @if ($totalProspectos > 0)
                    <div class="chart-body">
                        <canvas id="chartStatus"></canvas>
                    </div>
                @else
                    <div class="empty-state"><i class="bi bi-bar-chart"></i>Aún no hay prospectos registrados.</div>
                @endif
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <div class="chart-card">
                <h5>Medios de Captación</h5>
                <span class="chart-subtitle">Cómo se enteraron los prospectos de nosotros</span>
                @if ($porMedio->isNotEmpty())
                    <div class="chart-body">
                        <canvas id="chartMedios"></canvas>
                    </div>
                @else
                    <div class="empty-state"><i class="bi bi-megaphone"></i>Sin datos de medios de captación todavía.</div>
                @endif
            </div>
        </div>
    </div>

    {{-- Charts fila 2 --}}
    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-7">
            <div class="chart-card">
                <h5>Demanda por Carrera</h5>
                <span class="chart-subtitle">Carreras con más prospectos interesados</span>
                @if ($porCarrera->isNotEmpty())
                    <div class="chart-body">
                        <canvas id="chartCarreras"></canvas>
                    </div>
                @else
                    <div class="empty-state"><i class="bi bi-mortarboard"></i>Sin datos de carreras todavía.</div>
                @endif
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="dash-card">
                <div class="dash-card-header">
                    <h5>Ranking de Asesores</h5>
                    <a href="{{ route('advisors') }}" class="small fw-bold text-decoration-none">Ver todos</a>
                </div>
                @forelse ($asesores as $asesor)
                    @php
                        $colores = ['#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#0ea5e9'];
                        $bgColor = $colores[$loop->index % count($colores)];
                        $pct = $asesor->prospectos_count > 0 ? round($asesor->inscritos_count / $asesor->prospectos_count * 100) : 0;
                    @endphp
                    <div class="ranking-row">
                        <div class="ranking-avatar" style="background-color: {{ $bgColor }};">
                            {{ strtoupper(substr($asesor->nombre, 0, 1)) }}{{ strtoupper(substr($asesor->apellido1, 0, 1)) }}
                        </div>
                        <div class="flex-grow-1" style="min-width: 0;">
                            <div class="d-flex justify-content-between">
                                <span class="fw-semibold text-dark text-truncate" style="font-size: 0.9rem;">{{ $asesor->nombre }} {{ $asesor->apellido1 }}</span>
                                <span class="small text-muted ms-2 text-nowrap">{{ $asesor->prospectos_count }} prospectos</span>
                            </div>
                            <div class="progress-mini mt-1">
                                <div class="progress-mini-fill" style="width: {{ $pct }}%; background-color: {{ $bgColor }};"></div>
                            </div>
                        </div>
                        <span class="small fw-bold text-nowrap" style="color: {{ $bgColor }};">{{ $pct }}%</span>
                    </div>
                @empty
                    <div class="empty-state"><i class="bi bi-person-x"></i>No hay asesores registrados.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Listas de seguimiento --}}
    <div class="row g-4">
        <div class="col-12 col-lg-6">
            <div class="dash-card">
                <div class="dash-card-header">
                    <h5><i class="bi bi-exclamation-triangle-fill text-warning me-1"></i> Requieren Atención</h5>
                    <a href="{{ route('prospects') }}" class="small fw-bold text-decoration-none">Ver todos</a>
                </div>
                @forelse ($urgentes as $prospecto)
                    <div class="list-row">
                        <div style="min-width: 0;">
                            <div class="fw-semibold text-dark text-truncate" style="font-size: 0.9rem;">{{ $prospecto->nombre }} {{ $prospecto->apellido1 }}</div>
                            <div class="small text-muted text-truncate">
                                {{ $prospecto->carreraOpcion?->nombre ?? 'Sin carrera' }} &bull;
                                Asesor: {{ $prospecto->asesor?->nombre ?? 'Sin asignar' }}
                            </div>
                        </div>
                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle text-nowrap">
                            {{ $prospecto->created_at->diffForHumans() }}
                        </span>
                    </div>
                @empty
                    <div class="empty-state"><i class="bi bi-emoji-smile"></i>Sin pendientes urgentes. ¡Buen trabajo!</div>
                @endforelse
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="dash-card">
                <div class="dash-card-header">
                    <h5><i class="bi bi-inbox-fill text-warning me-1"></i> Últimas Solicitudes</h5>
                    <a href="{{ route('applications') }}" class="small fw-bold text-decoration-none">Ver todas</a>
                </div>
                @forelse ($solicitudesRecientes as $solicitud)
                    <div class="list-row">
                        <div style="min-width: 0;">
                            <div class="fw-semibold text-dark text-truncate" style="font-size: 0.9rem;">{{ $solicitud->nombre }} {{ $solicitud->apellido1 }}</div>
                            <div class="small text-muted text-truncate">{{ $solicitud->carreraOpcion?->nombre ?? 'Sin carrera' }}</div>
                        </div>
                        <span class="badge bg-light text-secondary border text-nowrap">
                            {{ $solicitud->created_at->diffForHumans() }}
                        </span>
                    </div>
                @empty
                    <div class="empty-state"><i class="bi bi-check2-circle"></i>No hay solicitudes pendientes.</div>
                @endforelse
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        Chart.defaults.font.family = "'Inter', system-ui, -apple-system, sans-serif";
        Chart.defaults.font.color = '#64748b';

        @if ($totalProspectos > 0)
            new Chart(document.getElementById('chartStatus'), {
                type: 'doughnut',
                data: {
                    labels: @json(collect($statusLabels)->values()),
                    datasets: [{
                        data: @json($statusData->values()),
                        backgroundColor: @json(collect($statusColors)->values()),
                        borderWidth: 0,
                        cutout: '70%'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, padding: 14 } } }
                }
            });
        @endif

        @if ($porMedio->isNotEmpty())
            new Chart(document.getElementById('chartMedios'), {
                type: 'bar',
                data: {
                    labels: @json($porMedio->pluck('medio_enterado')),
                    datasets: [{
                        data: @json($porMedio->pluck('total')),
                        backgroundColor: '#0d6efd',
                        borderRadius: 6,
                        barThickness: 28
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#e2e8f0' } },
                        x: { grid: { display: false } }
                    }
                }
            });
        @endif

        @if ($porCarrera->isNotEmpty())
            new Chart(document.getElementById('chartCarreras'), {
                type: 'bar',
                data: {
                    labels: @json($porCarrera->pluck('carreraOpcion.nombre')),
                    datasets: [{
                        data: @json($porCarrera->pluck('total')),
                        backgroundColor: @json($paleta),
                        borderRadius: 6,
                        barThickness: 20
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y',
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#e2e8f0' } },
                        y: { grid: { display: false } }
                    }
                }
            });
        @endif
    </script>
@endsection
