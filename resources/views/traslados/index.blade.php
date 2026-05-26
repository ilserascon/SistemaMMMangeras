@extends('layouts.stisla')

@section('title', 'Traslados')

@section('content')
<div class="section">
    <div class="section-header">
        <h1>Traslados</h1>
        <div class="section-header-button ml-auto">
            @if(auth()->user()->esAdministrador())
            <a href="{{ route('traslados.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nuevo Traslado
            </a>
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
                <form method="GET" class="mb-3">
                    <div class="row">

                        <div class="col-md-3">
                            <label>Bodega Origen</label>
                            <select name="bodega_origen_id" class="form-control">
                                <option value="">Todas</option>
                                @foreach($bodegasOrigen as $b)
                                    <option value="{{ $b->id }}"
                                        {{ request('bodega_origen_id') == $b->id ? 'selected' : '' }}>
                                        {{ $b->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label>Bodega Destino</label>
                            <select name="bodega_destino_id" class="form-control">
                                <option value="">Todas</option>
                                @foreach($bodegasDestino as $b)
                                    <option value="{{ $b->id }}"
                                        {{ request('bodega_destino_id') == $b->id ? 'selected' : '' }}>
                                        {{ $b->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label>Fecha Inicio</label>
                            <input type="date" name="fecha_inicio"
                                value="{{ request('fecha_inicio') }}"
                                class="form-control">
                        </div>

                        <div class="col-md-2">
                            <label>Fecha Fin</label>
                            <input type="date" name="fecha_fin"
                                value="{{ request('fecha_fin') }}"
                                class="form-control">
                        </div>

                        <div class="col-md-2 d-flex align-items-end">
                            <button class="btn btn-primary w-100">Filtrar</button>&nbsp;
                            <a href="{{ route('traslados.index') }}" class="btn btn-secondary w-100">
                                Limpiar
                            </a>
                        </div>
                    </div>
                </form>

                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th>Origen</th>
                        <th>Destino</th>
                        <th>Usuario</th>
                        <th>Fecha</th>
                        <th>Estatus</th>
                        <th>Acciones</th>
                    </tr>
                    </thead>

                    <tbody>
                        @forelse($traslados as $t)
                        <tr>
                            <td>{{ $t->id }}</td>
                            <td>{{ $t->bodegaOrigen->nombre }}</td>
                            <td>{{ $t->bodegaDestino->nombre }}</td>
                            <td>{{ $t->user->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($t->fecha)->format('d/m/Y') }}</td>
                            <td>
                                @if($t->cancelado)
                                    <span class="badge badge-danger">Cancelado</span>

                                @elseif($t->estatus_traslado == 'enviado')

                                    <span class="badge badge-warning">
                                        Enviado
                                    </span>

                                @elseif($t->estatus_traslado == 'completado')

                                    <span class="badge badge-success">
                                        Completado
                                    </span>

                                @elseif($t->estatus_traslado == 'cancelado')

                                    <span class="badge badge-danger">
                                        Cancelado
                                    </span>

                                @elseif($t->estatus_traslado == 'perdido')

                                    <span class="badge badge-dark">
                                        Perdido
                                    </span>

                                @endif

                            </td>
                            <td>
                                <a href="{{ route('traslados.show', $t) }}" 
                                class="btn btn-info btn-sm"
                                title="Ver detalle">
                                    <i class="fas fa-list"></i>
                                </a> &nbsp;
                                @if(auth()->user()->esAdministrador() && !$t->cancelado && $t->estatus_traslado == 'enviado')
                                    <a href="{{ route('traslados.edit', $t) }}" class="btn btn-primary btn-sm" title="Editar traslado">
                                        <i class="fas fa-edit"></i>
                                    </a> &nbsp;
                                    <button class="btn btn-danger btn-sm cancelarBtn" data-id="{{ $t->id }}">
                                        <i class="fas fa-times"></i>
                                    </button>
                                @endif
                                {{-- RECIBIR --}}
                                @if($t->estatus_traslado == 'enviado' && !$t->cancelado)

                                    <button class="btn btn-success btn-sm recibirBtn"
                                        data-id="{{ $t->id }}"
                                        title="Recibir traslado">

                                        <i class="fas fa-check"></i>

                                    </button> 
                                    <button class="btn btn-dark btn-sm perdidoBtn"
                                        data-id="{{ $t->id }}"
                                        title="Marcar como perdido">

                                        <i class="fas fa-exclamation-triangle"></i>

                                    </button>

                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center">Sin registros</td></tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $traslados->withQueryString()->links() }}

            </div>
        </div>
    </div>

</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

// RECIBIR
$('.recibirBtn').click(function(){

    let id = $(this).data('id');

    Swal.fire({
        title: '¿Recibir traslado?',
        text: 'El inventario se agregará a la bodega destino.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Sí, recibir'
    }).then((result) => {

        if(result.isConfirmed){

            let form = $('<form>', {
                method: 'POST',
                action: '/traslados/' + id + '/recibir'
            });

            form.append('@csrf');

            $('body').append(form);
            form.submit();
        }

    });

});

// PERDIDO
$('.perdidoBtn').click(function(){

    let id = $(this).data('id');

    Swal.fire({
        title: 'Confirmación requerida',
        text: 'Ingrese la contraseña del administrador para marcar como perdido.',
        input: 'password',
        inputPlaceholder: 'Contraseña',
        icon: 'error',
        showCancelButton: true,
        confirmButtonText: 'Sí, marcar perdido',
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

                        let form = $('<form>', {
                            method: 'POST',
                            action: '/traslados/' + id + '/perdido'
                        });

                        form.append('@csrf');

                        $('body').append(form);
                        form.submit();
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

$('.cancelarBtn').click(function(){

    let id = $(this).data('id');

    Swal.fire({
        title: '¿Cancelar traslado?',
        text: 'Se devolverá el inventario',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí'
    }).then((result) => {

        if(result.isConfirmed){

            let form = $('<form>', {
                method: 'POST',
                action: '/traslados/' + id + '/estado'
            });

            form.append('@csrf');
            form.append('<input type="hidden" name="estado" value="cancelada">');

            $('body').append(form);
            form.submit();
        }

    });
});

</script>
@endsection