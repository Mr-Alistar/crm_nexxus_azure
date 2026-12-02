@extends('layouts.app')

@push('styles')
    @vite(['resources/css/modalProspects.css', 'resources/css/announcements.css'])
@endpush


@section('content')
<div class="mb-4">
    {{-- Título e Ícono Cambiados --}}
    <div class="d-flex align-items-center mb-2">
        <div class="bg-teal-subtle text-teal rounded-3 d-flex align-items-center justify-content-center me-2"
            style="width: 36px; height: 36px; background-color: #ccfbf1 !important; color: #0d9488 !important;">
            <i class="bi bi-send-fill fs-5"></i>
        </div>
        <h3 class="fw-bold m-0 text-dark">Comunicados</h3>
    </div>
</div>
    <div class="container-fluid"
        style="min-height: 100vh; font-family: system-ui, -apple-system, sans-serif;">

        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card mp-card h-100 p-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="mp-text-medium small fw-medium">Enviados este mes</span>
                        <div class="icon-box mp-primary-box"><i class="bi bi-send"></i></div>
                    </div>
                    <h3 class="mp-text-dark fw-bold mb-1">12,847</h3>
                    <span class="mp-text-primary small fw-medium"><i class="bi bi-graph-up-arrow me-1"></i>+12.5% <span
                            class="mp-text-light">vs mes anterior</span></span>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card mp-card h-100 p-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="mp-text-medium small fw-medium">Tasa de Apertura</span>
                        <div class="icon-box mp-info-box"><i class="bi bi-envelope-open"></i></div>
                    </div>
                    <h3 class="mp-text-dark fw-bold mb-1">68.4%</h3>
                    <span class="mp-text-primary small fw-medium"><i class="bi bi-graph-up-arrow me-1"></i>+3.2% <span
                            class="mp-text-light">vs mes anterior</span></span>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card mp-card h-100 p-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="mp-text-medium small fw-medium">Tasa de Clics</span>
                        <div class="icon-box mp-warning-box"><i class="bi bi-cursor"></i></div>
                    </div>
                    <h3 class="mp-text-dark fw-bold mb-1">24.7%</h3>
                    <span class="mp-text-primary small fw-medium"><i class="bi bi-graph-up-arrow me-1"></i>+1.8% <span
                            class="mp-text-light">vs mes anterior</span></span>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card mp-card h-100 p-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="mp-text-medium small fw-medium">Destinatarios Activos</span>
                        <div class="icon-box mp-primary-box"><i class="bi bi-people"></i></div>
                    </div>
                    <h3 class="mp-text-dark fw-bold mb-1">3,421</h3>
                    <span class="mp-text-primary small fw-medium"><i class="bi bi-graph-up-arrow me-1"></i>+156 <span
                            class="mp-text-light">vs mes anterior</span></span>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4 mp-card p-2">
            <div class="d-flex gap-2" id="navTabs">
                <button class="btn btn-nav active" onclick="switchTab('difusion', this)"><i
                        class="bi bi-envelope me-2"></i>Nueva Difusión</button>
                <button class="btn btn-nav" onclick="switchTab('historial', this)">Historial <span
                        class="badge mp-badge-primary ms-1">24</span></button>
                <button class="btn btn-nav" onclick="switchTab('plantillas', this)">Plantillas</button>
            </div>
            <div class="d-flex gap-2">
                <button class="btn mp-btn-outline"><i class="bi bi-funnel me-2"></i>Filtros</button>
                <button class="btn mp-btn-outline"><i class="bi bi-arrow-repeat"></i></button>
            </div>
        </div>

        <div class="row g-4" id="mainLayout">

            <div class="col-xl-6 mp-panel" id="panel-form" style="order: 1;">
                <div class="card mp-card h-100">
                    <div
                        class="card-header mp-border-bottom p-4 d-flex justify-content-between align-items-start bg-transparent">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box mp-primary-box"><i class="bi bi-send"></i></div>
                            <div>
                                <h5 class="fw-bold mp-text-dark mb-1">Nueva Difusión de Campaña</h5>
                                <p class="mp-text-medium small m-0">Crea y envía comunicados personalizados</p>
                            </div>
                        </div>
                        <span class="badge mp-badge-outline-primary px-3 py-1 rounded-pill">Modo Masivo</span>
                    </div>

                    <div class="card-body p-4">
                        <form onsubmit="return false;">
                            <div class="mb-4">
                                <label class="form-label extra-small fw-bold mp-text-medium mb-2">Plantilla Rápida</label>
                                <select class="form-select mp-input py-2 w-50">
                                    <option>Seleccionar plantilla...</option>
                                    <option>Invitación a Evento</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label extra-small fw-bold mp-text-medium mb-2">Filtrar
                                    Destinatarios</label>
                                <select class="form-select mp-input py-2 w-75 mb-2">
                                    <option>Todos los Prospectos y Solicitudes Activas</option>
                                </select>
                                <span class="mp-text-primary small fw-medium">2,847 destinatarios seleccionados</span>
                            </div>

                            <div class="mb-4">
                                <label class="form-label extra-small fw-bold mp-text-medium mb-2">Asunto del Correo</label>
                                <input type="text" class="form-control mp-input py-2"
                                    placeholder="Ej. Proceso de Admisión 2026 - Entrega de Fichas">
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold mp-text-dark mb-2 d-flex align-items-center gap-2">
                                    <i class="bi bi-stars mp-text-primary"></i> Campos Dinámicos
                                </label>
                                <div class="d-flex flex-wrap gap-2 mb-2">
                                    <button type="button" class="btn btn-dynamic"><i class="bi bi-person me-1"></i>
                                        {nombre}</button>
                                    <button type="button" class="btn btn-dynamic"><i class="bi bi-mortarboard me-1"></i>
                                        {carrera}</button>
                                    <button type="button" class="btn btn-dynamic"><i class="bi bi-briefcase me-1"></i>
                                        {asesor}</button>
                                    <button type="button" class="btn btn-dynamic"><i class="bi bi-building me-1"></i>
                                        {preparatoria}</button>
                                </div>
                                <p class="mp-text-light" style="font-size: 0.75rem;">Haz clic para insertar en el texto.
                                    El CRM los cambiará por los datos reales.</p>
                            </div>

                            <div class="mb-4">
                                <label class="form-label extra-small fw-bold mp-text-dark mb-2">Contenido del
                                    Mensaje</label>
                                <div class="mp-editor-container">
                                    <div class="d-flex p-2 mp-border-bottom gap-2 mp-bg-gray">
                                        <button type="button" class="btn btn-sm btn-format mp-text-medium" data-command="bold"><i
                                                class="bi bi-type-bold"></i></button>
                                        <button type="button" class="btn btn-sm btn-format mp-text-medium" data-command="italic"><i
                                                class="bi bi-type-italic"></i></button>
                                        <button type="button" class="btn btn-sm btn-format mp-text-medium" data-command="underline"><i
                                                class="bi bi-type-underline"></i></button>
                                        <div class="vr mx-1" style="background-color: var(--mp-border);"></div>
                                        <button type="button" class="btn btn-sm btn-format mp-text-medium" data-command="createLink"><i
                                                class="bi bi-link-45deg"></i></button>
                                    </div>
                                    <div class="form-control border-0 p-3 rounded-0 bg-transparent mp-message-editor"
                                        contenteditable="true" data-placeholder="Escribe el contenido de tu mensaje aquí..."
                                        style="min-height: 7.5rem;">Hola <span class="dynamic-field" contenteditable="false">{nombre}</span>, queremos darte la bienvenida a tu proceso para la carrera de <span class="dynamic-field" contenteditable="false">{carrera}</span>...</div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold mp-text-dark mb-3">Archivos Adjuntos</label>
                                <div class="dropzone-area p-4 text-center position-relative" id="dropzoneMain">
                                    <input type="file" class="position-absolute top-0 start-0 w-100 h-100 opacity-0"
                                        style="cursor: pointer;" multiple>
                                    <i class="bi bi-upload mp-text-light fs-4 mb-2 d-block"></i>
                                    <span class="fw-medium mp-text-medium d-block small mb-1">Arrastra archivos o imágenes
                                        aquí o <span class="mp-text-primary">haz clic para examinar</span></span>
                                </div>
                            </div>

                            <div class="d-flex gap-3 align-items-center mp-border-top pt-4 mt-4">
                                <button type="button" class="mp-btn mp-btn-primary fw-medium flex-grow-1 py-2"
                                    style="border-radius: var(--mp-radius);"><i class="bi bi-send-fill me-2"></i> Enviar
                                    Ahora</button>
                                <button type="button" class="mp-btn mp-btn-secondary fw-medium flex-grow-1 py-2"
                                    style="border-radius: var(--mp-radius);"><i class="bi bi-clock me-2"></i> Programar
                                    Envío</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-xl-6 mp-panel" id="panel-bitacora" style="order: 2;">
                <div class="card mp-card h-100">
                    <div
                        class="card-header mp-border-bottom p-4 bg-transparent d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box mp-bg-gray mp-text-medium"><i class="bi bi-clock-history"></i></div>
                            <div>
                                <h5 class="fw-bold mp-text-dark m-0">Bitácora de Envíos</h5>
                                <p class="mp-text-medium small m-0">Historial de comunicados enviados</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-3 mp-border-bottom">
                        <div class="position-relative">
                            <i class="bi bi-search position-absolute top-50 translate-middle-y mp-text-light ms-3"></i>
                            <input type="text" class="form-control mp-input py-2 ps-5"
                                placeholder="Buscar en historial...">
                        </div>
                    </div>
                    <div class="list-group list-group-flush">
                        <div class="list-group-item bg-transparent mp-border-bottom p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge mp-badge-info px-2 py-1">Para: Ing. en Software</span>
                                <small class="mp-text-light">Hoy, 11:20 AM</small>
                            </div>
                            <h6 class="fw-bold mp-text-dark mb-2">Lugar de asignación para curso</h6>
                            <p class="mp-text-medium small mb-3">Hola {nombre}, te notificamos que tus clases darán
                                inicio...</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge mp-bg-gray mp-border mp-text-medium"><i
                                        class="bi bi-file-pdf text-danger me-1"></i> Guia_Inscripcion.pdf</span>
                                <span class="mp-text-primary small fw-medium"><i class="bi bi-check-circle me-1"></i>
                                    Enviado</span>
                            </div>
                            <div class="d-flex gap-3 mp-text-medium small fw-medium pt-2 mp-border-top">
                                <span><span class="stat-dot dot-primary"></span> 423 enviados</span>
                                <span><span class="stat-dot dot-info"></span> 312 abiertos</span>
                            </div>
                        </div>

                        <div class="list-group-item bg-transparent mp-border-bottom p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge mp-badge-danger px-2 py-1">Para: Estatus (sin-contacto)</span>
                                <small class="mp-text-light">Ayer, 04:15 PM</small>
                            </div>
                            <h6 class="fw-bold mp-text-dark mb-2">¿Aún estás interesado en unirte?</h6>
                            <p class="mp-text-medium small mb-3">Estimado {nombre}, vemos que tu registro sigue
                                pendiente...</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="mp-text-light small">Sin archivos adjuntos</span>
                                <span class="mp-text-primary small fw-medium"><i class="bi bi-check-circle me-1"></i>
                                    Enviado</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6 mp-panel" id="panel-plantillas" style="display: none; order: 3;">
                <div class="card mp-card h-100">
                    <div
                        class="card-header mp-border-bottom p-4 bg-transparent d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box mp-warning-box"><i class="bi bi-file-earmark-text"></i></div>
                            <div>
                                <h5 class="fw-bold mp-text-dark m-0">Plantillas</h5>
                                <p class="mp-text-medium small m-0">Mensajes predefinidos</p>
                            </div>
                        </div>
                        <button class="mp-btn"
                            style="background: var(--mp-primary); color: white; padding: 0.5rem 1.25rem;"
                            onmouseover="this.style.background='var(--mp-primary-hover)'"
                            onmouseout="this.style.background='var(--mp-primary)'" onclick="abrirModalPlantilla()">
                            <i class="bi bi-plus-lg me-2"></i>Nueva
                        </button>
                    </div>

                    <div class="p-3 mp-border-bottom">
                        <div class="d-flex p-1 mp-bg-gray rounded" style="border: 1px solid var(--mp-border);">
                            <button
                                class="btn flex-grow-1 fw-medium mp-bg-white shadow-sm mp-text-dark rounded">Todas</button>
                            <button class="btn flex-grow-1 fw-medium mp-text-medium rounded"><i
                                    class="bi bi-star me-2"></i>Favoritas</button>
                        </div>
                    </div>

                    <div class="list-group list-group-flush">
                        <div class="list-group-item bg-transparent mp-border-bottom p-4 mp-hover-list">
                            <div class="d-flex gap-3 align-items-start">
                                <div class="mp-primary-box p-2 rounded mt-1"><i class="bi bi-envelope"></i></div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold mp-text-dark mb-1 d-flex align-items-center">Bienvenida a Nuevos
                                        Prospectos <i class="bi bi-star-fill text-warning ms-2 small"></i></h6>
                                    <p class="mp-text-medium small mb-2">Mensaje de bienvenida con información inicial del
                                        proceso</p>
                                    <span class="mp-text-light small">Usado <strong>156</strong> veces</span>
                                </div>
                            </div>
                        </div>
                        <div class="list-group-item bg-transparent mp-border-bottom p-4 mp-hover-list">
                            <div class="d-flex gap-3 align-items-start">
                                <div class="mp-warning-box p-2 rounded mt-1"><i class="bi bi-bell"></i></div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold mp-text-dark mb-1 d-flex align-items-center">Recordatorio de
                                        Documentos</h6>
                                    <p class="mp-text-medium small mb-2">Solicitud amigable de documentación faltante</p>
                                    <span class="mp-text-light small">Usado <strong>89</strong> veces</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mp-overlay" id="modalPlantilla" style="z-index: 9999;">
        <div class="mp-container" style="max-width: 700px;">

            {{-- Header --}}
            <div class="mp-header">
                <div class="mp-header-title">
                    <svg class="mp-header-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                        <line x1="12" y1="18" x2="12" y2="12" />
                        <line x1="9" y1="15" x2="15" y2="15" />
                    </svg>
                    <span>Crear Nueva Plantilla</span>
                </div>
                <button class="mp-btn-close" onclick="cerrarModalPlantilla()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 6L6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Body: Formulario Réplica de Nueva Difusión --}}
            <div class="mp-body">
                <div class="mb-4">
                    <label class="form-label extra-small fw-bold mp-text-medium mb-2">Nombre de la Plantilla</label>
                    <input type="text" class="form-control mp-input py-2"
                        placeholder="Ej. Invitación a Evento Especial">
                </div>

                <div class="mb-4">
                    <label class="form-label extra-small fw-bold mp-text-medium mb-2">Asunto del Correo Base</label>
                    <input type="text" class="form-control mp-input py-2"
                        placeholder="Ej. ¡No te pierdas nuestro próximo evento!">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold mp-text-dark mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-stars mp-text-primary"></i> Campos Dinámicos
                    </label>
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <button type="button" class="btn btn-dynamic"><i class="bi bi-person me-1"></i>
                            {nombre}</button>
                        <button type="button" class="btn btn-dynamic"><i class="bi bi-mortarboard me-1"></i>
                            {carrera}</button>
                        <button type="button" class="btn btn-dynamic"><i class="bi bi-briefcase me-1"></i>
                            {asesor}</button>
                        <button type="button" class="btn btn-dynamic"><i class="bi bi-building me-1"></i>
                            {preparatoria}</button>
                    </div>
                    <p class="mp-text-light" style="font-size: 0.75rem;">Haz clic para insertar en el texto. Se cambiarán
                        por los datos reales al hacer la difusión.</p>
                </div>

                <div class="mb-4">
                    <label class="form-label extra-small fw-bold mp-text-dark mb-2">Contenido de la Plantilla</label>
                    <div class="mp-editor-container">
                        <div class="d-flex p-2 mp-border-bottom gap-2 mp-bg-gray">
                            <button type="button" class="btn btn-sm btn-format mp-text-medium" data-command="bold"><i
                                    class="bi bi-type-bold"></i></button>
                            <button type="button" class="btn btn-sm btn-format mp-text-medium" data-command="italic"><i
                                    class="bi bi-type-italic"></i></button>
                            <button type="button" class="btn btn-sm btn-format mp-text-medium" data-command="underline"><i
                                    class="bi bi-type-underline"></i></button>
                            <div class="vr mx-1" style="background-color: var(--mp-border);"></div>
                            <button type="button" class="btn btn-sm btn-format mp-text-medium" data-command="createLink"><i
                                    class="bi bi-link-45deg"></i></button>
                        </div>
                        <div class="form-control border-0 p-3 rounded-0 bg-transparent mp-message-editor"
                            contenteditable="true" data-placeholder="Redacta la base de tu mensaje aquí..."
                            style="min-height: 9rem;"></div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold mp-text-dark mb-3">Archivos Adjuntos Predefinidos</label>
                    <div class="dropzone-area p-4 text-center position-relative" id="dropzoneModal">
                        <input type="file" class="position-absolute top-0 start-0 w-100 h-100 opacity-0"
                            style="cursor: pointer;" multiple>
                        <i class="bi bi-upload mp-text-light fs-4 mb-2 d-block"></i>
                        <span class="fw-medium mp-text-medium d-block small mb-1">Arrastra archivos o imágenes aquí o <span
                                class="mp-text-primary">haz clic para examinar</span></span>
                        <span class="mp-text-light" style="font-size: 0.7rem;">PDF, PNG, JPG hasta 10MB</span>
                    </div>
                </div>

                <div class="form-check form-switch mt-2">
                    <input class="form-check-input" type="checkbox" id="checkFavorita" checked>
                    <label class="form-check-label mp-text-dark ms-2 fw-medium small" for="checkFavorita">Guardar como
                        plantilla favorita</label>
                </div>
            </div>

            {{-- Footer --}}
            <div class="mp-footer">
                <div class="mp-footer-info">
                </div>
                <div class="mp-footer-actions">
                    <button class="mp-btn mp-btn-secondary" onclick="cerrarModalPlantilla()">
                        Cancelar
                    </button>
                    <button class="mp-btn mp-btn-primary" onclick="cerrarModalPlantilla()">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                            <polyline points="7 3 7 8 15 8"></polyline>
                        </svg>
                        Guardar Plantilla
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // --- Lógica de Intercambio de Posiciones (Flexbox Order) ---
        function switchTab(tabId, btnElement) {
            document.querySelectorAll('#navTabs .btn-nav').forEach(btn => btn.classList.remove('active'));
            btnElement.classList.add('active');

            const pForm = document.getElementById('panel-form');
            const pBitacora = document.getElementById('panel-bitacora');
            const pPlantillas = document.getElementById('panel-plantillas');

            if (tabId === 'difusion') {
                pForm.style.display = 'block';
                pForm.style.order = '1';
                pBitacora.style.display = 'block';
                pBitacora.style.order = '2';
                pPlantillas.style.display = 'none';
            } else if (tabId === 'historial') {
                pBitacora.style.display = 'block';
                pBitacora.style.order = '1';
                pPlantillas.style.display = 'block';
                pPlantillas.style.order = '2';
                pForm.style.display = 'none';
            } else if (tabId === 'plantillas') {
                pPlantillas.style.display = 'block';
                pPlantillas.style.order = '1';
                pForm.style.display = 'block';
                pForm.style.order = '2';
                pBitacora.style.display = 'none';
            }
        }

        // --- Lógica de Visualización de Dropzones ---
        function setupDropzone(zoneId) {
            const zone = document.getElementById(zoneId);
            if (zone) {
                const input = zone.querySelector('input[type="file"]');
                if (input) {
                    input.addEventListener('dragenter', () => zone.style.borderColor = 'var(--mp-primary)');
                    input.addEventListener('dragleave', () => zone.style.borderColor = 'var(--mp-border)');
                    input.addEventListener('drop', () => zone.style.borderColor = 'var(--mp-border)');
                }
            }
        }
        setupDropzone('dropzoneMain');
        setupDropzone('dropzoneModal');

        // --- Lógica de Campos Dinámicos ---
        // Inserta el campo como un span azul (.dynamic-field) en el punto donde
        // estaba el cursor dentro del editor "contenteditable", para distinguirlo
        // visualmente del resto del texto del mensaje.
        function insertDynamicField(editor, campo) {
            if (!editor) return;
            editor.focus();

            const selection = window.getSelection();
            let range;
            if (selection && selection.rangeCount > 0 && editor.contains(selection.anchorNode)) {
                range = selection.getRangeAt(0);
            } else {
                range = document.createRange();
                range.selectNodeContents(editor);
                range.collapse(false);
            }
            range.deleteContents();

            const span = document.createElement('span');
            span.className = 'dynamic-field';
            span.contentEditable = 'false';
            span.textContent = campo;
            range.insertNode(span);

            // Espacio después del campo para poder seguir escribiendo con normalidad
            const spacer = document.createTextNode(' ');
            span.after(spacer);

            range.setStartAfter(spacer);
            range.setEndAfter(spacer);
            selection.removeAllRanges();
            selection.addRange(range);
        }

        function setupDynamicFields(containerSelector) {
            document.querySelectorAll(containerSelector).forEach(container => {
                const editor = container.querySelector('.mp-editor-container [contenteditable]');
                const buttons = container.querySelectorAll('.btn-dynamic');
                if (!editor || !buttons.length) return;
                buttons.forEach(btn => {
                    btn.addEventListener('click', () => {
                        const campo = btn.textContent.trim();
                        insertDynamicField(editor, campo);
                    });
                });
            });
        }

        setupDynamicFields('#panel-form .card-body');
        setupDynamicFields('#modalPlantilla .mp-body');

        // --- Lógica de la Barra de Formato (negrita, cursiva, subrayado, enlace) ---
        function setupFormatToolbar(containerSelector) {
            document.querySelectorAll(containerSelector).forEach(editorContainer => {
                const editor = editorContainer.querySelector('[contenteditable]');
                const buttons = editorContainer.querySelectorAll('.btn-format[data-command]');
                if (!editor || !buttons.length) return;

                buttons.forEach(btn => {
                    // Evita que el editor pierda el foco/selección al hacer clic en el botón
                    btn.addEventListener('mousedown', (e) => e.preventDefault());

                    btn.addEventListener('click', () => {
                        const command = btn.dataset.command;

                        if (command === 'createLink') {
                            const url = window.prompt('Ingresa la URL del enlace:', 'https://');
                            if (!url) return;
                            document.execCommand('createLink', false, url);
                        } else {
                            document.execCommand(command, false, null);
                        }

                        editor.focus();
                        updateFormatToolbarState(editorContainer);
                    });
                });

                // Refleja el estado activo (negrita/cursiva/subrayado) según la posición del cursor
                editor.addEventListener('keyup', () => updateFormatToolbarState(editorContainer));
                editor.addEventListener('mouseup', () => updateFormatToolbarState(editorContainer));
            });
        }

        function updateFormatToolbarState(editorContainer) {
            editorContainer.querySelectorAll('.btn-format[data-command]').forEach(btn => {
                const command = btn.dataset.command;
                if (command === 'createLink') return;
                let isActive = false;
                try {
                    isActive = document.queryCommandState(command);
                } catch (e) {
                    isActive = false;
                }
                btn.classList.toggle('active', isActive);
            });
        }

        setupFormatToolbar('.mp-editor-container');

        // --- Lógica del Modal Nueva Plantilla ---
        const modalPlantilla = document.getElementById('modalPlantilla');

        function abrirModalPlantilla() {
            if (modalPlantilla) {
                modalPlantilla.classList.add('mp-active');
                document.body.style.overflow = 'hidden';
            }
        }

        function cerrarModalPlantilla() {
            if (modalPlantilla) {
                modalPlantilla.classList.remove('mp-active');
                document.body.style.overflow = '';
            }
        }

        if (modalPlantilla) {
            modalPlantilla.addEventListener('click', function(e) {
                if (e.target === modalPlantilla) cerrarModalPlantilla();
            });
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') cerrarModalPlantilla();
        });
    </script>
@endsection
