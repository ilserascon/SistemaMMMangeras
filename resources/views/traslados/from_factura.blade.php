@extends('layouts.stisla')

@section('title', 'Traslados')

@section('content')
<div class="section">
    <div class="section-header">
        <h1>Traslado desde Factura: {{ $factura->folio }}</h1>
    </div>

    <div class="section-body">
        <div class="card">
            <div class="card-body table-responsive">
                @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                <p>
                <strong>Proveedor:</strong> {{ $factura->proveedor }} <br>
                <strong>Fecha:</strong> {{ $factura->fecha }}
                </p>

                <form method="POST" action="{{ route('traslados.storeFromFactura', $factura) }}">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label>Bodega Destino</label>
                            <select name="bodega_destino_id" class="form-control" required>
                                <option value="">Seleccione una bodega</option>
                                @foreach($bodegas as $b)
                                    <option value="{{ $b->id }}">{{ $b->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>Seleccionar</th>
                        <th>Código</th>
                        <th>Descripción</th>
                        <th>Cantidad Factura</th>
                        <th>Cantidad Pendiente</th>
                        <th>Cantidad a trasladar</th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($factura->detalles as $i => $detalle)

                    <tr>
                        <td>
                            <input type="checkbox" class="checkProducto">
                        </td>

                        <td>{{ $detalle->producto->codigo }}</td>

                        <td>{{ $detalle->producto->descripcion }}</td>

                        <td>{{ $detalle->cantidad }}</td>
                        <td>{{ $detalle->pendiente }}</td>

                        <td>
                            <input type="number"
                                name="productos[{{ $i }}][cantidad]"
                                class="form-control cantidadInput"
                                step="0.01"
                                max="{{ $detalle->pendiente }}"
                                disabled>

                            <input type="hidden"
                                name="productos[{{ $i }}][producto_id]"
                                value="{{ $detalle->producto_id }}">
                        </td>
                    </tr>

                    @endforeach
                    </tbody>
                    </table>

                    <button class="btn btn-success">Guardar Traslado</button>
                </form>

                
            </div>
        </div>
    </div>
</div>

@endsection
@section('scripts')
<script>
$(document).on('change', '.checkProducto', function(){

    let row = $(this).closest('tr');
    let input = row.find('.cantidadInput');

    if($(this).is(':checked')){
        input.prop('disabled', false);
    }else{
        input.prop('disabled', true).val('');
    }

});
</script>
@endsection