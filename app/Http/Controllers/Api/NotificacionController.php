<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Solicitudes;
use App\Models\User;
use App\Mail\RecordatorioRevisionesPendientes;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class NotificacionController extends Controller
{
    // Esta función alimenta los paneles del reloj y sigue intacta
    public function obtenerContadores(Request $request): JsonResponse
    {
        try {
            $totalSolicitudes = Solicitudes::count();
            $solicitudesHoy = Solicitudes::whereDate('created_at', Carbon::today())->count();

            return response()->json([
                'SolicitudesTotal' => $totalSolicitudes,
                'SolicitudesHoy'   => $solicitudesHoy,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al obtener contadores: ' . $e->getMessage()
            ], 500);
        }
    }

    // Tu función de notificación que filtra dinámicamente a los asesores activos
    public function notificar(Request $request): JsonResponse
    {
        try {
            // 1. Obtener el número real de solicitudes pendientes para el cuerpo del correo
            $totalPendientes = Solicitudes::count(); 

            // 2. BUSCAR ASESORES ACTIVOS EN LA BASE DE DATOS
            // Filtramos por rol 'asesor' y que su estado de actividad sea igual a 1 (Activo)
            // Nota: Si la columna no se llama 'status', cámbiala por el nombre correcto (ej. 'activo', 'recibiendo')
            $correos = User::where('rol', 'asesor')
                           ->where('status', 1) 
                           ->pluck('email')
                           ->toArray();

            // 3. Validar si encontramos algún asesor activo disponible
            if (empty($correos)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No hay asesores activos disponibles en este momento para recibir notificaciones.'
                ], 404);
            }

            // 4. Enviar el correo de recordatorio al grupo de asesores activos filtrados
            Mail::to($correos)->send(new RecordatorioRevisionesPendientes($totalPendientes));

            return response()->json([
                'success' => true,
                'message' => 'Correo enviado con éxito a los asesores activos.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Error al procesar el correo: ' . $e->getMessage()
            ], 500);
        }
    }
}