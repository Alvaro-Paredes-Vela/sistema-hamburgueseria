<?php

namespace App\Http\Controllers;

use App\Models\Usuario;           // ← CAMBIADO AQUÍ
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Mostrar login
    public function showLogin()
    {
        return view('usuarios.login');
    }

    // Procesar login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect('/nuevo'); // pos
        }

        return back()->withErrors([
            'email' => 'Email o contraseña incorrecta.'
        ])->onlyInput('email');
    }

    // Mostrar registro
    public function showRegister()
    {
        return view('usuarios.register');
    }

    // Procesar registro
    public function register(Request $request)
    {
        $request->validate([
            'nombre'   => 'required|string|max:255',           // ← cambiado de "name" a "nombre"
            'email'    => 'required|email|unique:usuarios,email', // ← cambiado tabla
            'password' => 'required|min:6|confirmed'
        ]);

        Usuario::create([                                   // ← cambiado a Usuario
            'nombre'   => $request->nombre,                 // ← cambiado campo
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'rol'      => 'cajero',                         // opcional
            'activo'   => true
        ]);

        return redirect('/login')->with('success', 'Cuenta creada. ¡Bienvenido a Drink Food!');
    }

    // Cerrar sesión
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
