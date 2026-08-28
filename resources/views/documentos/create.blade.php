@extends(request()->ajax() ? 'layouts.modal' : 'layouts.app')
@php $title = 'Subir documento'; $breadcrumb = ['Documentos' => route('documentos.index'), 'Subir' => '#']; @endphp

@section('content')

<div class="page-header">
  <div><h1 class="page-title">Subir documento</h1></div>
  <a href="{{ route('documentos.index') }}" class="back-btn">← Volver</a>
</div>

<form method="POST" action="{{ route('documentos.store') }}" enctype="multipart/form-data">
@csrf
<div class="card" style="max-width:700px">
  <div class="card-header"><span class="card-title">Información del documento</span></div>
  <div class="card-body">

    <div class="form-group">
      <label class="form-label">Nombre del documento *</label>
      <input type="text" name="nombre" value="{{ old('nombre') }}" class="input @error('nombre') is-invalid @enderror" required>
      @error('nombre')<span class="form-error">{{ $message }}</span>@enderror
    </div>

    <div class="form-row-2">
      <div class="form-group">
        <label class="form-label">Tipo *</label>
        <select name="tipo" class="input" required>
          <option value="contrato_firmado" @selected(old('tipo')=='contrato_firmado')>Contrato firmado</option>
          <option value="plano_tecnico" @selected(old('tipo')=='plano_tecnico')>Plano técnico</option>
          <option value="permiso" @selected(old('tipo')=='permiso')>Permiso</option>
          <option value="factura" @selected(old('tipo')=='factura')>Factura</option>
          <option value="garantia" @selected(old('tipo')=='garantia')>Garantía</option>
          <option value="foto" @selected(old('tipo')=='foto')>Fotografía</option>
          <option value="otro" @selected(old('tipo','otro')=='otro')>Otro</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Contrato asociado</label>
        <select name="contrato_id" class="input">
          <option value="">Ninguno</option>
          @foreach($contratos as $c)
            <option value="{{ $c->id }}" @selected(old('contrato_id', request('contrato_id'))==$c->id)>
              {{ $c->numero }} — {{ $c->cliente?->nombre_completo }}
            </option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">Archivo *</label>
      <label class="dropzone" id="dropzone" for="doc-file">
        <div id="dz-idle">
          <div class="dropzone-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg></div>
          <div class="dropzone-text">Haz clic o arrastra un archivo</div>
          <div class="dropzone-sub">Máximo 20 MB</div>
        </div>
        <div id="dz-selected" style="display:none">
          <div class="dropzone-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
          <div class="dropzone-text" id="dz-fname"></div>
          <div class="dropzone-sub" id="dz-fsize"></div>
        </div>
        <input type="file" name="archivo" id="doc-file" class="@error('archivo') is-invalid @enderror" required>
      </label>
      @error('archivo')<span class="form-error">{{ $message }}</span>@enderror
    </div>
  </div>
</div>

<div style="margin-top:1rem;display:flex;gap:.75rem;justify-content:flex-end;max-width:700px">
  <a href="{{ route('documentos.index') }}" class="btn btn-outline">Cancelar</a>
  <button type="submit" class="btn btn-primary">Subir documento</button>
</div>
</form>

@endsection
