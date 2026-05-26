@extends('layouts.stisla')

@section('title', 'Editar Traslado')

@section('content')

<div class="section">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="section-header d-flex align-items-center">
        <h1>Editar Traslado #{{ $traslado->id }}</h1>
        <div class="section-header-button ml-auto">
            <a href="{{ route('traslados.show', $traslado) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('traslados.update', $traslado) }}">
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>Bodega Origen</label>
                        <input type="text" class="form-control" value="{{ $traslado->bodegaOrigen->nombre }}" readonly>
                    </div>
                    <div class="col-md-4">
                        <label>Bodega Destino</label>
                        <input type="text" class="form-control" value="{{ $traslado->bodegaDestino->nombre }}" readonly>
                    </div>
                    <div class="col-md-4">
                        <label>Usuario</label>
                        <input type="text" class="form-control" value="{{ $traslado->user->name }}" readonly>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Fecha</label>
                        <input type="date" name="fecha" class="form-control" required
                            value="{{ old('fecha', \Carbon\Carbon::parse($traslado->fecha)->format('Y-m-d')) }}"
                            max="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-6">
                        <label>Observación</label>
                        <textarea name="observacion" class="form-control" rows="3">{{ old('observacion', $traslado->observacion) }}</textarea>
                    </div>
                </div>

                <hr>

                <h5>Productos trasladados</h5>
                <div class="table-responsive mb-3">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Descripción</th>
                                <th>Cantidad</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($traslado->movimientoDetalles as $detalle)
                                <tr>
                                    <td>{{ $detalle->producto->codigo }}</td>
                                    <td>{{ $detalle->producto->descripcion }}</td>
                                    <td>{{ number_format($detalle->cantidad, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="text-right">
                    <button type="submit" class="btn btn-success">Actualizar Traslado</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection