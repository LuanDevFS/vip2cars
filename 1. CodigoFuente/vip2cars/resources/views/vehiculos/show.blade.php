@extends('layouts.app')

@section('content')
    <h2>Detalle de vehiculo</h2>

    <div class="row">
        <div class="col-md-6">
            <h5>Datos del vehiculo</h5>
            <ul class="list-group mb-3">
                <li class="list-group-item"><strong>Placa:</strong> {{ $vehiculo->placa }}</li>
                <li class="list-group-item"><strong>Marca:</strong> {{ $vehiculo->marca }}</li>
                <li class="list-group-item"><strong>Modelo:</strong> {{ $vehiculo->modelo }}</li>
                <li class="list-group-item"><strong>Año de fabricacion:</strong> {{ $vehiculo->anio_fabricacion }}</li>
            </ul>
        </div>
        <div class="col-md-6">
            <h5>Datos del cliente</h5>
            <ul class="list-group mb-3">
                <li class="list-group-item"><strong>Nombre:</strong> {{ $vehiculo->cliente->nombre }} {{ $vehiculo->cliente->apellidos }}</li>
                <li class="list-group-item"><strong>Documento:</strong> {{ $vehiculo->cliente->documento }}</li>
                <li class="list-group-item"><strong>Correo:</strong> {{ $vehiculo->cliente->email }}</li>
                <li class="list-group-item"><strong>Telefono:</strong> {{ $vehiculo->cliente->telefono }}</li>
            </ul>
        </div>
    </div>

    <a href="{{ route('vehiculos.index') }}" class="btn btn-secondary">Volver al listado</a>
    <a href="{{ route('vehiculos.edit', $vehiculo) }}" class="btn btn-warning">Editar</a>
    <form action="{{ route('vehiculos.destroy', $vehiculo) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Esta seguro de eliminar este vehiculo?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Eliminar</button>
    </form>
@endsection
