@extends('layouts.stisla')

@section('title', 'Captura Manual de Factura')

@section('content')
<div class="section">
    <div class="section-header">
        <h1>Captura Manual de Factura</h1>
    </div>

    <div class="section-body">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @error('productos')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror

    <div class="card">
        <div class="card-body">
            <form action="{{ route('facturas.storeManual') }}" method="POST" id="facturaForm">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <label>Folio</label>
                        <input type="text" name="folio" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label>Fecha</label>
                        <input type="date" name="fecha" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <label>Proveedor</label>
                        <input type="text" name="proveedor" class="form-control" required>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-12">
                        <label>Contraseña de administrador</label>
                        <input type="password" name="password_admin" id="passwordAdmin" class="form-control" required>
                        <small class="form-text text-muted">Ingrese la contraseña del usuario Administrador para confirmar la creación de esta factura.</small>
                    </div>
                </div>

                <hr>

                <h4>
                    Productos 
                    <button type="button" class="btn btn-warning btn-sm" id="addProducto"><i class="fas fa-plus"></i> Agregar</button>
                </h4>

                <table class="table table-bordered" id="productosTable">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Descripción</th>
                            <th>Unidad</th>
                            <th>C. ProdServ</th>
                            <th>Cantidad</th>
                            <th>Precio</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>

                <div class="mt-3">
                    <button class="btn btn-success">Guardar Factura</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>

$(document).ready(function() {
    $('#addProducto').click(function() {
        let index = $('#productosTable tbody tr').length;

        let row = `<tr>
            <td><input type="text" name="productos[${index}][codigo]" class="form-control codigoInput" required></td>
            <td><input type="text" name="productos[${index}][descripcion]" class="form-control descripcionInput" required></td>
            <td><input type="text" name="productos[${index}][unidad]" class="form-control unidadInput" required></td>
            <td><input type="text" name="productos[${index}][cprodserv]" class="form-control cProdServInput" required></td>
            <td><input type="number" name="productos[${index}][cantidad]" class="form-control cantidadInput" value="1" step="0.01" min="0.01" required></td>
            <td><input type="number" name="productos[${index}][precio]" class="form-control precioInput" value="0.00" step="0.01" min="0.00" required></td>
            <td><button type="button" class="btn btn-danger removeRow"><i class="fas fa-trash"></i></button></td>
        </tr>`;
        $('#productosTable tbody').append(row);
    });

    $('#productosTable').on('click', '.removeRow', function() {
        $(this).closest('tr').remove();
    });

    // Detectar cambio en unidad
    $('#productosTable').on('input', '.unidadInput', function() {

        let unidad = $(this).val().toLowerCase();
        let row = $(this).closest('tr');
        let cantidadInput = row.find('.cantidadInput');

        // Si es PIEZA → enteros
        if (unidad === 'pieza' || unidad === 'pza' || unidad === 'pz') {

            cantidadInput.attr('step', '1');
            cantidadInput.attr('min', '1');

            // Quitar decimales si tenía
            let valor = parseFloat(cantidadInput.val());
            cantidadInput.val(Math.round(valor));

        } 
        // Si es METRO → decimales
        else if (unidad === 'metro' || unidad === 'm' || unidad === 'mts') {

            cantidadInput.attr('step', '0.01');
            cantidadInput.attr('min', '0.01');

        }

    });

    function showError(title, message) {
        if (typeof Swal !== 'undefined') {
            Swal.fire(title, message, 'error');
        } else {
            alert(title + '\n' + message);
        }
    }

    $('#facturaForm').submit(function(event) {
        event.preventDefault();

        let password = $('#passwordAdmin').val().trim();
        if (!password) {
            showError('Error', 'Ingrese la contraseña del usuario ID 1.');
            return;
        }

        let token = $(this).find('input[name="_token"]').val();

        $.ajax({
            url: '{{ route('validar.password.admin') }}',
            method: 'POST',
            data: {
                _token: token,
                password: password
            },
            success: function(response) {
                if (response.success) {
                    $('#facturaForm')[0].submit();
                } else {
                    showError('Error', 'Contraseña inválida para el usuario Administrador.');
                }
            },
            error: function() {
                showError('Error', 'No se pudo validar la contraseña. Intente de nuevo.');
            }
        });
    });
});
</script>
@endsection