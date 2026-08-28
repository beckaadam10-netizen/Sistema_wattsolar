@extends(request()->ajax() ? 'layouts.modal' : 'layouts.app')
@php $title = 'Nuevo usuario'; $breadcrumb = ['Usuarios' => route('usuarios.index'), 'Nuevo' => '#']; @endphp

@section('content')

<div class="page-header">
  <div><h1 class="page-title">Nuevo usuario</h1></div>
  <a href="{{ route('usuarios.index') }}" class="back-btn">← Volver</a>
</div>

<form method="POST" action="{{ route('usuarios.store') }}">
@csrf
<div class="card" style="max-width:600px">
  <div class="card-body">
    <div class="form-group">
      <label class="form-label">Nombre completo *</label>
      <input type="text" name="name" value="{{ old('name') }}" class="input @error('name') is-invalid @enderror" required>
      @error('name')<span class="form-error">{{ $message }}</span>@enderror
    </div>
    <div class="form-group">
      <label class="form-label">Email *</label>
      <input type="email" name="email" value="{{ old('email') }}" class="input @error('email') is-invalid @enderror" required>
      @error('email')<span class="form-error">{{ $message }}</span>@enderror
    </div>
    <div class="form-group">
      <label class="form-label">Contraseña *</label>
      <input type="password" name="password" class="input @error('password') is-invalid @enderror" required minlength="8">
      @error('password')<span class="form-error">{{ $message }}</span>@enderror
    </div>
    <div class="form-group">
      <label class="form-label">Rol *</label>
      <select name="role_id" class="input" required>
        <option value="">Selecciona un rol…</option>
        @foreach($roles as $rol)
          <option value="{{ $rol->id }}" @selected(old('role_id')==$rol->id)>{{ $rol->nombre }}</option>
        @endforeach
      </select>
    </div>
    <div class="form-group">
      <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer">
        <input type="checkbox" name="activo" value="1" @checked(old('activo', true))>
        <span class="form-label" style="margin:0">Usuario activo</span>
      </label>
    </div>
  </div>
</div>

<div style="margin-top:1rem;display:flex;gap:.75rem;justify-content:flex-end;max-width:600px">
  <a href="{{ route('usuarios.index') }}" class="btn btn-outline">Cancelar</a>
  <button type="submit" class="btn btn-primary">Guardar usuario</button>
</div>
</form>

@endsection
