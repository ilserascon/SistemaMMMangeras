@extends('layouts.stisla')

@section('title', 'Detalle Desecho')

@section('content')
<div class="section">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h1>Detalle de Desecho</h1>
        <div>
            <a href="{{ route('desechos.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0" style="color: white;">Desecho #{{ $desecho->id }}</h4>
        </div>

        <div class="card-body">

            {{-- Información General --}}
            <p>
                <strong>Bodega:</strong> {{ $desecho->bodegaOrigen->nombre }}<br>
                <strong>Usuario:</strong> {{ $desecho->user->name }}<br>
                <strong>Observación:</strong> {{ $desecho->observacion }}
            </p>

            <hr>

            {{-- Tabla de Productos --}}
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>Código</th>
                            <th>Descripción</th>
                            <th>Cantidad</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($desecho->movimientoDetalles as $d)
                        <tr>
                            <td>{{ $d->producto->codigo }}</td>
                            <td>{{ $d->producto->descripcion }}</td>
                            <td>{{ $d->cantidad }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection