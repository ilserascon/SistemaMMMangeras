@extends('layouts.stisla')

@section('title', 'Movimientos del Producto')

@section('content')
<div class="section">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h1>Movimientos de {{ $producto->codigo }} - {{ $producto->descripcion }}</h1>
        <a href="{{ route('productos.index') }}" class="btn btn-secondary">
            <span class="fas fa-arrow-left"></span> Volver
        </a>
    </div>

    <div class="section-body">
        <div class="card">
            <div class="card-header">
                <h4>Historial de Movimientos</h4>
            </div>
            <div class="card-body">
                @if($movimientos->isEmpty())
                    <p>No hay movimientos registrados para este producto.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Tipo</th>
                                    <th>Cantidad</th>
                                    <th>Bodega Origen</th>
                                    <th>Bodega Destino</th>
                                    <th>Fecha</th>
                                    <th>Usuario</th>
                                    <th>&nbsp;</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($movimientos as $movimiento)
                                    <tr>
                                        <td>{{ ucfirst($movimiento->tipo) }}</td>
                                        <td>{{ $movimiento->cantidad }}</td>
                                        <td>{{ $movimiento->bodega_origen ? $movimiento->bodega_origen : 'N/A' }}</td>
                                        <td>{{ $movimiento->bodega_destino ? $movimiento->bodega_destino : 'N/A' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($movimiento->created_at)->format('d/m/Y H:i') }}</td>
                                        <td>{{ $movimiento->usuario }}</td>
                                        <td>
                                            @if($movimiento->tipo === 'Entrada' && ((int) $movimiento->factura_cancelada === 1 || (int) $movimiento->movimiento_cancelado === 1))
                                                <span class="badge badge-danger mb-1">Entrada cancelada</span>
                                            @endif

                                            @if($movimiento->tipo === 'Traslado')
                                                <a href="{{ route('traslados.show', $movimiento->id) }}" class="btn btn-sm btn-info">
                                                    <span class="fas fa-eye"></span> Ver Traslado
                                                </a>
                                            @elseif($movimiento->tipo === 'Venta')
                                                <a href="{{ route('ventas.show', $movimiento->venta_id) }}" class="btn btn-sm btn-info">
                                                    <span class="fas fa-eye"></span> Ver Venta
                                                </a>
                                            @elseif($movimiento->tipo === 'Devolucion')
                                                <a href="{{ route('devoluciones.show', $movimiento->id) }}" class="btn btn-sm btn-info">
                                                    <span class="fas fa-eye"></span> Ver Devolución
                                                </a>
                                            @elseif($movimiento->tipo === 'Desecho')
                                                <a href="{{ route('desechos.show', $movimiento->id) }}" class="btn btn-sm btn-info">
                                                    <span class="fas fa-eye"></span> Ver Desecho
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection