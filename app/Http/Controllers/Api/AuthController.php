<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LogSistema;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Las credenciales son incorrectas.'
            ], 401);
        }

        $token = $user->createToken('Flutter-App')->plainTextToken;

        // La API no pasa por el middleware web de logs, así que el inicio de
        // sesión desde la app móvil se registra aquí explícitamente.
        LogSistema::create([
            'user_id'     => $user->id,
            'accion'      => 'login.movil',
            'descripcion' => 'Inició sesión desde la app móvil',
            'metodo'      => $request->method(),
            'ruta'        => '/' . ltrim($request->path(), '/'),
            'ip'          => $request->ip(),
        ]);

        return response()->json([
            'token' => $token,
            'user' => $user
        ], 200);
    }
}