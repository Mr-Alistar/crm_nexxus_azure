@extends('layouts.app')

@push('styles')
    @vite(['resources/css/catalogos.css','resources/css/modalProspects.css'])
@endpush

@section('content')

    @php
        $coleccion = collect($catalogos);
        $totalCatalogos = $coleccion->count();
    @endphp

    {{-- Encabezado --}}
    <div class="mb-4">
        <div class="d-flex align-items-center mb-2">
            <div class="bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px;">
                <i class="bi bi-folder2-open fs-5"></i>
            </div>
            <h3 class="fw-bold m-0 text-dark">Catálogos del Sistema</h3>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
            <p class="text-muted m-0" style="font-size: 0.95rem;">
                Gestiona las categorías y opciones &bull; <span class="fw-semibold text-dark">{{ $totalCatalogos }} catálogos</span>
            </p>

            <div class="d-flex flex-wrap gap-2">
                <div class="input-group shadow-sm border-light rounded-2 bg-white" style="width: 280px; border: 1px solid #dee2e6;">
                    <span class="input-group-text bg-transparent border-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" id="searchInput" class="form-control border-0 shadow-none bg-transparent" placeholder="Buscar categoría u opción...">
                </div>

                <button class="btn btn-success-custom rounded-2 px-4 shadow-sm" onclick="abrirModalCrear()">
                    <i class="bi bi-plus-lg me-1"></i> Nueva Categoría
                </button>
            </div>
        </div>
    </div>

    {{-- LISTA DE CATÁLOGOS --}}
    <div class="category-list" id="category-container">
        @forelse($catalogos as $catalogo)
            @php
                $colorIndex = $loop->index % 5;
                $bgHeader = 'bg-header-' . $colorIndex;
                $borderTheme = 'border-theme-' . $colorIndex;
                $textTheme = 'text-theme-' . $colorIndex;
                $bgPill = 'bg-pill-' . $colorIndex;

                $opciones = $catalogo->opciones;
                $totalOpciones = $opciones->count();
                $nombresOpciones = $opciones->pluck('nombre')->implode(' ');
            @endphp

            <div class="card mb-3 shadow-sm bg-white {{ $borderTheme }} catalog-card" style="border-radius: 12px;"
                data-nombre="{{ strtolower($catalogo->nombre) }}" data-opciones="{{ strtolower($nombresOpciones) }}">

                {{-- HEADER --}}
                <div class="card-header d-flex justify-content-between align-items-center py-3 {{ $bgHeader }}"
                    style="border-radius: 12px 12px 0 0; border-bottom: none;">
                    <div class="d-flex align-items-center flex-grow-1" onclick="toggleCatalog('{{ $catalogo->nombre }}')"
                        style="cursor: pointer;">
                        <div class="rounded-circle bg-white p-2 me-3 d-flex align-items-center justify-content-center shadow-sm"
                            style="width: 40px; height: 40px;">
                            <i class="bi bi-tag-fill {{ $textTheme }}"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold {{ $textTheme }}">{{ $catalogo->nombre }}</h6>
                            <small class="text-muted" style="font-size: 0.8rem;">{{ $totalOpciones }} opciones</small>
                        </div>
                    </div>

                    <div class="d-flex align-items-center position-relative">
                        <div class="me-3 custom-dropdown-container">
                            <button class="btn p-0 border-0 bg-transparent shadow-none" type="button"
                                onclick="openMenu(event, '{{ $catalogo->nombre }}')">
                                <i class="bi bi-three-dots fs-5 {{ $textTheme }}"></i>
                            </button>

                            <ul class="dropdown-menu shadow-sm border-0 py-2 custom-dropdown-menu"
                                id="menu-dots-{{ $catalogo->nombre }}">
                                <li>
                                    <a class="dropdown-item py-2" href="#"
                                        onclick="closeMenu('{{ $catalogo->nombre }}'); abrirModalEditar('{{ $catalogo->nombre }}', '{{ $catalogo->nombre }}')">
                                        <i class="bi bi-pencil text-muted me-2"></i> Editar
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider my-1">
                                </li>
                                <li>
                                    <a class="dropdown-item text-danger py-2" href="#"
                                        onclick="closeMenu('{{ $catalogo->nombre }}'); abrirModalEliminar('{{ $catalogo->nombre }}', '{{ $catalogo->nombre }}')">
                                        <i class="bi bi-trash me-2"></i> Eliminar
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <i class="bi bi-chevron-down chevron-icon fs-5 {{ $textTheme }}"
                            id="chevron-{{ $catalogo->nombre }}" onclick="toggleCatalog('{{ $catalogo->nombre }}')"></i>
                    </div>
                </div>

                {{-- CUERPO --}}
                <div class="card-body bg-white pb-4 px-4 pt-3" style="border-radius: 0 0 12px 12px;">
                    <div class="d-flex flex-wrap gap-2" id="pill-container-{{ $catalogo->nombre }}">
                        @foreach ($opciones as $index => $opcion)
                            <span class="badge rounded-pill px-3 py-2 fw-normal {{ $bgPill }} {{ $index >= 6 ? 'extra-pill-' . $catalogo->nombre . ' d-none' : '' }}">
                                <span class="opcion-pill-text" onclick="iniciarEdicionOpcion(this, {{ $opcion->id }})" style="cursor: pointer;">{{ $opcion->nombre }}</span>
                                @if ($catalogo->nombre === 'carreras')
                                    <i class="bi bi-sliders btn-close-pill ms-1" style="cursor:pointer;" onclick="abrirModalidadesModal({{ $opcion->id }})" title="Disponibilidad por modalidad"></i>
                                @endif
                                <i class="bi bi-x btn-close-pill ms-1" style="cursor:pointer;" onclick="confirmarEliminarOpcion({{ $opcion->id }}, '{{ addslashes($opcion->nombre) }}')"></i>
                            </span>

                            <form id="update-opcion-form-{{ $opcion->id }}" action="{{ route('catalogo-opciones.update', [$catalogo->nombre, $opcion->id]) }}" method="POST" class="d-none">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="nombre" id="update-opcion-nombre-{{ $opcion->id }}">
                            </form>
                            <form id="delete-opcion-form-{{ $opcion->id }}" action="{{ route('catalogo-opciones.destroy', [$catalogo->nombre, $opcion->id]) }}" method="POST" class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>

                            @if ($catalogo->nombre === 'carreras')
                                <div class="mp-overlay" id="modalidadesModal-{{ $opcion->id }}" style="z-index: 9999;">
                                    <div class="mp-container" style="max-width: 400px;">
                                        <div class="mp-header">
                                            <div class="mp-header-title">
                                                <i class="bi bi-sliders mp-header-icon"></i>
                                                <span>Disponibilidad: {{ $opcion->nombre }}</span>
                                            </div>
                                            <button type="button" class="mp-btn-close" onclick="cerrarModalidadesModal({{ $opcion->id }})">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M18 6L6 18M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>
                                        <form action="{{ route('catalogo-opciones.sincronizar-modalidades', [$catalogo->nombre, $opcion->id]) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="mp-body">
                                                <p class="text-muted small mb-2">Modalidades en las que se ofrece esta carrera:</p>
                                                @forelse ($todasLasModalidades as $modalidad)
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="modalidades[]" value="{{ $modalidad->id }}"
                                                            id="modalidad-{{ $opcion->id }}-{{ $modalidad->id }}"
                                                            {{ $opcion->modalidadesDisponibles->contains('id', $modalidad->id) ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="modalidad-{{ $opcion->id }}-{{ $modalidad->id }}">
                                                            {{ $modalidad->nombre }}
                                                        </label>
                                                    </div>
                                                @empty
                                                    <p class="text-muted small">No hay modalidades registradas todavía. Créalas primero en el catálogo "modalidades".</p>
                                                @endforelse
                                            </div>
                                            <div class="mp-footer">
                                                <button type="button" class="mp-btn mp-btn-secondary" onclick="cerrarModalidadesModal({{ $opcion->id }})">Cancelar</button>
                                                <button type="submit" class="mp-btn mp-btn-primary">Guardar</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        @endforeach

                        @if ($totalOpciones > 6)
                            <span class="badge rounded-pill px-3 py-2 fw-normal bg-white text-dark border shadow-sm show-more-{{ $catalogo->nombre }}"
                                style="cursor: pointer;" onclick="toggleCatalog('{{ $catalogo->nombre }}')">
                                +{{ $totalOpciones - 6 }} más
                            </span>
                        @endif
                    </div>

                    <div class="mt-3 border-top pt-3 d-none add-input-container-{{ $catalogo->nombre }}">
                        <form action="{{ route('catalogo-opciones.store', $catalogo->nombre) }}" method="POST"
                            class="input-group input-group-sm add-option-wrapper shadow-sm rounded-2">
                            @csrf
                            <input type="text" name="nombre" class="form-control py-2 px-3" placeholder="Agregar nueva opción..."
                                id="new-opt-{{ $catalogo->nombre }}" required>
                            <button class="btn px-4" type="submit">
                                + Agregar
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Formulario oculto de eliminación --}}
            <form id="delete-form-{{ $catalogo->nombre }}" action="{{ route('catalogs.destroy', $catalogo->nombre) }}" method="POST" class="d-none">
                @csrf
                @method('DELETE')
            </form>
        @empty
            <div class="text-center py-5">
                <i class="bi bi-folder-x display-1 text-light"></i>
                <p class="text-muted mt-3">No hay categorías registradas.</p>
            </div>
        @endforelse
    </div>

    {{-- MODAL CREAR CATEGORÍA (sin cambios) --}}
    <div class="mp-overlay" id="createModal"  style="z-index: 9999;">
        <div class="mp-container" style="max-width: 600px;">
            <div class="mp-header">
                <div class="mp-header-title">
                    <svg class="mp-header-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    <span>Nueva Categoría</span>
                </div>
                <button class="mp-btn-close" onclick="cerrarModalCrear()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 6L6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="create-form" action="{{ route('catalogs.store') }}" method="POST">
                @csrf
                <div class="mp-body">
                    <div class="mp-info-item">
                        <label class="mp-info-label">Nombre de la categoría</label>
                        <input type="text" name="nombre" class="form-control py-2 shadow-none border-light-subtle rounded-2" placeholder="Ej: Género, Ciudad, Carrera..." required>
                    </div>

                    <div class="mp-info-item mt-3">
                        <div class="d-flex justify-content-between align-items-end mb-2">
                            <label class="mp-info-label mb-0">Opciones (<span id="modal-options-count">0</span>)</label>
                        </div>
                        <div class="input-group mb-3">
                            <input type="text" id="modal-new-option-input" class="form-control py-2 shadow-none border-light-subtle rounded-start-2" placeholder="Escribe una opción y presiona Agregar">
                            <button class="btn btn-outline-secondary border-light-subtle rounded-end-2 px-3" type="button" id="btn-add-modal-option">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>
                        <div class="border border-light-subtle rounded-2 p-3 bg-white d-flex flex-wrap gap-2 scrollable-pills" id="modal-pills-container" style="min-height: 80px;"></div>
                        <div id="modal-hidden-inputs"></div>
                    </div>
                </div>

                <div class="mp-footer">
                    <button type="button" class="mp-btn mp-btn-secondary" onclick="cerrarModalCrear()">Cancelar</button>
                    <button type="submit" class="mp-btn mp-btn-primary" id="btn-submit-create">
                        <i class="bi bi-check-lg me-1"></i> Crear Categoría
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL EDITAR CATEGORÍA (solo nombre; las opciones se editan individualmente en la tarjeta) --}}
    <div class="mp-overlay" id="editModal" style="z-index: 9999;">
        <div class="mp-container" style="max-width: 600px;">
            <div class="mp-header">
                <div class="mp-header-title">
                    <svg class="mp-header-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                    </svg>
                    <span>Editar Categoría</span>
                </div>
                <button class="mp-btn-close" onclick="cerrarModalEditar()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 6L6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="edit-form" method="POST">
                @csrf
                @method('PUT')
                <div class="mp-body">
                    <div class="mp-info-item">
                        <label class="mp-info-label">Nombre de la categoría</label>
                        <input type="text" name="nombre" id="edit-nombre" class="form-control py-2 shadow-none border-light-subtle rounded-2" required>
                    </div>
                    <p class="text-muted small mt-3 mb-0">
                        Las opciones de esta categoría se agregan, editan y eliminan directamente desde la tarjeta.
                    </p>
                </div>

                <div class="mp-footer">
                    <button type="button" class="mp-btn mp-btn-secondary" onclick="cerrarModalEditar()">Cancelar</button>
                    <button type="submit" class="mp-btn mp-btn-primary" id="btn-submit-edit">
                        <i class="bi bi-check-lg me-1"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL ELIMINAR (sin cambios) --}}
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
                <p class="text-center mb-1">Estás a punto de eliminar la categoría:</p>
                <p class="fw-bold fs-5 text-center mb-2" id="delete-catalog-name">...</p>
                <p class="text-muted small text-center">Esta acción no se puede deshacer.</p>
            </div>

            <div class="mp-footer">
                <button type="button" class="mp-btn mp-btn-secondary" onclick="cerrarModalEliminar()">Cancelar</button>
                <button type="button" class="mp-btn" style="background: var(--mp-danger); color: white;" onclick="confirmarEliminacion()">Sí, eliminar</button>
            </div>
        </div>
    </div>

    <script>
        // ─── VARIABLES GLOBALES ─────────────────────────────────────────────────
        let catalogoAEliminar = null;

        // ─── BARRA DE BÚSQUEDA ──────────────────────────────────────────────────
        document.getElementById('searchInput').addEventListener('input', function(e) {
            const term = e.target.value.toLowerCase();
            document.querySelectorAll('.catalog-card').forEach(card => {
                const nombre = card.getAttribute('data-nombre');
                const opciones = card.getAttribute('data-opciones');
                card.style.display = (nombre.includes(term) || opciones.includes(term)) ? 'block' : 'none';
            });
        });

        // ─── MODAL CREAR (sin cambios en lógica) ─────────────────────────────────
        function abrirModalCrear() {
            document.getElementById('create-form').reset();
            document.getElementById('modal-pills-container').innerHTML = '';
            document.getElementById('modal-hidden-inputs').innerHTML = '';
            document.getElementById('modal-options-count').textContent = '0';
            document.getElementById('createModal').classList.add('mp-active');
            document.body.style.overflow = 'hidden';
        }

        function cerrarModalCrear() {
            document.getElementById('createModal').classList.remove('mp-active');
            document.body.style.overflow = '';
        }

        let createOptionsCount = 0;
        document.getElementById('btn-add-modal-option').addEventListener('click', function() {
            const input = document.getElementById('modal-new-option-input');
            const val = input.value.trim();
            if (!val) return;
            addCreateOptionPill(val);
            input.value = '';
            input.focus();
        });

        document.getElementById('modal-new-option-input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                document.getElementById('btn-add-modal-option').click();
            }
        });

        function addCreateOptionPill(val) {
            const uniqueId = 'opt-' + Date.now() + Math.random();
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'opciones[]';
            hidden.value = val;
            hidden.id = 'hidden-' + uniqueId;
            document.getElementById('modal-hidden-inputs').appendChild(hidden);

            const pill = document.createElement('div');
            pill.className = 'pill-crear animate-appear';
            pill.id = 'pill-' + uniqueId;
            pill.innerHTML = `${val} <i class="bi bi-x btn-close-pill" onclick="removeCreateOption('${uniqueId}')"></i>`;
            document.getElementById('modal-pills-container').appendChild(pill);

            createOptionsCount++;
            document.getElementById('modal-options-count').textContent = createOptionsCount;
        }

        window.removeCreateOption = function(id) {
            document.getElementById('pill-' + id).remove();
            document.getElementById('hidden-' + id).remove();
            createOptionsCount--;
            document.getElementById('modal-options-count').textContent = createOptionsCount;
        };

        // ─── MODAL EDITAR CATEGORÍA (solo nombre) ─────────────────────────────────
        function abrirModalEditar(id, nombre) {
            document.getElementById('edit-form').action = `/catalogs/${id}`;
            document.getElementById('edit-nombre').value = nombre;
            document.getElementById('editModal').classList.add('mp-active');
            document.body.style.overflow = 'hidden';
        }

        function cerrarModalEditar() {
            document.getElementById('editModal').classList.remove('mp-active');
            document.body.style.overflow = '';
        }

        // ─── OPCIONES INDIVIDUALES (editar/eliminar directo desde la tarjeta) ─────
        window.confirmarEliminarOpcion = function(id, nombre) {
            if (confirm(`¿Eliminar la opción "${nombre}"? Si nunca se usó en ningún registro se borra definitivamente; si ya tiene registros históricos, se conserva para no afectarlos.`)) {
                document.getElementById('delete-opcion-form-' + id).submit();
            }
        };

        window.iniciarEdicionOpcion = function(spanElement, id) {
            const currentVal = spanElement.textContent.trim();
            const pillDiv = spanElement.parentNode;
            const closeBtn = pillDiv.querySelector('.btn-close-pill');

            const input = document.createElement('input');
            input.type = 'text';
            input.value = currentVal;
            input.className = 'edit-pill-input';
            input.style.width = (currentVal.length * 10) + 'px';
            input.style.minWidth = '60px';

            pillDiv.insertBefore(input, closeBtn);
            spanElement.remove();
            input.focus();
            input.select();

            const finish = () => {
                const newVal = input.value.trim();

                const newSpan = document.createElement('span');
                newSpan.className = 'opcion-pill-text';
                newSpan.style.cursor = 'pointer';
                newSpan.onclick = function() { iniciarEdicionOpcion(newSpan, id); };
                newSpan.textContent = (newVal === '') ? currentVal : newVal;
                pillDiv.insertBefore(newSpan, closeBtn);
                input.remove();

                if (newVal === '' || newVal === currentVal) {
                    return;
                }

                document.getElementById('update-opcion-nombre-' + id).value = newVal;
                document.getElementById('update-opcion-form-' + id).submit();
            };

            input.addEventListener('blur', finish);
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    finish();
                }
            });
        };

        // ─── MODAL ELIMINAR ─────────────────────────────────────────────────────
        function abrirModalEliminar(id, nombre) {
            catalogoAEliminar = id;
            document.getElementById('delete-catalog-name').textContent = nombre;
            document.getElementById('deleteModal').classList.add('mp-active');
            document.body.style.overflow = 'hidden';
        }

        function cerrarModalEliminar() {
            document.getElementById('deleteModal').classList.remove('mp-active');
            document.body.style.overflow = '';
        }

        // ─── MODAL DISPONIBILIDAD (carrera × modalidad) ────────────────────────
        window.abrirModalidadesModal = function(id) {
            document.getElementById('modalidadesModal-' + id).classList.add('mp-active');
            document.body.style.overflow = 'hidden';
        };

        window.cerrarModalidadesModal = function(id) {
            document.getElementById('modalidadesModal-' + id).classList.remove('mp-active');
            document.body.style.overflow = '';
        };

        function confirmarEliminacion() {
            if (catalogoAEliminar) {
                document.getElementById(`delete-form-${catalogoAEliminar}`).submit();
            }
        }

        // ─── CIERRE AL HACER CLIC FUERA DEL CONTENEDOR ──────────────────────────
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('mp-overlay') && e.target.classList.contains('mp-active')) {
                e.target.classList.remove('mp-active');
                document.body.style.overflow = '';
            }
        });

        // ─── MENÚ DE TRES PUNTOS ─────────────────────────────────────────────────
        window.openMenu = function(event, id) {
            event.stopPropagation();
            document.querySelectorAll('.custom-dropdown-menu').forEach(menu => {
                if (menu.id !== 'menu-dots-' + id) menu.classList.remove('show');
            });
            document.getElementById('menu-dots-' + id).classList.toggle('show');
        };

        window.closeMenu = function(id) {
            document.getElementById('menu-dots-' + id).classList.remove('show');
        };

        document.addEventListener('click', function(event) {
            if (!event.target.closest('.custom-dropdown-container')) {
                document.querySelectorAll('.custom-dropdown-menu').forEach(menu => menu.classList.remove('show'));
            }
        });

        // ─── EXPANDIR / CONTRAER TARJETA ─────────────────────────────────────────
        window.toggleCatalog = function(id) {
            const chevron = document.getElementById('chevron-' + id);
            const extraPills = document.querySelectorAll('.extra-pill-' + id);
            const showMoreBtn = document.querySelector('.show-more-' + id);
            const addInputContainer = document.querySelector('.add-input-container-' + id);
            const isClosed = addInputContainer.classList.contains('d-none');

            if (isClosed) {
                chevron.classList.add('expanded');
                if (showMoreBtn) showMoreBtn.classList.add('d-none');
                extraPills.forEach(pill => {
                    pill.classList.remove('d-none');
                    pill.classList.add('animate-appear');
                });
                addInputContainer.classList.remove('d-none');
                addInputContainer.classList.add('animate-appear');
            } else {
                chevron.classList.remove('expanded');
                if (showMoreBtn) {
                    showMoreBtn.classList.remove('d-none');
                    showMoreBtn.classList.add('animate-appear');
                }
                extraPills.forEach(pill => {
                    pill.classList.add('d-none');
                    pill.classList.remove('animate-appear');
                });
                addInputContainer.classList.add('d-none');
                addInputContainer.classList.remove('animate-appear');
            }
        };

        // ─── LOADER AL ENVIAR FORMULARIOS ───────────────────────────────────────
        document.getElementById('create-form').addEventListener('submit', function() {
            const btn = document.getElementById('btn-submit-create');
            btn.disabled = true;
            btn.innerHTML = 'Guardando...';
        });

        document.getElementById('edit-form').addEventListener('submit', function() {
            const btn = document.getElementById('btn-submit-edit');
            btn.disabled = true;
            btn.innerHTML = 'Guardando...';
        });
    </script>
@endsection