<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        // Pasa esta variable a tu vista login para mostrar u ocultar el enlace de registro
        $puedeRegistrarse = !User::exists();

        return view('auth.login', compact('puedeRegistrarse'));
    }

    public function login(Request $request)
    {
        $credenciales = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Solo permite ingresar si el usuario está activo (estado = 1)
        if (Auth::attempt(['email' => $credenciales['email'], 'password' => $credenciales['password'], 'estado' => true], $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Credenciales incorrectas o usuario desactivado.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        // Si ya existe al menos 1 usuario (id = 1), bloquea el acceso a la vista de registro
        if (User::exists()) {
            return redirect()->route('login')
                ->with('error', 'El registro público está deshabilitado. El administrador inicial ya fue creado.');
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Doble validación en servidor para evitar registros por petición directa
        if (User::exists()) {
            abort(403, 'El registro público está bloqueado.');
        }

        $datos = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        // El primer usuario se registra automáticamente como administrador activo
        $admin = User::create([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'password' => $datos['password'], // El cast 'hashed' del modelo ya la encripta
            'rol' => 'admin',
            'estado' => true,
            'creado_por' => null,
        ]);

        Auth::login($admin);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Administrador inicial creado. El registro público ha sido bloqueado.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}