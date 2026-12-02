<header class="top-navbar">
<div class="d-flex align-items-center">
        <!-- Nuevo botón para móvil -->
        <button id="toggleSidebarMobile" class="btn border-0 d-md-none me-2 p-0">
            <i class="bi bi-list fs-2 text-muted"></i>
        </button>
        
        <h5 class="m-0 fw-bold d-none d-md-block text-muted">Panel Administrativo</h5>
        <!-- Logo opcional para móvil en el centro o izquierda si prefieres -->
        <img src="/img/logo_nexxus.svg" alt="Logo" width="80" class="d-md-none filter-dark">
    </div>
    
    <div class="d-flex align-items-center">
        <div class="d-flex align-items-center ps-4 ms-4">
            <div class="text-end me-3 d-none d-sm-block">
                <p class="m-0 small fw-bold text-dark">{{ Auth::user()->nombre ?? 'Usuario' }} {{ Auth::user()->apellido1 ?? '' }}</p>
                <p class="m-0 text-muted" style="font-size: 11px;">
                    {{ Auth::user()->rol === 'admin' ? 'Administrador' : (Auth::user()->rol === 'asesor' ? 'Asesor' : 'Usuario') }}
                </p>
            </div>
            <div class="profile-img shadow-sm d-flex justify-content-center align-items-center rounded-circle" style="width: 38px; height: 38px; background: var(--crm-principal); color: white; font-weight: bold;">
                {{ substr(Auth::user()->nombre ?? 'U', 0, 1) }}
            </div>
        </div>
    </div>
</header>