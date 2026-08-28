@extends('layouts.app')
@php $title = 'Documentos'; $breadcrumb = ['Documentos' => route('documentos.index')]; @endphp

@section('content')

<div class="page-header">
  <div>
    <h1 class="page-title">Documentos</h1>
    <p class="page-sub">Archivos adjuntos a contratos y clientes</p>
  </div>
  @permiso('documentos.crear')
  <a href="{{ route('documentos.create') }}" class="btn btn-primary">+ Subir documento</a>
  @endpermiso
</div>

<div class="card" style="margin-bottom:1.25rem">
  <form method="GET" action="{{ route('documentos.index') }}" class="filter-row">
    <div class="search-input-wrap">
      <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></span>
      <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por nombre…" class="search-input">
    </div>
    <select name="contrato" class="input">
      <option value="">Todos los contratos</option>
      @foreach($contratos as $c)
        <option value="{{ $c->id }}" @selected(request('contrato')==$c->id)>{{ $c->numero }}</option>
      @endforeach
    </select>
    <select name="tipo" class="input">
      <option value="">Todos los tipos</option>
      <option value="contrato_firmado" @selected(request('tipo')=='contrato_firmado')>Contrato firmado</option>
      <option value="plano_tecnico" @selected(request('tipo')=='plano_tecnico')>Plano técnico</option>
      <option value="permiso" @selected(request('tipo')=='permiso')>Permiso</option>
      <option value="factura" @selected(request('tipo')=='factura')>Factura</option>
      <option value="garantia" @selected(request('tipo')=='garantia')>Garantía</option>
      <option value="foto" @selected(request('tipo')=='foto')>Fotografía</option>
      <option value="otro" @selected(request('tipo')=='otro')>Otro</option>
    </select>
    <button type="submit" class="btn btn-primary">Filtrar</button>
    @if(request()->anyFilled(['buscar','tipo','contrato']))
      <a href="{{ route('documentos.index') }}" class="btn btn-outline">Limpiar</a>
    @endif
  </form>
</div>

@php
  $docIcons = [
    'file'   => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>',
    'clip'   => '<path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/>',
    'tag'    => '<path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/>',
    'image'  => '<rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/>',
    'shield' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
  ];
@endphp

<div class="card">
  <div style="overflow-x:auto">
    <table class="table">
      <thead>
        <tr>
          <th>Documento</th>
          <th>Tipo</th>
          <th>Contrato</th>
          <th>Tamaño</th>
          <th>Subido</th>
          <th style="text-align:right">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($documentos as $doc)
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:.6rem">
              <span class="badge-icon-box">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $docIcons[$doc->tipo_icon] ?? $docIcons['file'] !!}</svg>
              </span>
              <a href="{{ route('documentos.show', $doc) }}" class="link-blue fw-600">{{ $doc->nombre }}</a>
            </div>
          </td>
          <td><span class="badge badge-{{ $doc->tipo_badge }}">{{ $doc->tipo_label }}</span></td>
          <td>
            @if($doc->contrato)
              <a href="{{ route('contratos.show', $doc->contrato) }}" class="link-blue">{{ $doc->contrato->numero }}</a>
            @else
              —
            @endif
          </td>
          <td>{{ $doc->fmtTamanio() }}</td>
          <td>{{ $doc->created_at->format('d/m/Y') }}</td>
          <td class="td-actions">
            <a href="{{ route('documentos.preview', $doc) }}" class="btn-icon" title="Ver"
               data-doc-preview="{{ route('documentos.preview', $doc) }}"
               data-doc-download="{{ route('documentos.download', $doc) }}"
               data-doc-kind="{{ $doc->previewKind() }}"
               data-doc-nombre="{{ $doc->nombre }}"
               data-doc-badge='<span class="badge badge-{{ $doc->tipo_badge }}">{{ $doc->tipo_label }}</span>'
               style="color:var(--violet-600)">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </a>
            @permiso('documentos.descargar')
            <a href="{{ route('documentos.download', $doc) }}" class="btn-icon" title="Descargar" style="color:var(--blue)">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            </a>
            @endpermiso
            @permiso('documentos.eliminar')
            <form method="POST" action="{{ route('documentos.destroy', $doc) }}" onsubmit="return confirm('¿Eliminar este documento?')" style="display:inline">
              @csrf @method('DELETE')
              <button type="submit" class="btn-icon" title="Eliminar" style="color:var(--red-600)">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
              </button>
            </form>
            @endpermiso
          </td>
        </tr>
        @empty
        <tr><td colspan="6" class="td-empty">No hay documentos cargados aún.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($documentos->hasPages())
    <div class="pagination-wrap">{{ $documentos->withQueryString()->links() }}</div>
  @endif
</div>

@endsection
