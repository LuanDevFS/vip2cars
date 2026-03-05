<div class="row">
    <div class="col-md-6">
        <h5>Datos del vehiculo</h5>
        <div class="mb-3">
            <label for="placa" class="form-label">Placa</label>
            <input type="text" name="placa" id="placa" class="form-control" value="{{ old('placa', $vehiculo->placa ?? '') }}">
            @error('placa')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="marca" class="form-label">Marca</label>
            <input type="text" name="marca" id="marca" class="form-control" value="{{ old('marca', $vehiculo->marca ?? '') }}">
            @error('marca')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="modelo" class="form-label">Modelo</label>
            <input type="text" name="modelo" id="modelo" class="form-control" value="{{ old('modelo', $vehiculo->modelo ?? '') }}">
            @error('modelo')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="anio_fabricacion" class="form-label">Año de fabricacion</label>
            <input type="number" name="anio_fabricacion" id="anio_fabricacion" class="form-control" value="{{ old('anio_fabricacion', $vehiculo->anio_fabricacion ?? '') }}">
            @error('anio_fabricacion')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <h5>Datos del cliente</h5>
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre', optional($vehiculo->cliente ?? null)->nombre) }}">
            @error('nombre')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="apellidos" class="form-label">Apellidos</label>
            <input type="text" name="apellidos" id="apellidos" class="form-control" value="{{ old('apellidos', optional($vehiculo->cliente ?? null)->apellidos) }}">
            @error('apellidos')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="documento" class="form-label">Nro. de documento</label>
            <input type="text" name="documento" id="documento" class="form-control" value="{{ old('documento', optional($vehiculo->cliente ?? null)->documento) }}">
            @error('documento')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Correo</label>
            <input type="email" name="email" id="email" class="form-control" value="{{ old('email', optional($vehiculo->cliente ?? null)->email) }}">
            @error('email')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="telefono" class="form-label">Telefono</label>
            <input type="text" name="telefono" id="telefono" class="form-control" value="{{ old('telefono', optional($vehiculo->cliente ?? null)->telefono) }}">
            @error('telefono')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="mt-3">
    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="{{ route('vehiculos.index') }}" class="btn btn-secondary">Cancelar</a>
</div>
