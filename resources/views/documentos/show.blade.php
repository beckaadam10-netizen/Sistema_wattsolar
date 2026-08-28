@extends('layouts.app')
@php $title = $documento->nombre; $breadcrumb = ['Documentos' => route('documentos.index'), $documento->nombre => '#']; @endphp

@section('content')

<div class="page-header">
  <div>
    <h1 class="page-title">{{ $documento->nombre }}</h1>
    <p class="page-sub">
      <span class="badge badge-{{ $documento->tipo_badge }}">{{ $documento->tipo_label }}</span>
      &nbsp;{{ $documento->fmtTamanio() }}
    </p>
  </div>
  <div style="display:flex;gap:.75rem">
    <a href="{{ route('documentos.preview', $documento) }}" class="btn btn-primary"
       data-doc-preview="{{ route('documentos.preview', $documento) }}"
       data-doc-download="{{ route('documentos.download', $documento) }}"
       data-doc-kind="{{ $documento->previewKind() }}"
       data-doc-nombre="{{ $documento->nombre }}"
       data-doc-badge='<span class="badge badge-{{ $documento->tipo_badge }}">{{ $documento->tipo_label }}</span>'>Ver archivo</a>
    @permiso('documentos.crear')
    <a href="{{ route('documentos.edit', $documento) }}" class="btn btn-outline">Editar</a>
    @endpermiso
    @permiso('documentos.eliminar')
    <form method="POST" action="{{ route('documentos.destroy', $documento) }}" onsubmit="return confirm('¿Eliminar este documento?')">
      @csrf @method('DELETE')
      <button type="submit" class="btn btn-danger">Eliminar</button>
    </form>
    @endpermiso
  </div>
</div>

<div class="card" style="max-width:700px">
  <div class="card-header"><span class="card-title">Detalles</span></div>
  <div class="card-body">
    <dl class="detail-list">
      <div class="dl-row"><dt>Archivo</dt><dd>{{ $documento->archivo }}</dd></div>
      <div class="dl-row"><dt>Tipo MIME</dt><dd>{{ $documento->mime_type }}</dd></div>
      <div class="dl-row"><dt>Tamaño</dt><dd>{{ $documento->fmtTamanio() }}</dd></div>
      <div class="dl-row"><dt>Fecha de subida</dt><dd>{{ $documento->created_at->format('d/m/Y H:i') }}</dd></div>
      @if($documento->contrato)
      <div class="dl-row">
        <dt>Contrato</dt>
        <dd><a href="{{ route('contratos.show', $documento->contrato) }}" class="link-blue">{{ $documento->contrato->numero }}</a></dd>
      </div>
      @endif
      @if($documento->cliente)
      <div class="dl-row">
        <dt>Cliente</dt>
        <dd><a href="{{ route('clientes.show', $documento->cliente) }}" class="link-blue">{{ $documento->cliente->nombre_completo }}</a></dd>
      </div>
      @endif
    </dl>
  </div>
</div>

@endsection
