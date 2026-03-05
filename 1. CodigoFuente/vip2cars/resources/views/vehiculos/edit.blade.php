@extends('layouts.app')

@section('content')
    <h2>Editar vehiculo</h2>

    <form action="{{ route('vehiculos.update', $vehiculo) }}" method="POST">
        @csrf
        @method('PUT')
        @include('vehiculos._form', ['vehiculo' => $vehiculo])
    </form>
@endsection
