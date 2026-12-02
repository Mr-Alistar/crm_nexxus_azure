<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Solicitudes;
use App\Models\Prospecto;
use App\Models\User;
use App\Models\Genero;
use App\Models\Preparatoria;
use App\Models\Carrera;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\ProspectoAsesorAsignado;
use PhpOffice\PhpSpreadsheet\IOFactory;

class SolicitudesController extends Controller
{
    public function showForm()
    {
        $generos = Genero::orderBy('nombre')->get();
        $preparatorias = Preparatoria::orderBy('nombre')->get();
        $carreras = Carrera::orderBy('nombre')->get();

        return view('prospectsForm', compact('generos', 'preparatorias', 'carreras'));
    }

    /**
     * Endpoint público: modalidades disponibles para una carrera dada,
     * usado por el select dinámico del formulario público.
     */
    public function modalidadesPorCarrera(Request $request)
    {
        $carrera = Carrera::find($request->query('carrera_id'));

        return response()->json($carrera?->modalidadesDisponibles ?? []);
    }

    public function store(Request $request)
    {
        // 1. Validación estándar de campos obligatorios y formatos
        $validated = $request->validate([
            'nombre'            => 'required|string|max:255',
            'apellido1'         => 'required|string|max:255',
            'apellido2'         => 'nullable|string|max:255',
            'genero_id'         => 'required|exists:generos,id',
            'email'             => 'nullable|email',
            'telefono'          => 'nullable|string|max:20',
            'tel_referencia'    => 'nullable|string|max:20',
            'tipo_zona'         => 'required',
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
            'medio_enterado'    => 'required',
            'nota'              => 'nullable|string'
        ]);

        // 2. Validación ANTIDUPLICADOS (Reutilizando el método robusto whereRaw)
        if ($this->esDuplicado($validated)) {
            return response()->json([
                'message' => 'Registro duplicado detectado.',
                'errors' => [
                    'nombre' => ['Ya cuentas con una solicitud o registro activo en nuestro sistema con estos datos.']
                ]
            ], 422);
        }

        // 3. Si pasa el filtro, se guarda en la tabla de solicitudes
        Solicitudes::create($validated);

        return response()->json([
            'success' => true,
            'message' => '¡Tu solicitud ha sido registrada con éxito!'
        ], 200)->header('Content-Type', 'application/json');
    }

    public function index(Request $request)
    {
        // Contamos para el badge superior (total real, no solo la página actual)
        $totalInteresados = Solicitudes::count();

        $query = Solicitudes::with(['generoOpcion', 'carreraOpcion', 'preparatoriaOpcion', 'modalidadOpcion']);

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($builder) use ($search) {
                $like = "%{$search}%";

                $builder->where('nombre', 'like', $like)
                    ->orWhere('apellido1', 'like', $like)
                    ->orWhere('apellido2', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('telefono', 'like', $like)
                    ->orWhere('tel_referencia', 'like', $like)
                    ->orWhere('preparatoria_otro', 'like', $like)
                    ->orWhere('medio_enterado', 'like', $like)
                    ->orWhereHas('carreraOpcion', fn ($relation) => $relation->where('nombre', 'like', $like))
                    ->orWhereHas('preparatoriaOpcion', fn ($relation) => $relation->where('nombre', 'like', $like))
                    ->orWhereHas('modalidadOpcion', fn ($relation) => $relation->where('nombre', 'like', $like));
            });
        }

        $prospectos = $query->orderBy('created_at', 'desc')->paginate(8)->withQueryString();

        // Traer los asesores para el modal
        $asesores = User::where('rol', 'asesor')->where('status', true)->get();

        // 4. Catálogos para el modal de edición
        $generos = Genero::orderBy('nombre')->get();
        $carreras = Carrera::orderBy('nombre')->get();
        $preparatorias = Preparatoria::orderBy('nombre')->get();

