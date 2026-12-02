@extends('layouts.app')

@section('title', 'Logs del Sistema')

@section('content')
    <div class="mb-4">
        {{-- Título e Ícono --}}
        <div class="d-flex align-items-center mb-2">
            <div class="bg-secondary-subtle text-secondary rounded-3 d-flex align-items-center justify-content-center me-2"
                style="width: 36px; height: 36px;">
                <i class="bi bi-clock-history fs-5"></i>
            </div>
            <h3 class="fw-bold m-0 text-dark">Logs del Sistema</h3>
        </div>

        <p class="text-muted m-0" style="font-size: 0.95rem;">
            Registro de acciones que modifican datos en el sistema &bull;
            <span class="text-dark fw-bold">{{ $logs->total() }} registros</span>
        </p>
    </div>

    {{-- Filtros --}}
    <form method="GET" action="{{ route('logs') }}" class="card border-0 shadow-sm rounded-4 p-3 mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <label class="form-label small text-muted mb-1">Buscar</label>
                <div class="input-group border rounded-2">
                    <span class="input-group-text bg-transparent border-0 text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="q" value="{{ request('q') }}"
                        class="form-control border-0 shadow-none bg-transparent"
                        placeholder="Acción, descripción o ruta...">
                </div>
            </div>

            <div class="col-6 col-md-3">
                <label class="form-label small text-muted mb-1">Usuario</label>
                <select name="user_id" class="form-select">
                    <option value="">Todos</option>
                    @foreach ($usuarios as $u)
                        <option value="{{ $u->id }}" @selected(request('user_id') == $u->id)>
                            {{ $u->nombre }} {{ $u->apellido1 }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small text-muted mb-1">Fecha</label>
                <input type="date" name="fecha" value="{{ request('fecha') }}" class="form-control">
            </div>

            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-teal rounded-2 fw-bold flex-grow-1">
                    <i class="bi bi-funnel-fill"></i> Filtrar
                </button>
                @if (request()->hasAny(['q', 'user_id', 'fecha']))
                    <a href="{{ route('logs') }}" class="btn btn-light border rounded-2" title="Limpiar filtros">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>

    {{-- Tabla --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-custom-header text-uppercase">
                    <tr>
                        <th class="px-4 py-3 border-0 fw-bold">Fecha y hora</th>
                        <th class="border-0 fw-bold">Usuario</th>
                        <th class="border-0 fw-bold">Acción</th>
                        <th class="border-0 fw-bold">Entidad</th>
                        <th class="border-0 fw-bold">Método</th>
                        <th class="border-0 fw-bold">IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td class="px-4 text-nowrap">
                                <span class="fw-semibold text-dark">{{ $log->created_at->format('d/m/Y') }}</span>
                                <span class="text-muted small d-block">{{ $log->created_at->format('H:i:s') }}</span>
                            </td>
                            <td>
                                @if ($log->usuario)
                                    {{ $log->usuario->nombre }} {{ $log->usuario->apellido1 }}
                                @else
                                    <span class="text-muted fst-italic">Anónimo / público</span>
                                @endif
                            </td>
                            <td>
                                <span class="d-block text-dark">{{ $log->descripcion }}</span>
                                <span class="text-muted small"><code>{{ $log->accion }}</code></span>
                            </td>
                            <td>
                                @if ($log->modelo)
                                    {{ $log->modelo }}@if ($log->modelo_id) <span class="text-muted">#{{ $log->modelo_id }}</span>@endif
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $colores = ['POST' => 'success', 'PUT' => 'primary', 'PATCH' => 'primary', 'DELETE' => 'danger'];
                                    $color = $colores[$log->metodo] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $color }}-subtle text-{{ $color }}-emphasis">{{ $log->metodo }}</span>
                            </td>
                            <td class="text-muted small">{{ $log->ip }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                No hay registros que coincidan con los filtros.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Paginación --}}
    <div class="mt-3">
        {{ $logs->links() }}
    </div>
@endsection
