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

                    <div class="col-md-4">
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

                    <div class="col-md-2">
                        <button class="btn btn-primary">
                            Filtrar
                        </button>
                    </div>

                </div>
            </form>

            <div class="card">
                <div class="card-body table-responsive">

                    <table class="table table-bordered table-striped">

                        <thead>
                            <tr>
                                <th>Bodega</th>
                                <th>Código</th>
                                <th>Producto</th>
                                <th>Unidad</th>
                                <th>Precio</th>
                                <th>Existencia</th>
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
                                    @elseif($inv->cantidad < 5)
                                        <span class="badge badge-warning">{{ $inv->cantidad }}</span>
                                    @else
                                        <span class="badge badge-success">{{ $inv->cantidad }}</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    No hay registros
                                </td>
                            </tr>
                            @endforelse
                        </tbody>

                    </table>

                    {{ $inventarios->withQueryString()->links() }}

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

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

