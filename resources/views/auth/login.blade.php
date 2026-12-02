@extends('layouts.auth')

@section('title', 'Login | CRM')

@push('scripts')
    @vite(['resources/js/auth/auth.js'])
    
    {{-- IMPORTANTE: Puente para que el JS lea los errores que manda Laravel --}}
    @if ($errors->any())
    <script>
        window.laravelErrors = @json($errors->all());
    </script>
    @endif
@endpush

@section('content')
    <div class="animated-fade container d-flex justify-content-center">
        <div class="card auth-card">
            <div class="text-center pt-4 px-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2"
                    style="width: 55px; height: 55px; background-color: rgba(20, 163, 142, 0.1);">
                    <i class="bi bi-person-fill-lock fs-3" style="color: var(--crm-principal);"></i>
                </div>
                <h4 class="fw-bold m-0" style="color: var(--crm-texto-oscuro);">CRM Acceso</h4>
                <p class="text-muted small">Ingresa tus credenciales para continuar</p>
            </div>

            <div class="card-body p-4">
                {{-- NUEVO: Contenedor donde tu JS insertará las alertas --}}
                <div id="container-errores"></div>
            <x-loader-overlay />

                <form method="POST" action="{{ route('login') }}" id="loginForm" >
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Correo Electrónico</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text"><i class="bi bi-envelope text-muted"></i></span>
                            <input id="email" name="email"  class="form-control" value="{{ old('email') }}"
                                placeholder="nombre@empresa.com" autofocus >
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Contraseña</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text"><i class="bi bi-lock text-muted"></i></span>
                            <input type="password" name="password" id="password" class="form-control"
                                placeholder="••••••••">
                            <button class="btn btn-outline-secondary border-start-0" type="button" id="togglePassword">
                                <i class="bi bi-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check text-start">
                            <input type="checkbox" name="remember" class="form-check-input" id="remember"
                                {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label small text-muted" for="remember">
                                Recordar mi sesión
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-crm w-100 shadow-sm mb-3">
                        ENTRAR <i class="bi bi-box-arrow-in-right ms-1"></i>
                    </button>

                    <hr class="my-3 opacity-25">

                    <div class="text-center">
                        <a class="small text-muted" href="{{ route('forgotPassword') }}">
                            ¿Olvidaste tu contraseña?
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection