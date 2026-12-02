@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <h2 class="fw-bold mb-4">Ajustes</h2>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card card-custom p-4 shadow-sm text-center border-0" style="border-radius: 15px;">
                <div class="profile-img mx-auto mb-3 d-flex align-items-center justify-content-center text-white rounded-circle shadow-sm"
                     style="width: 80px; height: 80px; font-size: 2rem; background-color: var(--crm-principal);">
                    {{ substr(Auth::user()->nombre ?? 'U', 0, 1) }}
                </div>
                <h5 class="fw-bold m-0">{{ Auth::user()->nombre }} {{ Auth::user()->apellido1 }} {{ Auth::user()->apellido2 }}</h5>
                <p class="text-muted small mb-2">{{ Auth::user()->email }}</p>

                <div class="d-flex justify-content-center gap-2 mb-3">
                    <span class="badge rounded-pill text-bg-light border">
                        <i class="bi bi-person-badge me-1"></i>
                        {{ Auth::user()->rol == 'admin' ? 'Administrador' : 'Asesor' }}
                    </span>
                    <span class="badge rounded-pill {{ Auth::user()->status ? 'text-bg-success' : 'text-bg-secondary' }}">
                        {{ Auth::user()->status ? 'Activo' : 'Inactivo' }}
                    </span>
                </div>

                <hr>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100 d-flex align-items-center justify-content-center" style="border-radius: 10px; border-width: 1.5px;">
                        <i class="bi bi-box-arrow-right me-2"></i> Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-8 d-flex flex-column gap-4">
            {{-- Datos personales --}}
            <div class="card card-custom p-4 shadow-sm border-0" style="border-radius: 15px;">
                <h5 class="fw-bold mb-4"><i class="bi bi-person-lines-fill me-2"></i>Mis Datos</h5>

                @if($pendingEmail)
                    <div class="alert alert-warning d-flex justify-content-between align-items-center py-2 mb-4">
                        <div class="small">
                            <i class="bi bi-hourglass-split me-1"></i>
                            Tienes un cambio de correo pendiente a <strong>{{ $pendingEmail }}</strong>.
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-warning fw-bold" onclick="abrirModalVerificacion()">Verificar</button>
                            <form method="POST" action="{{ route('settings.email.cancel') }}" class="m-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-secondary">Cancelar</button>
                            </form>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('settings.profile') }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">NOMBRE</label>
                            <input type="text" name="nombre" class="form-control border-0 bg-light py-2 @error('nombre') is-invalid @enderror"
                                value="{{ old('nombre', Auth::user()->nombre) }}" style="border-radius: 8px;" required>
                            @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">APELLIDO PATERNO</label>
                            <input type="text" name="apellido1" class="form-control border-0 bg-light py-2 @error('apellido1') is-invalid @enderror"
                                value="{{ old('apellido1', Auth::user()->apellido1) }}" style="border-radius: 8px;" required>
                            @error('apellido1')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">APELLIDO MATERNO</label>
                            <input type="text" name="apellido2" class="form-control border-0 bg-light py-2 @error('apellido2') is-invalid @enderror"
                                value="{{ old('apellido2', Auth::user()->apellido2) }}" style="border-radius: 8px;">
                            @error('apellido2')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">CORREO ELECTRÓNICO</label>
                            <input type="email" name="email" class="form-control border-0 bg-light py-2 @error('email') is-invalid @enderror"
                                value="{{ old('email', Auth::user()->email) }}" style="border-radius: 8px;" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <small class="text-muted">Si cambias tu correo, te enviaremos un código para verificar que es tuyo.</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">TELÉFONO</label>
                            <input type="text" name="telefono" class="form-control border-0 bg-light py-2 @error('telefono') is-invalid @enderror"
                                value="{{ old('telefono', Auth::user()->telefono) }}" style="border-radius: 8px;">
                            @error('telefono')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary px-5 shadow-sm" style="background-color: var(--crm-principal); border: none; border-radius: 10px; height: 45px; font-weight: 600;">
                                Guardar Cambios
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Seguridad: cambio de contraseña --}}
            <div class="card card-custom p-4 shadow-sm border-0" style="border-radius: 15px;">
                <h5 class="fw-bold mb-4"><i class="bi bi-shield-lock me-2"></i>Seguridad</h5>
                <form method="POST" action="{{ route('settings.password') }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">CONTRASEÑA ACTUAL</label>
                            <input type="password" name="current_password" class="form-control border-0 bg-light py-2 @error('current_password') is-invalid @enderror"
                                style="border-radius: 8px;" required>
                            @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">NUEVA CONTRASEÑA</label>
                            <input type="password" name="password" class="form-control border-0 bg-light py-2 @error('password') is-invalid @enderror"
                                style="border-radius: 8px;" required minlength="8">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">CONFIRMAR CONTRASEÑA</label>
                            <input type="password" name="password_confirmation" class="form-control border-0 bg-light py-2"
                                style="border-radius: 8px;" required minlength="8">
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary px-5 shadow-sm" style="background-color: var(--crm-principal); border: none; border-radius: 10px; height: 45px; font-weight: 600;">
                                Actualizar Contraseña
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Modal: Verificación de nuevo correo con código OTP --}}
<div class="modal fade" id="modalVerificarCorreo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 15px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold m-0"><i class="bi bi-envelope-check me-2"></i>Verifica tu nuevo correo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-2">
                <p class="text-muted small text-center mb-1">
                    Enviamos un código de 6 dígitos a<br>
                    <strong id="pendingEmailLabel">{{ $pendingEmail }}</strong>
                </p>
                <p class="text-center small mb-3">
                    Expira en: <span id="otpCountdown" class="fw-bold">--:--</span>
                </p>

                <div id="otpErrores"></div>

                <x-otp-input name="email_code" length="6" />

                <button type="button" onclick="verificarCodigoCorreo()" class="btn w-100 mt-4 fw-bold py-2"
                    style="background-color: var(--crm-principal); color: white; border-radius: 8px;" id="btnVerificarOtp">
                    Verificar Código
                </button>

                <div class="text-center mt-3">
                    <button type="button" class="btn btn-link small" onclick="reenviarCodigoCorreo()" id="btnReenviarOtp">
                        ¿No te llegó? Reenviar código
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let otpTimer = null;

    function abrirModalVerificacion() {
        const modalEl = document.getElementById('modalVerificarCorreo');
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
    }

    function iniciarCountdown(expiresAt) {
        if (otpTimer) clearInterval(otpTimer);
        const countdownEl = document.getElementById('otpCountdown');

        otpTimer = setInterval(function () {
            const distance = expiresAt - new Date().getTime();
            if (distance <= 0) {
                clearInterval(otpTimer);
                countdownEl.textContent = 'EXPIRADO';
                return;
            }
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);
            countdownEl.textContent = (minutes < 10 ? '0' : '') + minutes + ':' + (seconds < 10 ? '0' : '') + seconds;
        }, 1000);
    }

    async function verificarCodigoCorreo() {
        const codeValue = document.getElementById('hidden-email_code').value;
        const erroresEl = document.getElementById('otpErrores');
        erroresEl.innerHTML = '';

        if (codeValue.length < 6) {
            erroresEl.innerHTML = '<div class="alert alert-danger p-2 small mb-3">Ingresa los 6 dígitos del código.</div>';
            return;
        }

        const btn = document.getElementById('btnVerificarOtp');
        btn.disabled = true;
        btn.innerHTML = 'Verificando...';

        try {
            const response = await fetch("{{ route('settings.email.verify') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ code: codeValue }),
            });

            const result = await response.json();

            if (result.valid) {
                window.location.reload();
            } else {
                erroresEl.innerHTML = `<div class="alert alert-danger p-2 small mb-3">${result.message}</div>`;
            }
        } catch (e) {
            erroresEl.innerHTML = '<div class="alert alert-danger p-2 small mb-3">Error de conexión. Intenta de nuevo.</div>';
        } finally {
            btn.disabled = false;
            btn.innerHTML = 'Verificar Código';
        }
    }

    async function reenviarCodigoCorreo() {
        const erroresEl = document.getElementById('otpErrores');
        const btn = document.getElementById('btnReenviarOtp');
        btn.disabled = true;

        try {
            const response = await fetch("{{ route('settings.email.resend') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
            });

            const result = await response.json();

            if (result.valid) {
                erroresEl.innerHTML = `<div class="alert alert-success p-2 small mb-3">${result.message}</div>`;
                iniciarCountdown(result.expiresAt);
            } else {
                erroresEl.innerHTML = `<div class="alert alert-danger p-2 small mb-3">${result.message}</div>`;
            }
        } catch (e) {
            erroresEl.innerHTML = '<div class="alert alert-danger p-2 small mb-3">Error de conexión. Intenta de nuevo.</div>';
        } finally {
            btn.disabled = false;
        }
    }

    @if($pendingEmail)
        document.addEventListener('DOMContentLoaded', function () {
            iniciarCountdown({{ $pendingExpiresAt }});
            abrirModalVerificacion();
        });
    @endif
</script>
@endsection
