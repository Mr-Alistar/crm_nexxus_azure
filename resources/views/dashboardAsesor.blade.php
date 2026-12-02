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
    @endphp

    <div class="mb-4">
        <div class="d-flex align-items-center mb-2">
            <div class="bg-teal-subtle text-teal rounded-3 d-flex align-items-center justify-content-center me-2"
                style="width: 36px; height: 36px; background-color: #ccfbf1 !important; color: #0d9488 !important;">
                <i class="bi bi-speedometer2 fs-5"></i>
            </div>
            <h3 class="fw-bold m-0 text-dark">Hola, {{ Auth::user()->nombre }} 👋</h3>
        </div>
        <p class="text-muted m-0" style="font-size: 0.95rem;">Este es el estado de tu cartera de prospectos.</p>
    </div>

    {{-- KPIs --}}
    <div class="stats-grid mb-4">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-people-fill"></i></div>
            <div class="stat-info">
                <span class="stat-label">Mis Prospectos</span>
                <span class="stat-value">{{ $totalProspectos }}</span>
                <span class="stat-sub">Asignados en total</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon gray"><i class="bi bi-telephone-x-fill"></i></div>
            <div class="stat-info">
                <span class="stat-label">Sin Contactar</span>
                <span class="stat-value">{{ $statusData->get('sin-contacto', 0) }}</span>
                <span class="stat-sub">Necesitan primer contacto</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon red"><i class="bi bi-x-circle-fill"></i></div>
            <div class="stat-info">
                <span class="stat-label">Rechazados</span>
                <span class="stat-value">{{ $statusData->get('rechazado', 0) }}</span>
                <span class="stat-sub">No continuaron el proceso</span>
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
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-5">
            <div class="chart-card">
                <h5>Mi Estatus de Prospectos</h5>
                <span class="chart-subtitle">Distribución actual de tu cartera</span>
                @if ($totalProspectos > 0)
                    <div class="chart-body">
                        <canvas id="chartStatus"></canvas>
                    </div>
                @else
                    <div class="empty-state"><i class="bi bi-bar-chart"></i>Aún no tienes prospectos asignados.</div>
                @endif
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <div class="dash-card">
                <div class="dash-card-header">
                    <h5><i class="bi bi-exclamation-triangle-fill text-warning me-1"></i> Requieren Atención</h5>
                    <a href="{{ route('prospects') }}" class="small fw-bold text-decoration-none">Ver todos</a>
                </div>
                @forelse ($urgentes as $prospecto)
                    <div class="list-row">
                        <div style="min-width: 0;">
                            <div class="fw-semibold text-dark text-truncate" style="font-size: 0.9rem;">{{ $prospecto->nombre }} {{ $prospecto->apellido1 }}</div>
                            <div class="small text-muted text-truncate">{{ $prospecto->carreraOpcion?->nombre ?? 'Sin carrera' }}</div>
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
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-6">
            <div class="dash-card">
                <div class="dash-card-header">
                    <h5><i class="bi bi-person-plus-fill text-primary me-1"></i> Prospectos Recientes</h5>
                    <a href="{{ route('prospects') }}" class="small fw-bold text-decoration-none">Ver todos</a>
                </div>
                @forelse ($recientes as $prospecto)
                    <div class="list-row">
                        <div style="min-width: 0;">
                            <div class="fw-semibold text-dark text-truncate" style="font-size: 0.9rem;">{{ $prospecto->nombre }} {{ $prospecto->apellido1 }}</div>
                            <div class="small text-muted text-truncate">{{ $prospecto->carreraOpcion?->nombre ?? 'Sin carrera' }}</div>
                        </div>
                        <span class="badge bg-light border text-nowrap" style="color: {{ $statusColors[$prospecto->status] ?? '#6b7280' }}; border-color: {{ $statusColors[$prospecto->status] ?? '#6b7280' }}66 !important;">
                            {{ $statusLabels[$prospecto->status] ?? $prospecto->status }}
                        </span>
                    </div>
                @empty
                    <div class="empty-state"><i class="bi bi-inbox"></i>Todavía no tienes prospectos asignados.</div>
                @endforelse
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="dash-card">
                <div class="dash-card-header">
                    <h5><i class="bi bi-clock-history text-secondary me-1"></i> Actividad Reciente</h5>
                </div>
                @forelse ($actividad as $registro)
                    @php
                        $contesto = (bool) $registro->status;
                    @endphp
                    <div class="timeline-item">
                        <div class="timeline-dot" style="background-color: {{ $contesto ? 'rgba(16,185,129,.12)' : 'rgba(220,53,69,.1)' }}; color: {{ $contesto ? '#198754' : '#dc3545' }};">
                            <i class="bi {{ $contesto ? 'bi-check-lg' : 'bi-x-lg' }}"></i>
                        </div>
                        <div style="min-width: 0;">
                            <div class="small text-dark">
                                <strong>{{ $registro->prospecto?->nombre ?? 'Prospecto eliminado' }}</strong>
                                &bull; {{ $registro->tipo_contacto ?? 'Contacto' }}
                            </div>
                            @if ($registro->comentario)
                                <div class="small text-muted text-truncate" style="max-width: 320px;">{{ $registro->comentario }}</div>
                            @endif
                            <div class="small text-muted">{{ $registro->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state"><i class="bi bi-journal-text"></i>Aún no has registrado bitácoras.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="dash-card dash-card-fit">
        <div class="dash-card-header">
            <h5><i class="bi bi-mortarboard-fill text-teal me-1"></i> Mis Especialidades</h5>
        </div>
        <div class="p-4 pt-3">
            @forelse ($especialidades as $carrera)
                <span class="chip-especialidad"><i class="bi bi-check-circle-fill"></i>{{ $carrera->nombre }}</span>
            @empty
                <div class="empty-state py-2"><i class="bi bi-mortarboard"></i>No tienes carreras asignadas todavía. Pide al administrador que las configure.</div>
            @endforelse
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
    </script>
@endsection
