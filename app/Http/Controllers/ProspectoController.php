<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prospecto;
use App\Models\Alumno;
use Illuminate\Support\Facades\Mail;
use App\Mail\ProspectoSeguimiento;
use App\Mail\ProspectoRechazo;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProspectoController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validar los datos incluyendo los nuevos campos
        $validatedData = $request->validate([
            'nombre'            => 'required|string|max:255',
            'apellido1'         => 'required|string|max:255',
            'apellido2'         => 'nullable|string|max:255',
            'genero_id'         => 'required|exists:generos,id',
            'email'             => 'nullable|email|max:255',
            'telefono'          => 'nullable|string|max:20',
            'tel_referencia'    => 'nullable|string|max:20',
            'tipo_zona'         => 'required|string',
            'carrera_id'        => 'required|exists:carreras,id',
            'preparatoria_id'   => 'nullable|exists:preparatorias,id',
            'preparatoria_otro' => 'required_without:preparatoria_id|nullable|string|max:255',
            'modalidad_id'      => [
                'required', 'exists:modalidades,id',
                function ($attribute, $value, $fail) use ($request) {
                    $valido = DB::table('carrera_modalidad_disponible')
                        ->where('carrera_opcion_id', $request->input('carrera_id'))
                        ->where('modalidad_opcion_id', $value)
                        ->exists();
                    if (!$valido) {
                        $fail('Esa modalidad no está disponible para la carrera seleccionada.');
                    }
                },
            ],
            'medio_enterado'    => 'required|string|max:255',
            'status'            => 'required|string',
            'nota'              => 'nullable|string',
        ], [
            // Mensajes personalizados en español
            'nombre.required'         => 'El nombre es obligatorio.',
            'apellido1.required'      => 'El primer apellido es obligatorio.',
            'genero_id.required'      => 'Debes seleccionar un género.',
            'email.email'             => 'El formato del correo no es válido.',
            'tipo_zona.required'      => 'Debes seleccionar una zona de procedencia.',
            'carrera_id.required'     => 'La carrera de interés es obligatoria.',
            'preparatoria_otro.required_without' => 'La preparatoria de procedencia es obligatoria.',
            'medio_enterado.required' => 'Debes indicarnos cómo te enteraste de nosotros.',
            'status.required'         => 'El estado es obligatorio.',
        ]);

        // 2. Guardar en la base de datos
        $prospecto = Prospecto::create($validatedData);

        // 3. Devolver respuesta JSON para el Fetch de JS
        return response()->json([
            'success' => true,
            'message' => '¡Registro exitoso!',
            'prospecto' => $prospecto
        ], 201);
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        // Alcance base: admin ve todo; asesor solo lo suyo.
        $base = Prospecto::query();
        if ($user->rol !== 'admin') {
            $base->where('id_asesor', $user->id);
        }

        // Conteos por status (una sola consulta agregada, sin traer filas).
        $contadores = (clone $base)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Consulta de la lista, con filtros de pantalla aplicados en el servidor.
        $query = (clone $base)->with([
            'generoOpcion',
            'carreraOpcion',
            'preparatoriaOpcion',
            'modalidadOpcion',
            'asesor',
            'ultimaBitacora',
        ]);

        // Filtro por estado.
        $status = $request->query('status');
        if ($status && $status !== 'todos') {
            $query->where('status', $status);
        }

        // Búsqueda por nombre, apellidos o correo.
        if ($q = trim((string) $request->query('q'))) {
            $query->where(function ($w) use ($q) {
                $w->where('nombre', 'like', "%{$q}%")
                    ->orWhere('apellido1', 'like', "%{$q}%")
                    ->orWhere('apellido2', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }

        // Filtro por urgencia (según días desde el registro, igual que el color de la tarjeta).
        switch ($request->query('urgencia')) {
            case 'verde':     // 0-3 días
                $query->where('created_at', '>=', now()->subDays(3));
                break;
            case 'amarillo':  // 4-9 días
                $query->whereBetween('created_at', [now()->subDays(9), now()->subDays(3)]);
                break;
            case 'rojo':      // 10+ días
                $query->where('created_at', '<', now()->subDays(9));
                break;
        }

        $prospectos = $query->latest()->paginate(12)->withQueryString();

        return view('prospects', compact('prospectos', 'contadores'));
    }

    private function autorizarAcceso(Prospecto $prospecto): void
    {
        if (Auth::user()->rol !== 'admin' && $prospecto->id_asesor !== Auth::id()) {
            abort(403, 'No tienes permiso para modificar este prospecto.');
        }
    }

    public function reasignarAsesor(Request $request, $id)
    {
        $validated = $request->validate([
            'asesor_id' => ['required', 'integer', 'exists:users,id'],
        ], [
            'asesor_id.required' => 'Selecciona un asesor.',
            'asesor_id.exists' => 'El asesor seleccionado ya no existe.',
        ]);

        return DB::transaction(function () use ($id, $validated) {
            $prospecto = Prospecto::query()->lockForUpdate()->findOrFail($id);

            if ((int) $prospecto->id_asesor === (int) $validated['asesor_id']) {
                return response()->json([
                    'success' => false,
                    'message' => 'El prospecto ya está asignado a ese asesor. Selecciona otro.',
                ], 422);
            }

            $asesor = User::query()
                ->whereKey($validated['asesor_id'])
                ->where('rol', 'asesor')
                ->where('status', true)
                ->whereHas('especialidades', fn ($query) => $query->where('carreras.id', $prospecto->carrera_id))
                ->first();

            if (!$asesor) {
                return response()->json([
                    'success' => false,
                    'message' => 'El asesor debe estar activo y contar con la especialidad requerida.',
                ], 422);
            }

            $prospecto->update(['id_asesor' => $asesor->id]);

            return response()->json([
                'success' => true,
                'message' => 'El prospecto fue reasignado correctamente.',
                'asesor' => [
                    'id' => $asesor->id,
                    'nombre' => trim($asesor->nombre . ' ' . $asesor->apellido1),
                ],
            ]);
        });
    }

    public function aprobar($id)
    {
        $prospecto = Prospecto::findOrFail($id);
        $this->autorizarAcceso($prospecto);

        try {
            $prospecto->update(['status' => 'en-seguimiento']);

            if ($prospecto->email) {
                Mail::to($prospecto->email)->send(new ProspectoSeguimiento($prospecto));
            }

            return response()->json(['success' => true, 'message' => 'Prospecto avanzado a seguimiento y correo enviado.']);
        } catch (\Exception $e) {
            // Si algo falla, atrapamos el error y lo enviamos al frontend
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function rechazar($id)
    {
        $prospecto = Prospecto::findOrFail($id);
        $this->autorizarAcceso($prospecto);

        try {
            if ($prospecto->email) {
                Mail::to($prospecto->email)->send(new ProspectoRechazo($prospecto));
            }

            $prospecto->update(['status' => 'rechazado']);

            return response()->json(['success' => true, 'message' => 'Prospecto rechazado.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function marcarInscrito($id)
    {
        $prospecto = Prospecto::findOrFail($id);
        $this->autorizarAcceso($prospecto);

        try {
            $alumno = DB::transaction(function () use ($prospecto) {
                // Marca el prospecto como inscrito (se conserva en Prospectos como histórico).
                $prospecto->update(['status' => 'inscrito']);

                // Al inscribirse "pasa" a la tabla de alumnos. Si ya existe un alumno
                // para este prospecto (p. ej. se presionó dos veces), no se duplica.
                return Alumno::firstOrCreate(
                    ['prospecto_id' => $prospecto->id],
                    [
                        'matricula'         => $this->generarMatricula(),
                        'nombre'            => $prospecto->nombre,
                        'apellido1'         => $prospecto->apellido1,
                        'apellido2'         => $prospecto->apellido2,
                        'email'             => $prospecto->email,
                        'telefono'          => $prospecto->telefono,
                        'tel_referencia'    => $prospecto->tel_referencia,
                        'tipo_zona'         => $prospecto->tipo_zona,
                        'genero_id'         => $prospecto->genero_id,
                        'carrera_id'        => $prospecto->carrera_id,
                        'preparatoria_id'   => $prospecto->preparatoria_id,
                        'preparatoria_otro' => $prospecto->preparatoria_otro,
                        'modalidad_id'      => $prospecto->modalidad_id,
                        'id_asesor'         => $prospecto->id_asesor,
                        'fecha_inscripcion' => now()->toDateString(),
                        'nota'              => $prospecto->nota,
                    ]
                );
            });

            return response()->json([
                'success'   => true,
                'message'   => 'Prospecto inscrito. Se agregó a Alumnos con matrícula ' . $alumno->matricula . '.',
                'matricula' => $alumno->matricula,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Genera una matrícula única con el formato AÑO + consecutivo (ej. 20260001).
     * Reintenta si por concurrencia la matrícula ya existe.
     */
    private function generarMatricula(): string
    {
        $anio = now()->format('Y');
        $secuencia = Alumno::whereYear('fecha_inscripcion', $anio)->count() + 1;

        do {
            $matricula = $anio . str_pad((string) $secuencia, 4, '0', STR_PAD_LEFT);
            $secuencia++;
        } while (Alumno::where('matricula', $matricula)->exists());

        return $matricula;
    }

    public function enviarCorreoCustom(Request $request)
    {
        try {
            // Validamos que vengan los datos
            $request->validate([
                'email' => 'required|email',
                'asunto' => 'required|string',
                'mensaje' => 'required|string',
            ]);

            // Seguridad: solo se puede enviar a un prospecto existente, y un
            // asesor únicamente a los suyos (evita usar el endpoint para spam).
            $prospecto = Prospecto::whereRaw('LOWER(TRIM(email)) = ?', [trim(strtolower($request->email))])->first();

            if (!$prospecto) {
                return response()->json(['success' => false, 'error' => 'No existe un prospecto con ese correo.'], 404);
            }

            $this->autorizarAcceso($prospecto);

            $emailDestino = $request->email;
            $asunto = $request->asunto;
            $mensajeCuerpo = $request->mensaje;

            // Enviamos un correo de texto plano rápido con Mail::raw
            Mail::raw($mensajeCuerpo, function ($message) use ($emailDestino, $asunto) {
                $message->to($emailDestino)
                    ->subject($asunto);
            });

            return response()->json(['success' => true, 'message' => 'Correo enviado exitosamente.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            // Buscamos específicamente en la tabla solicitudes
            $solicitud = \App\Models\Solicitudes::where('id', $id)->first();

            if (!$solicitud) {
                return response()->json(['success' => false, 'error' => 'Registro no encontrado'], 404);
            }

            $solicitud->delete();

            return response()->json(['success' => true, 'message' => 'Eliminado con éxito']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}
