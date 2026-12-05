@extends('layouts.stisla')

@section('title', 'Ventas')

@section('content')

<div class="section">

    <div class="section-header d-flex justify-content-between">
        <h1>Notas de Venta</h1>
        <div class="section-header-button">
            @if(auth()->user()->esAdministrador())
            <a href="{{ route('ventas.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Nueva Venta</a>
            @endif
        </div>
    </div>

    <div class="card">

        <div class="card-body">

            {{-- FILTROS --}}
            <form method="GET" class="mb-3">
                <div class="row">

                    <div class="col-md-3">
                        <label>Cliente</label>
                        <select name="cliente_id" class="form-control">
                            <option value="">Todos</option>
                            @foreach(\App\Models\Cliente::all() as $c)
                                <option value="{{ $c->id }}" {{ request('cliente_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>Bodega</label>
                        <select name="bodega_id" class="form-control">
                            <option value="">Todas</option>
                            @foreach($bodegas as $bodega)
                                <option value="{{ $bodega->id }}" {{ request('bodega_id') == $bodega->id ? 'selected' : '' }}>
                                    {{ $bodega->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>Fecha Inicio</label>
                        <input type="date" name="fecha_inicio" class="form-control" value="{{ request('fecha_inicio') }}">
                    </div>

                    <div class="col-md-3">
                        <label>Fecha Fin</label>
                        <input type="date" name="fecha_fin" class="form-control" value="{{ request('fecha_fin') }}">
                    </div>

                </div>

                <div class="row mt-3">
                    <div class="col-md-3 d-flex align-items-end">
                        <button class="btn btn-primary w-100">Filtrar</button>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <a href="{{ route('ventas.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <a href="{{ route('ventas.export', request()->query()) }}" class="btn btn-success w-100">Exportar Excel</a>
                    </div>
                </div>
            </form>

            {{-- TABLA --}}
            <div class="table-responsive">
                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>Folio</th>
                            <th>Cliente</th>
                            <th>Bodega</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th width="200">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($ventas as $v)
                        <tr>
                            <td>{{ $v->folio }}</td>
                            <td>{{ $v->cliente->nombre }}</td>
                            <td>{{ $v->bodega->nombre }}</td>
                            <td>${{ number_format($v->total,2) }}</td>
                            <td>
                                @if($v->estado == 'pendiente')
                                    <span class="badge badge-warning">Pendiente</span>
                                @elseif($v->estado == 'pagada')
                                    <span class="badge badge-success">Pagada</span>
                                @else
                                    <span class="badge badge-danger">Cancelada</span>
                                @endif
                            </td>
                            <td>{{ $v->fecha }}</td>

                            <td>

                                <a href="{{ route('ventas.show', $v) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>

                                @if($v->estado == 'cancelada')
                                    <button type="button" class="btn btn-secondary btn-sm motivoCancelacionBtn"
                                        data-toggle="modal" data-target="#modalMotivoCancelacion"
                                        data-folio="{{ $v->folio }}"
                                        data-motivo="{{ $v->motivo_cancelacion }}"
                                        title="Ver motivo de cancelación">
                                        <i class="fas fa-info-circle"></i>
                                    </button>
                                @endif

                                @if(auth()->user()->esAdministrador() && $v->estado == 'pendiente')
                                    <a href="{{ route('ventas.edit', $v) }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <button class="btn btn-success btn-sm pagarBtn" data-id="{{ $v->id }}">
                                        <i class="fas fa-check"></i>
                                    </button>

                                    <button class="btn btn-danger btn-sm cancelarBtn" data-id="{{ $v->id }}">
                                        <i class="fas fa-times"></i>
                                    </button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Sin registros</td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{ $ventas->links() }}

        </div>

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
                            <p><strong>Folio:</strong> <span id="motivoCancelacionFolio"></span></p>
                            <p id="motivoCancelacionTexto" class="mb-0"></p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

$('#modalMotivoCancelacion').appendTo('body');

$('.pagarBtn').click(function(){

    let id = $(this).data('id');

    Swal.fire({
        title: '¿Marcar como pagada?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Sí'
    }).then((result) => {

        if(result.isConfirmed){

            let form = $('<form>', {
                method: 'POST',
                action: '/ventas/' + id + '/estado'
            });

            form.append('@csrf');
            form.append('<input type="hidden" name="estado" value="pagada">');

            $('body').append(form);
            form.submit();
        }

    });
});

$('.cancelarBtn').click(function(){

    let id = $(this).data('id');

    Swal.fire({
        title: '¿Cancelar venta?',
        text: 'Se devolverá el inventario. Indica el motivo de cancelación.',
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
        confirmButtonText: 'Sí'
    }).then((result) => {

        if(result.isConfirmed){

            let form = $('<form>', {
                method: 'POST',
                action: '/ventas/' + id + '/estado'
            });

            form.append('@csrf');
            form.append('<input type="hidden" name="estado" value="cancelada">');
            form.append($('<input>', {
                type: 'hidden',
                name: 'motivo_cancelacion',
                value: result.value.trim()
            }));

            $('body').append(form);
            form.submit();
        }

    });
});

$('#modalMotivoCancelacion').on('show.bs.modal', function(event){
    const button = event.relatedTarget;
    document.getElementById('motivoCancelacionFolio').textContent = button.dataset.folio;
    document.getElementById('motivoCancelacionTexto').textContent = button.dataset.motivo || 'Sin motivo registrado.';
});

</script>
@endsection