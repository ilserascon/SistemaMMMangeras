@extends('layouts.stisla')

@section('title', 'Nueva Venta')

@section('content')

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="section">
<div class="section-header">
    <h1>Nueva Venta</h1>
</div>

<div class="card">
<div class="card-body">

<form method="POST" action="{{ route('ventas.store') }}" enctype="multipart/form-data">
@csrf

<div class="row">

<div class="col-md-6">
<label>Folio</label>
<input type="text" name="folio" class="form-control" required>
</div>

<div class="col-md-6">
<label>Fecha de Venta</label>
<input type="date" name="fecha" class="form-control" required max="{{ date('Y-m-d') }}">
</div>
</div>

<div class="row mt-3">
<div class="col-md-6">
<label>Bodega</label>
<select name="bodega_id" id="bodegaSelect" class="form-control" required>
    <option value="">Seleccione</option>
    @foreach($bodegas as $b)
        <option value="{{ $b->id }}">{{ $b->nombre }}</option>
    @endforeach
</select>
</div>

<div class="col-md-6">
<label>Cliente</label>
<select name="cliente_id" id="clienteSelect" class="form-control" required>
    <option value="">Seleccione</option>
    @foreach($clientes as $c)
        <option value="{{ $c->id }}">{{ $c->nombre }}</option>  
    @endforeach
</select>
</div>

</div>

<div class="row mt-3">

<div class="col-md-6">
<label>Observación</label>
<textarea name="observacion" class="form-control"></textarea>
</div>

<div class="col-md-6">
<label>Comprobante</label>
<input type="file" name="comprobante" class="form-control" accept="image/*">
<img id="preview" style="max-width:150px;margin-top:10px;display:none;">
</div>

</div>

<hr>
<div class="d-flex justify-content-between mb-2">
    <h5>Productos</h5>&nbsp;
    <button type="button" id="addProducto" class="btn btn-warning btn-sm">
        + Agregar
    </button>
</div>

<table class="table table-bordered" id="tablaProductos">
<thead>
<tr>
    <th>Código</th>
    <th>Descripción</th>
    <th>Stock</th>
    <th>Cantidad</th>
    <th>Precio</th>
    <th></th>
</tr>
</thead>
<tbody></tbody>
</table>

<div class="mt-3">
    <button class="btn btn-success">Guardar Venta</button>
</div>

</form>

</div>
</div>
</div>

@endsection

@section('scripts')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

//boton guardar con sweetalert2
$('form').submit(function(e){
    e.preventDefault();

    let totalCantidad = 0;
    let totalPrecio = 0;
    let tieneProductos = false;
    let filas = $('#tablaProductos tbody tr');

    filas.each(function(){
        let cantidad = parseFloat($(this).find('.cantidad').val()) || 0;
        let precio = parseFloat($(this).find('.precio').val()) || 0;

        if(cantidad > 0){
            tieneProductos = true;
            totalCantidad += cantidad;
            totalPrecio += cantidad * precio;
        }
    });

    if(!tieneProductos){
        Swal.fire('Error', 'Agrega al menos un producto con cantidad válida antes de guardar.', 'error');
        return;
    }

    Swal.fire({
        title: '¿Está seguro de guardar esta venta?',
        icon: 'question',
        html: `Cantidad total: <strong>${totalCantidad}</strong><br>Precio total: <strong>$${totalPrecio.toFixed(2)}</strong>`,
        showCancelButton: true,
        confirmButtonText: 'Sí, guardar',
        cancelButtonText: 'No, cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            this.submit();
        }
    });
});

// Preview imagen
$('input[name="comprobante"]').change(function(e){
    let file = e.target.files[0];
    if(file){
        let reader = new FileReader();
        reader.onload = function(e){
            $('#preview').attr('src', e.target.result).show();
        }
        reader.readAsDataURL(file);
    }
});

// Agregar producto
$('#addProducto').click(function(){
    let index = $('#tablaProductos tbody tr').length;

    let row = `<tr>
        <td><input type="text" class="form-control codigoProducto"></td>
        <td class="descripcion"></td>
        <td class="stock"></td>
        <td><input type="number"
            step="1"
            min="1"
            value="1"
            name="productos[${index}][cantidad]" 
            class="form-control cantidad" required></td>
        <td><input type="number" name="productos[${index}][precio]" class="form-control precio" readonly></td>
        <td><button type="button" class="btn btn-danger remove">X</button></td>

        <input type="hidden" name="productos[${index}][producto_id]" class="productoId">
    </tr>`;

    $('#tablaProductos tbody').append(row);
});

// Eliminar fila
$(document).on('click','.remove', function(){
    $(this).closest('tr').remove();
});

// Buscar producto
$(document).on('blur', '.codigoProducto', function(){

    let row = $(this).closest('tr');
    let codigo = $(this).val();
    let bodega = $('#bodegaSelect').val();

    if(!codigo || !bodega){
        Swal.fire('Error', 'Seleccione bodega primero', 'error');
        return;
    }
    

    $.ajax({
        url: "{{ route('productos.buscar') }}",
        data: { codigo: codigo, bodega_id: bodega },
        success: function(response){ 

            row.find('.productoId').val(response.id);
            row.find('.descripcion').text(response.descripcion);
            row.find('.precio').val(response.precio);
            row.find('.stock')
                .text(response.stock)
                .attr('data-stock', response.stock);

            // Guardar unidad en la fila
            row.attr('data-unidad', response.unidad);

            // 🔹 Ajustar tipo de cantidad según unidad
            let cantidadInput = row.find('.cantidad');

            let unidad = response.unidad.toLowerCase();

            if (unidad.includes('pieza') || unidad.includes('pza')) {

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

$(document).on('input', '.cantidad', function() {

    let row = $(this).closest('tr');

    let unidad = row.attr('data-unidad');

    if (!unidad) return;

    unidad = unidad.toLowerCase();

    if (unidad.includes('pieza') || unidad.includes('pza')) {

        let valor = $(this).val();

        if (valor.includes('.')) {

            $(this).val(valor.split('.')[0]);

        }

    }

});

$(document).on('input', '.cantidad', function(){

    let row = $(this).closest('tr');

    let cantidad = parseFloat($(this).val()) || 0;
    let stock = parseFloat(row.find('.stock').text()) || 0;

    if(cantidad > stock){

        Swal.fire({
            icon: 'error',
            title: 'Stock insuficiente',
            text: 'No puedes vender más de lo disponible'
        });

        $(this).val(stock);
    }

});

</script>

@endsection