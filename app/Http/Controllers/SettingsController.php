<?php

namespace App\Http\Controllers;

use App\Mail\EmailVerificationCodeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class SettingsController extends Controller
{
    /**
     * Minutos de validez de un código de verificación de correo.
     */
    private const CODE_TTL_MINUTES = 10;

    /**
     * Muestra la pantalla de Ajustes del usuario autenticado.
     */
    public function index()
    {
        $user = Auth::user();

        $pending = DB::table('email_verification_codes')
            ->where('user_id', $user->id)
            ->first();

        $pendingEmail = null;
        $expiresAt = null;

        if ($pending) {
            $expiresAt = Carbon::parse($pending->created_at)->addMinutes(self::CODE_TTL_MINUTES);

            if (now()->greaterThan($expiresAt)) {
                // Código vencido: se limpia para no arrastrar un estado inválido.
                DB::table('email_verification_codes')->where('user_id', $user->id)->delete();
            } else {
                $pendingEmail = $pending->new_email;
            }
        }

        return view('settings', [
            'pendingEmail' => $pendingEmail,
            'pendingExpiresAt' => $expiresAt ? $expiresAt->timestamp * 1000 : null,
        ]);
    }

    /**
     * Actualiza los datos personales del usuario autenticado.
     * Si el correo cambia, no se aplica de inmediato: se envía un código de
     * verificación a la nueva dirección y solo se confirma hasta que el
     * usuario lo valide (ver verifyEmailCode).
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'apellido1' => ['required', 'string', 'max:255'],
            'apellido2' => ['nullable', 'string', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        $newEmail = $data['email'];
        unset($data['email']);

        // Los campos que no requieren verificación se guardan de inmediato.
        $user->update($data);

        if ($newEmail === $user->email) {
            return back()->with('success', 'Tus datos se actualizaron correctamente.');
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        DB::table('email_verification_codes')->updateOrInsert(
            ['user_id' => $user->id],
            [
                'new_email' => $newEmail,
                'code' => Hash::make($code),
                'created_at' => now(),
            ]
        );

        Mail::to($newEmail)->send(new EmailVerificationCodeMail($code, $user->nombre));

        return back()->with('success', 'Tus datos se actualizaron. Enviamos un código de verificación a ' . $newEmail . ' para confirmar el cambio de correo.');
    }

    /**
     * Reenvía el código de verificación al correo pendiente de confirmación.
     */
    public function resendEmailCode(Request $request)
    {
        $user = Auth::user();

        $pending = DB::table('email_verification_codes')->where('user_id', $user->id)->first();

        if (!$pending) {
            return response()->json(['valid' => false, 'message' => 'No hay un cambio de correo pendiente.'], 404);
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        DB::table('email_verification_codes')->where('user_id', $user->id)->update([
            'code' => Hash::make($code),
            'created_at' => now(),
        ]);

        Mail::to($pending->new_email)->send(new EmailVerificationCodeMail($code, $user->nombre));

        return response()->json([
            'valid' => true,
            'message' => 'Enviamos un nuevo código a ' . $pending->new_email . '.',
            'expiresAt' => now()->addMinutes(self::CODE_TTL_MINUTES)->timestamp * 1000,
        ]);
    }

    /**
     * Verifica el código OTP y, si es correcto, aplica el cambio de correo.
     */
    public function verifyEmailCode(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'size:6'],
        ]);

        $user = Auth::user();

        $pending = DB::table('email_verification_codes')->where('user_id', $user->id)->first();

        if (!$pending) {
            return response()->json(['valid' => false, 'message' => 'No hay un cambio de correo pendiente.'], 404);
        }

        $expiresAt = Carbon::parse($pending->created_at)->addMinutes(self::CODE_TTL_MINUTES);

        if (now()->greaterThan($expiresAt)) {
            DB::table('email_verification_codes')->where('user_id', $user->id)->delete();
            return response()->json(['valid' => false, 'message' => 'El código ha expirado. Solicita uno nuevo.'], 403);
        }

        if (!Hash::check($request->code, $pending->code)) {
            return response()->json(['valid' => false, 'message' => 'Código incorrecto.'], 422);
        }

        $user->update(['email' => $pending->new_email]);

        DB::table('email_verification_codes')->where('user_id', $user->id)->delete();

        return response()->json(['valid' => true, 'message' => 'Tu correo se actualizó correctamente.']);
    }

    /**
     * Cancela un cambio de correo pendiente sin aplicarlo.
     */
    public function cancelEmailChange(Request $request)
    {
        $user = Auth::user();

        DB::table('email_verification_codes')->where('user_id', $user->id)->delete();

        return back()->with('success', 'Se canceló el cambio de correo.');
    }

    /**
     * Actualiza la contraseña del usuario autenticado.
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'La contraseña actual no es correcta.'])->withInput();
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Tu contraseña se actualizó correctamente.');
    }
}
