@extends('layouts.app')
@php $title = $contrato->numero; $breadcrumb = ['Contratos' => route('contratos.index'), $contrato->numero => '#']; @endphp

@section('content')

<div class="page-header">
  <div style="display:flex;align-items:center;gap:.75rem">
    <a href="{{ route('contratos.index') }}" class="back-btn">← Volver</a>
    <div>
      <h1 class="page-title" style="margin:0;font-family:monospace">{{ $contrato->numero }}</h1>
      <p class="page-sub">
        <span class="badge badge-{{ $contrato->estado_badge }}">{{ $contrato->estado_label }}</span>
        &nbsp;{{ $contrato->tipo_label }}
      </p>
    </div>
  </div>
  @permiso('contratos.editar')
  <a href="{{ route('contratos.edit', $contrato) }}" class="btn btn-primary">Editar</a>
  @endpermiso
</div>

{{-- Pipeline de estado --}}
@php
  $pasos = ['borrador' => 'Borrador', 'activo' => 'Activo', 'en_ejecucion' => 'En ejecución', 'completado' => 'Completado'];
  $clavesPasos = array_keys($pasos);
  $esExcepcion = in_array($contrato->estado, ['cancelado', 'suspendido']);
  $indiceActual = array_search($contrato->estado, $clavesPasos);
  $siguientePaso = $indiceActual !== false ? ($clavesPasos[$indiceActual + 1] ?? null) : null;
@endphp
<div class="card card-p" style="margin-top:1.25rem">
  <div class="form-section-title">Estado del contrato</div>
  <div class="pipeline">
    @foreach($pasos as $clave => $label)
      @php
        $pasoIndice = array_search($clave, $clavesPasos);
        $estaCompleto = !$esExcepcion && $indiceActual !== false && $pasoIndice < $indiceActual;
        $esActual = !$esExcepcion && $clave === $contrato->estado;
      @endphp
      @if(!$loop->first)
        <div class="pipeline-line {{ $estaCompleto || $esActual ? 'done' : '' }}"></div>
      @endif
      <div class="pipeline-step {{ $estaCompleto ? 'done' : '' }} {{ $esActual ? 'current' : '' }}">
        <div class="pipeline-dot">{{ $estaCompleto ? '✓' : $loop->iteration }}</div>
        <div class="pipeline-label">{{ $label }}</div>
      </div>
    @endforeach
  </div>

  @if($esExcepcion)
    <p style="margin-top:.85rem;font-size:.8rem">
      <span class="badge badge-{{ $contrato->estado_badge }}">{{ $contrato->estado_label }}</span>
      <span style="color:var(--gray-400);margin-left:.4rem">Este contrato salió del flujo normal.</span>
    </p>
  @endif

  @permiso('contratos.cambiar-estado')
  <div style="display:flex;gap:.5rem;margin-top:1rem;flex-wrap:wrap">
    @if($siguientePaso)
      <form method="POST" action="{{ route('contratos.estado', $contrato) }}">
        @csrf
        <input type="hidden" name="estado" value="{{ $siguientePaso }}">
        <button type="submit" class="btn btn-primary btn-sm">Marcar como {{ $pasos[$siguientePaso] }} →</button>
      </form>
    @endif
    @if(!in_array($contrato->estado, ['cancelado', 'completado']))
      <form method="POST" action="{{ route('contratos.estado', $contrato) }}" onsubmit="return confirm('¿Suspender este contrato?')">
        @csrf
        <input type="hidden" name="estado" value="suspendido">
        <button type="submit" class="btn btn-sm" style="background:#ffedd5;color:#c2410c;border:none">Suspender</button>
      </form>
      <form method="POST" action="{{ route('contratos.estado', $contrato) }}" onsubmit="return confirm('¿Cancelar este contrato?')">
        @csrf
        <input type="hidden" name="estado" value="cancelado">
        <button type="submit" class="btn btn-sm" style="background:#fee2e2;color:#dc2626;border:none">Cancelar</button>
      </form>
    @endif
    @if($esExcepcion)
      <form method="POST" action="{{ route('contratos.estado', $contrato) }}">
        @csrf
        <input type="hidden" name="estado" value="activo">
        <button type="submit" class="btn btn-outline btn-sm">Reactivar contrato</button>
      </form>
    @endif
  </div>
  @endpermiso
</div>

<div class="row-2col" style="margin-top:1.25rem">
  {{-- Info principal --}}
  <div>
  <div class="card">
    <div class="card-header"><span class="card-title">Información del contrato</span></div>
    <div class="card-body">
      <dl class="detail-list">
        <div class="dl-row">
          <dt>Cliente</dt>
          <dd>
            @if($contrato->cliente)
              <a href="{{ route('clientes.show', $contrato->cliente) }}" class="link-blue">{{ $contrato->cliente->nombre_completo }}</a>
            @else —
            @endif
          </dd>
        </div>
        <div class="dl-row">
          <dt>Ingeniero</dt>
          <dd>
            @if($contrato->ingeniero)
              <a href="{{ route('ingenieros.show', $contrato->ingeniero) }}" class="link-blue">{{ $contrato->ingeniero->nombre_completo }}</a>
            @else —
            @endif
          </dd>
        </div>
        <div class="dl-row"><dt>Tipo</dt><dd>{{ $contrato->tipo_label }}</dd></div>
        <div class="dl-row"><dt>Departamento</dt><dd>{{ $contrato->departamento ?? '—' }}</dd></div>
        <div class="dl-row"><dt>Paneles</dt><dd>{{ $contrato->paneles ?? '—' }}</dd></div>
        <div class="dl-row"><dt>Inicio</dt><dd>{{ $contrato->inicio?->format('d/m/Y') ?? '—' }}</dd></div>
        <div class="dl-row"><dt>Fin estimado</dt><dd>{{ $contrato->fin_est?->format('d/m/Y') ?? '—' }}</dd></div>
        @if($contrato->fin_real)
        <div class="dl-row"><dt>Cierre real</dt><dd>{{ $contrato->fin_real->format('d/m/Y') }}</dd></div>
        @endif
        @if($contrato->descripcion)
        <div class="dl-row"><dt>Descripción</dt><dd>{{ $contrato->descripcion }}</dd></div>
        @endif
        @if($contrato->notas)
        <div class="dl-row"><dt>Notas</dt><dd>{{ $contrato->notas }}</dd></div>
        @endif
      </dl>
    </div>
  </div>

  {{-- Historial --}}
  <div class="card" style="margin-top:1rem">
    <div class="card-header"><span class="card-title">Historial de actividad</span></div>
    <div class="card-body">
      @forelse($contrato->historial as $h)
      <div style="display:flex;gap:.75rem;margin-bottom:.85rem">
        <div style="width:8px;height:8px;border-radius:50%;background:{{ $h->tipo_color }};margin-top:.4rem;flex-shrink:0"></div>
        <div>
          <div style="font-size:.83rem">{{ $h->descripcion }}</div>
          <div style="font-size:.73rem;color:var(--gray-400)">{{ $h->created_at->format('d/m/Y H:i') }}</div>
        </div>
      </div>
      @empty
      <p style="color:var(--gray-400);font-size:.83rem">Sin historial.</p>
      @endforelse
    </div>
  </div>
  </div>
  {{-- Valores --}}
  <div>
    <div class="card" style="margin-bottom:1rem">
      <div class="card-header">
        <span class="card-title">Resumen económico</span>
        @permiso('contratos.registrar-pago')
        @if($contrato->pendiente > 0)
        <a href="{{ route('contratos.pagos.create', $contrato) }}" class="btn btn-sm btn-primary">+ Registrar pago</a>
        @endif
        @endpermiso
      </div>
      <div class="card-body">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.25rem">
          <div class="mini-stat">
            <div class="mini-stat-label">Valor total</div>
            <div class="mini-stat-value">Bs {{ number_format($contrato->valor, 0, ',', '.') }}</div>
          </div>
          <div class="mini-stat">
            <div class="mini-stat-label">Cobrado</div>
            <div class="mini-stat-value">Bs {{ number_format($contrato->pagado, 0, ',', '.') }}</div>
          </div>
          <div class="mini-stat">
            <div class="mini-stat-label">Pendiente</div>
            <div class="mini-stat-value" style="color:var(--red)">Bs {{ number_format($contrato->pendiente, 0, ',', '.') }}</div>
          </div>
          <div class="mini-stat">
            <div class="mini-stat-label">% Cobrado</div>
            <div class="mini-stat-value">{{ $contrato->pct_cobrado }}%</div>
          </div>
        </div>
        <div style="background:var(--gray-200);border-radius:4px;height:10px;overflow:hidden">
          <div style="background:var(--green);height:100%;width:{{ $contrato->pct_cobrado }}%;border-radius:4px;transition:width .4s"></div>
        </div>
      </div>
    </div>

    @if($contrato->pagos->count())
    <div class="card" style="margin-top:1rem">
      <div class="card-header"><span class="card-title">Pagos registrados</span></div>
      <div class="card-body" style="padding-top:.5rem">
        @foreach($contrato->pagos as $pago)
        <div style="display:flex;align-items:center;gap:.6rem;padding:.6rem 0;border-bottom:1px solid var(--gray-50)">
          <span class="badge badge-{{ $pago->metodo_badge }}" style="flex-shrink:0">{{ $pago->metodo_label }}</span>
          <div style="flex:1;min-width:0">
            <div style="font-size:.83rem;font-weight:600;color:var(--gray-900)">Bs {{ number_format($pago->monto, 2, ',', '.') }}</div>
            @if($pago->nota)<div style="font-size:.72rem;color:var(--gray-400)">{{ $pago->nota }}</div>@endif
          </div>
          <div style="text-align:right;flex-shrink:0">
            <div style="font-size:.72rem;color:var(--gray-500)">{{ $pago->usuario->name ?? 'Sistema' }}</div>
            <div style="font-size:.68rem;color:var(--gray-400)">{{ $pago->created_at->format('d/m/Y H:i') }}</div>
          </div>
        </div>
        @endforeach
      </div>
    </div>
    @endif

    {{-- Documentos --}}
    <div class="card">
      <div class="card-header">
        <span class="card-title">Documentos adjuntos</span>
        @permiso('documentos.crear')
        <a href="{{ route('documentos.create') }}?contrato_id={{ $contrato->id }}" class="btn btn-sm btn-outline">+ Subir</a>
        @endpermiso
      </div>
      <div class="card-body">
        @forelse($contrato->documentos as $doc)
        <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.6rem">
          <span class="badge badge-{{ $doc->tipo_badge }}" style="flex-shrink:0">{{ $doc->tipo_label }}</span>
          <span style="flex:1;font-size:.83rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $doc->nombre }}</span>
          <a href="{{ route('documentos.preview', $doc) }}" class="btn btn-sm btn-outline"
             data-doc-preview="{{ route('documentos.preview', $doc) }}"
             data-doc-download="{{ route('documentos.download', $doc) }}"
             data-doc-kind="{{ $doc->previewKind() }}"
             data-doc-nombre="{{ $doc->nombre }}"
             data-doc-badge='<span class="badge badge-{{ $doc->tipo_badge }}">{{ $doc->tipo_label }}</span>'>Ver</a>
        </div>
        @empty
        <p style="color:var(--gray-400);font-size:.83rem">Sin documentos.</p>
        @endforelse
      </div>
    </div>

    {{-- Contacto --}}
    <div class="card" style="margin-top:1rem">
      <div class="card-header"><span class="card-title">Contacto</span></div>
      <div class="card-body">
        @if($contrato->cliente)
        <div style="margin-bottom:{{ $contrato->ingeniero ? '1rem' : '0' }}">
          <div style="font-size:.7rem;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:.03em;margin-bottom:.4rem">Cliente</div>
          <div style="font-size:.85rem;font-weight:600;color:var(--gray-900)">{{ $contrato->cliente->nombre_completo }}</div>
          @if($contrato->cliente->telefono)<div style="font-size:.8rem;color:var(--gray-500);margin-top:.15rem">📞 {{ $contrato->cliente->telefono }}</div>@endif
          @if($contrato->cliente->email)<div style="font-size:.8rem;color:var(--gray-500);margin-top:.15rem">✉️ {{ $contrato->cliente->email }}</div>@endif
          @if($contrato->cliente->direccion || $contrato->cliente->ciudad)
          <div style="font-size:.8rem;color:var(--gray-500);margin-top:.15rem">📍 {{ trim(($contrato->cliente->direccion ?? '').' '.($contrato->cliente->ciudad ?? ''), ', ') }}</div>
          @endif
        </div>
        @endif
        @if($contrato->ingeniero)
        <div>
          <div style="font-size:.7rem;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:.03em;margin-bottom:.4rem">Ingeniero asignado</div>
          <div style="font-size:.85rem;font-weight:600;color:var(--gray-900)">{{ $contrato->ingeniero->nombre_completo }}</div>
          @if($contrato->ingeniero->especialidad)<div style="font-size:.8rem;color:var(--gray-500);margin-top:.15rem">{{ $contrato->ingeniero->especialidad }}</div>@endif
          @if($contrato->ingeniero->telefono)<div style="font-size:.8rem;color:var(--gray-500);margin-top:.15rem">📞 {{ $contrato->ingeniero->telefono }}</div>@endif
          @if($contrato->ingeniero->email)<div style="font-size:.8rem;color:var(--gray-500);margin-top:.15rem">✉️ {{ $contrato->ingeniero->email }}</div>@endif
        </div>
        @endif
        @if(!$contrato->cliente && !$contrato->ingeniero)
        <p style="color:var(--gray-400);font-size:.83rem">Sin datos de contacto.</p>
        @endif
      </div>
    </div>
  </div>
