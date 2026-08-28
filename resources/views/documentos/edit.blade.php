@extends(request()->ajax() ? 'layouts.modal' : 'layouts.app')
@php $title = 'Editar documento'; $breadcrumb = ['Documentos' => route('documentos.index'), $documento->nombre => route('documentos.show',$documento), 'Editar' => '#']; @endphp

@section('content')

<div class="page-header">
  <div><h1 class="page-title">Editar documento</h1></div>
  <a href="{{ route('documentos.show', $documento) }}" class="back-btn">← Volver</a>
</div>

<form method="POST" action="{{ route('documentos.update', $documento) }}">
@csrf @method('PUT')
<div class="card" style="max-width:700px">
  <div class="card-header"><span class="card-title">Datos del documento</span></div>
  <div class="card-body">

    <div class="form-group">
      <label class="form-label">Nombre *</label>
      <input type="text" name="nombre" value="{{ old('nombre', $documento->nombre) }}" class="input" required>
    </div>

    <div class="form-group">
      <label class="form-label">Tipo</label>
      <select name="tipo" class="input">
        <option value="contrato_firmado" @selected($documento->tipo=='contrato_firmado')>Contrato firmado</option>
        <option value="plano_tecnico" @selected($documento->tipo=='plano_tecnico')>Plano técnico</option>
        <option value="permiso" @selected($documento->tipo=='permiso')>Permiso</option>
        <option value="factura" @selected($documento->tipo=='factura')>Factura</option>
        <option value="garantia" @selected($documento->tipo=='garantia')>Garantía</option>
        <option value="foto" @selected($documento->tipo=='foto')>Fotografía</option>
        <option value="otro" @selected($documento->tipo=='otro')>Otro</option>
      </select>
    </div>

    <div class="form-group">
      <label class="form-label" style="color:var(--gray-400)">Archivo actual: {{ $documento->archivo }}</label>
      <p style="font-size:.8rem;color:var(--gray-400)">Para reemplazar el archivo, elimine este documento y suba uno nuevo.</p>
    </div>
  </div>
</div>

<div style="margin-top:1rem;display:flex;gap:.75rem;justify-content:flex-end;max-width:700px">
  <a href="{{ route('documentos.show', $documento) }}" class="btn btn-outline">Cancelar</a>
  <button type="submit" class="btn btn-primary">Guardar cambios</button>
</div>
</form>

@endsection
