<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Vehiculo;
use Illuminate\Http\Request;

class VehiculoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Vehiculo::with('cliente');
        if ($request->filled('placa')) {
            $query->where('placa', 'like', '%' . $request->placa . '%');
        }
        if ($request->filled('marca')) {
            $query->where('marca', 'like', '%' . $request->marca . '%');
        }
        if ($request->filled('documento')) {
            $query->whereHas('cliente', function ($q) use ($request) {
                $q->where('documento', 'like', '%' . $request->documento . '%');
            });
        }
        $vehiculos = $query->orderBy('created_at', 'desc')->paginate(10);
        return view('vehiculos.index', compact('vehiculos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('vehiculos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'placa' => 'required|string|max:20|unique:vehiculos,placa',
            'marca' => 'required|string|max:100',
            'modelo' => 'required|string|max:100',
            'anio_fabricacion' => 'required|integer|min:1950|max:' . date('Y'),
            'nombre' => 'required|string|max:100',
            'apellidos' => 'required|string|max:150',
            'documento' => 'required|string|max:50|unique:clientes,documento',
            'email' => 'required|email|max:150|unique:clientes,email',
            'telefono' => 'nullable|string|max:50',
        ]);

        $cliente = Cliente::create([
            'nombre' => $validated['nombre'],
            'apellidos' => $validated['apellidos'],
            'documento' => $validated['documento'],
            'email' => $validated['email'],
            'telefono' => $validated['telefono'] ?? null,
        ]);

        Vehiculo::create([
            'placa' => $validated['placa'],
            'marca' => $validated['marca'],
            'modelo' => $validated['modelo'],
            'anio_fabricacion' => $validated['anio_fabricacion'],
            'cliente_id' => $cliente->id,
        ]);

        return redirect()
            ->route('vehiculos.index')
            ->with('success', 'Vehículo registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Vehiculo $vehiculo)
    {
        $vehiculo->load('cliente');

        return view('vehiculos.show', compact('vehiculo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vehiculo $vehiculo)
    {
        $vehiculo->load('cliente');

        return view('vehiculos.edit', compact('vehiculo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vehiculo $vehiculo)
    {
        $validated = $request->validate([
            'placa' => 'required|string|max:20|unique:vehiculos,placa,' . $vehiculo->id,
            'marca' => 'required|string|max:100',
            'modelo' => 'required|string|max:100',
            'anio_fabricacion' => 'required|integer|min:1950|max:' . date('Y'),
            'nombre' => 'required|string|max:100',
            'apellidos' => 'required|string|max:150',
            'documento' => 'required|string|max:50|unique:clientes,documento,' . $vehiculo->cliente_id,
            'email' => 'required|email|max:150|unique:clientes,email,' . $vehiculo->cliente_id,
            'telefono' => 'nullable|string|max:50',
        ]);

        $cliente = $vehiculo->cliente;

        $cliente->update([
            'nombre' => $validated['nombre'],
            'apellidos' => $validated['apellidos'],
            'documento' => $validated['documento'],
            'email' => $validated['email'],
            'telefono' => $validated['telefono'] ?? null,
        ]);

        $vehiculo->update([
            'placa' => $validated['placa'],
            'marca' => $validated['marca'],
            'modelo' => $validated['modelo'],
            'anio_fabricacion' => $validated['anio_fabricacion'],
        ]);

        return redirect()
            ->route('vehiculos.index')
            ->with('success', 'Vehículo actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vehiculo $vehiculo)
    {
        $vehiculo->delete();

        return redirect()
            ->route('vehiculos.index')
            ->with('success', 'Vehículo eliminado correctamente.');
    }
}
