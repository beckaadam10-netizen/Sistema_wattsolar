@extends('layouts.app')
@php $title = 'Configuración'; $breadcrumb = ['Configuración' => route('config.index')]; @endphp

@section('content')

<div class="page-header">
  <div>
    <h1 class="page-title">Configuración</h1>
    <p class="page-sub">Datos generales de la empresa</p>
  </div>
</div>

<form method="POST" action="{{ route('config.update') }}">
@csrf
<div class="card" style="max-width:700px">
  <div class="card-header"><span class="card-title">Datos de la empresa</span></div>
  <div class="card-body">
    <div class="form-row-2">
      <div class="form-group">
        <label class="form-label">Nombre de la empresa</label>
        <input type="text" name="empresa_nombre" value="{{ old('empresa_nombre', $config['empresa_nombre']) }}" class="input">
      </div>
      <div class="form-group">
        <label class="form-label">NIT</label>
        <input type="text" name="empresa_nit" value="{{ old('empresa_nit', $config['empresa_nit']) }}" class="input">
      </div>
    </div>
    <div class="form-row-2">
      <div class="form-group">
        <label class="form-label">Teléfono</label>
        <input type="text" name="empresa_telefono" value="{{ old('empresa_telefono', $config['empresa_telefono']) }}" class="input">
      </div>
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="empresa_email" value="{{ old('empresa_email', $config['empresa_email']) }}" class="input">
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Sitio web</label>
      <input type="text" name="empresa_web" value="{{ old('empresa_web', $config['empresa_web']) }}" class="input" placeholder="https://wattsolar.com">
    </div>
    <div class="form-group">
      <label class="form-label">Dirección</label>
      <input type="text" name="empresa_direccion" value="{{ old('empresa_direccion', $config['empresa_direccion']) }}" class="input">
    </div>
    <div class="form-group">
      <label class="form-label">Moneda</label>
      <select name="moneda" class="input">
        <option value="BOB" @selected(old('moneda', $config['moneda'] ?? 'BOB')=='BOB')>Bolivianos (Bs)</option>
        <option value="USD" @selected(old('moneda', $config['moneda'])=='USD')>Dólares (USD)</option>
      </select>
    </div>
  </div>
</div>

<div style="margin-top:1rem;display:flex;gap:.75rem;justify-content:flex-end;max-width:700px">
  <button type="submit" class="btn btn-primary">Guardar configuración</button>
</div>
</form>

@endsection
