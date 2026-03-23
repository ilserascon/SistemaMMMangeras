@extends('layouts.stisla')

@section('title', 'Detalle Venta')

@section('content')

<div class="section">

<div class="section-header d-flex justify-content-between">
    <h1>Venta {{ $venta->folio }}</h1>
    <div class="section-header-button">
        <a href="{{ route('ventas.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
    </div>
</div>

<div class="card">
    <div class="card-body">

        <div class="row mb-3">

            <div class="col-md-4"><strong>Cliente:</strong> {{ $venta->cliente->nombre }}</div>
            <div class="col-md-4"><strong>Bodega:</strong> {{ $venta->bodega->nombre }}</div>
            <div class="col-md-4"><strong>Estado:</strong> {{ ucfirst($venta->estado) }}</div>

        </div>

        <div class="row mb-3">
            <div class="col-md-4"><strong>Fecha:</strong> {{ $venta->fecha }}</div>
            <div class="col-md-8"><strong>Observación:</strong> {{ $venta->observacion }}</div>
        </div>

        @if($venta->comprobante)
        <div class="mt-3">
            <strong>Comprobante:</strong><br>

            <img src="{{ asset('storage/'.$venta->comprobante) }}" 
                width="200"
                style="cursor:pointer; border:1px solid #ddd; padding:4px;"
                data-toggle="modal" 
                data-target="#modalComprobante">
        </div>
        @endif

        <table class="table table-bordered">
        <thead>
        <tr>
            <th>Código</th>
            <th>Descripción</th>
            <th>Cantidad</th>
            <th>Precio</th>
            <th>Importe</th>
        </tr>
        </thead>

        <tbody>
        @foreach($venta->detalles as $d)
        <tr>
            <td>{{ $d->producto->codigo }}</td>
            <td>{{ $d->producto->descripcion }}</td>
            <td>{{ $d->cantidad }}</td>
            <td>${{ number_format($d->precio,2) }}</td>
            <td>${{ number_format($d->importe,2) }}</td>
        </tr>
        @endforeach
        </tbody>
        </table>

        <div class="text-right">
            <h4>Total: ${{ number_format($venta->total,2) }}</h4>
        </div>

    </div>
</div>


</div>

<!-- Modal Comprobante -->
@if($venta->comprobante)
<div class="modal fade" id="modalComprobante" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Comprobante</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body text-center">
                <img src="{{ asset('storage/'.$venta->comprobante) }}" 
                     class="img-fluid">
            </div>

        </div>
    </div>
</div>
@endif

@endsection