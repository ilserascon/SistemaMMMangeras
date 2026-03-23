@extends('layouts.stisla')

@section('title', 'Productos - Existencias por Bodega')

@section('content')
<div class="section">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h1>Existencias por Bodega</h1>
        <a href="{{ route('productos.index') }}" class="btn btn-secondary">
            <span class="fas fa-arrow-left"></span> Volver
        </a>
    </div>

    <div class="section-body">
        <div class="card">
            <div class="card-body table-responsive">
                <div class="mb-3">
                    <h5>{{ $producto->descripcion }}<br>
                    Código: {{ $producto->codigo }}</h5>
                </div>


                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Bodega</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bodegas as $b)
                            <tr>
                                <td>{{ $b->nombre }}</td>
                                <td>{{ $b->cantidad }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2">Sin existencias</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                
                <hr>
                <div class="row justify-content-end">
                    <div class="col-md-4">
                        <h6>Total Stock: {{ $totalCantidad }}</h6>
                        <h6>Valor total: ${{ number_format($totalDinero, 2) }}</h6>
                    </div> 
                </div>   
            </div>
        </div>
    </div>
</div>
@endsection