@extends('layouts.stisla')

@section('title', 'Facturas')

@section('content')
<div class="section">
    <div class="section-header">
        <h1>Facturas</h1>
        <div class="section-header-button ml-auto">
            @if(auth()->user()->esAdministrador())
            <a href="{{ route('facturas.createManual') }}" class="btn btn-primary">Registrar Factura Manual</a>
            <button class="btn btn-success" data-toggle="modal" data-target="#modalXml">
                <i class="fas fa-file-upload"></i> Cargar XML
            </button>
            @endif
        </div>
    </div>

    <div class="section-body">
    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

        <div class="card">
            <div class="card-body table-responsive">

            <form method="GET" action="{{ route('facturas.index') }}" class="row mb-3">

                <div class="col-md-3">
                    <label>Folio</label>
                    <input type="text" name="folio" class="form-control"
                        value="{{ request('folio') }}">
                </div>

                <div class="col-md-3">
                    <label>Fecha inicio</label>
                    <input type="date" name="fecha_inicio" class="form-control"
                        value="{{ request('fecha_inicio') }}">
                </div>

                <div class="col-md-3">
                    <label>Fecha fin</label>
                    <input type="date" name="fecha_fin" class="form-control"
                        value="{{ request('fecha_fin') }}">
                </div>

                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-primary me-2">Filtrar</button>&nbsp; 
                    <a href="{{ route('facturas.index') }}" class="btn btn-secondary">Limpiar</a>
                </div>

                <div class="col-12 mt-3 text-right">
                    <a href="{{ route('facturas.export', request()->query()) }}" class="btn btn-success">
                        <i class="fas fa-download"></i> Exportar Excel
                    </a>
                </div>

            </form>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Folio</th>
                            <th>Proveedor</th>
                            <th>Fecha</th>
                            <th>Total</th>
                            <th>Usuario</th>
                            <th>Estado Traslado</th>
                            <th width="150">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($facturas as $factura)
                            <tr>
                                <td>{{ $factura->folio }}</td>
                                <td>{{ $factura->proveedor }}</td>
                                <td>{{ $factura->fecha }}</td>
                                <td>${{ number_format($factura->total, 2) }}</td>
                                <td>{{ $factura->user->name }}</td>
                                <td>
                                    @if(!$factura->cancelado)
                                        @if($factura->estado_traslado == 'pendiente')
                                            <span class="badge badge-info">Pendiente</span>
                                        @elseif($factura->estado_traslado == 'parcial')
                                            <span class="badge badge-warning">Parcial</span>
                                        @else
                                            <span class="badge badge-success">Completo</span>
                                        @endif
                                    @else
                                        <span class="badge badge-danger">CANCELADA</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('facturas.show', $factura) }}" class="btn btn-info btn-sm" title="Ver Factura"><i class="fas fa-file"></i> </a>
                                    @if($factura->cancelado)
                                        <button type="button" class="btn btn-secondary btn-sm btn-motivo-cancelacion"
                                            data-toggle="modal" data-target="#modalMotivoCancelacion"
                                            data-folio="{{ $factura->folio }}"
                                            data-motivo="{{ $factura->motivo_cancelacion }}"
                                            title="Ver motivo de cancelación">
                                            <i class="fas fa-info-circle"></i>
                                        </button>
                                    @endif
                                    @if(auth()->user()->esAdministrador())
                                        @if($factura->estado_traslado != 'completo' && !$factura->cancelado)
                                            <a href="{{ route('traslados.fromFactura', $factura) }}" class="btn btn-success btn-sm" title="Generar Traslado">
                                                <i class="fas fa-exchange-alt"></i>
                                            </a>
                                        @endif
                                        @if(!$factura->cancelado)
                                            <button class="btn btn-danger btn-sm btn-cancelar" data-id="{{ $factura->id }}" data-folio="{{ $factura->folio }}" title="Cancelar Factura">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                
                {{ $facturas->appends(request()->query())->links() }}
            </div>
        </div>

    </div>

    <form id="form-cancelar" method="POST" style="display:none;">
        @csrf
        <input type="hidden" name="motivo_cancelacion" id="motivo-cancelacion-input">
    </form>

    <div class="modal fade" id="modalMotivoCancelacion" tabindex="-1" role="dialog" aria-labelledby="modalMotivoCancelacionLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-secondary text-white">
                    <h5 class="modal-title" id="modalMotivoCancelacionLabel">Motivo de cancelación</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p><strong>Folio:</strong> <span id="motivo-cancelacion-folio"></span></p>
                    <p id="motivo-cancelacion-texto" class="mb-0"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="modal fade" id="modalXml" tabindex="-1" style="z-index: 1050;">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Cargar Factura XML</h5>
                <button type="button" class="close" data-dismiss="modal">
                    &times;
                </button>
            </div>

            <form id="form-xml" 
                action="{{ route('facturas.cargarXml') }}" 
                method="POST" 
                enctype="multipart/form-data">

                @csrf

                <div class="modal-body">

                    <div class="form-group">
                        <label>Seleccionar archivo XML</label>
                        <input type="file" 
                            name="xml" 
                            class="form-control" 
                            accept=".xml" 
                            required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" 
                            class="btn btn-secondary" 
                            data-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="submit" 
                            class="btn btn-info">
                        Cargar
                    </button>
                </div>

            </form>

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
$('#modalMotivoCancelacion, #modalXml').appendTo('body');

document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.btn-cancelar').forEach(button => {

        button.addEventListener('click', function () {

            let facturaId = this.dataset.id;
            let folio = this.dataset.folio;

            Swal.fire({
                title: '¿Cancelar factura?',
                text: `Folio: ${folio}. Esta acción descontará los productos del inventario. Indica el motivo de cancelación.`,
                icon: 'warning',
                input: 'textarea',
                inputPlaceholder: 'Motivo de cancelación',
                inputAttributes: { 'aria-label': 'Motivo de cancelación' },
                inputValidator: (value) => {
                    if (!value || !value.trim()) {
                        return 'El motivo de cancelación es obligatorio.';
                    }
                    if (value.length > 1000) {
                        return 'El motivo no puede superar 1000 caracteres.';
                    }
                },
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, cancelar',
                cancelButtonText: 'No',
                reverseButtons: true
            }).then((result) => {

                if (result.isConfirmed) {

                    let form = document.getElementById('form-cancelar');
                    form.action = `/facturas/${facturaId}/cancelar`;
                    document.getElementById('motivo-cancelacion-input').value = result.value.trim();
                    form.submit();
                }
            });

        });

    });

    $('#modalMotivoCancelacion').on('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        document.getElementById('motivo-cancelacion-folio').textContent = button.dataset.folio;
        document.getElementById('motivo-cancelacion-texto').textContent = button.dataset.motivo || 'Sin motivo registrado.';
    });

});
</script>
@endsection