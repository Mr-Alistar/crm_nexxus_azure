@extends('layouts.auth')

@section('title', 'Recuperar Contraseña')

@push('scripts')
    @vite(['resources/js/auth/auth.js'])

    @if ($errors->any())
        <script>
            window.laravelErrors = @json($errors->all());
        </script>
    @endif
@endpush

@section('content')
    <div class="card auth-card">
        <div class="px-4 pt-5 pb-3 text-center">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                style="width: 55px; height: 55px; background-color: rgba(20, 163, 142, 0.1);">
                <i class="bi bi-envelope-fill fs-3" style="color: var(--crm-principal);"></i>
            </div>
            <h4 class="fw-bold m-0" style="color: var(--crm-texto-oscuro);">¿Olvidaste tu contraseña?</h4>
            <p class="text-muted small m-0 mt-1">Ingresa el correo registrado para enviarte un código de verificación</p>
        </div>

        <div class="px-4 pb-4">
            <div id="container-errores"></div>

            @if ($errors->any())
                <script>
                    window.laravelErrors = @json($errors->all());
                </script>
            @endif

            @if (session('status'))
                <div
                    style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                    {{ session('status') }}
                </div>
            @endif
            <x-loader-overlay />
            <form method="POST" action="{{ route('forgotPassword') }}" id="forgotPasswordForm"  >
                @csrf
                <div class="mb-4">
                    <label class="form-label small fw-bold text-secondary">Correo Electrónico</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="bi bi-envelope text-muted"></i></span>
                        <input name="userEmail" id="userEmail" class="form-control" value="{{ old('email') }}"
                            placeholder="nombre@empresa.com" autofocus>
                    </div>
                </div>

                <button  class="btn btn-crm w-100 shadow-sm mb-2">
                    Enviar código
                </button>

                <hr class="my-3 opacity-25">

                <div class="text-center">
                    <a class="small text-muted" href="{{ route('login') }}">
                        Iniciar sesión
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>

</script>
@endsection
