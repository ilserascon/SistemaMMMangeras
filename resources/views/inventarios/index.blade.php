@extends('layouts.stisla')

@section('title', 'Inventario')

@section('content')
<div class="section">
    <div class="section-header">
        <h1>Inventario</h1>
    </div>

    <div class="card">
        <div class="card-body ">
            <form method="GET" class="mb-4">
                <div class="row">

                    <div class="col-md-3">
                        <label for="bodega_id">Bodega:</label>
                        <select name="bodega_id" class="form-control">
                            <option value="">Todas las bodegas</option>
                            @foreach($bodegas as $bodega)
                                <option value="{{ $bodega->id }}"
                                    {{ request('bodega_id') == $bodega->id ? 'selected' : '' }}>
                                    {{ $bodega->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="codigo">Código de producto:</label>
                        <input type="text" name="codigo" class="form-control" value="{{ request('codigo') }}">
                    </div>
                    <div class="col-md-2">
                        <label for="existencia">Existencia:</label>
                        <select name="existencia" id="existencia" class="form-control">
                            <option value="">Todas</option>
                            <option value="sin_stock" {{ request('existencia') === 'sin_stock' ? 'selected' : '' }}>Sin stock</option>
                            <option value="minimo" {{ request('existencia') === 'minimo' ? 'selected' : '' }}>Mínimo: 1 a 5</option>
                            <option value="mayor" {{ request('existencia') === 'mayor' ? 'selected' : '' }}>Mayor a 5</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        &nbsp;<br>
                        <button class="btn btn-primary">
                            Filtrar
                        </button>
                    </div>
                    <div class="col-md-2 text-right">
                        &nbsp;<br>
                        <a href="{{ route('inventarios.export', request()->all()) }}" class="btn btn-success">
                            <i class="fas fa-download"></i> Exportar a Excel
                        </a>
                    </div>

                </div>
            </form>

            <div class="card">
                <div class="card-body table-responsive">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="alert alert-info">
                                <strong>Total productos:</strong> 
                                {{ number_format($totalExistencia, 2) }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="alert alert-success">
                                <strong>Valor inventario:</strong> 
                                ${{ number_format($totalPrecio, 2) }}
                            </div>
                        </div>

                    </div>

                    <table class="table table-bordered table-striped">

                        <thead>
                            <tr>
                                <th>Bodega</th>
                                <th>Código</th>
                                <th>Producto</th>
                                <th>Unidad</th>
                                <th>Precio</th>
                                <th>Existencia</th>
                                <th>Valor inventario</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($inventarios as $inv)
                            <tr>
                                <td>{{ $inv->bodega->nombre }}</td>
                                <td>{{ $inv->producto->codigo }}</td>
                                <td>{{ $inv->producto->descripcion }}</td>
                                <td>{{ $inv->producto->unidad }}</td>
                                <td>${{ number_format($inv->producto->precio, 2) }}</td>
                                <td>
                                    @if($inv->cantidad <= 0)
                                        <span class="badge badge-danger">Sin stock</span>
                                    @elseif($inv->cantidad <= 5)
                                        <span class="badge badge-warning">{{ $inv->cantidad }}</span>
                                    @else
                                        <span class="badge badge-success">{{ $inv->cantidad }}</span>
                                    @endif
                                </td>
                                <td>${{ number_format($inv->cantidad * $inv->producto->precio, 2) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    No hay registros
                                </td>
                            </tr>
                            @endforelse
                        </tbody>

                    </table>

                    {{ $inventarios->withQueryString()->links() }}


                </div>
            </div>
        </div>
    </div>
</div>
@endsection

