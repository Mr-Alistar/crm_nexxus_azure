<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CRM Nexxus')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        :root {
            --crm-principal: #14a38e;
            --crm-texto-oscuro: #2d3436;
            --crm-amarillo: #fdcb6e;
        }

        body {
            background-color: #04ac84;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow: hidden;
        }

        .auth-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
            background: #fff;
            z-index: 5;
        }

        .btn-crm {
            background-color: var(--crm-principal);
            color: white;
            border: none;
            font-weight: bold;
            transition: 0.3s;
            padding: 10px;
        }

        .btn-crm:hover {
            background-color: #0e8a78;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(20, 163, 142, 0.3);
        }

        .animated-fade {
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .bg-decor {
            position: fixed;
            z-index: 1;
            pointer-events: none;
        }

        .top-left-img { top: 35px; left: 20px; width: 300px; }
        .top-right-svg { 
            top: 20px; right: 20px; width: 200px; 
            filter: brightness(0) invert(1);
        }

        @media (max-width: 768px) {
            .top-left-img { top: 30px; left: 10px; width: 200px; }
            .top-right-svg { top: 10px; right: 10px; width: 100px; }
        }

        footer a { transition: all 0.3s ease; opacity: 0.8; }
        footer a:hover { opacity: 1; text-shadow: 0 0 8px rgba(255,255,255,0.5); }
        .modal-content { animation: zoomIn 0.3s ease; }
        @keyframes zoomIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
</head>
<body>
    <!-- Elementos Globales -->
    <img src="{{ asset('img/banner_UT_blanco.png') }}" class="bg-decor top-left-img" alt="UT Chetumal">
    <img src="{{ asset('img/crm_logo.svg') }}" class="bg-decor top-right-svg" alt="Logo CRM">

    <main class="animated-fade container d-flex justify-content-center">
        @yield('content')
    </main>

    <footer class="position-fixed bottom-0 w-100 pb-3 text-center" style="z-index: 10;">
        <p class="text-white-50 small mb-0">
            © {{ date('Y') }} CRM Nexxus | 
            <a href="#" class="text-white fw-bold text-decoration-none" data-bs-toggle="modal" data-bs-target="#devModal">
                Créditos
            </a>
        </p>
    </footer>

    <!-- Modal de Desarrolladores -->
    <div class="modal fade" id="devModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center pb-5">
                    <h4 class="fw-bold mb-1">CRM Nexxus v1.0</h4>
                    <p class="text-muted small mb-4">Desarrollado por <strong>Alistar</strong></p>
                    <div class="p-3 rounded-3 bg-light mb-3">
                        <p class="mb-0 small">Universidad Tecnológica de Chetumal</p>
                    </div>
                    <p class="small text-muted">Supervisado por: <strong>Maestro Raúl</strong></p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>