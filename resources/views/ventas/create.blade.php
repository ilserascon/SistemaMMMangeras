@extends('layouts.stisla')

@section('title', 'Nueva Venta')

@section('content')

<div class="section">
<div class="section-header">
    <h1>Nueva Venta</h1>
</div>

<div class="card">
<div class="card-body">

<form method="POST" action="{{ route('ventas.store') }}" enctype="multipart/form-data">
@csrf

<div class="row">

<div class="col-md-4">
<label>Bodega</label>
<select name="bodega_id" id="bodegaSelect" class="form-control" required>
    <option value="">Seleccione</option>
    @foreach($bodegas as $b)
        <option value="{{ $b->id }}" 
            data-cliente="{{ $b->cliente->nombre }}" 
            data-cliente-id="{{ $b->cliente->id }}">
            {{ $b->nombre }}
        </option>
    @endforeach
</select>
</div>

<div class="col-md-4">
<label>Cliente</label>
<input type="text" id="clienteNombre" class="form-control" readonly>
<input type="hidden" name="cliente_id" id="clienteId">
</div>

<div class="col-md-4">
<label>Folio</label>
<input type="text" name="folio" class="form-control" required>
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

// Cliente automático
$('#bodegaSelect').change(function(){
    let selected = $(this).find(':selected');

    $('#clienteNombre').val(selected.data('cliente'));
    $('#clienteId').val(selected.data('cliente-id'));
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
        <td><input type="number" name="productos[${index}][cantidad]" class="form-control cantidad"></td>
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
        success: function(res){

            row.find('.productoId').val(res.id);
            row.find('.descripcion').text(res.descripcion);
            row.find('.stock').text(res.stock);

            row.find('.precio').val(res.precio);

        },
        error: function(){
            Swal.fire('Error', 'Producto no encontrado', 'error');
        }
    });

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