@extends('layouts.app')

@section('content')
    <h2>Registrar vehiculo</h2>

    <form action="{{ route('vehiculos.store') }}" method="POST">
        @csrf
        @include('vehiculos._form', ['vehiculo' => $vehiculo ?? null])
    </form>
@endsection
