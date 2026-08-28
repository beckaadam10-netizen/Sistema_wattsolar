@extends('layouts.app')
@php $title = $ingeniero->nombre_completo; $breadcrumb = ['Ingenieros' => route('ingenieros.index'), $ingeniero->nombre_completo => '#']; @endphp

@section('content')

<div class="page-header">
  <div style="display:flex;align-items:center;gap:.75rem">
    <a href="{{ route('ingenieros.index') }}" class="back-btn">← Volver</a>
    <div>
      <div style="display:flex;align-items:center;gap:.5rem;flex-wrap:wrap">
        <h1 class="page-title" style="margin:0">{{ $ingeniero->nombre_completo }}</h1>
        <span class="badge badge-{{ $ingeniero->activo ? 'green' : 'gray' }}">{{ $ingeniero->activo ? 'Activo' : 'Inactivo' }}</span>
        @if($ingeniero->especialidad)<span class="badge badge-purple">{{ $ingeniero->especialidad }}</span>@endif
      </div>
      <p class="page-sub">Ingeniero técnico</p>
    </div>
  </div>
  <div style="display:flex;gap:.5rem">
    @permiso('ingenieros.editar')
    <form method="POST" action="{{ route('ingenieros.toggle-activo', $ingeniero) }}">
      @csrf
      <button type="submit" class="btn btn-sm btn-outline">{{ $ingeniero->activo ? 'Desactivar' : 'Activar' }}</button>
    </form>
    <a href="{{ route('ingenieros.edit', $ingeniero) }}" class="btn btn-primary">Editar</a>
    @endpermiso
  </div>
</div>

<div class="detail-grid">
  <div style="display:flex;flex-direction:column;gap:1.1rem">
    <div class="card card-p" style="display:flex;align-items:center;gap:1rem">
      <div class="avatar avatar-lg" style="background:var(--violet-50);color:var(--violet-600)">{{ $ingeniero->iniciales }}</div>
      <div>
        <div style="font-size:1rem;font-weight:700;color:var(--gray-900)">{{ $ingeniero->nombre_completo }}</div>
        <div style="font-size:.75rem;color:var(--gray-500);margin-top:.15rem">{{ $ingeniero->especialidad ?? 'Sin especialidad' }}</div>
      </div>
    </div>

    <div class="card card-p">
      <div class="form-section-title">Contacto</div>
      <div class="dl-row"><dt>Teléfono</dt><dd>{{ $ingeniero->telefono ?? '—' }}</dd></div>
      <div class="dl-row"><dt>Email</dt><dd>{{ $ingeniero->email ?? '—' }}</dd></div>
      <div class="dl-row"><dt>Zona</dt><dd>{{ $ingeniero->zona ?? '—' }}</dd></div>
    </div>

    <div class="card">
      <div class="card-header">
        <span class="card-title">Contratos asignados ({{ $ingeniero->contratos->count() }})</span>
      </div>
      <div style="overflow-x:auto">
        <table class="table">
          <thead><tr><th>#</th><th>Cliente</th><th>Estado</th><th>Valor</th></tr></thead>
          <tbody>
            @forelse($ingeniero->contratos as $c)
            <tr>
              <td><a href="{{ route('contratos.show', $c) }}" class="link-blue">{{ $c->numero }}</a></td>
              <td>{{ $c->cliente?->nombre_completo }}</td>
              <td><span class="badge badge-{{ $c->estado_badge }}">{{ $c->estado_label }}</span></td>
              <td>Bs {{ number_format($c->valor, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="td-empty">Sin contratos asignados</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div style="display:flex;flex-direction:column;gap:1.1rem">
    <div class="card card-p">
      <div class="form-section-title">Registro</div>
      <div class="detail-field"><div class="detail-field-label">Creado</div><div class="detail-field-value">{{ $ingeniero->created_at->format('d/m/Y H:i') }}</div></div>
      <div class="detail-field" style="margin-top:.6rem"><div class="detail-field-label">Actualizado</div><div class="detail-field-value">{{ $ingeniero->updated_at->format('d/m/Y H:i') }}</div></div>
    </div>

    @permiso('ingenieros.eliminar')
    <div class="card card-p" style="border-color:#fee2e2">
      <div class="form-section-title" style="color:#fca5a5;border-bottom-color:#fee2e2">Zona peligrosa</div>
      <p style="font-size:.72rem;color:var(--gray-400);margin:.5rem 0 .75rem">Eliminar archivará al ingeniero.</p>
      <form method="POST" action="{{ route('ingenieros.destroy', $ingeniero) }}" onsubmit="return confirm('¿Eliminar este ingeniero?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-danger" style="width:100%">Eliminar ingeniero</button>
      </form>
    </div>
    @endpermiso
  </div>
</div>

@endsection
