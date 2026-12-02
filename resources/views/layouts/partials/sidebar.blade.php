<aside class="sidebar d-flex flex-column" id="sidebar">
    <div class="sidebar-header">
        <div class="logo-text-container">
            <img src="/img/logo_nexxus.svg" alt="Nexxus Logo" width="110" class="logo-img">
        </div>
        <button id="toggleSidebar" class="d-none d-md-block">
            <i class="bi bi-chevron-left"></i>
        </button>
    </div>

    <nav class="nav flex-column flex-grow-1 mt-2">
        <span class="sidebar-label">MENÚ</span>

        <a class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            <i class="bi bi-columns-gap"></i> <span class="nav-text">Dashboard</span>
        </a>

        @if (Auth::check() && Auth::user()->rol == 'admin')
            <a class="nav-link {{ Request::is('advisors*') ? 'active' : '' }}" href="{{ route('advisors') }}">
                <i class="bi bi-people"></i> <span class="nav-text">Asesores</span>
            </a>
            <a class="nav-link {{ Request::is('applications*') ? 'active' : '' }}" href="{{ route('applications') }}">
                <i class="bi bi-file-earmark-text"></i> <span class="nav-text">Solicitudes</span>
            </a>
        @endif

        <a class="nav-link {{ Request::is('prospects*') ? 'active' : '' }}" href="{{ route('prospects') }}">
            <i class="bi bi-person-gear"></i> <span class="nav-text">Prospectos</span>
        </a>

        <a class="nav-link {{ Request::is('alumnos*') ? 'active' : '' }}" href="{{ route('alumnos') }}">
            <i class="bi bi-mortarboard"></i> <span class="nav-text">Alumnos</span>
        </a>

        <a class="nav-link {{ Request::is('reports*') ? 'active' : '' }}" href="{{ route('reports') }}">
            <i class="bi bi-bar-chart-line"></i> <span class="nav-text">Reportes</span>
        </a>

        <a class="nav-link {{ Request::is('announcements*') ? 'active' : '' }}" href="{{ route('announcements') }}">
            <i class="bi bi-chat-dots"></i> <span class="nav-text">Comunicados</span>
        </a>
        
        @if (Auth::check() && Auth::user()->rol === 'admin')
            <a class="nav-link {{ Request::is('catalogs*') ? 'active' : '' }}" href="{{ route('catalogs') }}">
                <i class="bi bi-folder2-open"></i> <span class="nav-text">Catálogos</span>
            </a>
        @endif

        @if (Auth::check() && Auth::user()->rol == 'admin')
            <a class="nav-link {{ Request::is('logs*') ? 'active' : '' }}" href="{{ route('logs') }}">
                <i class="bi bi-clock-history"></i> <span class="nav-text">Logs del Sistema</span>
            </a>
        @endif

        <div class="mt-auto mb-4">
            <a class="nav-link {{ Request::is('settings*') ? 'active' : '' }}" href="{{ route('settings') }}">
                <i class="bi bi-gear"></i> <span class="nav-text">Ajustes</span>
            </a>
        </div>
    </nav>
</aside>