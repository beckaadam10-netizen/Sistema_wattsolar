@extends(request()->ajax() ? 'layouts.modal' : 'layouts.app')
@php $title = 'Editar usuario'; $breadcrumb = ['Usuarios' => route('usuarios.index'), 'Editar' => '#']; @endphp

@section('content')

<div class="page-header">
  <div><h1 class="page-title">Editar usuario</h1></div>
  <a href="{{ route('usuarios.index') }}" class="back-btn">← Volver</a>
</div>

<form method="POST" action="{{ route('usuarios.update', $usuario) }}">
@csrf @method('PUT')
<div class="card" style="max-width:600px">
  <div class="card-body">
    <div class="form-group">
      <label class="form-label">Nombre completo *</label>
      <input type="text" name="name" value="{{ old('name', $usuario->name) }}" class="input @error('name') is-invalid @enderror" required>
      @error('name')<span class="form-error">{{ $message }}</span>@enderror
    </div>
    <div class="form-group">
      <label class="form-label">Email *</label>
      <input type="email" name="email" value="{{ old('email', $usuario->email) }}" class="input @error('email') is-invalid @enderror" required>
      @error('email')<span class="form-error">{{ $message }}</span>@enderror
    </div>
    <div class="form-group">
      <label class="form-label">Nueva contraseña</label>
      <input type="password" name="password" class="input @error('password') is-invalid @enderror" minlength="8" placeholder="Dejar en blanco para no cambiarla">
      @error('password')<span class="form-error">{{ $message }}</span>@enderror
    </div>
    <div class="form-group">
      <label class="form-label">Rol *</label>
      <select name="role_id" class="input" required>
        <option value="">Selecciona un rol…</option>
        @foreach($roles as $rol)
          <option value="{{ $rol->id }}" @selected(old('role_id', $usuario->role_id)==$rol->id)>{{ $rol->nombre }}</option>
        @endforeach
      </select>
    </div>
    <div class="form-group">
      <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer">
        <input type="checkbox" name="activo" value="1" @checked(old('activo', $usuario->activo))>
        <span class="form-label" style="margin:0">Usuario activo</span>
      </label>
    </div>
  </div>
</div>

<div style="margin-top:1rem;display:flex;gap:.75rem;justify-content:flex-end;max-width:600px">
  <a href="{{ route('usuarios.index') }}" class="btn btn-outline">Cancelar</a>
  <button type="submit" class="btn btn-primary">Guardar cambios</button>
</div>
</form>

@endsection
