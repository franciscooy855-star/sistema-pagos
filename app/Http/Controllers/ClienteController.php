<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        // Actualiza moras pendientes antes de mostrar la lista
        PrestamoController::actualizarMoras();

        $query = Cliente::with(['prestamosActivos']);

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function ($q) use ($buscar) {
                $q->where('ci', 'like', "%{$buscar}%")
                  ->orWhere('nombres', 'like', "%{$buscar}%")
                  ->orWhere('apellidos', 'like', "%{$buscar}%")
                  ->orWhere('telefono', 'like', "%{$buscar}%");
            });
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $clientes = $query->orderByDesc('id')->paginate(10)->withQueryString();

        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'ci' => ['required', 'string', 'max:30', 'unique:clientes,ci'],
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'referencia' => ['nullable', 'string', 'max:255'],
            'observaciones' => ['nullable', 'string'],
        ]);

        $datos['estado'] = true;
        $datos['user_id'] = auth()->id();

        Cliente::create($datos);

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente registrado correctamente.');
    }

    public function show(Cliente $cliente)
    {
        PrestamoController::actualizarMoras($cliente->id);

        $cliente->load([
            'prestamos.cuotas',
            'prestamos.pagos',
            'prestamos.prestamoAnterior',
            'prestamos.registroMoras',
        ]);

        // Resumen financiero del cliente
        $deudaTotal = $cliente->prestamos->whereIn('estado', ['activo', 'en_mora'])->sum('saldo_pendiente');
        $moraTotal = $cliente->prestamos->whereIn('estado', ['activo', 'en_mora'])->sum('mora_acumulada');
        $totalEnganches = $cliente->prestamos->where('es_enganche', true)->count();

        return view('clientes.show', compact('cliente', 'deudaTotal', 'moraTotal', 'totalEnganches'));
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $datos = $request->validate([
            'ci' => ['required', 'string', 'max:30', Rule::unique('clientes', 'ci')->ignore($cliente->id)],
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'referencia' => ['nullable', 'string', 'max:255'],
            'observaciones' => ['nullable', 'string'],
        ]);

        $cliente->update($datos);

        return redirect()->route('clientes.index')
            ->with('success', 'Datos del cliente actualizados.');
    }

    // Desactivar o reactivar (nunca se elimina físicamente)
    public function toggleEstado(Cliente $cliente)
    {
        $cliente->update(['estado' => !$cliente->estado]);

        $mensaje = $cliente->estado ? 'Cliente activado correctamente.' : 'Cliente desactivado correctamente.';
        return back()->with('success', $mensaje);
    }
}