@extends('layouts.stisla')

@section('title', 'Historial de Precios')

@section('content')
<div class="section">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h1>Historial de precios</h1>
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
                            <th>Fecha</th>
                            <th>Precio</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($historial as $h)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($h->fecha)->format('d/m/Y H:i') }}</td>
                                <td>${{ number_format($h->precio, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2">Sin historial</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection