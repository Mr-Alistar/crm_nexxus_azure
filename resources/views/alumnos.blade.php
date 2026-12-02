@extends('layouts.app')

@section('title', 'Alumnos Inscritos')

@section('content')
    <div class="mb-4">
        {{-- Título e Ícono --}}
        <div class="d-flex align-items-center mb-2">
            <div class="bg-success-subtle text-success rounded-3 d-flex align-items-center justify-content-center me-2"
                style="width: 36px; height: 36px;">
                <i class="bi bi-mortarboard-fill fs-5"></i>
            </div>
            <h3 class="fw-bold m-0 text-dark">Alumnos</h3>
        </div>

        {{-- Subtítulo y buscador --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <p class="text-muted m-0" style="font-size: 0.95rem;">
                Prospectos que ya fueron inscritos &bull;
                <span class="text-dark fw-bold">{{ $total }} {{ $total === 1 ? 'Alumno' : 'Alumnos' }}</span>
            </p>

            <form method="GET" action="{{ route('alumnos') }}"
                class="input-group shadow-sm border-light rounded-2 bg-white"
                style="width: 300px; border: 1px solid #dee2e6;">
                <span class="input-group-text bg-transparent border-0 text-muted">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" name="q" value="{{ request('q') }}"
                    class="form-control border-0 shadow-none bg-transparent"
                    placeholder="Buscar matrícula, nombre, correo...">
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light text-uppercase">
                    <tr>
                        <th class="px-4 py-3 border-0 fw-bold">Matrícula</th>
                        <th class="border-0 fw-bold">Alumno</th>
                        <th class="border-0 fw-bold">Carrera</th>
                        <th class="border-0 fw-bold">Modalidad</th>
                        <th class="border-0 fw-bold">Asesor</th>
                        <th class="border-0 fw-bold">Inscripción</th>
                        <th class="border-0 fw-bold text-end">Detalle</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($alumnos as $alumno)
                        <tr class="border-bottom">
                            <td class="px-4 py-3">
                                <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle rounded-pill px-3 py-2 fw-bold">
                                    {{ $alumno->matricula }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark" style="font-size: 0.95rem;">
                                    {{ $alumno->nombre }} {{ $alumno->apellido1 }} {{ $alumno->apellido2 }}
                                </div>
                                <div class="small text-muted mt-1 d-flex flex-column">
                                    @if ($alumno->email)
                                        <span><i class="bi bi-envelope me-1"></i>{{ $alumno->email }}</span>
                                    @endif
                                    @if ($alumno->telefono)
                                        <span><i class="bi bi-telephone me-1"></i>{{ $alumno->telefono }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="fw-semibold text-teal" style="font-size: 0.9rem;">
                                    {{ $alumno->carrera ?? 'Sin carrera' }}
                                </span>
                            </td>
                            <td>
                                <span class="text-muted" style="font-size: 0.9rem;">
                                    {{ $alumno->modalidad ?? '—' }}
                                </span>
                            </td>
                            <td>
                                <span class="text-muted" style="font-size: 0.9rem;">
                                    @if ($alumno->asesor)
                                        {{ $alumno->asesor->nombre }} {{ $alumno->asesor->apellido1 }}
                                    @else
                                        <span class="fst-italic">Sin asesor</span>
                                    @endif
                                </span>
                            </td>
                            <td>
                                <span class="text-dark" style="font-size: 0.9rem;">
                                    {{ optional($alumno->fecha_inscripcion)->format('d/m/Y') }}
                                </span>
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-success"
                                    data-alumno="{{ json_encode($alumno) }}"
                                    onclick="mostrarDetalleAlumno(JSON.parse(this.dataset.alumno))"
                                    aria-label="Ver detalle de {{ $alumno->nombre }} {{ $alumno->apellido1 }}">
                                    <i class="bi bi-eye me-1"></i> Ver
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-mortarboard d-block fs-1 mb-2 opacity-50"></i>
                                Aún no hay alumnos inscritos. Marca un prospecto como <strong>Inscrito</strong> para verlo aquí.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($alumnos->hasPages())
            <div class="px-4 py-3 border-top">
                {{ $alumnos->links() }}
            </div>
        @endif
    </div>

    <div class="modal fade" id="modalDetalleAlumno" tabindex="-1" aria-labelledby="modalDetalleAlumnoLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow" style="border-radius: 15px;">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalDetalleAlumnoLabel">
                        <i class="bi bi-mortarboard me-2 text-success"></i>Información del alumno
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <h6 id="detalleAlumnoNombre" class="fw-bold mb-3"></h6>
                    <div class="row g-3">
                        <div class="col-12">
                            <span class="small text-muted d-block">Matrícula</span>
                            <span id="detalleAlumnoMatricula" class="fw-semibold"></span>
                        </div>
                        <div class="col-12">
                            <span class="small text-muted d-block">Carrera</span>
                            <span id="detalleAlumnoCarrera" class="fw-semibold"></span>
                        </div>
                        <div class="col-12">
                            <span class="small text-muted d-block">Modalidad</span>
                            <span id="detalleAlumnoModalidad" class="fw-semibold"></span>
                        </div>
                        <div class="col-12">
                            <span class="small text-muted d-block">Preparatoria</span>
                            <span id="detalleAlumnoPreparatoria"></span>
                        </div>
                        <div class="col-12">
                            <span class="small text-muted d-block">Zona</span>
                            <span id="detalleAlumnoZona"></span>
                        </div>
                        <div class="col-12">
                            <span class="small text-muted d-block">Asesor</span>
                            <span id="detalleAlumnoAsesor"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function mostrarDetalleAlumno(alumno) {
            const nombre = [alumno.nombre, alumno.apellido1, alumno.apellido2].filter(Boolean).join(' ');
            document.getElementById('detalleAlumnoNombre').textContent = nombre || 'Sin nombre';
            document.getElementById('detalleAlumnoMatricula').textContent = alumno.matricula || '—';
            document.getElementById('detalleAlumnoCarrera').textContent = alumno.carrera || 'No especificada';
            document.getElementById('detalleAlumnoModalidad').textContent = alumno.modalidad || 'No especificada';
            document.getElementById('detalleAlumnoPreparatoria').textContent = alumno.preparatoria || 'No especificada';
            document.getElementById('detalleAlumnoZona').textContent = alumno.tipo_zona || 'No especificada';
            const asesor = alumno.asesor;
            document.getElementById('detalleAlumnoAsesor').textContent = asesor
                ? [asesor.nombre, asesor.apellido1].filter(Boolean).join(' ')
                : 'Sin asesor';

            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalDetalleAlumno')).show();
        }
    </script>
@endsection
