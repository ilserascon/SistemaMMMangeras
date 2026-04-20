@extends('layouts.stisla')

@section('title', 'Registrar Devolución')
@section('content')
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
<div class="section">
    <div class="section-header">
        <h1>Registrar Devolución</h1>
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
                <form method="POST" action="{{ route('devoluciones.store') }}">
                    @csrf

                    <div class="row">

                        <div class="col-md-6 form-group">
                            <label>Bodega</label>
                            <select name="bodega_id" class="form-control">
                                <option value="">Seleccione Bodega</option>
                                @foreach($bodegas as $b)
                                    <option value="{{ $b->id }}">{{ $b->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>Observación</label>
                            <textarea name="observacion" class="form-control"></textarea>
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
                                            <th width="15%">Código</th>
                                            <th width="35%">Descripción</th>
                                            <th width="10%">Stock</th>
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
                        <a href="{{ route('devoluciones.index') }}" class="btn btn-secondary">Cancelar</a>

                        <button type="button" id="btnGuardarDevolucion" class="btn btn-success">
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

$('#btnGuardarDevolucion').click(function(){

    Swal.fire({
        title: 'Confirmación requerida',
        text: 'Ingrese la contraseña del administrador para continuar',
        input: 'password',
        inputPlaceholder: 'Contraseña',
        showCancelButton: true,
        confirmButtonText: 'Validar',
        cancelButtonText: 'Cancelar',
        inputAttributes: {
            autocapitalize: 'off',
            autocorrect: 'off'
        }
    }).then((result) => {

        if(result.isConfirmed){

            let password = result.value;

            $.ajax({
                url: "{{ route('validar.password.admin') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    password: password
                },
                success: function(response){

                    if(response.success){

                        // contraseña correcta → enviar formulario
                        $('form').submit();

                    }else{

                        Swal.fire(
                            'Error',
                            'Contraseña incorrecta',
                            'error'
                        );

                    }

                }
            });

        }

    });

});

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
                <input type="number"
                    step="1"
                    min="1"
                    value="1"
                    name="productos[${index}][cantidad]"
                    class="form-control cantidadProducto"
                    required>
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
    let bodegaOrigen = $('select[name="bodega_id"]').val();

    if(!codigo){
        Swal.fire('Error', 'Ingrese el código del producto', 'error');
        return;
    }
    if(!bodegaOrigen){
        Swal.fire('Error', 'Seleccione bodega primero', 'error');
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

            // Guardar unidad en la fila
            row.attr('data-unidad', response.unidad);

            let cantidadInput = row.find('.cantidadProducto');

            let unidad = response.unidad.toLowerCase();

            if (unidad.includes('pieza') || unidad.includes('pza')) {

                cantidadInput.attr('step', '1');
                cantidadInput.attr('min', '1');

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

$(document).on('input', '.cantidadProducto', function() {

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


// Actualizar stock si cambia bodega origen
$('select[name="bodega_id"]').change(function(){

    $('#tablaProductos tbody tr').each(function(){

        let row = $(this);
        let codigo = row.find('.codigoProducto').val();

        if(!codigo) return;

        $.ajax({
            url: "{{ route('productos.buscar') }}",
            data: {
                codigo: codigo,
                bodega_id: $('select[name="bodega_id"]').val()
            },
            success: function(response){
                row.find('.stockProducto')
                    .text(response.stock)
                    .attr('data-stock', response.stock);
            }
        });

    });

});

$('form').on('submit', function(e) {

    let error = false;

    $('#tablaProductos tbody tr').each(function() {

        let unidad = $(this).attr('data-unidad');

        let cantidadInput = $(this).find('.cantidadProducto');

        let cantidad = cantidadInput.val();

        if (!unidad) return;

        unidad = unidad.toLowerCase();

        // Si es PIEZA → no permitir decimales
        if (unidad.includes('pieza') || unidad.includes('pza')) {

            if (cantidad.includes('.')) {

                alert('Los productos por PIEZA deben tener cantidades enteras.');

                cantidadInput.focus();

                error = true;

                return false; // salir del each
            }

        }

    });

    if (error) {
        e.preventDefault(); // ⛔ detener envío
    }

});
</script>
@endsection