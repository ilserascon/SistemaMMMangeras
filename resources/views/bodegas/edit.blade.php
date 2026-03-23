@extends('layouts.stisla')

@section('title', 'Editar Bodega')

@section('content')
<div class="section">
    <div class="section-header">
        <h1>Editar Bodega</h1>
    </div>

    <div class="section-body">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('bodegas.update', $bodega) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">

                        <div class="col-md-6 form-group">
                            <label>Nombre</label>
                            <input type="text" 
                                name="nombre" 
                                class="form-control"
                                value="{{ old('nombre', $bodega->nombre) }}">
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Cliente</label>
                            <select name="cliente_id" class="form-control">
                                <option value="">Seleccione cliente</option>
                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->id }}" {{ old('cliente_id', $bodega->cliente_id) == $cliente->id ? 'selected' : '' }}>
                                        {{ $cliente->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Ubicación</label>
                            <input type="text" 
                                name="ubicacion" 
                                class="form-control"
                                value="{{ old('ubicacion', $bodega->ubicacion) }}">
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Teléfono</label>
                            <input type="text" 
                                name="telefono" 
                                class="form-control"
                                value="{{ old('telefono', $bodega->telefono) }}">
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-md-6 form-group">
                            <label>Encargado</label>
                            <input type="text" 
                                name="encargado" 
                                class="form-control"
                                value="{{ old('encargado', $bodega->encargado) }}">
                        </div>

                        @if ($bodega->id !== 1)
                        <div class="col-md-6 form-group">
                            <label for="inhabilitado">Estatus</label>
                            <select name="inhabilitado" class="form-control @error('inhabilitado') is-invalid @enderror" required>
                                <option value="0" {{ !$bodega->inhabilitado ? 'selected' : '' }}>Activa</option>
                                <option value="1" {{ $bodega->inhabilitado ? 'selected' : '' }}>Inhabilitada</option>
                            </select>
                            @error('inhabilitado') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        @endif
                    </div>

                    <button class="btn btn-success">Actualizar</button>
                    <a href="{{ route('bodegas.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection