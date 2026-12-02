<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Nexxus - @yield('title', 'CRM')</title>
<link rel="icon" type="image/png" href="{{ asset('img/crm_logo.svg') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        // Evita el parpadeo del sidebar al recargar la página
        if (localStorage.getItem('sidebarState') === 'collapsed' && window.innerWidth > 768) {
            document.documentElement.classList.add('preload-collapsed');
        }
    </script>
    
    @stack('styles')
    
<style>
    :root {
        --crm-principal: #10b981;
        --crm-principal-glow: rgba(16, 185, 129, 0.45);
        --crm-fondo-global: #f3f4f6;
        --crm-sidebar-bg: #081827;
        --crm-sidebar-hover: rgba(31, 41, 55, 0.8);
        --crm-navbar-bg: rgba(255, 255, 255, 0.9);
        --crm-texto-oscuro: #111827;
        --crm-texto-suave: #6b7280;
        --crm-border: #e5e7eb;
        --sidebar-width: 260px;
        --sidebar-width-collapsed: 88px;
    }

    @keyframes pulseGlow {
        0% { filter: brightness(0) invert(1) drop-shadow(0 0 4px rgba(16, 185, 129, 0.2)); }
        50% { filter: brightness(0) invert(1) drop-shadow(0 0 15px rgba(16, 185, 129, 0.8)); }
        100% { filter: brightness(0) invert(1) drop-shadow(0 0 4px rgba(16, 185, 129, 0.2)); }
    }

    body {
        background-color: var(--crm-fondo-global);
        font-family: 'Inter', system-ui, sans-serif;
        margin: 0;
        color: var(--crm-texto-oscuro);
        -webkit-font-smoothing: antialiased;
    }

    .wrapper {
        display: flex;
        height: 100vh;
        width: 100%;
        overflow: hidden;
    }

    .main-container {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        background: radial-gradient(circle at top right, rgba(16, 185, 129, 0.03), transparent 40%), var(--crm-fondo-global);
    }

    .top-navbar {
        background-color: var(--crm-navbar-bg);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        height: 70px;
        min-height: 70px;
        padding: 0 30px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid rgba(229, 231, 235, 0.5);
        z-index: 10;
    }

    .sidebar {
        width: var(--sidebar-width);
        min-width: var(--sidebar-width);
        flex-shrink: 0;
        background: linear-gradient(180deg, #081827 0%, #0d1d2f 100%);
        transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1), min-width 0.3s cubic-bezier(0.4, 0, 0.2, 1), transform 0.3s ease;
        display: flex;
        flex-direction: column;
        z-index: 1050;
        box-shadow: 4px 0 24px rgba(0, 0, 0, 0.15);
    }

    /* El menú se desplaza si no cabe, para no ocultar los últimos apartados. */
    .sidebar nav {
        overflow-y: auto;
        overflow-x: hidden;
        min-height: 0;
        scrollbar-width: thin;
        scrollbar-color: rgba(255, 255, 255, 0.18) transparent;
    }
    .sidebar nav::-webkit-scrollbar { width: 6px; }
    .sidebar nav::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.18);
        border-radius: 3px;
    }

    .sidebar-header {
        height: 68px;
        min-height: 68px;
        padding: 0 18px 0 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid rgba(255, 255, 255, 0.04);
        overflow: hidden;
    }

    .logo-img {
        max-width: 122px;
        animation: pulseGlow 3s infinite ease-in-out;
    }

    #toggleSidebar {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: white;
        border-radius: 8px;
        padding: 6px 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    #toggleSidebar:hover {
        background: var(--crm-principal);
        border-color: var(--crm-principal);
        box-shadow: 0 0 12px var(--crm-principal-glow);
    }

    .sidebar-label {
        font-size: 11px;
        text-transform: uppercase;
        color: rgba(156, 163, 175, 0.55);
        font-weight: 700;
        letter-spacing: 1.5px;
        padding: 10px 18px 6px;
        white-space: nowrap;
    }

    .nav-link {
        color: #d1d5db;
        padding: 9px 16px;
        margin: 2px 12px;
        border-radius: 10px;
        font-weight: 500;
        font-size: 13.5px;
        display: flex;
        align-items: center;
        transition: all 0.25s ease;
        text-decoration: none;
        position: relative;
        overflow: hidden;
        white-space: nowrap;
    }

    .nav-link::before {
        content: '';
        position: absolute;
        top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.05), transparent);
        transition: left 0.5s ease;
    }

    .nav-link i {
        font-size: 1.1rem;
        margin-right: 10px;
        min-width: 22px;
        text-align: center;
        color: #e5e7eb;
        transition: transform 0.3s ease, color 0.3s ease;
    }

    .nav-link:hover {
        background-color: var(--crm-sidebar-hover);
        color: white;
    }

    .nav-link:hover::before { left: 100%; }
    .nav-link:hover i { color: var(--crm-principal); }

    .nav-link.active {
        background: linear-gradient(135deg, var(--crm-principal) 0%, #059669 100%) !important;
        color: white !important;
        box-shadow: 0 8px 18px -6px var(--crm-principal-glow);
    }

    .nav-link.active i {
        color: white;
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
    }

    html.preload-collapsed .sidebar {
        transition: none !important;
    }

    .sidebar.collapsed, html.preload-collapsed .sidebar {
        width: var(--sidebar-width-collapsed);
        min-width: var(--sidebar-width-collapsed);
    }

    .sidebar.collapsed .nav-text,
    .sidebar.collapsed .sidebar-label,
    .sidebar.collapsed .logo-img,
    html.preload-collapsed .nav-text,
    html.preload-collapsed .sidebar-label,
    html.preload-collapsed .logo-img {
        display: none;
    }

    .sidebar.collapsed .sidebar-header,
    html.preload-collapsed .sidebar-header {
        justify-content: center;
    }

    .sidebar.collapsed .nav-link,
    html.preload-collapsed .nav-link {
        justify-content: center;
        padding: 12px 0;
        margin: 4px 8px;
    }

    .sidebar.collapsed .nav-link i,
    html.preload-collapsed .nav-link i {
        margin-right: 0;
    }

    .content-area {
        padding: 40px;
        overflow-y: auto;
        flex-grow: 1;
    }

    .profile-img {
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        border: 2px solid transparent;
        background: linear-gradient(135deg, var(--crm-principal), #059669) !important;
    }
    .profile-img:hover {
        transform: translateY(-2px) scale(1.05);
        box-shadow: 0 6px 15px var(--crm-principal-glow);
        border-color: rgba(255, 255, 255, 0.8);
    }

    .logout-btn {
        width: 38px;
        height: 38px;
        border: none;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: #fff;
        font-size: 1.15rem;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(220, 38, 38, 0.25);
        transition: all 0.3s ease;
    }
    .logout-btn:hover {
        transform: translateY(-2px) scale(1.05);
        box-shadow: 0 6px 15px rgba(220, 38, 38, 0.45);
    }

    ::-webkit-scrollbar { width: 8px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 20px;
        border: 2px solid var(--crm-fondo-global);
    }
    ::-webkit-scrollbar-thumb:hover { background: var(--crm-principal); }

    @media (max-width: 768px) {
        .wrapper {
            position: relative;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            height: 100vh;
            width: min(82vw, 310px);
            min-width: min(82vw, 310px);
            transform: translateX(-105%);
            transition: transform 0.3s ease;
            z-index: 1060;
            touch-action: pan-y;
        }

        .sidebar.show-mobile {
            transform: translateX(0);
            box-shadow: 20px 0 50px rgba(0, 0, 0, 0.4);
        }

        .sidebar-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(2, 6, 23, 0.45);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.25s ease, visibility 0.25s ease;
            z-index: 1040;
        }

        .sidebar-backdrop.show {
            opacity: 1;
            visibility: visible;
        }

        .content-area {
            padding: 20px;
        }
    }
</style>
</head>
<body>

    <div class="wrapper">
        <div id="sidebarBackdrop" class="sidebar-backdrop d-md-none"></div>

        <aside class="sidebar d-flex flex-column" id="sidebar">
            <div class="sidebar-header">
                <div class="logo-text-container">
                    <img src="/img/logo_nexxus.svg" alt="Nexxus Logo" width="110" class="logo-img">
                </div>
                <button id="toggleSidebar" class="d-none d-md-block" aria-label="Alternar menú lateral">
                    <i class="bi bi-chevron-left" id="toggleIcon"></i>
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

        <div class="main-container">
            
            <header class="top-navbar">
                <div class="d-flex align-items-center">
                    <button id="toggleSidebarMobile" class="btn border-0 d-md-none me-2 p-0">
                        <i class="bi bi-list fs-2 text-muted"></i>
                    </button>
                    <h5 class="m-0 fw-bold d-none d-md-block text-muted">Panel Administrativo</h5>
                    <img src="/img/logo_nexxus.svg" alt="Logo" width="80" class="d-md-none">
                </div>
                
                <div class="d-flex align-items-center">
                    <div class="d-flex align-items-center border-start ps-4">
                        <div class="text-end me-3 d-none d-sm-block">
                            <p class="m-0 small fw-bold text-dark">{{ Auth::user()->nombre ?? 'Usuario' }}</p>
                            <p class="m-0 text-muted" style="font-size: 11px;">
                                {{ Auth::user()->rol === 'admin' ? 'Administrador' : (Auth::user()->rol === 'asesor' ? 'Asesor' : 'Usuario') }}
                            </p>
                        </div>
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="logout-btn d-flex justify-content-center align-items-center rounded-circle" title="Cerrar sesión" aria-label="Cerrar sesión">
                                <i class="bi bi-box-arrow-right"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="content-area">
                @yield('content')
            </main>

        </div> 
    </div> 

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnToggle = document.getElementById('toggleSidebar');
            const btnToggleMobile = document.getElementById('toggleSidebarMobile');
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const toggleIcon = document.getElementById('toggleIcon');
            const htmlNode = document.documentElement;

            if (htmlNode.classList.contains('preload-collapsed')) {
                sidebar.classList.add('collapsed');
                if (toggleIcon) {
                    toggleIcon.classList.remove('bi-chevron-left');
                    toggleIcon.classList.add('bi-chevron-right');
                }
                setTimeout(() => htmlNode.classList.remove('preload-collapsed'), 100);
            }

            const setMobileSidebar = (isOpen) => {
                if (!sidebar) return;
                sidebar.style.transform = '';
                sidebar.classList.toggle('show-mobile', isOpen);
                if (backdrop) {
                    backdrop.classList.toggle('show', isOpen);
                }
            };

            const toggleFunction = (e) => {
                e.stopPropagation();

                if (window.innerWidth <= 768) {
                    setMobileSidebar(!sidebar.classList.contains('show-mobile'));
                    return;
                }

                sidebar.classList.toggle('collapsed');

                if (sidebar.classList.contains('collapsed')) {
                    toggleIcon.classList.remove('bi-chevron-left');
                    toggleIcon.classList.add('bi-chevron-right');
                    localStorage.setItem('sidebarState', 'collapsed');
                } else {
                    toggleIcon.classList.remove('bi-chevron-right');
                    toggleIcon.classList.add('bi-chevron-left');
                    localStorage.setItem('sidebarState', 'expanded');
                }
            };

            let touchStartX = 0;
            let touchStartY = 0;
            let touchCurrentX = 0;
            let isDraggingSidebar = false;

            const openSidebarBySwipe = () => {
                setMobileSidebar(true);
            };

            const closeSidebarBySwipe = () => {
                setMobileSidebar(false);
            };

            document.addEventListener('touchstart', function(event) {
                if (window.innerWidth > 768) return;

                const touch = event.touches[0];
                const startFromEdge = touch.clientX <= 36;
                const sidebarOpen = sidebar.classList.contains('show-mobile');

                if (!startFromEdge && !sidebarOpen) return;

                touchStartX = touch.clientX;
                touchStartY = touch.clientY;
                touchCurrentX = touch.clientX;
                isDraggingSidebar = true;
                sidebar.style.transition = 'none';
            }, { passive: true });

            document.addEventListener('touchmove', function(event) {
                if (!isDraggingSidebar || window.innerWidth > 768) return;

                const touch = event.touches[0];
                touchCurrentX = touch.clientX;

                const deltaX = touchCurrentX - touchStartX;
                const sidebarOpen = sidebar.classList.contains('show-mobile');

                if (sidebarOpen) {
                    if (deltaX < 0) {
                        const transform = Math.max(deltaX, -310);
                        sidebar.style.transform = `translateX(${transform}px)`;
                    }
                } else if (deltaX > 0) {
                    const transform = Math.min(deltaX, 310) - 310;
                    sidebar.style.transform = `translateX(${transform}px)`;
                }
            }, { passive: true });

            document.addEventListener('touchend', function() {
                if (!isDraggingSidebar || window.innerWidth > 768) return;

                const deltaX = touchCurrentX - touchStartX;
                const sidebarOpen = sidebar.classList.contains('show-mobile');

                sidebar.style.transition = '';
                sidebar.style.transform = '';

                if (!sidebarOpen && deltaX > 85) {
                    openSidebarBySwipe();
                } else if (sidebarOpen && deltaX < -85) {
                    closeSidebarBySwipe();
                } else {
                    setMobileSidebar(sidebarOpen);
                }

                isDraggingSidebar = false;
            }, { passive: true });

            if (btnToggle) btnToggle.addEventListener('click', toggleFunction);
            if (btnToggleMobile) btnToggleMobile.addEventListener('click', toggleFunction);

            if (backdrop) {
                backdrop.addEventListener('click', function() {
                    setMobileSidebar(false);
                });
            }

            document.querySelectorAll('.nav-link').forEach(function(link) {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 768) {
                        setMobileSidebar(false);
                    }
                });
            });

            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    setMobileSidebar(false);
                }
            });
        });
    </script>

    <x-toast />
    @stack('scripts')
</body>
</html>