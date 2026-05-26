@extends('layouts.stisla')

@section('title', 'Detalle de Traslado')

@section('content')

<div class="section">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="section-header d-flex align-items-center">
        <h1>Traslado #{{ $traslado->id }}</h1>
        
        <div class="section-header-button ml-auto">
            @if(auth()->user()->esAdministrador() && !$traslado->cancelado && $traslado->estatus_traslado == 'enviado')
                <a href="{{ route('traslados.edit', $traslado) }}" class="btn btn-primary mr-2">
                    <i class="fas fa-edit"></i> Editar
                </a>
            @endif
            <a href="{{ route('traslados.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <div class="card">

        <div class="card-body">

            {{-- INFORMACIÓN GENERAL --}}
            <div class="row mb-4">

                <div class="col-md-4">
                    <strong>Bodega Origen:</strong><br>
                    {{ $traslado->bodegaOrigen->nombre }}
                </div>

                <div class="col-md-4">
                    <strong>Bodega Destino:</strong><br>
                    {{ $traslado->bodegaDestino->nombre }}
                </div>

                <div class="col-md-4">
                    <strong>Usuario:</strong><br>
                    {{ $traslado->user->name }}
                </div>

            </div>

            <div class="row mb-4">

                <div class="col-md-4">
                    <strong>Fecha:</strong><br>
                    {{ \Carbon\Carbon::parse($traslado->fecha)->format('d/m/Y') }}
                </div>

                <div class="col-md-4">
                    <strong>Observación:</strong><br>
                    {{ $traslado->observacion ?? '-' }}
                </div>

                <div class="col-md-4">
                    <strong>Estatus:</strong><br>

                    @if($traslado->estatus_traslado == 'enviado')

                        <span class="badge badge-warning"
                            style="font-size:14px;padding:8px 12px;">
                            <i class="fas fa-truck"></i>
                            En tránsito
                        </span>

                    @elseif($traslado->estatus_traslado == 'completado')

                        <span class="badge badge-success"
                            style="font-size:14px;padding:8px 12px;">
                            <i class="fas fa-check-circle"></i>
                            Completado
                        </span>

                    @elseif($traslado->estatus_traslado == 'cancelado')

                        <span class="badge badge-danger"
                            style="font-size:14px;padding:8px 12px;">
                            <i class="fas fa-times-circle"></i>
                            Cancelado
                        </span>

                    @elseif($traslado->estatus_traslado == 'perdido')

                        <span class="badge badge-dark"
                            style="font-size:14px;padding:8px 12px;">
                            <i class="fas fa-exclamation-triangle"></i>
                            Perdido
                        </span>

                    @endif

                </div>

            </div>

            {{-- PRODUCTOS --}}
            <h5>Productos trasladados</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th width="15%">Código</th>
                            <th width="45%">Descripción</th>
                            <th width="20%">Cantidad</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($traslado->movimientoDetalles as $detalle)

                        <tr>
                            <td>{{ $detalle->producto->codigo }}</td>

                            <td>{{ $detalle->producto->descripcion }}</td>

                            <td>{{ number_format($detalle->cantidad,2) }}</td>
                        </tr>

                        @endforeach

                    </tbody>

                </table>
            </div>

        </div>

    </div>

</div>

@endsection