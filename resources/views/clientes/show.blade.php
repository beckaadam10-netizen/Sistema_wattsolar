@extends('layouts.app')
@php $title = $cliente->nombre_completo; $breadcrumb = ['Clientes' => route('clientes.index'), $cliente->nombre_completo => '#']; @endphp

@section('content')

<div class="page-header">
  <div style="display:flex;align-items:center;gap:.75rem">
    <a href="{{ route('clientes.index') }}" class="back-btn">← Volver</a>
    <div>
      <div style="display:flex;align-items:center;gap:.5rem;flex-wrap:wrap">
        <h1 class="page-title" style="margin:0">{{ $cliente->nombre_completo }}</h1>
        <span class="badge badge-{{ $cliente->activo ? 'green' : 'gray' }}">{{ $cliente->activo ? 'Activo' : 'Inactivo' }}</span>
      </div>
      <p class="page-sub">{{ $cliente->tipo_label }}</p>
    </div>
  </div>
  <div style="display:flex;gap:.5rem">
    @permiso('clientes.editar')
    <form method="POST" action="{{ route('clientes.toggle-activo', $cliente) }}">
      @csrf
      <button type="submit" class="btn btn-sm btn-outline">{{ $cliente->activo ? 'Desactivar' : 'Activar' }}</button>
    </form>
    <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-primary">Editar</a>
    @endpermiso
  </div>
</div>

<div class="detail-grid">
  <div style="display:flex;flex-direction:column;gap:1.1rem">
    <div class="card card-p" style="display:flex;align-items:center;gap:1rem">
      <div class="avatar avatar-lg">{{ strtoupper(substr($cliente->nombre,0,1)) }}{{ strtoupper(substr($cliente->apellido ?? '',0,1)) }}</div>
      <div>
        <div style="font-size:1rem;font-weight:700;color:var(--gray-900)">{{ $cliente->nombre_completo }}</div>
        <div style="font-size:.75rem;color:var(--gray-500);font-family:monospace;margin-top:.15rem">{{ $cliente->nit ?? 'Sin NIT/CI' }}</div>
      </div>
    </div>

    <div class="card card-p">
      <div class="form-section-title">Contacto</div>
      <div class="dl-row"><dt>Teléfono</dt><dd>{{ $cliente->telefono ?? '—' }}</dd></div>
      <div class="dl-row"><dt>Email</dt><dd>{{ $cliente->email ?? '—' }}</dd></div>
    </div>

    <div class="card card-p">
      <div class="form-section-title">Ubicación</div>
      <div class="dl-row"><dt>Departamento</dt><dd>{{ $cliente->departamento ?? '—' }}</dd></div>
    </div>

    <div class="card">
      <div class="card-header">
        <span class="card-title">Contratos ({{ $cliente->contratos->count() }})</span>
        @permiso('contratos.crear')
        <a href="{{ route('contratos.create') }}" class="btn btn-sm btn-outline">+ Nuevo</a>
        @endpermiso
      </div>
      <div style="overflow-x:auto">
        <table class="table">
          <thead><tr><th>#</th><th>Estado</th><th>Valor</th><th>Inicio</th></tr></thead>
          <tbody>
            @forelse($cliente->contratos as $c)
            <tr>
              <td><a href="{{ route('contratos.show', $c) }}" class="link-blue">{{ $c->numero }}</a></td>
              <td><span class="badge badge-{{ $c->estado_badge }}">{{ $c->estado_label }}</span></td>
              <td>Bs {{ number_format($c->valor, 0, ',', '.') }}</td>
              <td>{{ $c->inicio?->format('d/m/Y') }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="td-empty">Sin contratos</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div style="display:flex;flex-direction:column;gap:1.1rem">
    <div class="card card-p">
      <div class="form-section-title">Registro</div>
      <div class="detail-field"><div class="detail-field-label">Creado</div><div class="detail-field-value">{{ $cliente->created_at->format('d/m/Y H:i') }}</div></div>
      <div class="detail-field" style="margin-top:.6rem"><div class="detail-field-label">Actualizado</div><div class="detail-field-value">{{ $cliente->updated_at->format('d/m/Y H:i') }}</div></div>
    </div>

    @permiso('clientes.eliminar')
    <div class="card card-p" style="border-color:#fee2e2">
      <div class="form-section-title" style="color:#fca5a5;border-bottom-color:#fee2e2">Zona peligrosa</div>
      <p style="font-size:.72rem;color:var(--gray-400);margin:.5rem 0 .75rem">Eliminar este cliente lo quitará del sistema.</p>
      <form method="POST" action="{{ route('clientes.destroy', $cliente) }}" onsubmit="return confirm('¿Eliminar este cliente?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-danger" style="width:100%">Eliminar cliente</button>
      </form>
    </div>
    @endpermiso
  </div>
</div>

@endsection
