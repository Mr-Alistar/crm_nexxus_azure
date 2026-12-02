@extends('layouts.app')

@section('title', 'Solicitudes Pendientes')

@push('styles')
    @vite(['resources/css/modalProspects.css', 'resources/css/applications.css'])
    <style>
        /* Estilos para el Modal de Resumen de Autoasignación */
        .aa-section-title {
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #475569;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .aa-advisor-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            margin-bottom: 12px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
        }
        .aa-advisor-header {
            background: #f0fdfa;
            border-bottom: 1px solid #ccfbf1;
            padding: 12px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }
        .aa-advisor-avatar {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #0d9488, #059669);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .aa-aspirant-list {
            list-style: none;
            margin: 0;
            padding: 6px 16px;
        }
        .aa-aspirant-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px dashed #f1f5f9;
            font-size: 0.88rem;
        }
        .aa-aspirant-item:last-child {
            border-bottom: none;
        }
        .aa-id-badge {
            font-family: monospace;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 6px;
            background: #f1f5f9;
            color: #0f766e;
            border: 1px solid #e2e8f0;
            margin-right: 8px;
        }
        .aa-alert-box {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-left: 4px solid #f59e0b;
            border-radius: 12px;
            padding: 12px 16px;
            color: #92400e;
            font-size: 0.9rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }
        .aa-exception-toggle {
            width: 100%;
            background: #fff1f2;
            border: 1px solid #fecdd3;
            border-radius: 12px;
            padding: 11px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #be123c;
            font-weight: 700;
            font-size: 0.88rem;
            cursor: pointer;
            transition: background 0.2s ease;
        }
        .aa-exception-toggle:hover {
            background: #ffe4e6;
        }
        .aa-exception-body {
            border: 1px solid #fecdd3;
            border-top: none;
            border-radius: 0 0 12px 12px;
            background: #ffffff;
            padding: 8px 16px;
            margin-top: -6px;
            max-height: 220px;
            overflow-y: auto;
        }
        .aa-chevron {
            transition: transform 0.2s ease;
        }
        .aa-chevron.rotated {
            transform: rotate(180deg);
        }
    </style>
@endpush