</div>

{{-- Ítems --}}
@if($contrato->items->count())
<div class="card" style="margin-top:1.25rem">
  <div class="card-header"><span class="card-title">Ítems del contrato</span></div>
  <div style="overflow-x:auto">
    <table class="table">
      <thead><tr><th>Producto</th><th>Cantidad</th><th>Precio unit.</th><th>Total</th></tr></thead>
      <tbody>
        @foreach($contrato->items as $item)
        <tr>
          <td>{{ $item->nombre }}</td>
          <td>{{ $item->cantidad }}</td>
          <td>Bs {{ number_format($item->precio_unit, 0, ',', '.') }}</td>
          <td>Bs {{ number_format($item->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endif

<div class="row-2col" style="margin-top:1.25rem">
  <div class="card card-p">
    <div class="form-section-title">Registro</div>
    <div class="dl-row"><dt>Creado</dt><dd>{{ $contrato->created_at->format('d/m/Y H:i') }}</dd></div>
    <div class="dl-row"><dt>Actualizado</dt><dd>{{ $contrato->updated_at->format('d/m/Y H:i') }}</dd></div>
  </div>

  @permiso('contratos.eliminar')
  <div class="card card-p" style="border-color:#fee2e2">
    <div class="form-section-title" style="color:#fca5a5;border-bottom-color:#fee2e2">Zona peligrosa</div>
    <p style="font-size:.72rem;color:var(--gray-400);margin:.5rem 0 .75rem">Eliminar archiva el contrato de forma permanente.</p>
    <form method="POST" action="{{ route('contratos.destroy', $contrato) }}" onsubmit="return confirm('¿Eliminar este contrato?')">
      @csrf @method('DELETE')
      <button type="submit" class="btn btn-danger" style="width:100%">Eliminar contrato</button>
    </form>
  </div>
  @endpermiso
</div>

@endsection
