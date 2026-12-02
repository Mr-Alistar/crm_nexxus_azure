<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Carrera;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class AsesorController extends Controller
{
    public function index()
    {
        $asesores = User::where('rol', 'asesor')->with('especialidades')->withCount('prospectos')
            ->paginate(8)->withQueryString();
        $carreras = Carrera::orderBy('nombre')->get();

        return view('advisors', compact('asesores', 'carreras'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'apellido1' => 'required',
            'email' => 'required|email|unique:users,email',
            'especialidades' => 'nullable|array',
            'especialidades.*' => ['integer', Rule::exists('carreras', 'id')],
        ]);

        // 🔐 password manual o automática
        $password = $request->password ?: Str::random(10);

        $user = User::create([
            'nombre' => $request->nombre,
            'apellido1' => $request->apellido1,
            'apellido2' => $request->apellido2,
            'telefono' => $request->telefono,
            'email' => $request->email,
            'rol' => 'asesor',
            'password' => $password,
        ]);

        $user->especialidades()->sync($request->especialidades ?? []);

        // 📧 correo
        Mail::raw(
            "Hola {$user->nombre},

Tu cuenta ha sido creada.

Usuario: {$user->email}
Contraseña: {$password}

Por favor cambia tu contraseña al iniciar sesión.",
            function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Credenciales de acceso');
            }
        );

        return back()->with('success', 'Asesor creado correctamente');
    }

    public function destroy($id)
    {
        $user = User::withCount('prospectos')->findOrFail($id);

        // Los prospectos tienen FK con ON DELETE RESTRICT: si el asesor aún
        // tiene prospectos asignados, borrarlo lanzaría un error 500. En su
        // lugar avisamos para que primero los reasignen.
        if ($user->prospectos_count > 0) {
            return back()->with('error', "No se puede eliminar: el asesor tiene {$user->prospectos_count} prospecto(s) asignado(s). Reasígnalos a otro asesor antes de eliminarlo.");
        }

        $user->delete();
        return back()->with('success', 'Asesor eliminado');
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        $user->status = !$user->status;
        $user->save();

        return back()->with('success', 'Estado actualizado');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nombre' => 'required',
            'apellido1' => 'required',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'especialidades' => 'nullable|array',
            'especialidades.*' => ['integer', Rule::exists('carreras', 'id')],
        ]);

        $user->update([
            'nombre' => $request->nombre,
            'apellido1' => $request->apellido1,
            'apellido2' => $request->apellido2,
            'telefono' => $request->telefono,
            'email' => $request->email,
        ]);

        $user->especialidades()->sync($request->especialidades ?? []);

        return back()->with('success', 'Asesor actualizado');
    }
}
