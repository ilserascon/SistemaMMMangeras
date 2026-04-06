@extends('layouts.stisla')

@section('title','Dashboard')

@section('content')

<div class="section-body">

{{-- ========================= --}}
{{-- ACCESOS RÁPIDOS --}}
{{-- ========================= --}}

<div class="row">

{{-- INVENTARIO --}}
<div class="col-lg-4 col-md-6 col-sm-6 col-12">
<a href="{{ route('inventarios.index') }}">
<div class="card card-statistic-1">
<div class="card-icon bg-primary">
<i class="fas fa-boxes"></i>
</div>
<div class="card-wrap">
<div class="card-header">
<h4>Inventario</h4>
</div>
</div>
</div>
</a>
</div>

{{-- NUEVA NOTA --}}
<div class="col-lg-4 col-md-6 col-sm-6 col-12">
<a href="{{ route('ventas.create') }}">
<div class="card card-statistic-1">
<div class="card-icon bg-success">
<i class="fas fa-shopping-cart"></i>
</div>
<div class="card-wrap">
<div class="card-header">
<h4>Nueva Nota de Venta</h4>
</div>
</div>
</div>
</a>
</div>

{{-- CARGAR XML --}}
<div class="col-lg-4 col-md-6 col-sm-6 col-12">
<a href="{{ route('facturas.index') }}">
<div class="card card-statistic-1">
<div class="card-icon bg-info">
<i class="fas fa-file-upload"></i>
</div>
<div class="card-wrap">
<div class="card-header">
<h4>Facturas</h4>
</div>
</div>
</div>
</a>
</div>

{{-- TRASLADOS --}}
<div class="col-lg-4 col-md-6 col-sm-6 col-12">
<a href="{{ route('traslados.index') }}">
<div class="card card-statistic-1">
<div class="card-icon bg-warning">
<i class="fas fa-exchange-alt"></i>
</div>
<div class="card-wrap">
<div class="card-header">
<h4>Traslados</h4>
</div>
</div>
</div>
</a>
</div>

{{-- DEVOLUCIONES --}}
<div class="col-lg-4 col-md-6 col-sm-6 col-12">
<a href="{{ route('devoluciones.index') }}">
<div class="card card-statistic-1">
<div class="card-icon bg-danger">
<i class="fas fa-undo"></i>
</div>
<div class="card-wrap">
<div class="card-header">
<h4>Devoluciones</h4>
</div>
</div>
</div>
</a>
</div>

{{-- PRODUCTOS --}}
<div class="col-lg-4 col-md-6 col-sm-6 col-12">
<a href="{{ route('productos.index') }}">   
<div class="card card-statistic-1">
<div class="card-icon bg-secondary">
<i class="fas fa-box"></i>
</div>
<div class="card-wrap">
<div class="card-header">
<h4>Productos</h4>
</div>
</div>
</div>
</a>
</div>

</div>





<div class="row mt-4">

{{-- ========================= --}}
{{-- STOCK BAJO --}}
{{-- ========================= --}}

<div class="col-lg-6">

<div class="card">

<div class="card-header">
<h4>Productos con stock bajo</h4>
</div>

<div class="card-body">

<table class="table table-sm">

<thead>
<tr>
<th>Producto</th>
<th>Bodega</th>
<th>Cantidad</th>
</tr>
</thead>

<tbody>

@foreach($productosBajoStock as $p)

<tr>
<td>{{ $p->producto->descripcion }}</td>
<td>{{ $p->bodega->nombre }}</td>
<td>{{ $p->cantidad }}</td>
</tr>

@endforeach

</tbody>

</table>

</div>

</div>

</div>


{{-- ========================= --}}
{{-- ÚLTIMOS MOVIMIENTOS --}}
{{-- ========================= --}}

<div class="col-lg-6">

<div class="card">

<div class="card-header">
<h4>Últimos movimientos</h4>
</div>

<div class="card-body">

<ul class="list-group list-group-flush">

{{-- NOTAS --}}
@foreach($ultimasNotas as $nota)

<li class="list-group-item">
🛒 Nota #{{ $nota->id }}
<span class="float-right text-muted">
{{ $nota->created_at->format('d/m/Y') }}
</span>
</li>

@endforeach


{{-- TRASLADOS --}}
@foreach($ultimosTraslados as $t)

<li class="list-group-item">
🔄 Traslado #{{ $t->id }}
<span class="float-right text-muted">
{{ $t->created_at->format('d/m/Y') }}
</span>
</li>

@endforeach


{{-- DEVOLUCIONES --}}
@foreach($ultimasDevoluciones as $d)

<li class="list-group-item">
↩️ Devolución #{{ $d->id }}
<span class="float-right text-muted">
{{ $d->created_at->format('d/m/Y') }}
</span>
</li>

@endforeach


{{-- FACTURAS --}}
@foreach($ultimasFacturas as $f)

<li class="list-group-item">
📄 Factura #{{ $f->id }}
<span class="float-right text-muted">
{{ $f->created_at->format('d/m/Y') }}
</span>
</li>

@endforeach

</ul>

</div>

</div>

</div>

</div>

</div>

@endsection