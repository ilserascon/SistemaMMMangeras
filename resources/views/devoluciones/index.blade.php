@extends('layouts.stisla')

@section('title', 'Devoluciones')

@section('content')
<div class="section">
    <div class="section-header">
        <h1>Devoluciones</h1>
        <div class="section-header-button ml-auto">
            @if(auth()->user()->esAdministrador())
            <a href="{{ route('devoluciones.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nueva Devolución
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
                            <label>Código del Producto</label>
                            <input type="text" name="codigo"
                                value="{{ request('codigo') }}"
                                class="form-control">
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
                            <a href="{{ route('devoluciones.index') }}" class="btn btn-secondary w-100">
                                Limpiar
                            </a>
                        </div>
                    </div>
                </form>

                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Bodega</th>
                        <th>Usuario</th>
                        <th>Productos</th>
                        <th>Acciones</th>
                    </tr>
                    </thead>

                    <tbody>
                        @forelse($devoluciones as $t)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($t->fecha)->format('d/m/Y') }}</td>
                            <td>{{ $t->bodegaOrigen->nombre }}</td>
                            <td>{{ $t->user->name }}</td>
                            <td>
                                <ul class="list-unstyled">
                                    @foreach($t->movimientoDetalles as $detalle)
                                        <li>{{ $detalle->producto->codigo }} ({{ $detalle->cantidad }})</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td>
                                <a href="{{ route('devoluciones.show', $t) }}" 
                                class="btn btn-info btn-sm"
                                title="Ver detalle">
                                    <i class="fas fa-list"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center">Sin registros</td></tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $devoluciones->withQueryString()->links() }}

            </div>
        </div>
    </div>

</div>

@endsection
