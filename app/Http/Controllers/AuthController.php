<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Mail\ResetPasswordMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Illuminate\Support\Facades\URL;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);



        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Este correo electrónico no está registrado en nuestro sistema.',
            ])->onlyInput('email');
        }

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'password' => 'La contraseña ingresada es incorrecta.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    public function forgotPassword(Request $request)
    {

        $request->validate([
            'userEmail' => ['required', 'email'],
        ]);

        $user = User::where('email', $request->userEmail)->first();

        if (!$user) {
            return back()->withErrors([
                'userEmail' => 'Este correo electrónico no está registrado en nuestro sistema.',
            ])->onlyInput('userEmail');
        }

        DB::table('password_reset_tokens')
        ->where('created_at', '<', now()->subMinutes(5))
        ->delete();

        $existingToken = DB::table('password_reset_tokens')
        ->where('email', $user->email)
        ->first();

        if ($existingToken) {
      
        return back()->withErrors([
            'userEmail' => 'Ya se ha enviado un código de recuperación anteriormente. Por favor, revisa tu bandeja de entrada o espera unos minutos.',
        ])->onlyInput('userEmail');
    }

        $token = str_pad((string) random_int(0, 99999999), 8, '0', STR_PAD_LEFT);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($token),
                'created_at' => now()
            ]
        );

        $url = URL::temporarySignedRoute(
            'password.reset.view',
            now()->addMinutes(5),
            ['email' => $user->email]
        );

        $emailUser = $user->email;
        $nameUser = $user->name;

        Mail::to($emailUser)->send(new ResetPasswordMail($token, $nameUser, $url));

        return back()->with('status', 'Te hemos enviado un enlace de recuperación a tu correo.');
    }

    public function resetPassword(Request $request)
    {

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();


        if (!$record) {
            return back()->withErrors(['token' => 'Token Inválido']);
        }

        $expiresAt = Carbon::parse($record->created_at)->addMinutes(5);

        if (now()->greaterThan($expiresAt)) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withErrors(['token' => 'El token ha expirado (duración máxima 5 min).']);
        }
    }

    public function showResetForm(Request $request, $email)
    {
        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (!$record) {
            return redirect()->route('login')->withErrors(['email' => 'El enlace no es válido.']);
        }

        $expirationTime = Carbon::parse($record->created_at)->addMinutes(5);
        // Simplemente retornamos la vista pasando el email
        return view('auth.resetPassword', ['email' => $email, 'expiresAt' => $expirationTime->timestamp * 1000]);
    }

    public function validateToken(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required|string|size:8',
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        // 1. ¿Existe el registro?
        if (!$record) {
            return response()->json(['valid' => false, 'message' => 'Código no encontrado.'], 404);
        }

        // 2. ¿Ha expirado? (2 minutos como definiste)
        $expiresAt = Carbon::parse($record->created_at)->addMinutes(5);
        if (now()->greaterThan($expiresAt)) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return response()->json(['valid' => false, 'message' => 'El código ha expirado.'], 403);
        }

        // 3. ¿Coincide el Hash?
        if (!Hash::check($request->token, $record->token)) {
            return response()->json(['valid' => false, 'message' => 'Código incorrecto.'], 422);
        }

        return response()->json(['valid' => true]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'token' => 'required|string|size:8',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Verificación de seguridad final en el servidor
        $record = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if (!$record || !Hash::check($request->token, $record->token)) {
            return back()->withErrors(['token' => 'Seguridad fallida. Solicita un nuevo código.']);
        }

        // Actualizar usuario
        $user = User::where('email', $request->email)->first();
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // Borrar el token para que no se use dos veces
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Tu contraseña ha sido actualizada con éxito.');
    }
}
