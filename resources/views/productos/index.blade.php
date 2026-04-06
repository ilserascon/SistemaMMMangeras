@extends('layouts.stisla')

@section('title', 'Productos')

@section('content')
<div class="section">
    <div class="section-header">
        <h1>Productos</h1>
        <!-- <div class="section-header-button ml-auto">
            <a href="{{ route('productos.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Nuevo Producto</a>
        </div> -->
    </div>

    <div class="section-body">
        @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-body table-responsive">
                <form method="GET" class="mb-4">
                    <div class="row">

                        <div class="col-md-4">
                            <label>Código</label>
                            <input type="text" name="codigo" class="form-control" value="{{ request('codigo') }}">
                        </div>
                        <div class="col-md-4">
                            <label>Descripción</label>
                            <input type="text" name="descripcion" class="form-control" value="{{ request('descripcion') }}">
                        </div>

                        <div class="col-md-4 d-flex align-items-end">
                            <button class="btn btn-primary me-2">Buscar</button>&nbsp; 
                            <a href="{{ route('productos.index') }}" class="btn btn-secondary">Limpiar</a>
                        </div>

                    </div>
                </form>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Descripción</th>
                            <th>Unidad</th>
                            <th>C.ProdServ</th>
                            <th>Precio</th>
                            <th width="150">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($productos as $producto)
                            <tr>
                                <td>{{ $producto->codigo }}</td>
                                <td>{{ $producto->descripcion }}</td>
                                <td>{{ $producto->unidad }}</td>
                                <td>{{ $producto->cprodserv }}</td>
                                <td>${{ $producto->precio }}</td>
                                <td>
                                    <!-- <a href="{{ route('productos.edit', $producto) }}" 
                                    class="btn btn-sm btn-warning btn-sm" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a> -->
                                    <a href="{{ route('productos.historial', $producto->id) }}" 
                                    class="btn btn-info btn-sm" title="Historial de precios">
                                        <i class="fas fa-history"></i>
                                    </a>
                                    <a href="{{ route('productos.bodegas', $producto->id) }}" 
                                    class="btn btn-secondary btn-sm" title="Existencias por bodega">
                                        <i class="fas fa-warehouse"></i> 
                                    </a>
                                    <a href="{{ route('productos.movimientos', $producto->id) }}" 
                                    class="btn btn-dark btn-sm" title="Historial de movimientos">   
                                        <i class="fas fa-list"></i>
                                    </a>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                
                {{ $productos->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
@endsection