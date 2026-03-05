@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Listado de vehiculos</h2>
        <a href="{{ route('vehiculos.create') }}" class="btn btn-primary">Nuevo vehiculo</a>
    </div>

    <form method="GET" action="{{ route('vehiculos.index') }}" class="row g-3 mb-4">
        <div class="col-md-3">
            <label for="placa" class="form-label">Placa</label>
            <input type="text" name="placa" id="placa" value="{{ request('placa') }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label for="marca" class="form-label">Marca</label>
            <input type="text" name="marca" id="marca" value="{{ request('marca') }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label for="documento" class="form-label">Documento cliente</label>
            <input type="text" name="documento" id="documento" value="{{ request('documento') }}" class="form-control">
        </div>
        <div class="col-md-3 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-secondary">Buscar</button>
            <a href="{{ route('vehiculos.index') }}" class="btn btn-outline-secondary">Limpiar</a>
        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Placa</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Año</th>
                <th>Cliente</th>
                <th>Documento</th>
                <th>Correo</th>
                <th>Telefono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($vehiculos as $vehiculo)
                <tr>
                    <td>{{ $vehiculo->placa }}</td>
                    <td>{{ $vehiculo->marca }}</td>
                    <td>{{ $vehiculo->modelo }}</td>
                    <td>{{ $vehiculo->anio_fabricacion }}</td>
                    <td>{{ $vehiculo->cliente->nombre }} {{ $vehiculo->cliente->apellidos }}</td>
                    <td>{{ $vehiculo->cliente->documento }}</td>
                    <td>{{ $vehiculo->cliente->email }}</td>
                    <td>{{ $vehiculo->cliente->telefono }}</td>
                    <td class="d-flex gap-1">
                        <a href="{{ route('vehiculos.show', $vehiculo) }}" class="btn btn-sm btn-info">Ver</a>
                        <a href="{{ route('vehiculos.edit', $vehiculo) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('vehiculos.destroy', $vehiculo) }}" method="POST" onsubmit="return confirm('¿Esta seguro de eliminar este vehiculo?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">No se encontraron vehiculos.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $vehiculos->appends(request()->query())->links() }}
@endsection
