<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    // Mostrar la vista principal con lista y formulario
    public function index()
    {
        $usuarios = User::with('rol')->get();
        // Asumiendo que tienes un modelo Rol o una tabla roles
        $roles = \DB::table('rol')->get(); 
        return view('usuarios.index', compact('usuarios', 'roles'));
    }

    // Registrar nuevo usuario (Valida correos duplicados y rol)
    public function store(Request $request)
    {
        $request->validate([
            'Nombre' => 'required|string|max:45',
            'ApellidoPaterno' => 'required|string|max:45',
            'Correo' => 'required|email|unique:usuario,Correo', // Rechaza correos duplicados
            'Contrasena' => 'required|min:6',
            'idRol' => 'required|integer|exists:rol,idRol'
        ], [
            'Correo.unique' => 'El correo electrónico ya se encuentra registrado en el sistema.'
        ]);

        User::create([
            'Nombre' => $request->Nombre,
            'ApellidoPaterno' => $request->ApellidoPaterno,
            'ApellidoMaterno' => $request->ApellidoMaterno,
            'Correo' => $request->Correo,
            'Contrasena' => Hash::make($request->Contrasena),
            'idRol' => $request->idRol,
            'Estado' => 'Activo'
        ]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario registrado exitosamente.');
    }

    // Cargar datos para edición
    public function edit(User $usuario)
    {
        $usuarios = User::with('rol')->get();
        $roles = \DB::table('rol')->get();
        return view('usuarios.index', compact('usuario', 'usuarios', 'roles'));
    }

    // Actualizar usuario existente
    public function update(Request $request, User $usuario)
    {
        $request->validate([
            'Nombre' => 'required|string|max:45',
            'ApellidoPaterno' => 'required|string|max:45',
            'Correo' => 'required|email|unique:usuario,Correo,' . $usuario->idUsuario . ',idUsuario', // Evita conflictos con su propio correo
            'Contrasena' => 'nullable|min:6',
            'idRol' => 'required|integer|exists:rol,idRol'
        ], [
            'Correo.unique' => 'Este correo ya pertenece a otra cuenta registrada.'
        ]);

        $datos = [
            'Nombre' => $request->Nombre,
            'ApellidoPaterno' => $request->ApellidoPaterno,
            'ApellidoMaterno' => $request->ApellidoMaterno,
            'Correo' => $request->Correo,
            'idRol' => $request->idRol,
        ];

        if ($request->filled('Contrasena')) {
            $datos['Contrasena'] = Hash::make($request->Contrasena);
        }

        $usuario->update($datos);

        return redirect()->route('usuarios.index')->with('success', 'Datos de usuario actualizados correctamente.');
    }

    // Baja / Eliminación con protección de sesión activa
    public function destroy(User $usuario)
    {
        // 📌 REGLA: Impedir que el Administrador elimine su propia sesión activa
        if (Auth::id() == $usuario->idUsuario) {
            return redirect()->route('usuarios.index')->withErrors(['error' => 'Acción no permitida: No puedes eliminar tu propia cuenta activa en el sistema.']);
        }

        // Baja lógica o eliminación física según prefieras (aquí usamos borrado o baja)
        $usuario->delete();

        return redirect()->route('usuarios.index')->with('success', 'El usuario ha sido dado de baja correctamente.');
    }
}