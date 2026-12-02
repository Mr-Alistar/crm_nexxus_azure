@extends('layouts.app')
@push('styles')
    @vite(['resources/css/prospects.css', 'resources/css/modalProspects.css', 'resources/css/modalBitacora.css'])
@endpush

@section('content')


        @php
            // Conteos globales calculados en el servidor (no dependen de la página actual).
            $totalProspectos = $prospectos->total();
            $countEnComunicacion = $contadores['en-comunicacion'] ?? 0;
            $countSinContacto = $contadores['sin-contacto'] ?? 0;
            $countEnSeguimiento = $contadores['en-seguimiento'] ?? 0;
            $countInscritos = $contadores['inscrito'] ?? 0;
        @endphp

        {{-- 🌟 NUEVO ENCABEZADO 🌟 --}}
        <div class="mb-4">

            {{-- Título e Ícono --}}
            <div class="d-flex align-items-center mb-2">
                <div class="bg-success-subtle text-success rounded-3 d-flex align-items-center justify-content-center me-2"
                    style="width: 36px; height: 36px;">
                    <i class="bi bi-people-fill fs-5"></i>
                </div>
                <h3 class="fw-bold m-0 text-dark">Gestión de Prospectos</h3>
            </div>

            {{-- Subtítulo y Filtros alineados --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
                <p class="text-muted m-0" style="font-size: 0.95rem;">
                    Seguimiento y atención preuniversitaria &bull; <span
                        class="fw-semibold text-dark">{{ $totalProspectos }} prospectos</span>
                </p>

                <form method="GET" action="{{ route('prospects') }}" class="d-flex flex-wrap gap-2" id="formFiltros">
                    <div class="input-group shadow-sm border-light rounded-2 bg-white"
                        style="width: 250px; border: 1px solid #dee2e6;">
                        <span class="input-group-text bg-transparent border-0 text-muted"><i
                                class="bi bi-search"></i></span>
                        <input type="text" name="q" value="{{ request('q') }}"
                            class="form-control border-0 shadow-none bg-transparent" placeholder="Buscar alumno...">
                    </div>

                    <select name="status" onchange="document.getElementById('formFiltros').submit()"
                        class="form-select shadow-sm rounded-2 text-secondary"
                        style="width: 170px; border: 1px solid #dee2e6;">
                        <option value="todos">Cualquier Estado</option>
                        <option value="sin-contacto" @selected(request('status') === 'sin-contacto')>Sin Contacto Real</option>
                        <option value="en-comunicacion" @selected(request('status') === 'en-comunicacion')>En Comunicación</option>
                        <option value="en-seguimiento" @selected(request('status') === 'en-seguimiento')>En Seguimiento</option>
                        <option value="inscrito" @selected(request('status') === 'inscrito')>Inscrito</option>
                        <option value="rechazado" @selected(request('status') === 'rechazado')>Rechazado</option>
                    </select>

                    <select name="urgencia" onchange="document.getElementById('formFiltros').submit()"
                        class="form-select shadow-sm rounded-2 text-secondary"
                        style="width: 200px; border: 1px solid #dee2e6;">
                        <option value="todas">Cualquier Urgencia</option>
                        <option value="verde" @selected(request('urgencia') === 'verde')>🟢 Normal (Día 1-3)</option>
                        <option value="amarillo" @selected(request('urgencia') === 'amarillo')>🟡 Atención (Día 4-9)</option>
                        <option value="rojo" @selected(request('urgencia') === 'rojo')>🔴 Urgente (Día 10+)</option>
                    </select>

                    <button type="submit" class="btn btn-teal rounded-2 px-3 shadow-sm fw-bold">
                        <i class="bi bi-funnel-fill"></i>
                    </button>
                    @if (request()->hasAny(['q', 'status', 'urgencia']))
                        <a href="{{ route('prospects') }}" class="btn btn-light border rounded-2" title="Limpiar filtros">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </form>
            </div>

            {{-- Tarjetas de Resumen --}}
            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <div class="card border border-light-subtle shadow-sm rounded-3 h-100 p-3">
                        <div class="d-flex align-items-center mb-1">
                            <span class="status-dot bg-success me-2"></span>
                            <span class="text-muted small fw-medium">En Comunicación</span>
                        </div>
                        <h4 class="fw-bold m-0 text-dark">{{ $countEnComunicacion }}</h4>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border border-light-subtle shadow-sm rounded-3 h-100 p-3">
                        <div class="d-flex align-items-center mb-1">
                            <span class="status-dot bg-warning me-2"></span>
                            <span class="text-muted small fw-medium">Sin Contacto</span>
                        </div>
                        <h4 class="fw-bold m-0 text-dark">{{ $countSinContacto }}</h4>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border border-light-subtle shadow-sm rounded-3 h-100 p-3">
                        <div class="d-flex align-items-center mb-1">
                            <span class="status-dot bg-primary me-2"></span>
                            <span class="text-muted small fw-medium">En Seguimiento</span>
                        </div>
                        <h4 class="fw-bold m-0 text-dark">{{ $countEnSeguimiento }}</h4>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border border-light-subtle shadow-sm rounded-3 h-100 p-3">
                        <div class="d-flex align-items-center mb-1">
                            <span class="status-dot bg-success me-2"></span>
                            <span class="text-muted small fw-medium">Inscritos</span>
                        </div>
                        <h4 class="fw-bold m-0 text-dark">{{ $countInscritos }}</h4>
                    </div>
                </div>
            </div>
        </div>
        {{-- FIN NUEVO ENCABEZADO --}}

        <div class="row g-4" id="contenedorTarjetas">

            @foreach ($prospectos as $prospecto)
                @php
                    // 1. Generar iniciales de forma segura
                    $nombres = explode(' ', $prospecto->nombre);
                    $apellido = $prospecto->apellido1;
                    $iniciales = strtoupper(substr($nombres[0], 0, 1) . substr($apellido, 0, 1));

                    $fechaCreacion = \Carbon\Carbon::parse($prospecto->created_at);
                    $diasTranscurridos = $fechaCreacion->diffInDays(now());

                    // 3. Lógica de colores basada en los días reales
                    if ($diasTranscurridos <= 3) {
                        $urgencia = 'verde';
                        $colorBadge = 'bg-success-subtle text-success border border-success-subtle';
                        $colorBorde = 'border-top: 4px solid #10b981;';
                        $colorAvatar = 'background: #10b981; color: white;';
                    } elseif ($diasTranscurridos <= 9) {
                        $urgencia = 'amarillo';
                        $colorBadge = 'bg-warning-subtle text-warning border border-warning-subtle';
                        $colorBorde = 'border-top: 4px solid #f59e0b;';
                        $colorAvatar = 'background: #f59e0b; color: white;';
                    } else {
                        $urgencia = 'rojo';
                        $colorBadge = 'bg-danger text-white border border-danger shadow-sm';
                        $colorBorde = 'border-top: 4px solid #ef4444;';
                        $colorAvatar = 'background: #ef4444; color: white;';
                    }
                @endphp
                <div class="col-12 col-md-6 col-lg-4 tarjeta-item" data-estatus="{{ $prospecto['status'] }}"
                    data-urgencia="{{ $urgencia }}">
                    <div class="prospecto-card bg-white rounded-3 shadow-sm p-3 h-100 d-flex flex-column"
                        style="{{ $colorBorde }}; cursor: pointer;"
                        onclick='if (!event.target.closest("a, button")) abrirDetalle(@json($prospecto))'
                        onkeydown='if (event.target === this && (event.key === "Enter" || event.key === " ")) { event.preventDefault(); abrirDetalle(@json($prospecto)); }'
                        role="button" tabindex="0" aria-label="Abrir expediente de {{ $prospecto['nombre'] }}">

                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-sm rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                    style="width: 40px; height: 40px; {{ $colorAvatar }}">
                                    {{ $iniciales }}
                                </div>
                                <div>
                                    <div class="fw-bold text-dark lh-1 mb-1">{{ $prospecto['nombre'] }}</div>
                                    @switch($prospecto['status'])
                                        @case('en-comunicacion')
                                            <span class="badge bg-light text-primary border border-primary-subtle fw-medium"
                                                style="font-size: 0.65rem;">
                                                <i class="bi bi-chat-dots text-primary me-1"></i> En Comunicación
                                            </span>
                                            @break
                                        @case('en-seguimiento')
                                            <span class="badge bg-light border fw-medium"
                                                style="font-size: 0.65rem; color: #7c3aed; border-color: #ddd6fe !important;">
                                                <i class="bi bi-signpost-split me-1"></i> En Seguimiento
                                            </span>
                                            @break
                                        @case('inscrito')
                                            <span class="badge bg-light text-success border border-success-subtle fw-medium"
                                                style="font-size: 0.65rem;">
                                                <i class="bi bi-patch-check-fill me-1"></i> Inscrito
                                            </span>
                                            @break
                                        @case('rechazado')
                                            <span class="badge bg-light text-danger border border-danger-subtle fw-medium"
                                                style="font-size: 0.65rem;">
                                                <i class="bi bi-x-circle me-1"></i> Rechazado
                                            </span>
                                            @break
                                        @default
                                            <span class="badge bg-light text-secondary border fw-medium"
                                                style="font-size: 0.65rem;">
                                                <i class="bi bi-telephone-x text-muted me-1"></i> Sin Contacto
                                            </span>
                                    @endswitch
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-end flex-wrap gap-2">
                                @if (Auth::user()->rol === 'admin')
                                    <span id="asesor-card-{{ $prospecto->id }}"
                                        class="badge rounded-pill bg-light text-secondary border">
                                        <i class="bi bi-person-badge me-1"></i>
                                        Asesor: {{ $prospecto->asesor ? trim($prospecto->asesor->nombre . ' ' . $prospecto->asesor->apellido1) : 'Sin asignar' }}
                                    </span>
                                @endif
                                <span class="badge {{ $colorBadge }} rounded-pill" style="font-size: 0.75rem;">
                                    Día {{ round($diasTranscurridos) }}
                                </span>
                            </div>
                        </div>

                        <div class="mb-3 flex-grow-1">
                            <div class="d-flex align-items-center mb-2"><i class="bi bi-book text-muted me-2"></i><span
                                    class="fw-semibold text-dark fs-6">{{ $prospecto['carrera'] }}</span></div>
                            <div class="d-flex align-items-center mb-2"><i class="bi bi-building text-muted me-2"></i><span
                                    class="text-muted small">{{ $prospecto['preparatoria'] }}</span></div>

                            <div class="mt-3 p-2 bg-light rounded border border-light">
                                <div class="small text-muted" style="font-size: 0.7rem;">
                                    <i class="bi bi-clock-history me-1"></i>Última interacción:
                                </div>
                                <div
                                    class="small fw-medium {{ $prospecto['status'] == 'sin-contacto' && $prospecto['ultimo_intento'] != 'Ninguno (Nuevo)' ? 'text-danger' : 'text-dark' }}">
                                    {{ $prospecto['ultimo_intento'] }}
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-auto">
                            <div class="d-flex gap-1">
                                <a href="https://wa.me/{{ preg_replace('/\D/', '', $prospecto['telefono']) }}"
                                    target="_blank" class="btn btn-xs btn-light text-success border shadow-sm"
                                    title="Enviar WhatsApp">
                                    <i class="bi bi-whatsapp fs-6"></i>
                                </a>

                                <a href="https://mail.google.com/mail/?view=cm&fs=1&to={{ $prospecto['email'] }}&su=Información CRM Nexxus"
                                    target="_blank" class="btn btn-xs btn-light text-primary border shadow-sm"
                                    title="Enviar por Gmail">
                                    <i class="bi bi-envelope fs-6"></i>
                                </a>

                                <button class="btn btn-xs btn-light text-secondary border shadow-sm"
                                    title="Ver Expediente" data-bs-toggle="modal" data-bs-target="#modalDetalle"
                                    onclick="abrirDetalle({{ json_encode($prospecto) }})">
                                    <i class="bi bi-person-vcard fs-6"></i>
                                </button>
                            </div>
                            <button class="btn btn-xs btn-dark px-3 fw-bold shadow-sm"
                                onclick="abrirBitacora({{ json_encode($prospecto) }})">
                                <i class="bi bi-journal-text me-1"></i> Bitácora
                            </button>
                        </div>

                    </div>
                </div>
            @endforeach

            @if ($prospectos->isEmpty())
                <div class="col-12">
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        No hay prospectos que coincidan con los filtros.
                    </div>
                </div>
            @endif

        </div>

        {{-- Paginación --}}
        <div class="mt-4">
            {{ $prospectos->links() }}
        </div>


    {{-- Modal Registrar Avance (Bitácora) --}}
    <div class="ma-overlay" id="modalBitacora" style="z-index: 9999;">
        <div class="ma-container">
            <!-- Header -->
            <div class="ma-header">
                <div class="ma-header-content">
                    <h2 class="ma-header-name">Nombre del Prospecto</h2>
                    <p class="ma-header-career">Carrera de Interés</p>
                </div>
                <button class="ma-btn-close" onclick="cerrarModalAvance()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 6L6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Body -->
            <div class="ma-body">
                <!-- Section Title -->
                <div class="ma-section-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                    </svg>
                    <span>Registrar Avance</span>
                </div>

                <!-- Textarea -->
                <div class="ma-textarea-wrapper">
                    <textarea class="ma-textarea" id="avanceDetalles" placeholder="Escribe los detalles de la interaccion..."
                        rows="4"></textarea>
                </div>

                <!-- Contact Type Row -->
                <div class="ma-contact-row">
                    <!-- Select Type -->
                    <div class="ma-select-wrapper">
                        <select class="ma-select" id="tipoContacto">
                            <option value="Llamada">📞 Llamada</option>
                            <option value="Whatsapp">💬 WhatsApp</option>
                            <option value="Correo">✉️ Correo</option>
                            <option value="Presencial">👤 Presencial</option>
                        </select>
                        <span class="ma-select-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </span>
                    </div>

                    <!-- Status Toggle -->
                    <div class="ma-status-group">
                        <button type="button" class="ma-status-btn ma-status-active-success" data-status="contesto">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                            Contestó
                        </button>
                        <button type="button" class="ma-status-btn" data-status="sin_respuesta">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="15" y1="9" x2="9" y2="15" />
                                <line x1="9" y1="9" x2="15" y2="15" />
                            </svg>
                            Sin Respuesta
                        </button>
                    </div>

                    <!-- Save Button -->
                    <button type="button" class="ma-save-btn" onclick="guardarAvance()">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                            <polyline points="17 21 17 13 7 13 7 21" />
                            <polyline points="7 3 7 8 15 8" />
                        </svg>
                        Guardar
                    </button>
                </div>

                <!-- History Section -->
                <div class="ma-history-section">
                    <div class="ma-section-title">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                        <span>Historial Reciente</span>
                    </div>

                    <div class="ma-history-list">
                        <!-- Aquí se cargará dinámicamente el historial -->
                        <div class="text-center text-muted small p-4">Cargando historial...</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mp-overlay" id="modalProspecto" style="z-index: 9999;">
        <div class="mp-container">
            {{-- Header --}}
            <div class="mp-header">
                <div class="mp-header-title">
                    <svg class="mp-header-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                    <span>Expediente del Prospecto</span>
                </div>
                <button class="mp-btn-close" onclick="cerrarModalProspecto()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 6L6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Body --}}
            <div class="mp-body">
                {{-- Profile Section --}}
                <div class="mp-profile-section">
                    <div class="mp-profile-info">
                        <div class="mp-avatar" id="mpAvatar"
                            style="background: linear-gradient(135deg, #10b981, #059669)">
                            --
                        </div>
                        <div class="mp-profile-details">
                            <h2 class="mp-profile-name" id="mpNombre">Nombre Completo</h2>
                            <div class="mp-tags-container">
                                <span class="mp-tag mp-tag-success" id="mpEstatus">Estatus</span>
                                <span class="mp-tag mp-tag-neutral" id="mpGenero">Género</span>
                                <span class="mp-tag mp-tag-warning" id="mpDiaContainer">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                        <line x1="16" y1="2" x2="16" y2="6" />
                                        <line x1="8" y1="2" x2="8" y2="6" />
                                        <line x1="3" y1="10" x2="21" y2="10" />
                                    </svg>
                                    <span id="mpDia">Día 1</span>
                                </span>
                            </div>
                            <div class="d-flex align-items-center flex-wrap gap-2 mt-3">
                                <span class="text-muted small">
                                    <i class="bi bi-person-badge-fill text-success me-1"></i>
                                    Asesor asignado:
                                </span>
                                <strong id="mpInfoAsesor" class="small text-dark">Sin asesor</strong>
                                @if (Auth::user()->rol === 'admin')
                                    <button type="button" class="btn btn-sm btn-outline-success py-1"
                                        onclick="abrirModalReasignarAsesor()">
                                        <i class="bi bi-arrow-left-right me-1"></i>Reasignar asesor
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="mp-action-buttons">
                        <a href="#" id="mpBtnWhatsapp" target="_blank" class="mp-btn mp-btn-whatsapp">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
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

                {{-- Info Grid --}}
                <div class="mp-info-grid">
                    {{-- Contact Info --}}
                    <div class="mp-info-card">
                        <div class="mp-info-card-header">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path
                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                            </svg>
                            <span>Informacion de Contacto</span>
                        </div>
                        <div class="mp-info-card-body">
                            <div class="mp-info-item">
                                <span class="mp-info-label">Correo Electronico</span>
                                <div class="d-flex align-items-center gap-2">
                                    <a href="#" id="mpInfoEmailText"
                                        class="mp-info-value mp-info-value-link text-truncate"
                                        style="max-width: 200px;">correo@ejemplo.com</a>
                                    <button class="btn btn-sm btn-link text-secondary p-0"
                                        onclick="copiarAlPortapapeles('mpInfoEmailText', this)" title="Copiar">
                                        <i class="bi bi-clipboard fs-6"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mp-info-item">
                                <span class="mp-info-label">Telefono Personal</span>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="mp-info-value d-flex align-items-center">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            class="me-1" style="width: 16px; height: 16px;">
                                            <path
                                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72" />
                                        </svg>
                                        <span id="mpInfoTelefonoText">0000000000</span>
                                    </span>
                                    <button class="btn btn-sm btn-link text-secondary p-0"
                                        onclick="copiarAlPortapapeles('mpInfoTelefonoText', this)" title="Copiar">
                                        <i class="bi bi-clipboard fs-6"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mp-info-item">
                                <span class="mp-info-label">Telefono de Referencia</span>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="mp-info-value d-flex align-items-center">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            class="me-1" style="width: 16px; height: 16px;">
                                            <path
                                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72" />
                                        </svg>
                                        <span id="mpInfoTelRefText">No disponible</span>
                                    </span>
                                    <button class="btn btn-sm btn-link text-secondary p-0"
                                        onclick="copiarAlPortapapeles('mpInfoTelRefText', this)" title="Copiar">
                                        <i class="bi bi-clipboard fs-6"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Academic Info --}}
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
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        class="me-1" style="width: 16px; height: 16px;">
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
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            class="me-1" style="width: 16px; height: 16px;">
                                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                                        </svg>
                                        <span id="mpInfoMedio">Redes</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Observations --}}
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

            {{-- Footer --}}
            <div class="mp-footer">
                <div class="mp-footer-info">
                    <span class="mp-last-interaction">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                        Ultima interaccion: <strong id="mpUltimaInteraccion">Hace X días</strong>
                    </span>
                </div>
                <div class="mp-footer-actions">
                    <button class="mp-btn mp-btn-secondary" onclick="cerrarModalProspecto()">
                        Cerrar
                    </button>
                    <button class="mp-btn" id="mpBtnRechazar" style="background: var(--mp-danger); color: white;" onclick="rechazarProspectoDesdeDetalle()">
                        <i class="bi bi-x-circle"></i>
                        Rechazar
                    </button>
                    <button class="mp-btn" id="mpBtnInscrito" style="background: #10b981; color: white;" onclick="marcarInscritoDesdeDetalle()">
                        <i class="bi bi-patch-check-fill"></i>
                        Marcar Inscrito
                    </button>
                    <button class="mp-btn mp-btn-primary" onclick="abrirBitacoraDesdeDetalle()">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                        </svg>
                        Ver Bitácora
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="mp-overlay" id="modalReasignarAsesor" style="z-index: 10000;">
        <div class="mp-container" style="max-width: 460px;">
            <div class="mp-header">
                <div class="mp-header-title">
                    <i class="bi bi-person-gear mp-header-icon"></i>
                    <span>Reasignar asesor</span>
                </div>
                <button type="button" class="mp-btn-close" onclick="cerrarModalReasignarAsesor()" aria-label="Cerrar">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="mp-body">
                <label for="selectReasignarAsesor" class="form-label fw-semibold">Selecciona un asesor activo con la especialidad requerida</label>
                <select id="selectReasignarAsesor" class="form-select" disabled>
                    <option value="">Cargando asesores...</option>
                </select>
                <div id="errorReasignarAsesor" class="alert alert-danger mt-3 mb-0 d-none" role="alert"></div>
            </div>
            <div class="mp-footer">
                <button type="button" class="mp-btn mp-btn-secondary" onclick="cerrarModalReasignarAsesor()">Cancelar</button>
                <button type="button" id="btnGuardarReasignacion" class="mp-btn mp-btn-primary"
                    onclick="guardarReasignacionAsesor()" disabled>
                    Guardar reasignación
                </button>
            </div>
        </div>
    </div>

    <script>
        // ==========================================
        // 1. VARIABLES GLOBALES Y ELEMENTOS DEL DOM
        // ==========================================
        const inputBuscar = document.getElementById('buscadorDirectorio');
        const selectEstatus = document.getElementById('filtroEstatus');
        const selectUrgencia = document.getElementById('filtroUrgencia');
        const tarjetas = document.querySelectorAll('.tarjeta-item');

        let datosProspectoActual = null;

        const modalProspecto = document.getElementById('modalProspecto');
        const modalBitacora = document.getElementById('modalBitacora');

        document.addEventListener('DOMContentLoaded', () => {
            inicializarFiltros();
            inicializarBotonesStatus();
            inicializarCierreModales();
        });

        // ==========================================
        // 2. FILTROS
        // ==========================================
        function inicializarFiltros() {
            if (inputBuscar) inputBuscar.addEventListener('keyup', aplicarFiltros);
            if (selectEstatus) selectEstatus.addEventListener('change', aplicarFiltros);
            if (selectUrgencia) selectUrgencia.addEventListener('change', aplicarFiltros);
        }

        function aplicarFiltros() {
            const textoBusqueda = inputBuscar.value.toLowerCase();
            const estatusSeleccionado = selectEstatus.value;
            const urgenciaSeleccionada = selectUrgencia.value;

            tarjetas.forEach(tarjeta => {
                const contenidoTexto = tarjeta.textContent.toLowerCase();
                const estatusTarjeta = tarjeta.getAttribute('data-estatus');
                const urgenciaTarjeta = tarjeta.getAttribute('data-urgencia');

                const cumpleTexto = contenidoTexto.includes(textoBusqueda);
                const cumpleEstatus = (estatusSeleccionado === 'todos' || estatusSeleccionado === estatusTarjeta);
                const cumpleUrgencia = (urgenciaSeleccionada === 'todas' || urgenciaSeleccionada ===
                    urgenciaTarjeta);

                tarjeta.style.display = (cumpleTexto && cumpleEstatus && cumpleUrgencia) ? '' : 'none';
            });
        }

        // ==========================================
        // 3. CONTROL DE MODALES
        // ==========================================
        function inicializarCierreModales() {
            if (modalProspecto) {
                modalProspecto.addEventListener('click', function(e) {
                    if (e.target === modalProspecto) cerrarModalProspecto();
                });
            }
            if (modalBitacora) {
                modalBitacora.addEventListener('click', function(e) {
                    if (e.target === modalBitacora) cerrarModalAvance();
                });
            }
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    cerrarModalProspecto();
                    cerrarModalAvance();
                }
            });
        }

        function abrirModalProspecto() {
            if (modalProspecto) {
                modalProspecto.classList.add('mp-active');
                document.body.style.overflow = 'hidden';
            }
        }

        function cerrarModalProspecto() {
            if (modalProspecto) {
                modalProspecto.classList.remove('mp-active');
                document.body.style.overflow = '';
            }
        }

        async function abrirModalReasignarAsesor() {
            if (!datosProspectoActual) return;

            const modal = document.getElementById('modalReasignarAsesor');
            const select = document.getElementById('selectReasignarAsesor');
            const error = document.getElementById('errorReasignarAsesor');
            const guardar = document.getElementById('btnGuardarReasignacion');
            const prospecto = datosProspectoActual;

            select.innerHTML = '<option value="">Cargando asesores...</option>';
            select.disabled = true;
            guardar.disabled = true;
            error.textContent = '';
            error.classList.add('d-none');
            modal.classList.add('mp-active');
            document.body.style.overflow = 'hidden';

            try {
                const params = new URLSearchParams({
                    carrera_id: prospecto.carrera_id,
                    excluir_asesor_id: prospecto.id_asesor,
                });
                const response = await fetch(`/applications/asesores-por-especialidad?${params}`, {
                    headers: { 'Accept': 'application/json' },
                });

                if (!response.ok) {
                    throw new Error('No fue posible cargar los asesores disponibles.');
                }

                const asesores = await response.json();
                select.innerHTML = '';

                if (!asesores.length) {
                    select.innerHTML = '<option value="">No hay otros asesores activos con esta especialidad</option>';
                    return;
                }

                select.add(new Option('Selecciona un asesor...', ''));
                asesores.forEach(asesor => {
                    select.add(new Option(`${asesor.nombre} ${asesor.apellido1 || ''}`.trim(), asesor.id));
                });
                select.disabled = false;
                guardar.disabled = false;
            } catch (exception) {
                error.textContent = exception.message;
                error.classList.remove('d-none');
                select.innerHTML = '<option value="">Error al cargar asesores</option>';
            }
        }

        function cerrarModalReasignarAsesor() {
            document.getElementById('modalReasignarAsesor').classList.remove('mp-active');
        }

        async function guardarReasignacionAsesor() {
            if (!datosProspectoActual) return;

            const select = document.getElementById('selectReasignarAsesor');
            const error = document.getElementById('errorReasignarAsesor');
            const guardar = document.getElementById('btnGuardarReasignacion');
            const asesorId = select.value;

            if (!asesorId) {
                error.textContent = 'Selecciona un asesor para continuar.';
                error.classList.remove('d-none');
                return;
            }

            guardar.disabled = true;
            error.textContent = '';
            error.classList.add('d-none');

            try {
                const response = await fetch(`/prospects/${datosProspectoActual.id}/reasignar-asesor`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ asesor_id: asesorId }),
                });
                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'No se pudo reasignar el prospecto.');
                }

                datosProspectoActual.id_asesor = result.asesor.id;
                datosProspectoActual.asesor = { id: result.asesor.id, nombre: result.asesor.nombre, apellido1: '' };
                document.getElementById('mpInfoAsesor').textContent = result.asesor.nombre;
                const cardAdvisor = document.getElementById(`asesor-card-${datosProspectoActual.id}`);
                if (cardAdvisor) {
                    cardAdvisor.textContent = '';
                    const icon = document.createElement('i');
                    icon.className = 'bi bi-person-badge me-1';
                    cardAdvisor.append(icon, document.createTextNode(`Asesor: ${result.asesor.nombre}`));
                }

                cerrarModalReasignarAsesor();
                Toast.success(result.message || 'El prospecto fue reasignado correctamente.');
            } catch (exception) {
                error.textContent = exception.message;
                error.classList.remove('d-none');
                guardar.disabled = false;
            }
        }

        function abrirModalAvance() {
            if (modalBitacora) {
                modalBitacora.classList.add('ma-active');
                document.body.style.overflow = 'hidden';
            }
        }

        function cerrarModalAvance() {
            if (modalBitacora) {
                modalBitacora.classList.remove('ma-active');
                document.body.style.overflow = '';
            }
        }

        // ==========================================
        // 4. LÓGICA DEL MODAL DE BITÁCORA (AVANCE)
        // ==========================================

        async function abrirBitacora(prospecto) {
            datosProspectoActual = prospecto;

            const headerName = document.querySelector('.ma-header-name');
            const headerCareer = document.querySelector('.ma-header-career');
            if (headerName) headerName.innerText = prospecto.nombre || 'Nombre no disponible';
            if (headerCareer) headerCareer.innerText = prospecto.carrera || 'Carrera no disponible';

            const avanceDetalles = document.getElementById('avanceDetalles');
            if (avanceDetalles) avanceDetalles.value = '';

            const botonesStatus = document.querySelectorAll('.ma-status-btn');
            botonesStatus.forEach(btn => {
                btn.classList.remove('ma-status-active-success', 'ma-status-active-danger', 'active');
            });
            if (botonesStatus.length > 0) {
                botonesStatus[0].classList.add('active', 'ma-status-active-success');
            }

            const container = document.querySelector('.ma-history-list');
            if (container) {
                container.innerHTML =
                    '<div class="text-center text-muted small p-4"><i class="bi bi-hourglass-split me-1"></i> Cargando historial...</div>';
            }

            abrirModalAvance();

            try {
                const response = await fetch(`/bitacora/prospecto/${prospecto.id}`);
                const registros = await response.json();

                if (container) {
                    container.innerHTML = '';
                    if (registros.length === 0) {
                        container.innerHTML =
                            '<div class="text-center text-muted small p-4">Sin actividad registrada.</div>';
                        return;
                    }

                    registros.forEach(reg => {
                        const iconClass = getMaIconClass(reg.tipo_contacto);
                        const svgIcon = getMaSvgIcon(reg.tipo_contacto);
                        const statusBadgeClass = reg.status == 1 ? 'ma-history-badge-success' :
                            'ma-history-badge-danger';
                        const statusText = reg.status == 1 ? 'Contestó' : 'Sin Respuesta';

                        const itemHtml = `
                        <div class="ma-history-item" data-id="${reg.id}">
                            <div class="ma-history-icon ma-history-icon-${iconClass}">
                                ${svgIcon}
                            </div>
                            <div class="ma-history-content">
                                <div class="ma-history-header">
                                    <span class="ma-history-type">${escapeHtml(reg.tipo_contacto)}</span>
                                    <span class="ma-history-badge ${statusBadgeClass}">${statusText}</span>
                                </div>
                                <div class="ma-history-message-wrapper">
                                    <p class="ma-history-message">${escapeHtml(reg.comentario)}</p>
                                    <textarea class="ma-edit-input" style="display:none;">${escapeHtml(reg.comentario)}</textarea>
                                </div>
                            </div>
                            <span class="ma-history-time">${reg.fecha_legible || 'Reciente'}</span>
                            <button class="ma-edit-btn" onclick="editarComentario(this)">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="ma-edit-btn" onclick="eliminarAvance(this)">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>`;
                        container.insertAdjacentHTML('beforeend', itemHtml);
                    });
                }
            } catch (error) {
                if (container) {
                    container.innerHTML =
                        '<div class="text-center text-danger small p-4">Error al cargar la bitácora.</div>';
                }
                console.error(error);
            }
        }

        async function guardarAvance() {
            const comentario = document.getElementById('avanceDetalles')?.value;
            const tipo = document.getElementById('tipoContacto')?.value;
            const btnActivo = document.querySelector('.ma-status-btn.active');
            const status = (btnActivo && btnActivo.dataset.status === 'contesto') ? 1 : 0;

            if (!comentario || !comentario.trim()) {
                alert('Por favor, escribe un comentario para guardar el avance.');
                return;
            }

            const btnGuardar = document.querySelector('.ma-save-btn');
            const originalText = btnGuardar?.innerHTML;
            if (btnGuardar) {
                btnGuardar.innerHTML = 'Guardando...';
                btnGuardar.disabled = true;
            }

            try {
                const response = await fetch('/bitacora/guardar', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                            'content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        prospecto_id: datosProspectoActual?.id,
                        comentario: comentario,
                        tipo_contacto: tipo,
                        status: status
                    })
                });

                if (response.ok) {
                    const avanceDetalles = document.getElementById('avanceDetalles');
                    if (avanceDetalles) avanceDetalles.value = '';
                    if (datosProspectoActual) await abrirBitacora(datosProspectoActual);
                } else {
                    const errorData = await response.json();
                    alert(errorData.message || 'Hubo un problema al guardar en el servidor.');
                }
            } catch (error) {
                console.error(error);
                alert('Error de conexión con el servidor.');
            } finally {
                if (btnGuardar) {
                    btnGuardar.innerHTML = originalText;
                    btnGuardar.disabled = false;
                }
            }
        }

        function inicializarBotonesStatus() {
            const botonesStatus = document.querySelectorAll('.ma-status-btn');
            if (botonesStatus.length > 0 && !document.querySelector('.ma-status-btn.active')) {
                botonesStatus[0].classList.add('active', 'ma-status-active-success');
            }
            botonesStatus.forEach(btn => {
                btn.addEventListener('click', function() {
                    botonesStatus.forEach(b => b.classList.remove('ma-status-active-success',
                        'ma-status-active-danger', 'active'));
                    this.classList.add('active');
                    if (this.dataset.status === 'contesto') this.classList.add('ma-status-active-success');
                    else this.classList.add('ma-status-active-danger');
                });
            });
        }

        // Funciones de edición de comentario
        function editarComentario(btn) {
            const item = btn.closest('.ma-history-item');
            const wrapper = item.querySelector('.ma-history-message-wrapper');
            const messageP = wrapper.querySelector('.ma-history-message');
            const editTextarea = wrapper.querySelector('.ma-edit-input');

            messageP.style.display = 'none';
            editTextarea.style.display = 'block';
            editTextarea.focus();

            let actionsDiv = wrapper.querySelector('.ma-edit-actions');
            if (!actionsDiv) {
                actionsDiv = document.createElement('div');
                actionsDiv.className = 'ma-edit-actions';
                actionsDiv.innerHTML = `
                    <button class="ma-edit-save">Guardar</button>
                    <button class="ma-edit-cancel">Cancelar</button>
                `;
                wrapper.appendChild(actionsDiv);

                actionsDiv.querySelector('.ma-edit-save').onclick = () => guardarEdicion(item, editTextarea.value);
                actionsDiv.querySelector('.ma-edit-cancel').onclick = () => cancelarEdicion(item);
            } else {
                actionsDiv.style.display = 'flex';
            }
        }

        function cancelarEdicion(item) {
            const wrapper = item.querySelector('.ma-history-message-wrapper');
            const messageP = wrapper.querySelector('.ma-history-message');
            const editTextarea = wrapper.querySelector('.ma-edit-input');
            const actionsDiv = wrapper.querySelector('.ma-edit-actions');

            editTextarea.value = messageP.innerText;
            messageP.style.display = 'block';
            editTextarea.style.display = 'none';
            if (actionsDiv) actionsDiv.style.display = 'none';
        }

        async function guardarEdicion(item, nuevoComentario) {
            const idRegistro = item.dataset.id;
            if (!idRegistro) return;
            if (!nuevoComentario.trim()) {
                alert('El comentario no puede estar vacío.');
                return;
            }

            const btnSave = item.querySelector('.ma-edit-save');
            const textoOriginal = btnSave.innerText;
            btnSave.innerText = 'Guardando...';
            btnSave.disabled = true;

            try {
                const response = await fetch(`/bitacora/actualizar/${idRegistro}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                            'content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        comentario: nuevoComentario
                    })
                });

                if (response.ok) {
                    const messageP = item.querySelector('.ma-history-message');
                    messageP.innerText = nuevoComentario;
                    cancelarEdicion(item);
                } else {
                    const error = await response.json();
                    alert(error.message || 'Error al actualizar.');
                }
            } catch (error) {
                console.error(error);
                alert('Error de conexión.');
            } finally {
                btnSave.innerText = textoOriginal;
                btnSave.disabled = false;
            }
        }

        async function eliminarAvance(btn) {
            const item = btn.closest('.ma-history-item');
            const idRegistro = item?.dataset.id;
            if (!idRegistro) return;
            if (!confirm('¿Eliminar este avance de la bitácora? Esta acción no se puede deshacer.')) return;

            try {
                const response = await fetch(`/bitacora/eliminar/${idRegistro}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                        'Accept': 'application/json'
                    }
                });

                if (response.ok) {
                    item.remove();
                } else {
                    const error = await response.json();
                    alert(error.message || 'Error al eliminar el avance.');
                }
            } catch (error) {
                console.error(error);
                alert('Error de conexión.');
            }
        }

        async function marcarInscritoDesdeDetalle() {
            if (!datosProspectoActual) return;
            if (!confirm(`¿Deseas marcar a ${datosProspectoActual.nombre} como INSCRITO?`)) return;

            try {
                const response = await fetch(`/prospectos/${datosProspectoActual.id}/marcar-inscrito`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                        'Accept': 'application/json'
                    }
                });
                if (response.ok) {
                    alert('Prospecto marcado como inscrito exitosamente.');
                    cerrarModalProspecto();
                    location.reload();
                } else {
                    alert('Error al marcar como inscrito.');
                }
            } catch (error) {
                console.error(error);
                alert('Error de conexión con el servidor.');
            }
        }

        async function rechazarProspectoDesdeDetalle() {
            if (!datosProspectoActual) return;
            if (!confirm(`¿Rechazar a ${datosProspectoActual.nombre}? Se le enviará un correo de aviso.`)) return;

            try {
                const response = await fetch(`/prospectos/${datosProspectoActual.id}/rechazar`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                        'Accept': 'application/json'
                    }
                });
                if (response.ok) {
                    alert('Prospecto rechazado.');
                    cerrarModalProspecto();
                    location.reload();
                } else {
                    alert('Error al rechazar al prospecto.');
                }
            } catch (error) {
                console.error(error);
                alert('Error de conexión con el servidor.');
            }
        }

        // ==========================================
        // 5. MODAL DETALLE (PROSPECTO)
        // ==========================================

        function abrirDetalle(prospecto) {
            datosProspectoActual = prospecto;

            const nombreCompleto = `${prospecto.nombre || ''} ${prospecto.apellido1 || ''} ${prospecto.apellido2 || ''}`
                .trim();
            const nombreElement = document.getElementById('mpNombre');
            if (nombreElement) nombreElement.innerText = nombreCompleto || 'Sin nombre';

            const asesor = prospecto.asesor;
            const asesorNombre = asesor
                ? [asesor.nombre, asesor.apellido1].filter(Boolean).join(' ')
                : 'Sin asesor';
            const asesorElement = document.getElementById('mpInfoAsesor');
            if (asesorElement) asesorElement.innerText = asesorNombre;

            const iniciales = ((prospecto.nombre || '')[0] || '') + ((prospecto.apellido1 || '')[0] || '');
            const avatar = document.getElementById('mpAvatar');
            if (avatar) avatar.innerText = iniciales.toUpperCase() || '??';

            const tagEstatus = document.getElementById('mpEstatus');
            if (tagEstatus) {
                const status = prospecto.status || 'Desconocido';
                tagEstatus.innerText = status;

                if (status === 'sin-contacto') {
                    if (avatar) avatar.style.background = 'linear-gradient(135deg, #ef4444, #b91c1c)';
                    tagEstatus.className = 'mp-tag mp-tag-danger';
                } else if (status === 'en-comunicacion') {
                    if (avatar) avatar.style.background = 'linear-gradient(135deg, #10b981, #059669)';
                    tagEstatus.className = 'mp-tag mp-tag-success';
                } else if (status === 'inscrito') {
                    if (avatar) avatar.style.background = 'linear-gradient(135deg, #8b5cf6, #7c3aed)';
                    tagEstatus.className = 'mp-tag mp-tag-purple';
                } else if (status === 'en-seguimiento') {
                    if (avatar) avatar.style.background = 'linear-gradient(135deg, #a78bfa, #7c3aed)';
                    tagEstatus.className = 'mp-tag mp-tag-purple';
                } else if (status === 'rechazado') {
                    if (avatar) avatar.style.background = 'linear-gradient(135deg, #ef4444, #b91c1c)';
                    tagEstatus.className = 'mp-tag mp-tag-danger';
                } else {
                    if (avatar) avatar.style.background = 'linear-gradient(135deg, #0ea5e9, #0284c7)';
                    tagEstatus.className = 'mp-tag mp-tag-info';
                }
            }

            // Rechazar/Marcar Inscrito solo tienen sentido mientras el prospecto sigue "activo"
            const estaFinalizado = ['inscrito', 'rechazado'].includes(prospecto.status);
            const btnRechazar = document.getElementById('mpBtnRechazar');
            const btnInscrito = document.getElementById('mpBtnInscrito');
            if (btnRechazar) btnRechazar.style.display = estaFinalizado ? 'none' : '';
            if (btnInscrito) btnInscrito.style.display = estaFinalizado ? 'none' : '';

            const generoElement = document.getElementById('mpGenero');
            if (generoElement) generoElement.innerText = prospecto.genero || 'No especificado';

            const ultimaElement = document.getElementById('mpUltimaInteraccion');
            if (ultimaElement) ultimaElement.innerText = prospecto.ultimo_intento || 'Ninguno';

            const carreraElement = document.getElementById('mpInfoCarrera');
            if (carreraElement) carreraElement.innerText = prospecto.carrera || 'No especificada';

            const modalidadElement = document.getElementById('mpInfoModalidad');
            if (modalidadElement) modalidadElement.innerText = prospecto.modalidad || 'No especificada';

            const prepaElement = document.getElementById('mpInfoPrepa');
            if (prepaElement) prepaElement.innerText = prospecto.preparatoria || 'No especificada';

            const zonaElement = document.getElementById('mpInfoZona');
            if (zonaElement) zonaElement.innerText = prospecto.tipo_zona || 'No especificada';

            const medioElement = document.getElementById('mpInfoMedio');
            if (medioElement) medioElement.innerText = prospecto.medio_enterado || 'Otro';

            const secObs = document.getElementById('mpObservacionesSection');
            const obsText = document.getElementById('mpObservacionesText');

            if (secObs && obsText) {
                if (prospecto.nota && prospecto.nota.trim() !== "") {
                    obsText.innerText = prospecto.nota;
                    secObs.style.display = 'block';
                } else {
                    secObs.style.display = 'none';
                }
            }

            const emailValue = prospecto.email || 'No registrado';
            const telValue = prospecto.telefono || 'No registrado';

            const emailText = document.getElementById('mpInfoEmailText');
            if (emailText) {
                emailText.innerText = emailValue;
                if (prospecto.email) emailText.href = `mailto:${prospecto.email}`;
            }

            const telefonoText = document.getElementById('mpInfoTelefonoText');
            if (telefonoText) telefonoText.innerText = telValue;

            const telRefText = document.getElementById('mpInfoTelRefText');
            if (telRefText) telRefText.innerText = prospecto.tel_referencia || 'N/A';

            const btnWhatsapp = document.getElementById('mpBtnWhatsapp');
            if (btnWhatsapp && prospecto.telefono) {
                const telefonoNumerico = prospecto.telefono.replace(/\D/g, '');
                btnWhatsapp.href = `https://wa.me/${telefonoNumerico}`;
                btnWhatsapp.style.pointerEvents = 'auto';
                btnWhatsapp.style.opacity = '1';
            } else if (btnWhatsapp) {
                btnWhatsapp.href = "#";
                btnWhatsapp.style.pointerEvents = 'none';
                btnWhatsapp.style.opacity = '0.5';
            }

            const btnEmail = document.getElementById('mpBtnEmail');
            if (btnEmail && prospecto.email) {
                btnEmail.href =
                    `https://mail.google.com/mail/?view=cm&fs=1&to=${prospecto.email}&su=Información CRM Nexxus`;
                btnEmail.style.pointerEvents = 'auto';
                btnEmail.style.opacity = '1';
            } else if (btnEmail) {
                btnEmail.href = "#";
                btnEmail.style.pointerEvents = 'none';
                btnEmail.style.opacity = '0.5';
            }

            abrirModalProspecto();
        }

        function abrirBitacoraDesdeDetalle() {
            cerrarModalProspecto();
            setTimeout(() => {
                if (datosProspectoActual) abrirBitacora(datosProspectoActual);
            }, 150);
        }

        function copiarAlPortapapeles(idElemento, btn) {
            const elemento = document.getElementById(idElemento);
            if (!elemento) return;
            const texto = elemento.innerText;
            if (texto === 'No registrado' || texto === 'N/A') return;
            navigator.clipboard.writeText(texto).then(() => {
                const icono = btn?.querySelector('i');
                if (icono) {
                    icono.classList.remove('bi-clipboard', 'text-secondary');
                    icono.classList.add('bi-check-lg', 'text-success');
                    setTimeout(() => {
                        icono.classList.remove('bi-check-lg', 'text-success');
                        icono.classList.add('bi-clipboard', 'text-secondary');
                    }, 1500);
                }
            }).catch(err => console.error('Error al copiar:', err));
        }

        // Funciones auxiliares
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function getMaIconClass(tipo) {
            const t = (tipo || '').toLowerCase();
            if (t.includes('whatsapp')) return 'whatsapp';
            if (t.includes('correo') || t.includes('email')) return 'email';
            return 'call';
        }

        function getMaSvgIcon(tipo) {
            const t = (tipo || '').toLowerCase();

            if (t.includes('whatsapp')) return `<i class="bi bi-whatsapp"></i>`;
            if (t.includes('correo') || t.includes('email')) return `<i class="bi bi-envelope"></i>`;
            if (t.includes('llamada') || t.includes('telefono')) return `<i class="bi bi-telephone"></i>`;
            if (t.includes('presencial') || t.includes('reunion') || t.includes('persona'))
            return `<i class="bi bi-person"></i>`;

            // Icono por defecto en caso de que no coincida con ninguno
            return `<i class="bi bi-chat-left-text"></i>`;
        }
    </script>
@endsection