@section('content')
    <div class="mb-4">
        {{-- Título e Ícono --}}
        <div class="d-flex align-items-center mb-2">
            <div class="bg-warning-subtle text-warning rounded-3 d-flex align-items-center justify-content-center me-2"
                style="width: 36px; height: 36px;">
                <i class="bi bi-inbox-fill fs-5"></i>
            </div>
            <h3 class="fw-bold m-0 text-dark">Solicitudes</h3>
        </div>

        {{-- Subtítulo y Acciones --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <p class="text-muted m-0" style="font-size: 0.95rem;">
                Revisa y asigna los nuevos registros &bull;
                <span class="text-dark fw-bold" id="contadorPendientesTexto">{{ $totalInteresados ?? 0 }} Pendientes</span>
            </p>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <form method="GET" action="{{ route('applications') }}" id="formBuscarSolicitud"
                    class="input-group shadow-sm border-light rounded-2 bg-white"
                    style="width: 280px; border: 1px solid #dee2e6;">
                    <button type="submit" class="input-group-text bg-transparent border-0 text-muted"
                        aria-label="Buscar solicitudes">
                        <i class="bi bi-search"></i>
                    </button>
                    <input type="search" name="q" id="buscadorTabla"
                        class="form-control border-0 shadow-none bg-transparent"
                        value="{{ request('q') }}" placeholder="Buscar prepa, nombre...">
                </form>

                {{-- Botón IMPORTAR --}}
                <button onclick="abrirModalImportar()"
                    class="btn btn-light bg-warning-subtle border border-warning text-warning-emphasis rounded-2 px-4 shadow-sm fw-bold d-flex align-items-center gap-2 text-nowrap">
                    <i class="bi bi-file-earmark-excel-fill"></i> Importar
                </button>

                {{-- Botón AUTO-ASIGNAR --}}
                <button id="btnAutoAsignar" onclick="asignarTodos()"
                    class="btn btn-teal rounded-2 px-4 shadow-sm fw-bold d-flex align-items-center gap-2 text-nowrap">
                    <i class="bi bi-lightning-charge-fill"></i> Auto-Asignar
                </button>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0" id="tablaProspectos">
                <thead class="table-custom-header text-uppercase">
                    <tr>
                        <th class="px-4 py-3 border-0 fw-bold">Aspirante</th>
                        <th class="border-0 fw-bold">Carrera de Interés</th>
                        <th class="border-0 fw-bold">Cómo se enteró</th>
                        <th class="border-0 fw-bold">Fecha de Ingreso</th>
                        <th class="text-end px-4 border-0 fw-bold">Acción Inmediata</th>
                    </tr>
                </thead>
                <tbody class="border-top-0" id="tbodySolicitudes">
                    @forelse($prospectos as $prospecto)
                        <tr class="fila-prospecto border-bottom" id="fila-{{ $prospecto->id }}">
                            <td class="px-4 py-3">
                                <div class="fw-bold text-dark" style="font-size: 0.95rem;">
                                    {{ $prospecto->nombre }} {{ $prospecto->apellido1 }}
                                </div>
                                <div class="small text-muted mt-1 d-flex align-items-center gap-1">
                                    <i class="bi bi-telephone-fill text-pink" style="font-size: 0.8rem;"></i>
                                    {{ $prospecto->telefono ?? 'Sin número' }}
                                </div>
                            </td>
                            <td>
                                <span class="fw-semibold text-teal" style="font-size: 0.95rem;">
                                    {{ $prospecto->carrera }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-source rounded-pill d-inline-flex align-items-center gap-2">
                                    <i class="bi bi-globe text-muted"></i>
                                    {{ $prospecto->medio_enterado ?? 'Página Web' }}
                                </span>
                            </td>
                            <td>
                                <span class="text-muted" style="font-size: 0.9rem;">
                                    {{ $prospecto->created_at ? $prospecto->created_at->diffForHumans() : 'Reciente' }}
                                </span>
                            </td>
                            <td class="text-end px-4">
                                <div class="d-flex justify-content-end gap-2">
                                    {{-- Ver Info --}}
                                    <button onclick='abrirModalInfo(@json($prospecto))'
                                        class="btn btn-outline-teal rounded-3 px-2 py-1" title="Ver Info">
                                        <i class="bi bi-eye"></i>
                                    </button>

                                    {{-- Editar --}}
                                    <button onclick='abrirModalEditar(@json($prospecto))'
                                        class="btn btn-outline-teal rounded-3 px-2 py-1" title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    {{-- Asignar --}}
                                    <button onclick="abrirModalAsignacion({{ $prospecto->id }}, '{{ $prospecto->carrera }}')"
                                        class="btn btn-outline-teal rounded-3 px-3 py-1 fw-semibold d-flex align-items-center gap-1">
                                        <i class="bi bi-person-add"></i> Asignar
                                    </button>

                                    {{-- Eliminar --}}
                                    <button type="button" class="btn btn-outline-pink rounded-3 px-2 py-1"
                                        onclick="abrirModalEliminacion({{ $prospecto->id }}, '{{ $prospecto->nombre }} {{ $prospecto->apellido1 }}')">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr id="filaVaciaSolicitudes">
                            <td colspan="5" class="text-center py-5 text-muted">No hay solicitudes pendientes.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Info --}}
    <div class="mp-overlay" id="modalInfoExtra" onclick="if(event.target === this) cerrarModalProspecto()" style="z-index: 9999;">
        <div class="mp-container">
            <div class="mp-header">
                <div class="mp-header-title">
                    <svg class="mp-header-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                    <span>Información de solicitud</span>
                </div>
                <button class="mp-btn-close" onclick="cerrarModalProspecto()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 6L6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="mp-body">
                <div class="mp-profile-section">
                    <div class="mp-profile-info">
                        <div class="mp-avatar" id="mpAvatar" style="background: linear-gradient(135deg, #10b981, #059669)">--</div>
                        <div class="mp-profile-details">
                            <h2 class="mp-profile-name" id="mpNombre">Nombre Completo</h2>
                            <div class="mp-tags-container">
                                <span class="mp-tag mp-tag-neutral" id="mpGenero">Género</span>
                            </div>
                        </div>
                    </div>

                    <div class="mp-action-buttons">
                        <a href="#" id="mpBtnWhatsapp" target="_blank" class="mp-btn mp-btn-whatsapp">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                            </svg>
                            WhatsApp
                        </a>
                        <a href="#" id="mpBtnEmail" class="mp-btn mp-btn-email" target="_blank">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                <polyline points="22,6 12,13 2,6" />
                            </svg>
                            Correo
                        </a>
                    </div>
                </div>

                <div class="mp-info-grid">
                    <div class="mp-info-card">
                        <div class="mp-info-card-header">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                            </svg>
                            <span>Informacion de Contacto</span>
                        </div>
                        <div class="mp-info-card-body">
                            <div class="mp-info-item">
                                <span class="mp-info-label">Correo Electronico</span>
                                <div class="d-flex align-items-center gap-2">
                                    <a href="#" id="mpInfoEmailText" class="mp-info-value mp-info-value-link text-truncate" style="max-width: 200px;">correo@ejemplo.com</a>
                                    <button class="btn btn-sm btn-link text-secondary p-0" onclick="copiarAlPortapapeles('mpInfoEmailText', this)" title="Copiar">
                                        <i class="bi bi-clipboard fs-6"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mp-info-item">
                                <span class="mp-info-label">Telefono Personal</span>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="mp-info-value d-flex align-items-center">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1" style="width: 16px; height: 16px;">
                                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72" />
                                        </svg>
                                        <span id="mpInfoTelefonoText">0000000000</span>
                                    </span>
                                    <button class="btn btn-sm btn-link text-secondary p-0" onclick="copiarAlPortapapeles('mpInfoTelefonoText', this)" title="Copiar">
                                        <i class="bi bi-clipboard fs-6"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mp-info-item">
                                <span class="mp-info-label">Telefono de Referencia</span>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="mp-info-value d-flex align-items-center">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1" style="width: 16px; height: 16px;">
                                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72" />
                                        </svg>
                                        <span id="mpInfoTelRefText">No disponible</span>
                                    </span>
                                    <button class="btn btn-sm btn-link text-secondary p-0" onclick="copiarAlPortapapeles('mpInfoTelRefText', this)" title="Copiar">
                                        <i class="bi bi-clipboard fs-6"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mp-info-card">
                        <div class="mp-info-card-header">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                                <path d="M6 12v5c3 3 9 3 12 0v-5" />
                            </svg>
                            <span>Datos Academicos y Origen</span>
                        </div>
                        <div class="mp-info-card-body">
                            <div class="mp-info-item">
                                <span class="mp-info-label">Carrera de Interes</span>
                                <span class="mp-info-value mp-info-value-highlight" id="mpInfoCarrera">Carrera</span>
                            </div>
                            <div class="mp-info-item">
                                <span class="mp-info-label">Modalidad</span>
                                <span class="mp-info-value" id="mpInfoModalidad">No especificada</span>
                            </div>
                            <div class="mp-info-item">
                                <span class="mp-info-label">Preparatoria</span>
                                <span class="mp-info-value">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1" style="width: 16px; height: 16px;">
                                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                    </svg>
                                    <span id="mpInfoPrepa">Prepa</span>
                                </span>
                            </div>
                            <div class="mp-info-row">
                                <div class="mp-info-item mp-info-item-half">
                                    <span class="mp-info-label">Tipo de Zona</span>
                                    <span class="mp-tag mp-tag-info" id="mpInfoZona">Pueblo</span>
                                </div>
                                <div class="mp-info-item mp-info-item-half">
                                    <span class="mp-info-label">Medio de Enterado</span>
                                    <span class="mp-info-value">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1" style="width: 16px; height: 16px;">
                                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                                        </svg>
                                        <span id="mpInfoMedio">Redes</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mp-observations-section" id="mpObservacionesSection" style="display: none;">
                    <div class="mp-observations-header">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                            <line x1="16" y1="13" x2="8" y2="13" />
                            <line x1="16" y1="17" x2="8" y2="17" />
                        </svg>
                        <span>Observaciones Adicionales</span>
                    </div>
                    <div class="mp-observations-content">
                        <p id="mpObservacionesText" class="mp-observations-text">Texto</p>
                    </div>
                </div>
            </div>

            <div class="mp-footer">
                <div class="mp-footer-info">
                    <span class="mp-last-interaction">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                        Fecha de registro: <strong id="mpUltimaInteraccion">Hace X días</strong>
                    </span>
                </div>
                <div class="mp-footer-actions">
                    <button class="mp-btn mp-btn-secondary" onclick="cerrarModalProspecto()">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Importar --}}
    <div class="mp-overlay" id="modalImportar" style="z-index: 9999;">
        <div class="mp-container" style="max-width: 480px;">
            <div class="mp-header">
                <div class="mp-header-title">
                    <svg class="mp-header-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        style="color: var(--custom-yellow);">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline points="17 8 12 3 7 8" />
                        <line x1="12" y1="3" x2="12" y2="15" />
                    </svg>
                    <span>Importar Solicitudes</span>
                </div>
                <button class="mp-btn-close" onclick="cerrarModalImportar()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 6L6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="mp-body">
                <form id="formImportar" action="{{ route('applications.import') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <p class="small text-muted mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Columnas requeridas: <code>nombre, apellido1, carrera, tipo_zona...</code>
                    </p>
                    <div class="import-drop-zone" id="importDropZone"
                        onclick="document.getElementById('archivoImport').click()">
                        <input type="file" id="archivoImport" name="archivo" accept=".xlsx,.xls,.csv" style="display:none"
                            onchange="importValidarArchivo(this.files[0])">
                        <div class="import-icon-wrap" id="importIconWrap">
                            <i class="bi bi-file-earmark-spreadsheet"></i>
                        </div>
                        <p class="import-title" id="importTitle">Arrastra tu archivo aquí</p>
                        <p class="import-sub" id="importSub">
                            o <span class="text-success fw-semibold">haz clic para seleccionar</span>
                        </p>
                        <div class="d-flex gap-2 justify-content-center mt-2">
                            <span class="badge bg-success-subtle text-success border border-success-subtle">.xlsx</span>
                            <span class="badge bg-success-subtle text-success border border-success-subtle">.xls</span>
                            <span class="badge bg-success-subtle text-success border border-success-subtle">.csv</span>
                        </div>
                    </div>
                    <div class="import-error d-none" id="importError">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <span id="importErrorMsg"></span>
                    </div>
                    <div class="import-file-info d-none" id="importFileInfo">
                        <div class="import-file-icon">
                            <i class="bi bi-file-earmark-excel-fill"></i>
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="fw-semibold small mb-0 text-truncate" id="importFileName">archivo.xlsx</p>
                            <p class="text-muted" style="font-size:.75rem; margin:0;" id="importFileSize">—</p>
                        </div>
                        <button type="button" class="btn btn-sm btn-link text-danger p-0" onclick="importReset()"
                            title="Quitar">
                            <i class="bi bi-x-circle"></i>
                        </button>
                    </div>
                </form>
            </div>

            <div class="mp-footer">
                <button type="button" class="mp-btn mp-btn-secondary" onclick="cerrarModalImportar()">Cancelar</button>
                <button type="button" class="mp-btn mp-btn-primary" onclick="importSubmit()">
                    <i class="bi bi-upload me-1"></i> Importar ahora
                </button>
            </div>
        </div>
    </div>

    {{-- Modal Asignación Individual --}}
    <div class="mp-overlay" id="modalAsignacion" onclick="if(event.target === this) cerrarModalAsignacion()"
        style="z-index: 9999;">
        <div class="mp-container" style="max-width: 420px;">
            <div class="mp-header">
                <div class="mp-header-title">
                    <svg class="mp-header-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="8.5" cy="7" r="4" />
                        <line x1="20" y1="8" x2="20" y2="14" />
                        <line x1="23" y1="11" x2="17" y2="11" />
                    </svg>
                    <span>Asignar Prospecto</span>
                </div>
                <button class="mp-btn-close" onclick="cerrarModalAsignacion()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 6L6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="mp-body">
                <form id="formAsignarProspecto" method="POST">
                    @csrf
                    <input type="hidden" id="asignarSolicitudId" name="solicitud_id">
                    <div class="mp-info-item">
                        <label class="mp-info-label">Selecciona el asesor</label>
                        <select class="form-select" id="selectAsesor" name="asesor_id" required>
                        </select>
                    </div>
                </form>
            </div>

            <div class="mp-footer">
                <button type="button" class="mp-btn mp-btn-secondary" onclick="cerrarModalAsignacion()">Cancelar</button>
                <button type="submit" class="mp-btn mp-btn-primary"
                    onclick="document.getElementById('formAsignarProspecto').submit()">Confirmar Asignación</button>
            </div>
        </div>
    </div>

    {{-- Modal Eliminación --}}
    <div class="mp-overlay" id="deleteModal" style="z-index: 9999;">
        <div class="mp-container" style="max-width: 400px;">
            <div class="mp-header">
                <div class="mp-header-title">
                    <svg class="mp-header-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        style="color: var(--mp-danger);">
                        <path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                    </svg>
                    <span>Confirmar Eliminación</span>
                </div>
                <button class="mp-btn-close" onclick="cerrarModalEliminacion()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 6L6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="mp-body">
                <p class="text-center mb-1">¿Estás seguro de eliminar a <strong id="eliminarNombre">...</strong>?</p>
                <p class="text-muted small text-center">Esta acción no se puede deshacer.</p>
                <input type="hidden" id="eliminarId">
            </div>

            <div class="mp-footer">
                <button type="button" class="mp-btn mp-btn-secondary" onclick="cerrarModalEliminacion()">Cancelar</button>
                <button type="button" class="mp-btn" style="background: var(--mp-danger); color: white;"
                    onclick="confirmarEliminacion()">Eliminar</button>
            </div>
        </div>
    </div>

    {{-- Modal Editar Solicitud --}}
    <div class="mp-overlay" id="modalEditar" onclick="if(event.target === this) cerrarModalEditar()" style="z-index: 9999;">
        <div class="mp-container" style="max-width: 640px;">
            <div class="mp-header">
                <div class="mp-header-title">
                    <svg class="mp-header-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                    </svg>
                    <span>Editar Solicitud</span>
                </div>
                <button class="mp-btn-close" onclick="cerrarModalEditar()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 6L6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="mp-body">
                <form id="formEditarSolicitud" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Nombre</label>
                            <input type="text" name="nombre" id="editNombre" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Primer apellido</label>
                            <input type="text" name="apellido1" id="editApellido1" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Segundo apellido</label>
                            <input type="text" name="apellido2" id="editApellido2" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Correo electrónico</label>
                            <input type="email" name="email" id="editEmail" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Teléfono</label>
                            <input type="text" name="telefono" id="editTelefono" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Tel. de referencia</label>
                            <input type="text" name="tel_referencia" id="editTelReferencia" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Género</label>
                            <select name="genero_id" id="editGenero" class="form-select" required>
                                <option value="" disabled>Selecciona...</option>
                                @foreach ($generos as $g)
                                    <option value="{{ $g->id }}">{{ $g->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Tipo de zona</label>
                            <select name="tipo_zona" id="editTipoZona" class="form-select" required>
                                <option value="Urbana">Urbana</option>
                                <option value="Rural">Rural</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Medio de enterado</label>
                            <input type="text" name="medio_enterado" id="editMedio" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Carrera de interés</label>
                            <select name="carrera_id" id="editCarrera" class="form-select" required
                                onchange="cargarModalidadesEditar(this.value)">
                                <option value="" disabled>Selecciona...</option>
                                @foreach ($carreras as $c)
                                    <option value="{{ $c->id }}">{{ $c->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Modalidad</label>
                            <select name="modalidad_id" id="editModalidad" class="form-select" required>
                                <option value="" disabled selected>Selecciona una carrera primero...</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Preparatoria (catálogo)</label>
                            <select name="preparatoria_id" id="editPreparatoria" class="form-select"
                                onchange="togglePrepaOtroEditar()">
                                <option value="">— No especificada / otra —</option>
                                @foreach ($preparatorias as $p)
                                    <option value="{{ $p->id }}">{{ $p->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Preparatoria (otra)</label>
                            <input type="text" name="preparatoria_otro" id="editPrepaOtro" class="form-control"
                                placeholder="Si no está en el catálogo">
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold">Nota</label>
                            <textarea name="nota" id="editNota" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </form>
            </div>

            <div class="mp-footer">
                <button type="button" class="mp-btn mp-btn-secondary" onclick="cerrarModalEditar()">Cancelar</button>
                <button type="button" class="mp-btn mp-btn-primary" onclick="document.getElementById('formEditarSolicitud').submit()">
                    <i class="bi bi-check2 me-1"></i> Guardar cambios
                </button>
            </div>
        </div>
    </div>

    {{-- [NUEVO]: Modal de Confirmación / Resumen de Autoasignación --}}
    <div class="mp-overlay" id="modalAutoAsignacion" onclick="if(event.target === this) cerrarModalAutoAsignacion()" style="z-index: 9999;">
        <div class="mp-container" style="max-width: 640px;">
            <div class="mp-header">
                <div class="mp-header-title">
                    <i class="bi bi-lightning-charge-fill text-warning fs-5 me-1"></i>
                    <span>Resumen de Auto-Asignación</span>
                </div>
                <button class="mp-btn-close" onclick="cerrarModalAutoAsignacion()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 6L6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="mp-body" style="max-height: 70vh; overflow-y: auto;">
                {{-- Cintillo de conteo rápido --}}
                <div class="d-flex flex-wrap gap-2 mb-4" id="aaResumenBadges"></div>

                {{-- 1. Distribución por Asesor --}}
                <div class="mb-4">
                    <div class="aa-section-title">
                        <i class="bi bi-people-fill text-teal"></i>
                        <span>1. Distribución por Asesor</span>
                    </div>
                    <div id="aaContenedorDistribucion"></div>
                </div>

                {{-- 2. Sección de Prospectos No Asignados (Excepciones) --}}
                <div id="aaSeccionExcepciones" style="display: none;">
                    <div class="aa-section-title">
                        <i class="bi bi-exclamation-triangle-fill text-warning"></i>
                        <span>2. Prospectos No Asignados (Excepciones)</span>
                    </div>

                    {{-- Mensaje de alerta/razón superior fijo solicitado --}}
                    <div class="aa-alert-box">
                        <i class="bi bi-exclamation-octagon-fill fs-5 text-warning"></i>
                        <span>No se encontró ningún asesor activo o con esa especialidad.</span>
                    </div>

                    {{-- Botón colapsable / lista desplegable de excepciones --}}
                    <button type="button" class="aa-exception-toggle" onclick="toggleListaExcepciones()">
                        <span class="d-flex align-items-center gap-2">
                            <i class="bi bi-list-ul"></i>
                            <span id="aaTituloToggleExcepciones">Solicitudes pendientes de revisión manual</span>
                        </span>
                        <i class="bi bi-chevron-down aa-chevron rotated" id="aaIconoChevronExcepciones"></i>
                    </button>

                    <div class="aa-exception-body" id="aaListaExcepcionesWrapper">
                        <ul class="aa-aspirant-list" id="aaListaExcepciones"></ul>
                    </div>
                </div>
            </div>

            <div class="mp-footer">
                <div class="mp-footer-info">
                    <span class="small text-muted">Las solicitudes asignadas ya se encuentran en el módulo de Prospectos.</span>
                </div>
                <div class="mp-footer-actions">
                    <button type="button" class="mp-btn mp-btn-primary" onclick="cerrarModalAutoAsignacion()">
                        Entendido
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // --------------------- MODAL ASIGNACIÓN INDIVIDUAL (AJAX) ---------------------
        async function abrirModalAsignacion(id, carreraSolicitud) {
            const form = document.getElementById('formAsignarProspecto');
            form.action = `/applications/${id}/asignar`;
            document.getElementById('asignarSolicitudId').value = id;

            const selectAsesor = document.getElementById('selectAsesor');
            selectAsesor.innerHTML = '<option value="" selected disabled>Buscando asesores compatibles...</option>';

            document.getElementById('modalAsignacion').classList.add('mp-active');
            document.body.style.overflow = 'hidden';

            try {
                const response = await fetch(`/applications/asesores-por-especialidad?carrera=${encodeURIComponent(carreraSolicitud)}`);
                const asesores = await response.json();

                selectAsesor.innerHTML = '<option value="" selected disabled>Seleccione un asesor...</option>';

                if (asesores.length === 0) {
                    selectAsesor.innerHTML = '<option value="" selected disabled>No hay asesores disponibles para esta carrera</option>';
                    return;
                }

                asesores.forEach(asesor => {
                    const option = document.createElement('option');
                    option.value = asesor.id;
                    option.textContent = `${asesor.nombre} ${asesor.apellido1 || ''}`.trim();
                    selectAsesor.appendChild(option);
                });

            } catch (error) {
                console.error("Error de conexión al obtener asesores:", error);
                selectAsesor.innerHTML = '<option value="" selected disabled>Error al cargar la lista de asesores</option>';
            }
        }

        function cerrarModalAsignacion() {
            const modal = document.getElementById('modalAsignacion');
            modal.classList.remove('mp-active');
            document.body.style.overflow = '';
            const select = document.getElementById('selectAsesor');
            if (select) select.value = "";
        }

        // --------------------- [NUEVO]: AUTO-ASIGNACIÓN Y MODAL DE RESUMEN ---------------------
        async function asignarTodos() {
            const filasActuales = document.querySelectorAll('.fila-prospecto');
            if (filasActuales.length === 0) {
                alert('No hay solicitudes pendientes para auto-asignar.');
                return;
            }

            const btn = document.getElementById('btnAutoAsignar');
            const htmlOriginal = btn ? btn.innerHTML : '';
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Procesando...';
            }

            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

            try {
                const response = await fetch('{{ route("applications.autoAsignar") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token
                    }
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    alert(data.message || 'Ocurrió un error al procesar la autoasignación.');
                    return;
                }

                // 1. Eliminar de la tabla en segundo plano las filas que sí fueron asignadas
                if (Array.isArray(data.ids_asignados)) {
                    data.ids_asignados.forEach(id => {
                        const fila = document.getElementById(`fila-${id}`);
                        if (fila) fila.remove();
                    });
                }

                // 2. Actualizar el contador de pendientes en la vista
                const filasRestantes = document.querySelectorAll('.fila-prospecto').length;
                const contadorTexto = document.getElementById('contadorPendientesTexto');
                if (contadorTexto) {
                    contadorTexto.textContent = `${filasRestantes} Pendientes`;
                }

                if (filasRestantes === 0) {
                    const tbody = document.getElementById('tbodySolicitudes');
                    if (tbody && !document.getElementById('filaVaciaSolicitudes')) {
                        tbody.innerHTML = '<tr id="filaVaciaSolicitudes"><td colspan="5" class="text-center py-5 text-muted">No hay solicitudes pendientes.</td></tr>';
                    }
                }

                // 3. Construir y mostrar el modal de confirmación / resumen
                mostrarModalResumenAutoAsignacion(data);

            } catch (error) {
                console.error('Error en autoasignación:', error);
                alert('Error de conexión con el servidor al intentar auto-asignar.');
            } finally {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = htmlOriginal;
                }
            }
        }

        function mostrarModalResumenAutoAsignacion(data) {
            const contenedorBadges = document.getElementById('aaResumenBadges');
            const contenedorDistribucion = document.getElementById('aaContenedorDistribucion');
            const seccionExcepciones = document.getElementById('aaSeccionExcepciones');
            const listaExcepciones = document.getElementById('aaListaExcepciones');
            const tituloToggleExcepciones = document.getElementById('aaTituloToggleExcepciones');

            // Badges de resumen superior
            contenedorBadges.innerHTML = `
                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">
                    <i class="bi bi-check-circle-fill me-1"></i> ${data.total_asignados} Asignados
                </span>
                <span class="badge ${data.total_no_asignados > 0 ? 'bg-danger-subtle text-danger border border-danger-subtle' : 'bg-secondary-subtle text-secondary'} px-3 py-2 rounded-pill">
                    <i class="bi bi-exclamation-circle-fill me-1"></i> ${data.total_no_asignados} No asignados
                </span>
            `;

            // 1. Renderizar Distribución por Asesor
            if (!data.distribucion || data.distribucion.length === 0) {
                contenedorDistribucion.innerHTML = `
                    <div class="p-3 bg-light rounded-3 border text-muted small text-center">
                        Ningún aspirante pudo ser asignado en esta ejecución.
                    </div>
                `;
            } else {
                contenedorDistribucion.innerHTML = data.distribucion.map(grupo => {
                    const iniciales = grupo.asesor_nombre
                        .split(' ')
                        .filter(Boolean)
                        .map(p => p[0])
                        .join('')
                        .toUpperCase()
                        .substring(0, 2) || 'AS';

                    const itemsAspirantes = grupo.aspirantes.map(asp => `
                        <li class="aa-aspirant-item">
                            <div class="d-flex align-items-center flex-wrap">
                                <span class="aa-id-badge">ID #${asp.id}</span>
                                <span class="fw-semibold text-dark">${escaparHtml(asp.nombre)}</span>
                            </div>
                            <span class="badge bg-light text-secondary border">${escaparHtml(asp.carrera || '')}</span>
                        </li>
                    `).join('');

                    return `
                        <div class="aa-advisor-card">
                            <div class="aa-advisor-header">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="aa-advisor-avatar">${iniciales}</div>
                                    <div>
                                        <div class="fw-bold text-dark" style="font-size: 0.95rem;">
                                            ${escaparHtml(grupo.asesor_nombre)}
                                        </div>
                                        <div class="text-muted" style="font-size: 0.76rem;">
                                            ID del Asesor: <strong>#${grupo.asesor_id}</strong>
                                        </div>
                                    </div>
                                </div>
                                <span class="badge bg-teal text-white rounded-pill px-3 py-1" style="background-color: #0d9488;">
                                    ${grupo.aspirantes.length} ${grupo.aspirantes.length === 1 ? 'asignado' : 'asignados'}
                                </span>
                            </div>
                            <ul class="aa-aspirant-list">
                                ${itemsAspirantes}
                            </ul>
                        </div>
                    `;
                }).join('');
            }

            // 2. Renderizar Sección de Prospectos No Asignados (Excepciones)
            if (data.no_asignados && data.no_asignados.length > 0) {
                seccionExcepciones.style.display = 'block';
                tituloToggleExcepciones.textContent = `Solicitudes no asignadas (${data.no_asignados.length}) — Clic para contraer/expandir`;

                listaExcepciones.innerHTML = data.no_asignados.map(item => `
                    <li class="aa-aspirant-item">
                        <div class="d-flex align-items-center flex-wrap">
                            <span class="aa-id-badge" style="color: #be123c; background: #fff1f2; border-color: #fecdd3;">
                                ID #${item.id}
                            </span>
                            <span class="fw-semibold text-dark">${escaparHtml(item.nombre)}</span>
                        </div>
                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                            ${escaparHtml(item.carrera || 'Sin especialidad')}
                        </span>
                    </li>
                `).join('');

                // Mostrar expandida por defecto la lista de excepciones
                document.getElementById('aaListaExcepcionesWrapper').style.display = 'block';
                document.getElementById('aaIconoChevronExcepciones').classList.add('rotated');
            } else {
                seccionExcepciones.style.display = 'none';
                listaExcepciones.innerHTML = '';
            }

            document.getElementById('modalAutoAsignacion').classList.add('mp-active');
            document.body.style.overflow = 'hidden';
        }

        function toggleListaExcepciones() {
            const wrapper = document.getElementById('aaListaExcepcionesWrapper');
            const chevron = document.getElementById('aaIconoChevronExcepciones');
            if (!wrapper) return;

            if (wrapper.style.display === 'none') {
                wrapper.style.display = 'block';
                chevron?.classList.add('rotated');
            } else {
                wrapper.style.display = 'none';
                chevron?.classList.remove('rotated');
            }
        }

        function cerrarModalAutoAsignacion() {
            document.getElementById('modalAutoAsignacion').classList.remove('mp-active');
            document.body.style.overflow = '';
        }

        function escaparHtml(texto) {
            if (!texto) return '';
            const div = document.createElement('div');
            div.textContent = texto;
            return div.innerHTML;
        }

        // --------------------- MODAL ELIMINACIÓN ---------------------
        function abrirModalEliminacion(id, nombre) {
            document.getElementById('eliminarId').value = id;
            document.getElementById('eliminarNombre').innerText = nombre;
            document.getElementById('deleteModal').classList.add('mp-active');
            document.body.style.overflow = 'hidden';
        }

        function cerrarModalEliminacion() {
            document.getElementById('deleteModal').classList.remove('mp-active');
            document.body.style.overflow = '';
        }

        async function confirmarEliminacion() {
            const id = document.getElementById('eliminarId').value;
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

            try {
                const res = await fetch(`/applications/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json'
                    }
                });

                if (res.ok || res.redirected) {
                    cerrarModalEliminacion();
                    const fila = document.getElementById(`fila-${id}`);
                    if (fila) {
                        fila.style.transition = "0.4s";
                        fila.style.opacity = '0';
                        fila.style.transform = "translateX(30px)";
                        setTimeout(() => fila.remove(), 400);
                    }
                } else {
                    alert('Error al eliminar.');
                }
            } catch (e) {
                alert('Error de conexión');
            }
        }

        // --------------------- MODAL INFO ---------------------
        function abrirModalInfo(data) {
            const nombreCompleto = `${data.nombre || ''} ${data.apellido1 || ''}`.trim();
            document.getElementById('mpNombre').innerText = nombreCompleto || 'Sin nombre';

            const iniciales = nombreCompleto.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2);
            const avatarEl = document.getElementById('mpAvatar');
            avatarEl.innerText = iniciales || '--';
            avatarEl.className = 'mp-avatar mp-avatar-green';

            document.getElementById('mpGenero').innerText = data.genero || 'No especificado';

            const email = data.email || '';
            const emailEl = document.getElementById('mpInfoEmailText');
            emailEl.innerText = email || 'No disponible';
            emailEl.href = email ? `mailto:${email}` : '#';

            const telefono = data.telefono || '';
            document.getElementById('mpInfoTelefonoText').innerText = telefono || 'No disponible';
            document.getElementById('mpInfoTelRefText').innerText = data.tel_referencia || 'No disponible';

            document.getElementById('mpInfoCarrera').innerText = data.carrera || 'No especificada';
            document.getElementById('mpInfoModalidad').innerText = data.modalidad || 'No especificada';
            document.getElementById('mpInfoPrepa').innerText = data.preparatoria || 'No especificada';
            document.getElementById('mpInfoZona').innerText = data.tipo_zona || 'No especificada';
            document.getElementById('mpInfoMedio').innerText = data.medio_enterado || 'No especificado';

            const nota = data.nota || '';
            const obsSection = document.getElementById('mpObservacionesSection');
            const obsText = document.getElementById('mpObservacionesText');
            if (nota.trim() !== '') {
                obsText.innerText = nota;
                obsSection.style.display = 'block';
            } else {
                obsSection.style.display = 'none';
            }

            if (data.created_at) {
                const fecha = new Date(data.created_at);
                const diff = Math.floor((new Date() - fecha) / (1000 * 60 * 60 * 24));
                document.getElementById('mpUltimaInteraccion').innerText = `Hace ${diff} días`;
            } else {
                document.getElementById('mpUltimaInteraccion').innerText = 'Sin registro';
            }

            const btnWhatsapp = document.getElementById('mpBtnWhatsapp');
            const btnEmail = document.getElementById('mpBtnEmail');
            if (telefono) {
                const numeroLimpio = telefono.replace(/\D/g, '');
                btnWhatsapp.href = `https://wa.me/52${numeroLimpio}`;
                btnWhatsapp.style.display = 'inline-flex';
            } else {
                btnWhatsapp.href = '#';
                btnWhatsapp.style.display = 'none';
            }
            if (email) {
                btnEmail.href = `mailto:${email}`;
                btnEmail.style.display = 'inline-flex';
            } else {
                btnEmail.href = '#';
                btnEmail.style.display = 'none';
            }

            document.getElementById('modalInfoExtra').classList.add('mp-active');
            document.body.style.overflow = 'hidden';
        }

        function cerrarModalProspecto() {
            document.getElementById('modalInfoExtra').classList.remove('mp-active');
            document.body.style.overflow = '';
        }

        // --------------------- MODAL EDITAR SOLICITUD ---------------------
        function abrirModalEditar(data) {
            const form = document.getElementById('formEditarSolicitud');
            form.action = `/applications/${data.id}`;

            document.getElementById('editNombre').value = data.nombre || '';
            document.getElementById('editApellido1').value = data.apellido1 || '';
            document.getElementById('editApellido2').value = data.apellido2 || '';
            document.getElementById('editEmail').value = data.email || '';
            document.getElementById('editTelefono').value = data.telefono || '';
            document.getElementById('editTelReferencia').value = data.tel_referencia || '';
            document.getElementById('editMedio').value = data.medio_enterado || '';
            document.getElementById('editNota').value = data.nota || '';

            document.getElementById('editGenero').value = data.genero_id || '';
            document.getElementById('editCarrera').value = data.carrera_id || '';
            document.getElementById('editPreparatoria').value = data.preparatoria_id || '';
            document.getElementById('editPrepaOtro').value = data.preparatoria_otro || '';

            // Tipo de zona: si el valor guardado no es Urbana/Rural, lo agregamos como opción.
            const zonaSelect = document.getElementById('editTipoZona');
            const zona = data.tipo_zona || 'Urbana';
            if (![...zonaSelect.options].some(o => o.value === zona)) {
                zonaSelect.add(new Option(zona, zona));
            }
            zonaSelect.value = zona;

            // Modalidades dependen de la carrera: se cargan y se preselecciona la actual.
            cargarModalidadesEditar(data.carrera_id, data.modalidad_id);
            togglePrepaOtroEditar();

            document.getElementById('modalEditar').classList.add('mp-active');
            document.body.style.overflow = 'hidden';
        }

        function cerrarModalEditar() {
            document.getElementById('modalEditar').classList.remove('mp-active');
            document.body.style.overflow = '';
        }

        async function cargarModalidadesEditar(carreraId, seleccionId = null) {
            const select = document.getElementById('editModalidad');
            select.innerHTML = '<option value="" disabled selected>Cargando modalidades...</option>';
            if (!carreraId) {
                select.innerHTML = '<option value="" disabled selected>Selecciona una carrera primero...</option>';
                return;
            }
            try {
                const res = await fetch(`/form/modalidades-por-carrera?carrera_id=${encodeURIComponent(carreraId)}`);
                const modalidades = await res.json();
                if (!Array.isArray(modalidades) || modalidades.length === 0) {
                    select.innerHTML = '<option value="" disabled selected>Sin modalidades disponibles</option>';
                    return;
                }
                select.innerHTML = '<option value="" disabled>Selecciona...</option>';
                modalidades.forEach(m => {
                    const opt = new Option(m.nombre, m.id);
                    if (seleccionId && String(m.id) === String(seleccionId)) opt.selected = true;
                    select.add(opt);
                });
            } catch (e) {
                console.error('Error al cargar modalidades:', e);
                select.innerHTML = '<option value="" disabled selected>Error al cargar</option>';
            }
        }

        // Si se elige una preparatoria del catálogo, el texto libre deja de ser necesario.
        function togglePrepaOtroEditar() {
            const prepaId = document.getElementById('editPreparatoria').value;
            const otro = document.getElementById('editPrepaOtro');
            if (prepaId) {
                otro.value = '';
                otro.disabled = true;
            } else {
                otro.disabled = false;
            }
        }

        // --------------------- MODAL IMPORTAR ---------------------
        let importArchivoSeleccionado = null;

        function abrirModalImportar() {
            document.getElementById('modalImportar').classList.add('mp-active');
            document.body.style.overflow = 'hidden';
        }

        function cerrarModalImportar() {
            document.getElementById('modalImportar').classList.remove('mp-active');
            document.body.style.overflow = '';
        }

        const IMPORT_ALLOWED = ['.xlsx', '.xls', '.csv'];
        const IMPORT_MAX_MB = 5;

        function importValidarArchivo(file) {
            if (!file) return;
            const ext = '.' + file.name.split('.').pop().toLowerCase();
            const mb = file.size / 1024 / 1024;

            if (!IMPORT_ALLOWED.includes(ext)) {
                importArchivoSeleccionado = null;
                importMostrarError(`Formato <strong>${ext}</strong> no permitido. Solo se aceptan: .xlsx, .xls, .csv`);
                return;
            }
            if (mb > IMPORT_MAX_MB) {
                importArchivoSeleccionado = null;
                importMostrarError(`Archivo demasiado grande (<strong>${mb.toFixed(1)} MB</strong>). Máximo: ${IMPORT_MAX_MB} MB.`);
                return;
            }

            importArchivoSeleccionado = file;
            importMostrarExito(file.name, mb);
        }

        function importMostrarError(msg) {
            const dz = document.getElementById('importDropZone');
            dz.className = 'import-drop-zone state-error';
            document.getElementById('importIconWrap').innerHTML = '<i class="bi bi-x-circle-fill"></i>';
            document.getElementById('importTitle').textContent = 'Archivo rechazado';
            document.getElementById('importSub').innerHTML = 'Selecciona un archivo válido';
            document.getElementById('importErrorMsg').innerHTML = msg;
            document.getElementById('importError').classList.remove('d-none');
            document.getElementById('importFileInfo').classList.add('d-none');
        }

        function importMostrarExito(nombre, mb) {
            const dz = document.getElementById('importDropZone');
            dz.className = 'import-drop-zone state-ok';
            document.getElementById('importIconWrap').innerHTML = '<i class="bi bi-check-circle-fill"></i>';
            document.getElementById('importTitle').textContent = 'Archivo listo';
            document.getElementById('importSub').innerHTML = 'Puedes cambiar el archivo si lo necesitas';
            document.getElementById('importError').classList.add('d-none');
            document.getElementById('importFileName').textContent = nombre;
            document.getElementById('importFileSize').textContent = mb < 1
                ? Math.round(mb * 1024) + ' KB'
                : mb.toFixed(2) + ' MB';
            document.getElementById('importFileInfo').classList.remove('d-none');
        }

        function importReset() {
            importArchivoSeleccionado = null;
            document.getElementById('archivoImport').value = '';
            document.getElementById('importDropZone').className = 'import-drop-zone';
            document.getElementById('importIconWrap').innerHTML = '<i class="bi bi-file-earmark-spreadsheet"></i>';
            document.getElementById('importTitle').textContent = 'Arrastra tu archivo aquí';
            document.getElementById('importSub').innerHTML = 'o <span class="text-success fw-semibold">haz clic para seleccionar</span>';
            document.getElementById('importError').classList.add('d-none');
            document.getElementById('importFileInfo').classList.add('d-none');
        }

        function importSubmit() {
            const fileDesdeInput = document.getElementById('archivoImport').files[0];
            const file = fileDesdeInput || importArchivoSeleccionado;

            if (!file) {
                importMostrarError('Debes seleccionar un archivo antes de continuar.');
                document.getElementById('importDropZone').className = 'import-drop-zone state-error';
                document.getElementById('importIconWrap').innerHTML = '<i class="bi bi-exclamation-circle-fill"></i>';
                document.getElementById('importTitle').textContent = 'Sin archivo';
                document.getElementById('importSub').innerHTML = 'Selecciona un archivo válido';
                return;
            }

            if (!fileDesdeInput && importArchivoSeleccionado) {
                const dt = new DataTransfer();
                dt.items.add(importArchivoSeleccionado);
                document.getElementById('archivoImport').files = dt.files;
            }

            const loader = document.getElementById('loader-overlay');
            if (loader) loader.style.display = 'flex';

            document.getElementById('formImportar').submit();
        }

        document.addEventListener('DOMContentLoaded', function () {
            const importDZ = document.getElementById('importDropZone');
            if (!importDZ) return;

            importDZ.addEventListener('dragover', e => {
                e.preventDefault();
                importDZ.classList.add('dragover');
            });
            importDZ.addEventListener('dragleave', () => importDZ.classList.remove('dragover'));
            importDZ.addEventListener('drop', e => {
                e.preventDefault();
                importDZ.classList.remove('dragover');
                if (e.dataTransfer.files[0]) importValidarArchivo(e.dataTransfer.files[0]);
            });
        });

        // --------------------- UTILIDADES ---------------------
        function copiarAlPortapapeles(idElemento, boton) {
            const texto = document.getElementById(idElemento).innerText;
            navigator.clipboard.writeText(texto).then(() => {
                const icono = boton.querySelector('i');
                if (icono) {
                    icono.classList.remove('bi-clipboard');
                    icono.classList.add('bi-check2');
                    setTimeout(() => {
                        icono.classList.remove('bi-check2');
                        icono.classList.add('bi-clipboard');
                    }, 1500);
                }
            }).catch(err => console.error('Error al copiar: ', err));
        }

        // --------------------- BUSCADOR ---------------------
        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('buscadorTabla')?.addEventListener('keyup', function (e) {
                const texto = e.target.value.toLowerCase();
                document.querySelectorAll('.fila-prospecto').forEach(fila => {
                    fila.style.display = fila.textContent.toLowerCase().includes(texto) ? '' : 'none';
                });
            });

            // Loader al enviar asignación
            const formAsignar = document.getElementById('formAsignarProspecto');
            if (formAsignar) {
                formAsignar.addEventListener('submit', function () {
                    const loader = document.getElementById('loader-overlay');
                    if (loader) loader.style.display = 'flex';
                });
            }
        });
    </script>
@endpush