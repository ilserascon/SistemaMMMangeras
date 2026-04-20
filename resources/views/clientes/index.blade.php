@extends('layouts.stisla')

@section('title', 'Clientes')
@section('content')
<div class="section">
    <div class="section-header">
        <h1>Clientes</h1>
        <div class="section-header-button ml-auto">
            @if(auth()->user()->esAdministrador())
            <a href="{{ route('clientes.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nuevo Cliente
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

                <form method="GET" action="{{ route('clientes.index') }}" class="mb-4">
                    <div class="row">
                        <div class="col-md-4">
                            <label>Nombre</label>
                            <input 
                                type="text" 
                                name="buscar" 
                                class="form-control" 
                                value="{{ $buscar }}"
                            >
                        </div>

                        <div class="col-md-4 d-flex align-items-end">
                            <button class="btn btn-primary">Buscar</button> &nbsp;
                            <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Limpiar</a>
                        </div>
                    </div>
                </form>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Teléfono</th>
                            @if(auth()->user()->esAdministrador())
                            <th>Acciones</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clientes as $c)
                            <tr>
                                <td>{{ $c->id }}</td>
                                <td>{{ $c->nombre }}</td>
                                <td>{{ $c->telefono }}</td>
                                @if(auth()->user()->esAdministrador())
                                <td>
                                    <a href="{{ route('clientes.edit', $c->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">Sin registros</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-3">
                    {{ $clientes->appends(['buscar' => $buscar])->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection