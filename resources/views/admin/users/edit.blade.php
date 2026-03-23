@extends('layouts.stisla')

@section('title', 'Editar Usuario')

@section('content')
<div class="section">
  <div class="section-header">
    <h1>Editar Usuario</h1>
  </div>

  <div class="section-body">
    <div class="card">
      <div class="card-body">
        <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
          @csrf @method('PUT')

          <div class="row">
            <div class="form-group col-md-6">
              <label for="name">Nombre</label>
              <input name="name" class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $user->name) }}" required>
              @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group col-md-6">
              <label for="email">Correo electrónico</label>
              <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                     value="{{ old('email', $user->email) }}" required>
              @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="row"> 
            <div class="form-group col-md-4">
                <label for="password">Nueva contraseña (opcional)</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="form-text text-muted">Si no deseas cambiarla, deja este campo vacío.</small>
            </div>
            <div class="form-group col-md-4">
                <label for="role_id">Rol</label>
                <select name="role_id" class="form-control @error('role_id') is-invalid @enderror" required>
                    <option value="">Seleccione un rol</option>
                    @foreach ($roles as $role)
                    <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>
                        {{ $role->nombre }}
                    </option>
                    @endforeach
                </select>
                @error('role_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group col-md-4">
                <label for="inhabilitado">Estatus</label>
                <select name="inhabilitado" class="form-control @error('inhabilitado') is-invalid @enderror" required>
                    <option value="0" {{ !$user->inhabilitado ? 'selected' : '' }}>Activo</option>
                    <option value="1" {{ $user->inhabilitado ? 'selected' : '' }}>Inhabilitado</option>
                </select>
                @error('inhabilitado') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
          </div>

          <button type="submit" class="btn btn-success">Actualizar</button>
          <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
