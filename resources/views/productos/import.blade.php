@extends('layouts.stisla')

@section('title', 'Importar Productos')

@section('content')

<div class="section">
<div class="section-header">
    <h1>Importar Productos</h1>
</div>

<div class="card">
<div class="card-body">

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form action="{{ route('productos.import') }}" method="POST" enctype="multipart/form-data">
@csrf

<div class="row">

<div class="col-md-6">
    <label>Bodega</label>
    <select name="bodega_id" class="form-control" required>
        <option value="">Seleccione</option>
        @foreach($bodegas as $b)
            <option value="{{ $b->id }}">{{ $b->nombre }}</option>
        @endforeach
    </select>
</div>

<div class="col-md-6">
    <label>Archivo Excel</label>
    <input type="file" name="file" class="form-control" accept=".xlsx,.xls" required>
</div>

</div>

<div class="mt-3">
    <button class="btn btn-primary">Importar</button>
</div>

</form>

<hr>

<div class="alert alert-info">
    <strong>Formato esperado:</strong><br>
    codigo | descripcion | unidad | stock | precio
</div>

</div>
</div>
</div>

@endsection