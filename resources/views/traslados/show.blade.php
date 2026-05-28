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
                            <th width="13%">Código</th>
                            <th width="35%">Descripción</th>
                            <th width="15%">Cantidad</th>
                            <th width="18%">Precio unitario</th>
                            <th width="19%">Total</th>
                        </tr>
                    </thead>

                    <tbody>

                        @php
                            $totalTraslado = 0;
                            $totalCantidad = 0;
                        @endphp

                        @foreach($traslado->movimientoDetalles as $detalle)

                        @php
                            $precioUnitario = $detalle->producto->precio ?? 0;
                            $totalLinea = $detalle->cantidad * $precioUnitario;
                            $totalTraslado += $totalLinea;
                            $totalCantidad += $detalle->cantidad;
                        @endphp

                        <tr>
                            <td>{{ $detalle->producto->codigo }}</td>
                            <td>{{ $detalle->producto->descripcion }}</td>
                            <td>{{ number_format($detalle->cantidad, 2) }}</td>
                            <td>${{ number_format($precioUnitario, 2) }}</td>
                            <td>${{ number_format($totalLinea, 2) }}</td>
                        </tr>

                        @endforeach

                    </tbody>

                    <tfoot>
                        <tr>
                            <td colspan="2" class="text-right"><strong>Total cantidad trasladada:</strong></td>
                            <td><strong>{{ number_format($totalCantidad, 2) }}</strong></td>
                            <td class="text-right"><strong>Total traslado:</strong></td>
                            <td><strong>${{ number_format($totalTraslado, 2) }}</strong></td>
                        </tr>
                    </tfoot>

                </table>
            </div>

        </div>

    </div>

</div>

@endsection