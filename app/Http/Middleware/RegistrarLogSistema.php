<?php

namespace App\Http\Middleware;

use App\Models\LogSistema;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class RegistrarLogSistema
{
    /**
     * Métodos que modifican datos (acciones de auditoría).
     */
    private const METODOS_ESCRITURA = ['POST', 'PUT', 'PATCH', 'DELETE'];

    /**
     * Mapa nombre-de-ruta => texto legible de la acción.
     * Lo que no esté aquí usa una descripción genérica (método + ruta).
     */
    private const DESCRIPCIONES = [
        // Autenticación
        'login'                              => 'Inició sesión',
        'logout'                             => 'Cerró sesión',
        'password.update'                    => 'Restableció su contraseña',

        // Formulario público de solicitudes
        'solicitudes.store'                  => 'Registró una solicitud desde el formulario público',

        // Solicitudes
        'applications.asignar'               => 'Asignó una solicitud a un asesor',
        'applications.update'                => 'Editó una solicitud',
        'applications.destroy'               => 'Eliminó una solicitud',
        'applications.import'                => 'Importó solicitudes desde archivo',

        // Prospectos
        'prospectos.aprobar'                 => 'Aprobó un prospecto (pasó a seguimiento)',
        'prospectos.rechazar'                => 'Rechazó un prospecto',
        'prospectos.marcar-inscrito'         => 'Marcó un prospecto como inscrito',

        // Bitácora
        'bitacora.actualizar'                => 'Actualizó una entrada de bitácora',
        'bitacora.eliminar'                  => 'Eliminó una entrada de bitácora',

        // Asesores
        'advisors.store'                     => 'Creó un asesor',
        'advisors.update'                    => 'Actualizó un asesor',
        'advisors.destroy'                   => 'Eliminó un asesor',
        'advisors.toggle'                    => 'Cambió el estado de un asesor',

        // Catálogos
        'catalogs.store'                     => 'Creó un catálogo',
        'catalogs.update'                    => 'Actualizó un catálogo',
        'catalogs.destroy'                   => 'Eliminó un catálogo',
        'catalogo-opciones.store'            => 'Agregó una opción de catálogo',
        'catalogo-opciones.update'           => 'Actualizó una opción de catálogo',
        'catalogo-opciones.destroy'          => 'Eliminó una opción de catálogo',
        'catalogo-opciones.sincronizar-modalidades' => 'Sincronizó modalidades de una carrera',

        // Ajustes
        'settings.profile'                   => 'Actualizó su perfil',
        'settings.password'                  => 'Actualizó su contraseña',
        'settings.email.verify'              => 'Verificó su cambio de correo',
        'settings.email.resend'              => 'Reenvió el código de verificación de correo',
        'settings.email.cancel'              => 'Canceló su cambio de correo',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            $this->registrar($request, $response);
        } catch (\Throwable $e) {
            // El log nunca debe romper la petición del usuario.
            Log::error('No se pudo registrar el log de sistema: ' . $e->getMessage());
        }

        return $response;
    }

    private function registrar(Request $request, Response $response): void
    {
        // Solo acciones que modifican datos.
        if (!in_array($request->method(), self::METODOS_ESCRITURA, true)) {
            return;
        }

        // Solo acciones que resultaron correctas (evita registrar 403, 422, 500, etc.).
        if ($response->getStatusCode() >= 400) {
            return;
        }

        // Si la respuesta redirige de vuelta con errores de validación, la acción
        // no se aplicó realmente (ej. login fallido, formulario inválido): no se registra.
        if ($this->esRedireccionConErrores($request, $response)) {
            return;
        }

        $ruta = $request->route();
        $nombreRuta = $ruta?->getName();

        // El login solo cuenta si el usuario quedó autenticado. Un intento fallido
        // también responde con un redirect 302, por eso se verifica aquí.
        if ($nombreRuta === 'login' && !Auth::check()) {
            return;
        }

        // Descripción legible: del mapa, o genérica por método + ruta.
        $descripcion = $nombreRuta !== null && isset(self::DESCRIPCIONES[$nombreRuta])
            ? self::DESCRIPCIONES[$nombreRuta]
            : $request->method() . ' ' . $request->path();

        [$modelo, $modeloId] = $this->inferirEntidad($request);

        LogSistema::create([
            'user_id'     => Auth::id(),
            'accion'      => $nombreRuta ?? $request->method(),
            'descripcion' => $descripcion,
            'modelo'      => $modelo,
            'modelo_id'   => $modeloId,
            'metodo'      => $request->method(),
            'ruta'        => '/' . ltrim($request->path(), '/'),
            'ip'          => $request->ip(),
        ]);
    }

    /**
     * Devuelve true si la respuesta es una redirección (3xx) que lleva errores
     * de validación en la sesión, es decir, la acción no se completó.
     */
    private function esRedireccionConErrores(Request $request, Response $response): bool
    {
        $codigo = $response->getStatusCode();
        if ($codigo < 300 || $codigo >= 400) {
            return false; // no es una redirección
        }

        if (!$request->hasSession()) {
            return false;
        }

        $errores = $request->session()->get('errors');

        if ($errores && method_exists($errores, 'any')) {
            return $errores->any();
        }

        return (bool) $errores;
    }

    /**
     * Intenta deducir la entidad afectada a partir de los parámetros de ruta.
     * Es best-effort: si no hay un id claro, queda en null.
     */
    private function inferirEntidad(Request $request): array
    {
        $nombreRuta = $request->route()?->getName() ?? '';

        // Mapa prefijo-de-ruta => nombre de entidad para el log.
        $entidadPorPrefijo = [
            'prospectos'        => 'Prospecto',
            'applications'      => 'Solicitud',
            'advisors'          => 'Asesor',
            'catalogs'          => 'Catálogo',
            'catalogo-opciones' => 'OpcionCatalogo',
            'bitacora'          => 'Bitacora',
        ];

        $modelo = null;
        foreach ($entidadPorPrefijo as $prefijo => $entidad) {
            if (str_starts_with($nombreRuta, $prefijo)) {
                $modelo = $entidad;
                break;
            }
        }

        // Tomamos el primer parámetro de ruta numérico como id de la entidad.
        $modeloId = null;
        foreach ((array) $request->route()?->parameters() as $valor) {
            if (is_numeric($valor)) {
                $modeloId = (int) $valor;
                break;
            }
            if (is_object($valor) && isset($valor->id)) {
                $modeloId = (int) $valor->id;
                break;
            }
        }

        return [$modelo, $modeloId];
    }
}