        // 5. IMPORTANTE: El compact debe llevar 'prospectos'
        return view('applications', compact(
            'prospectos', 'totalInteresados', 'asesores',
            'generos', 'carreras', 'preparatorias'
        ));
    }

    /**
     * Actualiza una solicitud existente desde el modal de edición de /applications.
     */
    public function update(Request $request, $id)
    {
        $solicitud = Solicitudes::findOrFail($id);

        $validated = $request->validate([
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
            'nota'              => 'nullable|string',
        ], [
            'nombre.required'     => 'El nombre es obligatorio.',
            'apellido1.required'  => 'El primer apellido es obligatorio.',
            'genero_id.required'  => 'Debes seleccionar un género.',
            'email.email'         => 'El formato del correo no es válido.',
            'tipo_zona.required'  => 'Debes seleccionar una zona de procedencia.',
            'carrera_id.required' => 'La carrera de interés es obligatoria.',
            'modalidad_id.required' => 'Debes seleccionar una modalidad.',
            'medio_enterado.required' => 'Debes indicar el medio de enterado.',
        ]);

        // Si se eligió una preparatoria del catálogo, se descarta el texto libre.
        if (!empty($validated['preparatoria_id'])) {
            $validated['preparatoria_otro'] = null;
        }

        $solicitud->update($validated);

        return redirect()->route('applications')->with('success', 'Solicitud actualizada correctamente.');
    }

    public function destroy($id)
    {
        try {
            $solicitud = Solicitudes::findOrFail($id);
            $solicitud->delete();
            return redirect()->route('applications')->with('success', 'Solicitud eliminada correctamente.');
        } catch (\Exception $e) {
            return response()->json(['error' => 'No se pudo eliminar la solicitud.'], 500);
        }
    }

    public function asignar(Request $request, $id)
    {
        // 1. Validamos que el ID del asesor llegue correctamente
        $request->validate([
            'asesor_id' => 'required|exists:users,id'
        ]);

        try {
            // Usamos una transacción para que si algo falla, no se borre la solicitud sin haberse creado el prospecto
            $prospecto = DB::transaction(function () use ($request, $id) {

                // 2. Buscamos la solicitud original
                $solicitud = Solicitudes::findOrFail($id);

                // 3. Creamos el registro en la tabla 'prospectos'
                $prospecto = new Prospecto();

                // Copiamos los datos
                $prospecto->fill($solicitud->toArray());

                // 4. Asignamos el asesor y el estatus
                $prospecto->id_asesor = $request->asesor_id;
                $prospecto->save();

                // 5. Una vez creado el prospecto, eliminamos la solicitud original
                $solicitud->delete();

                return $prospecto;
            });

            // 6. Avisamos al solicitante quién le dará seguimiento.
            if ($prospecto->email) {
                try {
                    Mail::to($prospecto->email)->send(new ProspectoAsesorAsignado($prospecto->load('asesor')));
                } catch (\Exception $e) {
                    Log::error('No se pudo enviar el correo de asesor asignado: ' . $e->getMessage());
                }
            }

            return redirect()->route('applications')->with('success', 'Solicitud asignada exitosamente.');
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Error al asignar: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * [NUEVO]: Procesa la Auto-Asignación masiva de las solicitudes pendientes.
     * Reparte equitativamente entre asesores activos con la especialidad correspondiente
     * y retorna el resumen de asignados por asesor y la lista de excepciones (no asignados).
     */
    public function autoAsignar()
    {
        try {
            $solicitudes = Solicitudes::with('carreraOpcion')->orderBy('id', 'asc')->get();

            if ($solicitudes->isEmpty()) {
                return response()->json([
                    'success'            => true,
                    'total_procesados'   => 0,
                    'total_asignados'    => 0,
                    'total_no_asignados' => 0,
                    'distribucion'       => [],
                    'no_asignados'       => [],
                    'ids_asignados'      => [],
                ]);
            }

            // Traemos asesores activos con sus especialidades y su conteo actual de prospectos
            $asesoresActivos = User::where('rol', 'asesor')
                ->where('status', true)
                ->with('especialidades')
                ->withCount('prospectos')
                ->get();

            $cargaPorAsesor = [];
            foreach ($asesoresActivos as $asesor) {
                $cargaPorAsesor[$asesor->id] = $asesor->prospectos_count ?? 0;
            }

            $agrupadosPorAsesor = [];
            $noAsignados = [];
            $idsSolicitudesAsignadas = [];

            DB::beginTransaction();

            foreach ($solicitudes as $solicitud) {
                $nombreAspirante = trim(
                    ($solicitud->nombre ?? '') . ' ' .
                    ($solicitud->apellido1 ?? '') . ' ' .
                    ($solicitud->apellido2 ?? '')
                );
                $nombreCarrera = $solicitud->carrera ?? 'Sin carrera especificada';

                // Filtramos asesores activos que tengan la carrera de la solicitud en su relación especialidades
                $candidatos = $asesoresActivos->filter(function (User $asesor) use ($solicitud) {
                    return $solicitud->carrera_id !== null
                        && $asesor->especialidades->contains('id', $solicitud->carrera_id);
                })->values();

                // Si no hay ningún asesor activo con esa especialidad -> Va a Excepciones
                if ($candidatos->isEmpty()) {
                    $noAsignados[] = [
                        'id'      => $solicitud->id,
                        'nombre'  => $nombreAspirante,
                        'carrera' => $nombreCarrera,
                    ];
                    continue;
                }

                // Seleccionamos al asesor compatible con menor carga de trabajo actual
                $asesorElegido = $candidatos->sortBy(function (User $asesor) use ($cargaPorAsesor) {
                    return $cargaPorAsesor[$asesor->id] ?? 0;
                })->first();

                $idSolicitudOriginal = $solicitud->id;

                // Convertimos la solicitud en prospecto (igual que en el método asignar)
                $prospecto = new Prospecto();
                $prospecto->fill($solicitud->toArray());
                $prospecto->id_asesor = $asesorElegido->id;
                $prospecto->save();

                $solicitud->delete();

                $cargaPorAsesor[$asesorElegido->id] = ($cargaPorAsesor[$asesorElegido->id] ?? 0) + 1;
                $idsSolicitudesAsignadas[] = $idSolicitudOriginal;

                $idAsesor = $asesorElegido->id;
                if (!isset($agrupadosPorAsesor[$idAsesor])) {
                    $nombreAsesor = trim(
                        ($asesorElegido->nombre ?? '') . ' ' .
                        ($asesorElegido->apellido1 ?? '') . ' ' .
                        ($asesorElegido->apellido2 ?? '')
                    );
                    $agrupadosPorAsesor[$idAsesor] = [
                        'asesor_id'     => $idAsesor,
                        'asesor_nombre' => $nombreAsesor ?: ('Asesor #' . $idAsesor),
                        'aspirantes'    => [],
                    ];
                }

                $agrupadosPorAsesor[$idAsesor]['aspirantes'][] = [
                    'id'      => $idSolicitudOriginal,
                    'nombre'  => $nombreAspirante,
                    'carrera' => $nombreCarrera,
                ];
            }

            DB::commit();

            return response()->json([
                'success'            => true,
                'total_procesados'   => $solicitudes->count(),
                'total_asignados'    => count($idsSolicitudesAsignadas),
                'total_no_asignados' => count($noAsignados),
                'distribucion'       => array_values($agrupadosPorAsesor),
                'no_asignados'       => $noAsignados,
                'ids_asignados'      => $idsSolicitudesAsignadas,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al procesar la autoasignación: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function import(Request $request)
    {
        // 1. Validación de formato y extensión en el Backend
        $request->validate([
            'archivo' => 'required|file|mimes:xlsx,xls,csv|max:5120'
        ], [
            'archivo.required' => 'Debes seleccionar un archivo.',
            'archivo.mimes' => 'El archivo debe ser un Excel (.xlsx, .xls) o CSV (.csv).',
            'archivo.max' => 'El archivo no debe pesar más de 5MB.'
        ]);

        $file      = $request->file('archivo');
        $extension = strtolower($file->getClientOriginalExtension());
        $insertados = 0;
        $omitidosDuplicados = 0;
        $omitidosSinCatalogo = 0;

        // 2. Estructura ESTRICTA requerida
        $columnasRequeridas = [
            'nombre',
            'apellido1',
            'apellido2',
            'genero',
            'email',
            'telefono',
            'tel_referencia',
            'tipo_zona',
            'carrera',
            'preparatoria',
            'medio_enterado',
            'nota'
        ];

        // Mapas texto->id de catálogo, construidos una sola vez para no consultar la BD por cada fila
        $generoMap = $this->buildCatalogoMap(Genero::class);
        $carreraMap = $this->buildCatalogoMap(Carrera::class);
        $prepaMap = $this->buildCatalogoMap(Preparatoria::class);
        $sinonimosGenero = ['masculino' => 'hombre', 'femenino' => 'mujer'];

        $resolverFila = function (array $filtrado) use ($generoMap, $carreraMap, $prepaMap, $sinonimosGenero) {
            $generoKey = strtolower(trim((string) ($filtrado['genero'] ?? '')));
            $generoKey = $sinonimosGenero[$generoKey] ?? $generoKey;
            $generoId = $generoMap[$generoKey] ?? null;

            $carreraKey = strtolower(trim((string) ($filtrado['carrera'] ?? '')));
            $carreraId = $carreraMap[$carreraKey] ?? null;

            $prepaTexto = trim((string) ($filtrado['preparatoria'] ?? ''));
            $prepaKey = strtolower($prepaTexto);
            $prepaId = $prepaMap[$prepaKey] ?? null;

            if (!$generoId || !$carreraId) {
                return null;
            }

            unset($filtrado['genero'], $filtrado['carrera'], $filtrado['preparatoria']);

            $filtrado['genero_id'] = $generoId;
            $filtrado['carrera_id'] = $carreraId;
            $filtrado['preparatoria_id'] = $prepaId;
            $filtrado['preparatoria_otro'] = $prepaId ? null : ($prepaTexto ?: null);

            return $filtrado;
        };

        try {
            if ($extension === 'csv') {
                // ── Leer CSV nativo ──
                $handle = fopen($file->getRealPath(), 'r');
                $headers = null;

                while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                    if ($headers === null) {
                        $headers = array_map(fn($h) => strtolower(trim($h)), $row);
                        $faltantes = array_diff($columnasRequeridas, $headers);
                        if (!empty($faltantes)) {
                            fclose($handle);
                            return redirect()->route('applications')
                                ->with('error', 'Estructura incorrecta. Faltan las columnas: ' . implode(', ', $faltantes));
                        }
                        continue;
                    }

                    if (count($headers) !== count($row)) continue;

                    $data = array_combine($headers, $row);
                    if (empty(trim($data['nombre'] ?? ''))) continue;

                    $filtrado = array_intersect_key($data, array_flip($columnasRequeridas));

                    // Verificación a prueba de fallos
                    if ($this->esDuplicado($filtrado)) {
                        $omitidosDuplicados++;
                        continue;
                    }

                    $resuelto = $resolverFila($filtrado);
                    if ($resuelto === null) {
                        $omitidosSinCatalogo++;
                        continue;
                    }

                    Solicitudes::create($resuelto);
                    $insertados++;
                }
                fclose($handle);
            } else {
                // ── Leer XLSX / XLS con PhpSpreadsheet ──
                $spreadsheet = IOFactory::load($file->getRealPath());
                $sheet       = $spreadsheet->getActiveSheet();
                $rows        = $sheet->toArray(null, true, true, false);

                $headers = null;

                foreach ($rows as $row) {
                    if (empty(array_filter($row, fn($v) => $v !== null && $v !== ''))) continue;

                    if ($headers === null) {
                        $headers = array_map(fn($h) => strtolower(trim((string) $h)), $row);
                        $faltantes = array_diff($columnasRequeridas, $headers);
                        if (!empty($faltantes)) {
                            return redirect()->route('applications')
                                ->with('error', 'Estructura incorrecta. Faltan las columnas: ' . implode(', ', $faltantes));
                        }
                        continue;
                    }

                    if (count($headers) !== count($row)) continue;

                    $data = array_combine($headers, $row);
                    if (empty(trim((string)($data['nombre'] ?? '')))) continue;

                    $filtrado = array_intersect_key($data, array_flip($columnasRequeridas));

                    // Verificación a prueba de fallos
                    if ($this->esDuplicado($filtrado)) {
                        $omitidosDuplicados++;
                        continue;
                    }

                    $resuelto = $resolverFila($filtrado);
                    if ($resuelto === null) {
                        $omitidosSinCatalogo++;
                        continue;
                    }

                    Solicitudes::create($resuelto);
                    $insertados++;
                }
            }
        } catch (\Exception $e) {
            return redirect()->route('applications')
                ->with('error', 'Error al procesar el archivo. Verifica que no esté corrupto. Detalle: ' . $e->getMessage());
        }

        $mensaje = "Importación completada: {$insertados} solicitudes nuevas registradas.";
        if ($omitidosDuplicados > 0) {
            $mensaje .= " Se omitieron {$omitidosDuplicados} registros duplicados.";
        }
        if ($omitidosSinCatalogo > 0) {
            $mensaje .= " Se omitieron {$omitidosSinCatalogo} registros por tener género o carrera que no coinciden con ningún valor del catálogo.";
        }

        return redirect()->route('applications')->with('success', $mensaje);
    }

    /**
     * Mapa [nombre normalizado -> id] de las opciones activas de un catálogo,
     * para resolver texto plano (ej. de un import) a su id real.
     */
    private function buildCatalogoMap(string $modeloClase): array
    {
        return $modeloClase::query()
            ->get(['id', 'nombre'])
            ->mapWithKeys(fn ($opcion) => [strtolower(trim($opcion->nombre)) => $opcion->id])
            ->all();
    }

    /**
     * Verifica si el registro ya existe limpiando espacios y mayúsculas/minúsculas.
     */
    private function esDuplicado(array $data): bool
    {
        // 1. Limpiamos y estandarizamos la data entrante del Excel
        $email = trim(strtolower((string)($data['email'] ?? '')));
        $nombre = trim(strtolower((string)($data['nombre'] ?? '')));
        $apellido1 = trim(strtolower((string)($data['apellido1'] ?? '')));
        $apellido2 = trim(strtolower((string)($data['apellido2'] ?? '')));

        // 2. Verificación por Email (Si el campo no está vacío)
        if (!empty($email)) {
            $existeEmailSol = Solicitudes::whereRaw('LOWER(TRIM(email)) = ?', [$email])->exists();
            $existeEmailPros = Prospecto::whereRaw('LOWER(TRIM(email)) = ?', [$email])->exists();

            if ($existeEmailSol || $existeEmailPros) {
                return true;
            }
        }

        // 3. Verificación por Nombre Completo (si falla la de correo o no hay correo)
        if (!empty($nombre) && !empty($apellido1)) {

            // Verificamos en Solicitudes
            $existeNombreSol = Solicitudes::whereRaw('LOWER(TRIM(nombre)) = ?', [$nombre])
                ->whereRaw('LOWER(TRIM(apellido1)) = ?', [$apellido1])
                ->where(function ($query) use ($apellido2) {
                    if (empty($apellido2)) {
                        $query->whereNull('apellido2')
                            ->orWhere('apellido2', '=', '')
                            ->orWhereRaw('TRIM(apellido2) = ""');
                    } else {
                        $query->whereRaw('LOWER(TRIM(apellido2)) = ?', [$apellido2]);
                    }
                })->exists();

            // Verificamos en Prospectos
            $existeNombrePros = Prospecto::whereRaw('LOWER(TRIM(nombre)) = ?', [$nombre])
                ->whereRaw('LOWER(TRIM(apellido1)) = ?', [$apellido1])
                ->where(function ($query) use ($apellido2) {
                    if (empty($apellido2)) {
                        $query->whereNull('apellido2')
                            ->orWhere('apellido2', '=', '')
                            ->orWhereRaw('TRIM(apellido2) = ""');
                    } else {
                        $query->whereRaw('LOWER(TRIM(apellido2)) = ?', [$apellido2]);
                    }
                })->exists();

            if ($existeNombreSol || $existeNombrePros) {
                return true;
            }
        }

        return false;
    }

    public function getAsesoresPorEspecialidad(Request $request)
    {
        $carreraId = $request->query('carrera_id');
        $asesorExcluidoId = $request->query('excluir_asesor_id');

        // Compatibilidad adicional por si la vista envía ?carrera=Nombre en lugar de ?carrera_id=ID
        if (!$carreraId && $request->filled('carrera')) {
            $nombreCarrera = trim((string) $request->query('carrera'));
            $carreraId = Carrera::whereRaw('LOWER(TRIM(nombre)) = ?', [mb_strtolower($nombreCarrera, 'UTF-8')])->value('id');
        }

        // Solo especialistas de esa carrera que además estén disponibles (status activo)
        $query = User::where('rol', 'asesor')
            ->where('status', true)
            ->whereHas('especialidades', fn ($q) => $q->where('carreras.id', $carreraId));

        if ($asesorExcluidoId) {
            $query->where('id', '!=', $asesorExcluidoId);
        }

        $asesores = $query->get(['id', 'nombre', 'apellido1', 'status']);

        return response()->json($asesores);
    }
}