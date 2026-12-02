<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bitacora;
use App\Models\Prospecto;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class BitacoraController extends Controller
{
    private function autorizarAcceso(Prospecto $prospecto): void
    {
        if (Auth::user()->rol !== 'admin' && $prospecto->id_asesor !== Auth::id()) {
            abort(403, 'No tienes permiso para ver/editar la bitácora de este prospecto.');
        }
    }

    public function getBitacora($id)
    {
        $prospecto = Prospecto::findOrFail($id);
        $this->autorizarAcceso($prospecto);

        // Consultamos la bitácora del prospecto ordenando por la más reciente
        $registros = Bitacora::where('prospecto_id', $id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Transformamos los datos para el frontend
        $data = $registros->map(function ($reg) {
            return [
                'id'            => $reg->id,
                'tipo_contacto' => $reg->tipo_contacto,
                'status'        => $reg->status, // 1 o 0
                'comentario'    => $reg->comentario,
                // DiffForHumans convierte la fecha en "hace 2 horas", "ayer", etc.
                'fecha_legible' => Carbon::parse($reg->created_at)->diffForHumans(),
            ];
        });

        return response()->json($data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'prospecto_id' => 'required|exists:prospectos,id',
            'comentario'    => 'required|string',
            'tipo_contacto' => 'required',
            'status'        => 'required|boolean'
        ]);

        $prospecto = Prospecto::findOrFail($request->prospecto_id);
        $this->autorizarAcceso($prospecto);

        $bitacora = new Bitacora();
        $bitacora->prospecto_id  = $request->prospecto_id;
        $bitacora->asesor_id     = Auth::id();// Asumiendo que el asesor está logueado
        $bitacora->comentario    = $request->comentario;
        $bitacora->tipo_contacto = $request->tipo_contacto;
        $bitacora->status        = $request->status;
        $bitacora->save();

        // Todo avance de bitácora es un intento de contacto real: si el prospecto
        // seguía "sin contacto", ya pasa a "en comunicación".
        if ($prospecto->status === 'sin-contacto') {
            $prospecto->update(['status' => 'en-comunicacion']);
        }

        return response()->json(['success' => true]);
    }

    public function update(Request $request, $id)
    {
        $bitacora = Bitacora::findOrFail($id);
        $this->autorizarAcceso($bitacora->prospecto);

        $request->validate([
            'comentario' => 'required|string',
        ]);

        $bitacora->update(['comentario' => $request->comentario]);

        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        $bitacora = Bitacora::findOrFail($id);
        $this->autorizarAcceso($bitacora->prospecto);

        $bitacora->delete();

        return response()->json(['success' => true]);
    }
}
