@extends('layouts.stisla')

@section('title', 'Registrar Traslado')
@section('content')
<div class="section">
    <div class="section-header">
        <h1>Registrar Traslado</h1>
    </div>
    <div class="section-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('traslados.store') }}">
                    @csrf

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Bodega Origen</label>
                                <select name="bodega_origen_id" class="form-control" required>
                                    <option value="">Seleccione...</option>
                                    @foreach($bodegasOrigen as $bodega)
                                        <option value="{{ $bodega->id }}"
                                            {{ old('bodega_origen_id') == $bodega->id ? 'selected' : '' }}>
                                            {{ $bodega->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Bodega Destino</label>
                                <select name="bodega_destino_id" class="form-control" required>
                                    <option value="">Seleccione...</option>
                                    @foreach($bodegasDestino as $bodega)
                                        <option value="{{ $bodega->id }}"
                                            {{ old('bodega_destino_id') == $bodega->id ? 'selected' : '' }}>
                                            {{ $bodega->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Fecha del Traslado</label>
                                <input type="date" name="fecha" class="form-control" required
                                    value="{{ old('fecha', date('Y-m-d')) }}"
                                    max="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Observación</label>
                                <textarea name="observacion" class="form-control" rows="3">{{ old('observacion') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <div class="row col-md-12">

                            <div class="d-flex justify-content-between mb-2">
                                <h5>Productos</h5> &nbsp;
                                <button type="button" id="btnAgregarProducto" class="btn btn-warning btn-sm">
                                    + Agregar
                                </button>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered" id="tablaProductos">
                                    <thead class="thead-light">
                                        <tr>
                                            <th width="12%">Código</th>
                                            <th width="33%">Descripción</th>
                                            <th width="10%">Stock</th>
                                            <th width="15%">Precio</th>
                                            <th width="15%">Cantidad</th>
                                            <th width="5%"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>

                        </div>

                    </div>

                    <div class="text-right mt-3">
                        <a href="{{ route('traslados.index') }}" class="btn btn-secondary">Cancelar</a>

                        <button type="submit" class="btn btn-success">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Correcto',
    text: "{{ session('success') }}"
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
    icon: 'error',
    title: 'Error',
    text: "{{ session('error') }}"
});
</script>
@endif
@endsection

@section('scripts')
<script>
let index = 0;

$('#btnAgregarProducto').click(function(){

    $('#tablaProductos tbody').append(`
        <tr>
            <td>
                <input type="text" 
                    name="productos[${index}][codigo]" 
                    class="form-control codigoProducto" required>

                <input type="hidden" 
                    name="productos[${index}][producto_id]" 
                    class="productoId">
            </td>

            <td class="descripcionProducto text-left"></td>

            <td>
                <span class="badge badge-info stockProducto" 
                    data-stock="0">0</span>
            </td>

            <td>
                $<span class="precioProducto">0.00</span>
            </td>

            <td>
                <input type="number"
                    step="1"
                    min="1"
                    value="1"
                    name="productos[${index}][cantidad]" 
                    class="form-control cantidadProducto" required>
            </td>

            <td>
                <button type="button" 
                        class="btn btn-danger btn-sm btnEliminar">
                    ✕
                </button>
            </td>
        </tr>
    `);

    index++;
});

// Eliminar fila
$(document).on('click', '.btnEliminar', function(){
    $(this).closest('tr').remove();
});


// Buscar producto al salir del input
$(document).on('blur', '.codigoProducto', function(){

    let row = $(this).closest('tr');
    let codigo = $(this).val();
    let bodegaOrigen = $('select[name="bodega_origen_id"]').val();

    if(!codigo){
        Swal.fire('Error', 'Ingrese el código del producto', 'error');
        return;
    }
    if(!bodegaOrigen){
        Swal.fire('Error', 'Seleccione bodega origen primero', 'error');
        return;
    }

    $.ajax({
        url: "{{ route('productos.buscar') }}",
        data: {
            codigo: codigo,
            bodega_id: bodegaOrigen
        },
        success: function(response){ 

            row.find('.productoId').val(response.id);
            row.find('.descripcionProducto').text(response.descripcion);

            row.find('.stockProducto')
                .text(response.stock)
                .attr('data-stock', response.stock);

            // Rellenar precio (si viene)
            if(typeof response.precio !== 'undefined'){
                let precio = parseFloat(response.precio) || 0;
                row.find('.precioProducto').text(precio.toFixed(2));
            }

            // 🔹 Ajustar tipo de cantidad según unidad
            let cantidadInput = row.find('.cantidadProducto');

            let unidad = response.unidad.toLowerCase();

            if (unidad.includes('PIEZA') || unidad.includes('PZA')) {

                cantidadInput.attr('step', '1');
                cantidadInput.attr('min', '1');

                // Redondear si tenía decimales
                let valor = parseFloat(cantidadInput.val()) || 1;
                cantidadInput.val(Math.round(valor));

            } 
            else if (unidad.includes('metro') || unidad === 'm') {

                cantidadInput.attr('step', '0.01');
                cantidadInput.attr('min', '0.01');

            }

        },
        error: function(){
            Swal.fire('Error', 'Producto no encontrado', 'error');
        }
    });

});


// Validar cantidad vs stock
$(document).on('blur', '.cantidadProducto', function(){

    let row = $(this).closest('tr');
    let cantidad = parseFloat($(this).val());
    let stock = parseFloat(row.find('.stockProducto').attr('data-stock'));

    if(cantidad > stock){
        Swal.fire('Error', 'Cantidad supera el stock disponible', 'error');
        $(this).val('');
    }

});


// Actualizar stock si cambia bodega origen
$('select[name="bodega_origen_id"]').change(function(){

    $('#tablaProductos tbody tr').each(function(){

        let row = $(this);
        let codigo = row.find('.codigoProducto').val();

        if(!codigo) return;

        $.ajax({
            url: "{{ route('productos.buscar') }}",
            data: {
                codigo: codigo,
                bodega_id: $('select[name="bodega_origen_id"]').val()
            },
            success: function(response){
                row.find('.stockProducto')
                    .text(response.stock)
                    .attr('data-stock', response.stock);
                if(typeof response.precio !== 'undefined'){
                    let precio = parseFloat(response.precio) || 0;
                    row.find('.precioProducto').text(precio.toFixed(2));
                }
            }
        });

    });

});

$('form').submit(function(event){
    event.preventDefault();

    let totalCantidad = 0;
    let totalPrecio = 0;
    let tieneProductos = false;
    let formulario = this;

    $('#tablaProductos tbody tr').each(function(){
        let cantidad = parseFloat($(this).find('.cantidadProducto').val()) || 0;
        let precio = parseFloat($(this).find('.precioProducto').text()) || 0;

        if(cantidad > 0){
            tieneProductos = true;
            totalCantidad += cantidad;
            totalPrecio += cantidad * precio;
        }
    });

    if(!tieneProductos){
        Swal.fire('Error', 'Debe agregar al menos un producto con cantidad válida antes de guardar.', 'error');
        return;
    }

    Swal.fire({
        icon: 'question',
        title: 'Confirmar traslado',
        html: `¿Desea guardar el traslado?<br><strong>Cantidad total:</strong> ${totalCantidad}<br><strong>Precio total:</strong> $${totalPrecio.toFixed(2)}`,
        showCancelButton: true,
        confirmButtonText: 'Sí, guardar',
        cancelButtonText: 'No, cancelar',
    }).then((result) => {
        if(result.isConfirmed){
            formulario.submit();
        }
    });
});
</script>
@endsection