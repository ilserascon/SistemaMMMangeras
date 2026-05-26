@extends('layouts.stisla')

@section('title', 'Editar Venta')

@section('content')

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="section">
<div class="section-header d-flex justify-content-between">
    <h1>Editar Venta {{ $venta->folio }}</h1>
    <div class="section-header-button">
        <a href="{{ route('ventas.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
    </div>
</div>

<div class="card">
<div class="card-body">

<form method="POST" action="{{ route('ventas.update', $venta) }}">
    @csrf
    @method('PUT')

    <div class="row mb-3">
        <div class="col-md-4">
            <label>Folio</label>
            <input type="text" class="form-control" value="{{ $venta->folio }}" readonly>
        </div>
        <div class="col-md-4">
            <label>Cliente</label>
            <input type="text" class="form-control" value="{{ $venta->cliente->nombre }}" readonly>
        </div>
        <div class="col-md-4">
            <label>Bodega</label>
            <input type="text" class="form-control" value="{{ $venta->bodega->nombre }}" readonly>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label>Fecha de Venta</label>
            <input type="date" name="fecha" class="form-control" required value="{{ old('fecha', $venta->fecha) }}" max="{{ date('Y-m-d') }}">
        </div>
        <div class="col-md-6">
            <label>Estado</label>
            <input type="text" class="form-control" value="{{ ucfirst($venta->estado) }}" readonly>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-12">
            <label>Observación</label>
            <textarea name="observacion" class="form-control" rows="3">{{ old('observacion', $venta->observacion) }}</textarea>
        </div>
    </div>

    <hr>

    <div class="mb-3">
        <h5>Productos</h5>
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
                @foreach($venta->detalles as $detalle)
                    <tr>
                        <td>{{ $detalle->producto->codigo }}</td>
                        <td>{{ $detalle->producto->descripcion }}</td>
                        <td>{{ $detalle->cantidad }}</td>
                        <td>${{ number_format($detalle->precio, 2) }}</td>
                        <td>${{ number_format($detalle->cantidad * $detalle->precio, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="text-right mb-3">
        <h4>Total: ${{ number_format($venta->total, 2) }}</h4>
    </div>

    <button class="btn btn-success">Actualizar Venta</button>
</form>

</div>
</div>
</div>

@endsection
