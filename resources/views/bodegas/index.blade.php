@extends('layouts.stisla')

@section('title', 'Bodegas')

@section('content')
<div class="section">
    <div class="section-header">
        <h1>Bodegas</h1>
        <div class="section-header-button ml-auto">
        @if(auth()->user()->esAdministrador())
        <a href="{{ route('bodegas.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Nueva Bodega</a>
        @endif
        </div>
    </div>

    <div class="section-body">
    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

        <div class="card">
            <div class="card-body table-responsive">
                <form method="GET" action="{{ route('bodegas.index') }}" class="mb-3">
                    <div class="row">
                        <div class="col-md-4">
                            <label>Nombre</label>
                            <input type="text" name="nombre" class="form-control" value="{{ request('nombre') }}">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button class="btn btn-primary me-2">Buscar</button>&nbsp; 
                            <a href="{{ route('bodegas.index') }}" class="btn btn-secondary">Limpiar</a>
                        </div>
                    </div>
                </form>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Ubicación</th>
                            <th>Telefono</th>
                            <th>Encargado</th>
                            <th>Estatus</th>
                            @if(auth()->user()->esAdministrador())
                            <th width="150">Acciones</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bodegas as $bodega)
                            <tr>
                                <td>{{ $bodega->nombre }}</td>
                                <td>{{ $bodega->ubicacion }}</td>
                                <td>{{ $bodega->telefono }}</td>
                                <td>{{ $bodega->encargado }}</td>
                                <td>
                                    @if(!$bodega->inhabilitado)
                                        <span class="badge badge-success">Activa</span>
                                    @else
                                        <span class="badge badge-danger">Inhabilitada</span>
                                    @endif
                                </td>
                                @if(auth()->user()->esAdministrador())
                                <td>
                                    <a href="{{ route('bodegas.edit', $bodega) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Editar</a>
                                </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                
                {{ $bodegas->links() }}
            </div>
        </div>

    </div>

</div>
@endsection