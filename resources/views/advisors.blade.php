@extends('layouts.app')

@push('styles')
    @vite(['resources/css/modalProspects.css', 'resources/css/advisors.css', 'resources/css/catalogos.css' ])
@endpush

@section('content')
    @php
        // Mismo esquema de colores que /catalogs: cada carrera conserva siempre el mismo color.
        $colorPorCarrera = collect($carreras)->values()->mapWithKeys(fn ($c, $i) => [$c->id => $i % 5]);
    @endphp

    <div class="mb-4">
        <div class="d-flex align-items-center mb-2">
            <div class="bg-indigo-subtle text-primary rounded-3 d-flex align-items-center justify-content-center me-2"
                style="width: 36px; height: 36px; background-color: #e0e7ff;">
                <i class="bi bi-person-badge-fill fs-5" style="color: #4f46e5;"></i>
            </div>
            <h3 class="fw-bold m-0 text-dark">Equipo de Seguimiento</h3>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <p class="text-muted m-0" style="font-size: 0.95rem;">
                Gestiona a los asesores que atenderán a los prospectos &bull;
                <span class="text-dark fw-bold">{{ $asesores->total() ?? 0 }} Integrantes</span>
            </p>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="input-group shadow-sm border-light rounded-2 bg-white"
                    style="width: 280px; border: 1px solid #dee2e6;">
                    <span class="input-group-text bg-transparent border-0 text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" id="buscadorAsesor" class="form-control border-0 shadow-none bg-transparent"
                        placeholder="Buscar asesor...">
                </div>

                {{-- Botón de importación eliminado --}}

                <button class="btn btn-teal rounded-2 px-4 shadow-sm fw-bold d-flex align-items-center gap-2 text-nowrap"
                    onclick="abrirModalNuevo()">
                    <i class="bi bi-person-plus-fill"></i> Agregar Asesor
                </button>
            </div>
        </div>
    </div>

    {{-- Tabla de asesores --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-custom-header text-uppercase">
                    <tr>
                        <th class="px-4 py-3">Asesor</th>
                        <th>Contacto</th>
                        <th class="text-center">Prospectos</th>
                        <th>Estado de Asignación</th>
                        <th class="text-end px-4">Acciones</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @php
                        $colors = ['#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#0ea5e9'];
                    @endphp

                    @forelse($asesores as $index => $asesor)
                        @php
                            $bgColor = $colors[$index % count($colors)];
                        @endphp
                        <tr class="fila-asesor">
                            <td class="px-4 py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar-circle shadow-sm" style="background-color: {{ $bgColor }};">
                                        {{ strtoupper(substr($asesor->nombre, 0, 1)) }}{{ strtoupper(substr($asesor->apellido1, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark" style="font-size: 0.95rem;">{{ $asesor->nombre }} {{ $asesor->apellido1 }}</div>
                                        <div class="small text-muted">{{ $asesor->apellido2 ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="text-muted mb-1" style="font-size: 0.9rem;">
                                    <i class="bi bi-envelope me-2"></i>{{ $asesor->email }}
                                </div>
                                <div class="text-muted" style="font-size: 0.9rem;">
                                    <i class="bi bi-telephone me-2"></i>{{ $asesor->telefono ?? 'Sin teléfono' }}
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge-prospectos">{{ $asesor->prospectos_count }}</span>
                            </td>
                            <td>
                                @if ($asesor->status)
                                    <span class="badge-estado recibiendo">
                                        <span class="dot dot-success"></span> Recibiendo
                                    </span>
                                @else
                                    <span class="badge-estado pausado">
                                        <span class="dot dot-warning"></span> Pausado
                                    </span>
                                @endif
                            </td>
                            <td class="text-end px-4">
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="button" class="action-btn btn-edit"
                                        onclick="abrirModalEditar({{ $asesor->id }})" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <form action="{{ route('advisors.toggle', $asesor->id) }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit"
                                            class="action-btn {{ $asesor->status ? 'btn-pause' : 'btn-play' }}"
                                            title="{{ $asesor->status ? 'Pausar asignación' : 'Reanudar asignación' }}">
                                            <i class="bi {{ $asesor->status ? 'bi-pause-fill' : 'bi-play-fill' }}"></i>
                                        </button>
                                    </form>

                                    <button type="button" class="action-btn btn-delete"
                                        onclick="abrirModalEliminar({{ $asesor->id }}, '{{ $asesor->nombre }} {{ $asesor->apellido1 }}')" title="Eliminar">
                                        <i class="bi bi-trash3"></i>
                                    </button>

                                    <form id="delete-form-{{ $asesor->id }}"
                                        action="{{ route('advisors.destroy', $asesor->id) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                No hay asesores registrados
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($asesores->hasPages())
            <div class="px-4 py-3 border-top">
                {{ $asesores->links() }}
            </div>
        @endif
    </div>

    {{-- MODAL NUEVO ASESOR --}}
    <div class="mp-overlay" id="modalNuevoAsesor" style="z-index: 9999;">
    <div class="mp-container" style="max-width: 700px;">
        <div class="mp-header">
            <div class="mp-header-title">
                <svg class="mp-header-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                    <circle cx="8.5" cy="7" r="4" />
                    <line x1="20" y1="8" x2="20" y2="14" />
                    <line x1="23" y1="11" x2="17" y2="11" />
                </svg>
                <span>Registrar Nuevo Asesor</span>
            </div>
            <button class="mp-btn-close" onclick="cerrarModalNuevo()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6L6 18M6 6l12 12" />
                </svg>
            </button>
        </div>
<form id="formRegistrarAsesor" method="POST" action="{{ route('advisors.store') }}">
    @csrf
    <div class="mp-body">
        <div class="row g-3">
            <!-- Fila 1: Nombre Completo -->
            <div class="col-md-4">
                <label class="form-label small text-muted fw-semibold">Nombre</label>
                <div class="input-group">
                    <span class="input-group-text bg-white rounded-start-3"><i class="bi bi-person text-muted"></i></span>
                    <input name="nombre" class="form-control rounded-end-3" required>
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label small text-muted fw-semibold">Apellido Paterno</label>
                <div class="input-group">
                    <span class="input-group-text bg-white rounded-start-3"><i class="bi bi-person text-muted"></i></span>
                    <input name="apellido1" class="form-control rounded-end-3" required>
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label small text-muted fw-semibold">Apellido Materno</label>
                <div class="input-group">
                    <span class="input-group-text bg-white rounded-start-3"><i class="bi bi-person text-muted"></i></span>
                    <input name="apellido2" class="form-control rounded-end-3">
                </div>
            </div>

            <!-- Fila 2: Datos de Contacto -->
            <div class="col-md-6">
                <label class="form-label small text-muted fw-semibold">Teléfono</label>
                <div class="input-group">
                    <span class="input-group-text bg-white rounded-start-3"><i class="bi bi-telephone text-muted"></i></span>
                    <input name="telefono" class="form-control rounded-end-3">
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label small text-muted fw-semibold">Correo Electrónico</label>
                <div class="input-group">
                    <span class="input-group-text bg-white rounded-start-3"><i class="bi bi-envelope text-muted"></i></span>
                    <input name="email" type="email" class="form-control rounded-end-3" required>
                </div>
            </div>

            <!-- Fila 3: Campo de Especialidades para Nuevo Registro con Scroll -->
            <div class="col-12 mt-3">
                <label class="form-label small text-muted fw-semibold">Especialidades (Carreras)</label>
                
                <div class="input-group mb-2">
                    <select id="select-especialidad-nuevo" class="form-select py-2 shadow-none border-light-subtle rounded-start-2">
                        <option value="" selected disabled>Selecciona una carrera para agregar...</option>
                        @foreach ($carreras as $carrera)
                            <option value="{{ $carrera->id }}" data-nombre="{{ $carrera->nombre }}" data-color="{{ $colorPorCarrera[$carrera->id] }}">{{ $carrera->nombre }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-outline-secondary border-light-subtle rounded-end-2 px-3 btn-add-especialidad" type="button" data-sufijo="nuevo">
                        <i class="bi bi-plus-lg"></i>
                    </button>
                </div>

                <!-- Contenedor con Scroll (Inicia vacío y no se deformará al llenarse con etiquetas) -->
                <div class="border border-light-subtle rounded-2 p-3 bg-white d-flex flex-wrap gap-2 align-content-start" 
                     id="especialidades-pills-container-nuevo" 
                     style="max-height: 120px; overflow-y: auto; gap: 8px;">
                    <!-- Las etiquetas dinámicas aparecerán aquí -->
                </div>

                <!-- Espacio reservado para inputs ocultos dinámicos -->
                <div id="especialidades-hidden-inputs-nuevo"></div>
            </div>

            <!-- Fila 4: Contraseña -->
            <div class="col-md-12 mt-4">
                <label class="form-label small text-muted fw-semibold">Contraseña (opcional)</label>
                <div class="d-flex gap-2">
                    <div class="input-group">
                        <span class="input-group-text bg-white rounded-start-3"><i class="bi bi-key text-muted"></i></span>
                        <input type="password" id="passwordInput" name="password" class="form-control" placeholder="Dejar vacío para generar automáticamente">
                        <button type="button" class="btn border border-start-0 rounded-end-3 bg-white" onclick="togglePassword()">
                            <i class="bi bi-eye text-muted"></i>
                        </button>
                    </div>
                    <button type="button" class="btn btn-outline-teal fw-semibold px-3 rounded-3 text-nowrap" onclick="generarPassword()">
                        <i class="bi bi-shield-lock me-1"></i> Generar
                    </button>
                </div>
                <div class="form-text mt-2">Si no escribes una contraseña, el sistema creará una de forma segura de manera automática.</div>
            </div>
        </div>
    </div>
    
    <div class="mp-footer">
        <button type="button" class="mp-btn mp-btn-secondary" onclick="cerrarModalNuevo()">Cancelar</button>
        <button type="submit" class="mp-btn mp-btn-primary">Guardar Asesor</button>
    </div>
</form>
    </div>
</div>

    {{-- MODALES EDITAR (se genera uno por cada asesor) --}}
@foreach($asesores as $asesor)
    <div class="mp-overlay" id="modalEditar{{ $asesor->id }}" style="z-index: 9999;">
        <div class="mp-container" style="max-width: 550px;">
            <div class="mp-header">
                <div class="mp-header-title">
                    <svg class="mp-header-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                    </svg>
                    <span>Editar Asesor</span>
                </div>
                <button class="mp-btn-close" onclick="cerrarModalEditar({{ $asesor->id }})">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 6L6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('advisors.update', $asesor->id) }}" id="edit-form-{{ $asesor->id }}">
                @csrf
                @method('PUT')
                <div class="mp-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small text-muted fw-semibold">Nombre</label>
                            <input name="nombre" class="form-control rounded-3" value="{{ $asesor->nombre }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted fw-semibold">Apellido Paterno</label>
                            <input name="apellido1" class="form-control rounded-3" value="{{ $asesor->apellido1 }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted fw-semibold">Apellido Materno</label>
                            <input name="apellido2" class="form-control rounded-3" value="{{ $asesor->apellido2 }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted fw-semibold">Teléfono</label>
                            <input name="telefono" class="form-control rounded-3" value="{{ $asesor->telefono }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label small text-muted fw-semibold">Correo Electrónico</label>
                            <input name="email" type="email" class="form-control rounded-3" value="{{ $asesor->email }}" required>
                        </div>

                        <!-- NUEVO: Estructura visual para Especialidades basado en tu ejemplo -->
                        <div class="col-12 mt-3">
                            <label class="form-label small text-muted fw-semibold">Especialidades (Carreras)</label>
                            
                            <div class="input-group mb-3">
                                <select id="select-especialidad-{{ $asesor->id }}" class="form-select py-2 shadow-none border-light-subtle rounded-start-2">
                                    <option value="" selected disabled>Selecciona una carrera para agregar...</option>
                                    @foreach ($carreras as $carrera)
                                        <option value="{{ $carrera->id }}" data-nombre="{{ $carrera->nombre }}" data-color="{{ $colorPorCarrera[$carrera->id] }}">{{ $carrera->nombre }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-outline-secondary border-light-subtle rounded-end-2 px-3 btn-add-especialidad" type="button" data-sufijo="{{ $asesor->id }}">
                                    <i class="bi bi-plus-lg"></i>
                                </button>
                            </div>

                            <!-- Especialidades reales del asesor -->
                            <div class="border border-light-subtle rounded-2 p-3 bg-white d-flex flex-wrap gap-2" id="especialidades-pills-container-{{ $asesor->id }}" style="min-height: 80px;">
                                @foreach ($asesor->especialidades as $especialidad)
                                    <span class="badge rounded-pill px-3 py-2 fw-normal bg-pill-{{ $colorPorCarrera[$especialidad->id] ?? 0 }}" data-especialidad-id="{{ $especialidad->id }}">
                                        {{ $especialidad->nombre }}
                                        <i class="bi bi-x btn-close-pill" style="cursor:pointer;" onclick="quitarEspecialidadPill('{{ $asesor->id }}', {{ $especialidad->id }})"></i>
                                    </span>
                                @endforeach
                            </div>

                            <div id="especialidades-hidden-inputs-{{ $asesor->id }}">
                                @foreach ($asesor->especialidades as $especialidad)
                                    <input type="hidden" name="especialidades[]" value="{{ $especialidad->id }}" id="especialidad-hidden-{{ $asesor->id }}-{{ $especialidad->id }}">
                                @endforeach
                            </div>
                        </div>

                    </div>
                </div>
                <div class="mp-footer">
                    <button type="button" class="mp-btn mp-btn-secondary" onclick="cerrarModalEditar({{ $asesor->id }})">Cancelar</button>
                    <button type="submit" class="mp-btn mp-btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
@endforeach
    {{-- MODAL ELIMINAR --}}
    <div class="mp-overlay" id="deleteModal" style="z-index: 9999;">
        <div class="mp-container" style="max-width: 400px;">
            <div class="mp-header">
                <div class="mp-header-title">
                    <svg class="mp-header-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--mp-danger);">
                        <path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                    </svg>
                    <span>Confirmar Eliminación</span>
                </div>
                <button class="mp-btn-close" onclick="cerrarModalEliminar()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 6L6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="mp-body">
                <p class="text-center mb-1">Estás a punto de eliminar al asesor:</p>
                <p class="fw-bold fs-5 text-center mb-2" id="delete-item-name">...</p>
                <p class="text-muted small text-center">Esta acción no se puede deshacer.</p>
            </div>

            <div class="mp-footer">
                <button type="button" class="mp-btn mp-btn-secondary" onclick="cerrarModalEliminar()">Cancelar</button>
                <button type="button" class="mp-btn" style="background: var(--mp-danger); color: white;" onclick="confirmarEliminacion()">Sí, eliminar</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Variables globales
    let asesorAEliminar = null;

    // ─── ABRIR / CERRAR MODALES ─────────────────────────────────
    function abrirModalNuevo() {
        document.getElementById('formRegistrarAsesor').reset();
        document.getElementById('especialidades-pills-container-nuevo').innerHTML = '';
        document.getElementById('especialidades-hidden-inputs-nuevo').innerHTML = '';
        document.getElementById('modalNuevoAsesor').classList.add('mp-active');
        document.body.style.overflow = 'hidden';
    }

    function cerrarModalNuevo() {
        document.getElementById('modalNuevoAsesor').classList.remove('mp-active');
        document.body.style.overflow = '';
    }

    function abrirModalEditar(id) {
        document.getElementById('modalEditar' + id).classList.add('mp-active');
        document.body.style.overflow = 'hidden';
    }

    function cerrarModalEditar(id) {
        document.getElementById('modalEditar' + id).classList.remove('mp-active');
        document.body.style.overflow = '';
    }

    function abrirModalEliminar(id, nombre) {
        asesorAEliminar = id;
        document.getElementById('delete-item-name').textContent = nombre;
        document.getElementById('deleteModal').classList.add('mp-active');
        document.body.style.overflow = 'hidden';
    }

    function cerrarModalEliminar() {
        document.getElementById('deleteModal').classList.remove('mp-active');
        document.body.style.overflow = '';
    }

    function confirmarEliminacion() {
        if (asesorAEliminar) {
            document.getElementById(`delete-form-${asesorAEliminar}`).submit();
        }
    }

    // ─── ESPECIALIDADES (agregar/quitar carreras del asesor) ────
    function agregarEspecialidadPill(sufijo, id, nombre, color) {
        if (!id) return;
        if (document.getElementById('especialidad-hidden-' + sufijo + '-' + id)) return; // ya agregada

        const hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'especialidades[]';
        hidden.value = id;
        hidden.id = 'especialidad-hidden-' + sufijo + '-' + id;
        document.getElementById('especialidades-hidden-inputs-' + sufijo).appendChild(hidden);

        const pill = document.createElement('span');
        pill.className = 'badge rounded-pill px-3 py-2 fw-normal bg-pill-' + (color ?? 0);
        pill.setAttribute('data-especialidad-id', id);
        pill.innerHTML = `${nombre} <i class="bi bi-x btn-close-pill" style="cursor:pointer;" onclick="quitarEspecialidadPill('${sufijo}', ${id})"></i>`;
        document.getElementById('especialidades-pills-container-' + sufijo).appendChild(pill);
    }

    window.quitarEspecialidadPill = function(sufijo, id) {
        const hidden = document.getElementById('especialidad-hidden-' + sufijo + '-' + id);
        if (hidden) hidden.remove();
        const pill = document.querySelector(`#especialidades-pills-container-${sufijo} [data-especialidad-id="${id}"]`);
        if (pill) pill.remove();
    };

    document.querySelectorAll('.btn-add-especialidad').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const sufijo = this.dataset.sufijo;
            const select = document.getElementById('select-especialidad-' + sufijo);
            const option = select.options[select.selectedIndex];
            if (!option || !option.value) return;

            agregarEspecialidadPill(sufijo, option.value, option.dataset.nombre || option.textContent, option.dataset.color);
            select.selectedIndex = 0;
        });
    });

    // Cerrar al hacer clic fuera del contenedor
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('mp-overlay') && e.target.classList.contains('mp-active')) {
            e.target.classList.remove('mp-active');
            document.body.style.overflow = '';
        }
    });

    // ─── GENERAR CONTRASEÑA ──────────────────────────────────────
    function generarPassword() {
        const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
        let pass = '';
        for (let i = 0; i < 10; i++) {
            pass += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        document.getElementById('passwordInput').value = pass;
        document.getElementById('passwordInput').type = 'text';
    }

    function togglePassword() {
        let input = document.getElementById('passwordInput');
        input.type = input.type === 'password' ? 'text' : 'password';
    }

    // ─── BUSCADOR ────────────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', function () {
        const buscador = document.getElementById('buscadorAsesor');
        if (buscador) {
            buscador.addEventListener('keyup', function () {
                let filtro = this.value.toLowerCase();
                document.querySelectorAll('.fila-asesor').forEach(fila => {
                    fila.style.display = fila.innerText.toLowerCase().includes(filtro) ? '' : 'none';
                });
            });
        }

        // Loader al enviar formulario de registro
        const formRegistrar = document.getElementById('formRegistrarAsesor');
        if (formRegistrar) {
            formRegistrar.addEventListener('submit', function () {
                const loader = document.getElementById('loader-overlay');
                if (loader) loader.style.display = 'flex';
            });
        }

        // Loader al enviar cualquier formulario de edición
        document.querySelectorAll('[id^="edit-form-"]').forEach(form => {
            form.addEventListener('submit', function () {
                const loader = document.getElementById('loader-overlay');
                if (loader) loader.style.display = 'flex';
            });
        });
    });
</script>
@endpush