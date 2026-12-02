@extends('layouts.auth')

@section('title', 'Restablecer Contraseña | CRM')

@section('content')
<div class="animated-fade container d-flex justify-content-center">
    <div class="card auth-card">
        <div class="text-center pt-4 px-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2"
                style="width: 55px; height: 55px; background-color: rgba(20, 163, 142, 0.1);">
                <i class="bi bi-person-fill-lock fs-3" style="color: var(--crm-principal);"></i>
            </div>
            <h4 class="fw-bold m-0" style="color: var(--crm-texto-oscuro);">Restablecer Contraseña</h4>
            <p class="text-muted small">Sigue los pasos para recuperar tu cuenta</p>
        </div>

        <div class="card-body p-4">
            <div class="alert alert-info py-2">
                <small>El código expira en: <span id="countdown" class="fw-bold">--:--</span></small>
            </div>

            <div id="container-errores"></div>

            <form action="{{ route('password.update') }}" method="POST" id="form-reset">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">

                {{-- PASO 1: Introducir Token --}}
                <div id="step-token">
                    <label class="text-muted small d-block mb-3 text-center">Introduce el código de 8 dígitos</label>
                    <x-otp-input name="token" length="8" />
                    
                    <button type="button" onclick="showPasswordStep()" class="btn w-100 mt-4 fw-bold py-2" 
                        style="background-color: var(--crm-principal); color: white; border-radius: 8px;">
                        Validar Código
                    </button>
                </div>

                {{-- PASO 2: Nueva Contraseña (Oculto al inicio) --}}
                <div id="step-password" style="display: none;">
                    <div class="mb-3">
                        <label class="small text-muted">Nueva Contraseña</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <div class="mb-4">
                        <label class="small text-muted">Confirmar Contraseña</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn w-100 fw-bold py-2" 
                        style="background-color: var(--crm-principal); color: white; border-radius: 8px;">
                        Actualizar Contraseña
                    </button>
                    
 
                </div>
            </form>
             <hr class="my-3 opacity-25">

                <div class="text-center">
                    <a class="small text-muted" href="{{ route('login') }}">
                        Iniciar sesión
                    </a>
                </div>
        </div>
    </div>
</div>

<script>
    // Lógica para cambiar de vista
async function showPasswordStep() {
    const tokenValue = document.getElementById('hidden-token').value;
    const emailValue = document.querySelector('input[name="email"]').value;
    const containerErrores = document.getElementById('container-errores');

    if(tokenValue.length < 8) {
        containerErrores.innerHTML = '<div class="alert alert-danger p-2 small">Ingresa los 8 dígitos.</div>';
        return;
    }

    // Bloquear botón para evitar múltiples clics
    const btn = event.target;
    btn.disabled = true;
    btn.innerHTML = 'Verificando...';

    try {
        const response = await fetch("{{ route('password.verify.token') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            },
            body: JSON.stringify({ token: tokenValue, email: emailValue })
        });

        const result = await response.json();

        if (result.valid) {
            // Todo bien, pasamos al siguiente paso
            document.getElementById('step-token').style.display = 'none';
            document.getElementById('step-password').style.display = 'block';
            containerErrores.innerHTML = ''; 
        } else {
            // Error desde el servidor
            containerErrores.innerHTML = `<div class="alert alert-danger p-2 small">${result.message}</div>`;
        }
    } catch (error) {
        containerErrores.innerHTML = '<div class="alert alert-danger p-2 small">Error de conexión. Intenta de nuevo.</div>';
    } finally {
        btn.disabled = false;
        btn.innerHTML = 'Validar Código';
    }
}
    function backToToken() {
        document.getElementById('step-token').style.display = 'block';
        document.getElementById('step-password').style.display = 'none';
    }

    // Cronómetro (Tu lógica original)
    const expiresAt = {{ $expiresAt }};
    const timer = setInterval(function() {
        const now = new Date().getTime();
        const distance = expiresAt - now;

        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        document.getElementById("countdown").innerHTML = 
            (minutes < 10 ? "0" : "") + minutes + ":" + (seconds < 10 ? "0" : "") + seconds;

        if (distance < 0) {
            clearInterval(timer);
            document.getElementById("countdown").innerHTML = "EXPIRADO";
            alert("El tiempo ha terminado. Por favor, solicita un nuevo código.");
            window.location.href = "{{ route('forgotPassword') }}";
        }
    }, 1000);
</script>
@endsection