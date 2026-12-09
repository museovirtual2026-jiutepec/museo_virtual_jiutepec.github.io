<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class AuthController extends Controller
{
    // Mostrar la vista de login
    public function showLogin() {
        return view('auth.login');
    }

    // Procesar el inicio de sesión
    public function login(Request $request) {
        $credentials = $request->validate([
            'Correo' => 'required|email',
            'Contrasena' => 'required'
        ]);

        if (Auth::attempt(['Correo' => $request->Correo, 'password' => $request->Contrasena], $request->filled('remember'))) {
            $request->session()->regenerate();
            
            session(['last_activity' => time()]);

            $user = Auth::user();
            
            // 📌 Redirección inteligente según el rol del usuario
            if ($user->idRol == 3) { // Supervisor Municipal
                return redirect()->route('reportes.index')->with('success', 'Bienvenido al panel de auditoría y reportes.');
            }

            return redirect()->route('salas.index')->with('success', 'Sesión iniciada correctamente.');
        }

        return back()->withErrors([
            'Correo' => 'Las credenciales proporcionadas no son válidas o la cuenta está inactiva.',
        ])->withInput();
    }

    // Cerrar sesión manualmente
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('mensaje', 'Has cerrado sesión de forma segura.');
    }

    // Mostrar vista para solicitar recuperación
    public function showLinkRequestForm() {
        return view('auth.forgot');
    }

    // Procesar la solicitud, generar el token temporal (< 3 minutos) y enviar por SMTP
    public function sendResetLink(Request $request) {
        $request->validate([
            'Correo' => 'required|email|exists:usuario,Correo'
        ], [
            'Correo.exists' => 'El correo electrónico no se encuentra registrado en el sistema.'
        ]);

        $user = DB::table('usuario')->where('Correo', $request->Correo)->first();

        $token = Str::random(60);
        $expira = Carbon::now()->addMinutes(3);

        DB::table('tokenrecuperacion')->insert([
            'idUsuario' => $user->idUsuario,
            'token_hash' => Hash::make($token),
            'Expira' => $expira
        ]);

        try {
            Mail::to($user->Correo)->send(new \App\Mail\RecuperacionPasswordMail($token));
        } catch (\Exception $e) {
            return back()->withErrors(['Correo' => 'Error técnico: ' . $e->getMessage()]);
        }

        return back()->with('mensaje', 'Se ha enviado un enlace estructurado de recuperación a tu buzón de correo.');
    }

    // Mostrar la vista para escribir la nueva contraseña (UNA SOLA VEZ)
    public function showResetForm(Request $request, $token) {
        return view('auth.reset-password', ['token' => $token]);
    }

    // Procesar la actualización y validación de la contraseña
    public function reset(Request $request) {
        $request->validate([
            'token' => 'required',
            'Correo' => 'required|email|exists:usuario,Correo',
            'Contrasena' => 'required|min:6|confirmed',
        ], [
            'Contrasena.confirmed' => 'Las contraseñas no coinciden.',
            'Contrasena.min' => 'La contraseña debe tener al menos 6 caracteres.',
            'Correo.exists' => 'El correo electrónico no está registrado.'
        ]);

        $user = DB::table('usuario')->where('Correo', $request->Correo)->first();

        if (!$user) {
            return back()->withErrors(['Correo' => 'El usuario no existe.']);
        }

        $tokenRecord = DB::table('tokenrecuperacion')
            ->where('idUsuario', $user->idUsuario)
            ->orderByDesc('idTokenRecuperacion')
            ->first();

        if (!$tokenRecord) {
            return back()->withErrors(['Correo' => 'No se encontró ninguna solicitud de recuperación activa.']);
        }

        if (!Hash::check($request->token, $tokenRecord->token_hash)) {
            return back()->withErrors(['Correo' => 'El token de recuperación es inválido.']);
        }

        if (Carbon::now()->greaterThan(Carbon::parse($tokenRecord->Expira))) {
            return back()->withErrors(['Correo' => 'El enlace de recuperación ha expirado (vigencia mayor a 3 minutos). Solicite uno nuevo.']);
        }

        DB::table('usuario')
            ->where('idUsuario', $user->idUsuario)
            ->update(['Contrasena' => Hash::make($request->Contrasena)]);

        DB::table('tokenrecuperacion')->where('idUsuario', $user->idUsuario)->delete();

        return redirect()->route('login')->with('success', '¡Contraseña restablecida exitosamente! Ya puedes iniciar sesión.');
    }
}