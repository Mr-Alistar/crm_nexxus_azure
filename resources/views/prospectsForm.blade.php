<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Formulario de Registro</title>
<link rel="icon" type="image/png" href="{{ asset('img/crm_logo.svg') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary-color: #10b981;
            --primary-hover: #059669;
            --primary-light: rgba(16, 185, 129, 0.08);
            --bg-color: #f3f4f6;
            --card-bg: #ffffff;
            --text-main: #111827;
            --text-muted: #6b7280;
            --border-color: #e5e7eb;
            --input-bg: #ffffff;
        }

        body {
            background-color: var(--bg-color);
            font-family: 'Inter', system-ui, sans-serif;
            color: var(--text-main);
            letter-spacing: -0.01em;
        }

        .page-header {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            padding: 80px 0 150px 0;
            margin-bottom: -100px;
            color: white;
        }

        .page-header .logo-img {
            width: 100px;
            filter: brightness(0) invert(1);
        }

        .btn-light-custom {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            color: var(--text-main);
        }

        .btn-light-custom:hover {
            background-color: var(--bg-color);
            color: var(--text-main);
        }

        .card-custom {
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background-color: var(--card-bg);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
        }

        .form-label-custom {
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--text-main);
            margin-bottom: 0.6rem;
            display: flex;
            align-items: center;
        }

        .form-label-custom i {
            margin-right: 6px;
            font-size: 1rem;
            opacity: 0.8;
        }

        .input-group-custom {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 1.1rem;
            z-index: 10;
        }

        .form-control-custom {
            padding: 14px 16px 14px 45px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            background-color: var(--input-bg);
            font-size: 0.95rem;
            transition: all 0.2s ease-in-out;
        }

        .form-control-custom:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px var(--primary-light);
            outline: none;
        }

        .form-control-readonly {
            background-color: #f8fafc;
            color: var(--text-muted);
            cursor: not-allowed;
        }

        .section-header-custom {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid var(--border-color);
        }

        .section-icon-container {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background-color: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: var(--primary-color);
        }

        .btn-custom {
            padding: 12px 28px;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary-custom {
            background-color: var(--primary-color);
            color: white;
            border: none;
        }

        .btn-primary-custom:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            color: white;
        }

        .btn-back {
            background-color: rgba(255, 255, 255, 0.15);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
            text-decoration: none;
        }

        .success-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(17, 24, 39, 0.55);
            backdrop-filter: blur(2px);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .success-modal-overlay.active {
            display: flex;
        }

        .success-modal-card {
            background: var(--card-bg);
            border-radius: 24px;
            max-width: 420px;
            width: 100%;
            padding: 40px 32px 32px;
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            animation: successPop 0.3s ease;
        }

        @keyframes successPop {
            from { opacity: 0; transform: scale(0.92) translateY(12px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        .success-icon-circle {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            color: var(--primary-color);
            font-size: 2.5rem;
            animation: successIconIn 0.4s ease 0.1s both;
        }

        @keyframes successIconIn {
            from { opacity: 0; transform: scale(0.5); }
            to { opacity: 1; transform: scale(1); }
        }

        .success-modal-card h3 {
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--text-main);
        }

        .success-modal-card p {
            color: var(--text-muted);
            margin-bottom: 28px;
            line-height: 1.5;
            font-size: 0.95rem;
        }
    </style>
</head>

<body>

    <div class="page-header">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ asset('img/logo_nexxus.svg') }}" alt="CRM Nexxus" class="logo-img">
                    <h1 class="m-0">Formulario de prospectos</h1>
                </div>
                <a href="javascript:history.back()" class="btn btn-custom btn-back shadow-sm">
                    <i class="bi bi-arrow-left"></i>Volver
                </a>
            </div>
        </div>
    </div>

    <div class="container py-2">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="card shadow-lg p-5 card-custom">









                    <form id="formNuevoProspecto" onsubmit="agregarProspecto(event)"
                        onreset="setTimeout(generarFecha, 10)">
                        <div class="row g-4">
                            <div class="col-12 section-header-custom">
                                <div class="section-icon-container"><i class="bi bi-person-badge"></i></div>
                                <h5 class="m-0 fw-bold">1. Datos de Identificación</h5>
                            </div>

                            <div class="col-md-3">
                                <label for="nombre" class="form-label-custom">Nombre(s) *</label>
                                <div class="input-group-custom">
                                    <i class="bi bi-type input-icon"></i>
                                    <input type="text" class="form-control form-control-custom" id="nombre"
                                        placeholder="Nombre" required>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label for="apellido1" class="form-label-custom">Apellido 1 *</label>
                                <div class="input-group-custom">
                                    <i class="bi bi-person-vcard input-icon"></i>
                                    <input type="text" class="form-control form-control-custom" id="apellido1"
                                        placeholder="Primer Apellido" required>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label for="apellido2" class="form-label-custom">Apellido 2 (Opcional)</label>
                                <div class="input-group-custom">
                                    <i class="bi bi-person-vcard input-icon"></i>
                                    <input type="text" class="form-control form-control-custom" id="apellido2"
                                        placeholder="Segundo Apellido">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label for="genero" class="form-label-custom">Género *</label>
                                <div class="input-group-custom">
                                    <i class="bi bi-gender-ambiguous input-icon"></i>
                                    <select class="form-select form-control-custom" id="genero" required>
                                        <option value="" disabled selected>Seleccione...</option>
                                        @if (isset($generos))
                                            @foreach ($generos as $opcion)
                                                <option value="{{ $opcion->id }}">{{ $opcion->nombre }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 section-header-custom mt-5">
                                <div class="section-icon-container"><i class="bi bi-telephone-plus"></i></div>
                                <h5 class="m-0 fw-bold">2. Contacto y Procedencia</h5>
                            </div>

                            <div class="col-md-3">
                                <label for="email" class="form-label-custom">Correo Electrónico</label>
                                <div class="input-group-custom">
                                    <i class="bi bi-envelope input-icon"></i>
                                    <input type="email" class="form-control form-control-custom" id="email"
                                        placeholder="correo@ejemplo.com">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label for="telefono" class="form-label-custom">Teléfono Personal</label>
                                <div class="input-group-custom">
                                    <i class="bi bi-phone input-icon"></i>
                                    <input type="tel" class="form-control form-control-custom" id="telefono"
                                        placeholder="10 dígitos">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label for="telReferencia" class="form-label-custom">Número de Referencia</label>
                                <div class="input-group-custom">
                                    <i class="bi bi-telephone-outbound input-icon"></i>
                                    <input type="tel" class="form-control form-control-custom" id="telReferencia"
                                        placeholder="Contacto extra">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label for="tipoZona" class="form-label-custom">Zona de Procedencia *</label>
                                <div class="input-group-custom">
                                    <i class="bi bi-geo-alt input-icon"></i>
                                    <select class="form-select form-control-custom" id="tipoZona" required>
                                        <option value="" disabled selected>Seleccione...</option>
                                        <option value="Ciudad">Zona Urbana (Ciudad)</option>
                                        <option value="Pueblo">Zona Rural (Pueblo)</option>
                                        <option value="Mixto">Extranjero</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 section-header-custom mt-5">
                                <div class="section-icon-container"><i class="bi bi-mortarboard"></i></div>
                                <h5 class="m-0 fw-bold">3. Perfil Académico</h5>
                            </div>

                            <div class="col-md-4">
                                <label for="carrera" class="form-label-custom">Carrera de interés (UT Chetumal)
                                    *</label>
                                <div class="input-group-custom">
                                    <i class="bi bi-book input-icon"></i>
                                    <select class="form-select form-control-custom" id="carrera" name="carrera"
                                        required onchange="cargarModalidades()">
                                        <option value="" disabled selected>Seleccione carrera...</option>
                                        <optgroup label="Ingenierías y Licenciaturas">
                                            @foreach ($carreras as $carrera)
                                                <option value="{{ $carrera->id }}">{{ $carrera->nombre }}</option>
                                            @endforeach
                                        </optgroup>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="modalidad" class="form-label-custom">Modalidad *</label>
                                <div class="input-group-custom">
                                    <i class="bi bi-laptop input-icon"></i>
                                    <select class="form-select form-control-custom" id="modalidad" required disabled>
                                        <option value="" disabled selected>Selecciona primero una carrera</option>
                                    </select>
                                </div>
                                <div id="sinModalidadesAviso" class="text-danger small mt-1" style="display: none;">
                                    Esta carrera no tiene modalidades configuradas. Contacta al administrador.
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="prepa" class="form-label-custom">Preparatoria de procedencia *</label>
                                <div class="input-group-custom">
                                    <i class="bi bi-building input-icon"></i>
                                    <select class="form-select form-control-custom" id="prepa" required
                                        onchange="toggleOtraPrepa()">
                                        <option value="" disabled selected>Seleccione preparatoria...</option>
                                        @if (isset($preparatorias))
                                            @foreach ($preparatorias as $prepa)
                                                <option value="{{ $prepa->id }}">{{ $prepa->nombre }}</option>
                                            @endforeach
                                        @endif
                                        <option value="Otra">Otra...</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="medioEnterado" class="form-label-custom">¿Cómo te enteraste? *</label>
                                <div class="input-group-custom">
                                    <i class="bi bi-megaphone input-icon"></i>
                                    <select class="form-select form-control-custom" id="medioEnterado" required>
                                        <option value="" disabled selected>Seleccione...</option>
                                        <option value="Redes Sociales">Redes Sociales</option>
                                        <option value="Visita a Preparatoria">Visita a Preparatoria</option>
                                        <option value="Recomendación">Recomendación</option>
                                        <option value="Otro">Otro</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 mt-3" id="divOtraPrepa" style="display: none;">
                                <label for="otraPrepa" class="form-label-custom">Especifica tu preparatoria *</label>
                                <div class="input-group-custom">
                                    <i class="bi bi-pencil-square input-icon"></i>
                                    <input type="text" class="form-control form-control-custom" id="otraPrepa"
                                        placeholder="Nombre de la escuela">
                                </div>
                            </div>

                            <div class="col-12 mt-3">
                                <label for="nota" class="form-label-custom"><i
                                        class="bi bi-sticky text-primary-custom"></i>Nota</label>
                                <textarea class="form-control form-control-custom" id="nota" rows="3"
                                    placeholder="Observaciones adicionales..." style="padding-left: 16px;"></textarea>
                            </div>

                            <div class="col-12 mt-5 border-top pt-4">
                                <div class="d-flex justify-content-end gap-3">
                                    <button type="reset" class="btn btn-custom btn-light-custom"
                                        onclick="setTimeout(()=> { document.getElementById('divOtraPrepa').style.display = 'none'; resetModalidadUI(); generarFecha(); }, 10)">
                                        <i class="bi bi-trash3"></i>Limpiar
                                    </button>
                                    <button type="submit" class="btn btn-custom btn-primary-custom">
                                        <i class="bi bi-check-circle"></i>Guardar Registro
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="success-modal-overlay" id="successModal" onclick="if (event.target === this) cerrarModalExito()">
        <div class="success-modal-card">
            <div class="success-icon-circle">
                <i class="bi bi-check-lg"></i>
            </div>
            <h3 id="successModalTitulo">¡Solicitud enviada!</h3>
            <p id="successModalMensaje">Tu registro se guardó correctamente. Muy pronto un asesor educativo se pondrá en contacto contigo.</p>
            <button type="button" class="btn btn-custom btn-primary-custom w-100 justify-content-center" onclick="cerrarModalExito()">
                <i class="bi bi-check2"></i>Entendido
            </button>
        </div>
    </div>

    <script>
        function mostrarModalExito(nombre) {
            document.getElementById('successModalTitulo').textContent = nombre ? `¡Gracias, ${nombre}!` : '¡Solicitud enviada!';
            document.getElementById('successModalMensaje').textContent =
                'Tu registro se guardó correctamente. Muy pronto un asesor educativo se pondrá en contacto contigo para darte seguimiento.';
            document.getElementById('successModal').classList.add('active');
        }

        function cerrarModalExito() {
            document.getElementById('successModal').classList.remove('active');
        }

        function generarFecha() {
            const campo = document.getElementById('fechaRegistro');
            if (campo) { // <-- Esta validación evita que el código truene
                const hoy = new Date();
                const opciones = {
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit'
                };
                campo.value = hoy.toLocaleDateString('es-MX', opciones);
            }
        }

        document.addEventListener('DOMContentLoaded', generarFecha);

        function resetModalidadUI() {
            const selectModalidad = document.getElementById('modalidad');
            selectModalidad.innerHTML = '<option value="" disabled selected>Selecciona primero una carrera</option>';
            selectModalidad.disabled = true;
            document.getElementById('sinModalidadesAviso').style.display = 'none';
        }

        async function cargarModalidades() {
            const carreraId = document.getElementById('carrera').value;
            const selectModalidad = document.getElementById('modalidad');
            const aviso = document.getElementById('sinModalidadesAviso');

            selectModalidad.innerHTML = '<option value="" disabled selected>Cargando...</option>';
            selectModalidad.disabled = true;
            aviso.style.display = 'none';

            if (!carreraId) {
                return;
            }

            try {
                const response = await fetch(`{{ route('modalidades.por-carrera') }}?carrera_id=${carreraId}`);
                const modalidades = await response.json();

                if (!Array.isArray(modalidades) || modalidades.length === 0) {
                    selectModalidad.innerHTML = '<option value="" disabled selected>No disponible</option>';
                    aviso.style.display = 'block';
                    return;
                }

                selectModalidad.innerHTML = '<option value="" disabled selected>Seleccione modalidad...</option>' +
                    modalidades.map(m => `<option value="${m.id}">${m.nombre}</option>`).join('');
                selectModalidad.disabled = false;
            } catch (error) {
                selectModalidad.innerHTML = '<option value="" disabled selected>Error al cargar</option>';
                aviso.textContent = 'No se pudieron cargar las modalidades. Intenta de nuevo.';
                aviso.style.display = 'block';
            }
        }

        function toggleOtraPrepa() {
            const selectPrepa = document.getElementById('prepa');
            const divOtraPrepa = document.getElementById('divOtraPrepa');
            const inputOtraPrepa = document.getElementById('otraPrepa');

            if (selectPrepa.value === 'Otra') {
                divOtraPrepa.style.display = 'block';
                inputOtraPrepa.required = true;
            } else {
                divOtraPrepa.style.display = 'none';
                inputOtraPrepa.required = false;
                inputOtraPrepa.value = '';
            }
        }

        async function agregarProspecto(event) {
            event.preventDefault();

            const prepaSeleccionada = document.getElementById('prepa').value;
            const esOtraPrepa = prepaSeleccionada === 'Otra';

            const data = {
                nombre: document.getElementById('nombre').value,
                apellido1: document.getElementById('apellido1').value,
                apellido2: document.getElementById('apellido2').value,
                genero_id: document.getElementById('genero').value,
                email: document.getElementById('email').value,
                telefono: document.getElementById('telefono').value,
                tel_referencia: document.getElementById('telReferencia').value,
                tipo_zona: document.getElementById('tipoZona').value,
                carrera_id: document.getElementById('carrera').value,
                modalidad_id: document.getElementById('modalidad').value,
                preparatoria_id: esOtraPrepa ? null : prepaSeleccionada,
                preparatoria_otro: esOtraPrepa ? document.getElementById('otraPrepa').value : null,
                medio_enterado: document.getElementById('medioEnterado').value,
                nota: document.getElementById('nota').value
            };

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            let response;
            let result;

            try {
                response = await fetch('{{ route('solicitudes.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(data)
                });
            } catch (networkError) {
                // Solo aquí hay error de RED real (sin conexión, CORS, etc.)
                console.error('Error de red:', networkError);
                alert('Sin conexión con el servidor. Revisa tu red e inténtalo de nuevo.');
                return;
            }

            try {
                result = await response.json();
            } catch (parseError) {
                // La respuesta llegó pero no es JSON válido (PHP warnings, debug output, etc.)
                console.error('La respuesta del servidor no es JSON válido. Status:', response.status);
                if (response.ok) {
                    // Si el status es 2xx, el registro probablemente SÍ se guardó
                    alert('✅ Registro guardado, pero hubo un problema al leer la respuesta del servidor.');
                    document.getElementById('formNuevoProspecto').reset();
                    document.getElementById('divOtraPrepa').style.display = 'none';
                } else {
                    alert('Error del servidor (' + response.status + '). Revisa los logs de Laravel.');
                }
                return;
            }

            // Limpiar errores previos
            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            document.querySelectorAll('.mensaje-error-custom').forEach(el => el.remove());

            if (response.ok) {
                const nombre = result.solicitud?.nombre ?? '';
                mostrarModalExito(nombre);
                document.getElementById('formNuevoProspecto').reset();
                document.getElementById('divOtraPrepa').style.display = 'none';
                resetModalidadUI();
                generarFecha();

            } else if (response.status === 422) {
                const errores = result.errors ?? {};
                const mapaIDs = {
                    'tel_referencia': 'telReferencia',
                    'tipo_zona': 'tipoZona',
                    'medio_enterado': 'medioEnterado',
                    'genero_id': 'genero',
                    'carrera_id': 'carrera',
                    'modalidad_id': 'modalidad'
                };

                for (let campo in errores) {
                    let idInput = mapaIDs[campo] || campo;
                    if (campo === 'preparatoria_id' || campo === 'preparatoria_otro') {
                        idInput = document.getElementById('prepa').value === 'Otra' ? 'otraPrepa' : 'prepa';
                    }
                    const input = document.getElementById(idInput);
                    if (input) {
                        input.classList.add('is-invalid');
                        const errorDiv = document.createElement('div');
                        errorDiv.className = 'text-danger mt-1 small mensaje-error-custom px-2';
                        errorDiv.style.fontWeight = '600';
                        errorDiv.innerText = errores[campo][0];
                        input.closest('.input-group-custom').insertAdjacentElement('afterend', errorDiv);
                    }
                }
            } else {
                alert('Error ' + response.status + ': ' + (result.message ?? 'Problema en el servidor.'));
            }
        }
    </script>
</body>

</html>
