<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private function verificarAdmin(): void
    {
        if (!auth()->user()->esAdmin()) {
            abort(403, 'Acceso exclusivo para administradores.');
        }
    }

    public function index(Request $request)
    {
        $this->verificarAdmin();

        $query = User::with('creador');

        // Filtro de búsqueda por nombre o correo
        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function ($q) use ($buscar) {
                $q->where('name', 'like', "%{$buscar}%")
                  ->orWhere('email', 'like', "%{$buscar}%");
            });
        }

        // Filtro por rol
        if ($request->filled('rol')) {
            $query->where('rol', $request->rol);
        }

        // Filtro por estado (1=activo, 0=desactivado)
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $usuarios = $query->orderBy('id')->paginate(10)->withQueryString();

        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        $this->verificarAdmin();
        return view('usuarios.create');
    }

    public function store(Request $request)
    {
        $this->verificarAdmin();

        $datos = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'rol' => ['required', Rule::in(['admin', 'cobrador'])],
        ]);

        User::create([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'password' => $datos['password'],
            'rol' => $datos['rol'],
            'estado' => true,
            'creado_por' => auth()->id(),
        ]);

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario registrado correctamente.');
    }

    public function edit(User $usuario)
    {
        $this->verificarAdmin();
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, User $usuario)
    {
        $this->verificarAdmin();

        $datos = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($usuario->id)],
            'rol' => ['required', Rule::in(['admin', 'cobrador'])],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        // Evita quitarle el rol admin al usuario principal (id = 1)
        if ($usuario->id === 1 && $datos['rol'] !== 'admin') {
            return back()->with('error', 'No se puede cambiar el rol del administrador principal.');
        }

        $actualizar = [
            'name' => $datos['name'],
            'email' => $datos['email'],
            'rol' => $datos['rol'],
        ];

        if (!empty($datos['password'])) {
            $actualizar['password'] = $datos['password'];
        }

        $usuario->update($actualizar);

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    public function toggleEstado(User $usuario)
    {
        $this->verificarAdmin();

        if ($usuario->id === 1 || $usuario->id === auth()->id()) {
            return back()->with('error', 'No puedes desactivar al administrador principal ni tu propia cuenta.');
        }

        $usuario->update(['estado' => !$usuario->estado]);

        $mensaje = $usuario->estado ? 'Usuario activado.' : 'Usuario desactivado.';
        return back()->with('success', $mensaje);
    }
}