@extends(request()->ajax() ? 'layouts.modal' : 'layouts.app')
@php $title = 'Editar cliente'; $breadcrumb = ['Clientes' => route('clientes.index'), $cliente->nombre_completo => route('clientes.show',$cliente), 'Editar' => '#']; @endphp

@section('content')

<div class="page-header">
  <div><h1 class="page-title">Editar cliente</h1></div>
  <a href="{{ route('clientes.show', $cliente) }}" class="back-btn">← Volver</a>
</div>

<form method="POST" action="{{ route('clientes.update', $cliente) }}">
@csrf @method('PUT')
<div class="card" style="max-width:700px">
  <div class="card-header"><span class="card-title">Datos del cliente</span></div>
  <div class="card-body">

    <div class="form-row-2">
      <div class="form-group">
        <label class="form-label">Nombre *</label>
        <input type="text" name="nombre" value="{{ old('nombre', $cliente->nombre) }}" class="input" required>
      </div>
      <div class="form-group">
        <label class="form-label">Apellido *</label>
        <input type="text" name="apellido" value="{{ old('apellido', $cliente->apellido) }}" class="input" required>
      </div>
    </div>

    <div class="form-row-2">
      <div class="form-group">
        <label class="form-label">Tipo</label>
        <select name="tipo" class="input">
          <option value="persona" @selected($cliente->tipo=='persona')>Persona natural</option>
          <option value="empresa" @selected($cliente->tipo=='empresa')>Empresa</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">NIT / CI</label>
        <input type="text" name="nit" value="{{ old('nit', $cliente->nit) }}" class="input">
      </div>
    </div>

    <div class="form-row-2">
      <div class="form-group">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono" value="{{ old('telefono', $cliente->telefono) }}" class="input">
      </div>
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ old('email', $cliente->email) }}" class="input">
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">Departamento</label>
      <input type="text" name="departamento" value="{{ old('departamento', $cliente->departamento) }}" class="input">
    </div>

    <div class="form-group">
      <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer">
        <input type="checkbox" name="activo" value="1" @checked($cliente->activo)>
        <span class="form-label" style="margin:0">Cliente activo</span>
      </label>
    </div>
  </div>
</div>

<div style="margin-top:1rem;display:flex;gap:.75rem;justify-content:flex-end;max-width:700px">
  <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-outline">Cancelar</a>
  <button type="submit" class="btn btn-primary">Guardar cambios</button>
</div>
</form>

@endsection
