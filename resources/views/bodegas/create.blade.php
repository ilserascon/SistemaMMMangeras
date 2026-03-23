@extends('layouts.stisla')

@section('title', 'Nueva Bodega')

@section('content')
<div class="section">
    <div class="section-header">
        <h1>Nueva Bodega</h1>
    </div>

    <div class="section-body">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('bodegas.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 form-group ">
                            <label>Nombre</label>
                            <input type="text" 
                                name="nombre" 
                                class="form-control @error('nombre') is-invalid @enderror"
                                value="{{ old('nombre') }}">
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 form-group">
                            <label>Cliente</label>
                            <select name="cliente_id" class="form-control">
                                <option value="">Seleccione cliente</option>
                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->id }}">
                                        {{ $cliente->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Ubicación</label>
                            <input type="text" 
                                name="ubicacion" 
                                class="form-control"
                                value="{{ old('ubicacion') }}">
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Teléfono</label>
                            <input type="text" 
                                name="telefono" 
                                class="form-control"
                                value="{{ old('telefono') }}">
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Encargado</label>
                            <input type="text" 
                                name="encargado" 
                                class="form-control"
                                value="{{ old('encargado') }}">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-success">Guardar</button>
                    <a href="{{ route('bodegas.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection