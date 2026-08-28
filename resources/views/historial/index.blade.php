@extends('layouts.app')
@php $title = 'Historial'; $breadcrumb = ['Historial' => route('historial.index')]; @endphp

@section('content')

<div class="page-header">
  <div>
    <h1 class="page-title">Historial de actividad</h1>
    <p class="page-sub">Registro de todas las acciones realizadas en el sistema.</p>
  </div>
  <div style="display:flex;gap:.5rem">
    <span style="padding:.4rem .75rem;border-radius:10px;background:#eff6ff;color:var(--blue);font-size:.72rem;font-weight:700">Hoy: {{ $hoy }}</span>
    <span style="padding:.4rem .75rem;border-radius:10px;background:var(--gray-100);color:var(--gray-600);font-size:.72rem;font-weight:700">Esta semana: {{ $semana }}</span>
  </div>
</div>

<div class="card" style="margin-bottom:1.25rem">
  <form method="GET" action="{{ route('historial.index') }}" class="filter-row">
    <div class="search-input-wrap">
      <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></span>
      <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar en descripción…" class="search-input">
    </div>
    <select name="modulo" class="input">
      <option value="">Todos los módulos</option>
      <option value="contrato" @selected(request('modulo')=='contrato')>Contratos</option>
      <option value="cliente" @selected(request('modulo')=='cliente')>Clientes</option>
      <option value="ingeniero" @selected(request('modulo')=='ingeniero')>Ingenieros</option>
      <option value="documento" @selected(request('modulo')=='documento')>Documentos</option>
    </select>
    <button type="submit" class="btn btn-primary">Filtrar</button>
    @if(request()->anyFilled(['buscar','modulo']))
      <a href="{{ route('historial.index') }}" class="btn btn-outline">Limpiar</a>
    @endif
  </form>
</div>

@php
  $histIcons = [
    'file'    => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>',
    'edit'    => '<path d="M11 4H4a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4z"/>',
    'refresh' => '<polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>',
    'trash'   => '<polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>',
    'user'    => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
    'clip'    => '<path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/>',
    'money'   => '<rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/>',
    'dot'     => '<circle cx="12" cy="12" r="2"/>',
  ];
  $estadoLabels = ['borrador'=>'Borrador','activo'=>'Activo','en_ejecucion'=>'En ejecución','completado'=>'Completado','cancelado'=>'Cancelado','suspendido'=>'Suspendido'];
  $gruposHist = $historial->groupBy(fn($h) => $h->created_at->translatedFormat('l, d \d\e F \d\e Y'));
@endphp

<div class="card" style="overflow:hidden">
  @forelse($gruposHist as $fecha => $regs)
    <div class="hist-date-sep"><p>{{ $fecha }}</p></div>
    @foreach($regs as $h)
      <div class="hist-row">
        <span class="hist-icon-box hist-icon-{{ $h->icon_badge }}">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $histIcons[$h->icon] ?? $histIcons['dot'] !!}</svg>
        </span>
        <div style="flex:1;min-width:0">
          <p style="font-size:.82rem;color:var(--gray-800)">
            {{ $h->descripcion }}
            @if($h->contrato) · <a href="{{ route('contratos.show', $h->contrato) }}" class="link-blue">{{ $h->contrato->numero }}</a> @endif
          </p>
          @if($h->estado_de && $h->estado_a)
            <div style="display:flex;align-items:center;gap:.5rem;margin-top:.4rem">
              <span class="hist-pill">{{ $estadoLabels[$h->estado_de] ?? $h->estado_de }}</span>
              <span style="font-size:.7rem;color:var(--gray-400)">→</span>
              <span class="hist-pill-new">{{ $estadoLabels[$h->estado_a] ?? $h->estado_a }}</span>
            </div>
          @endif
        </div>
        <div style="text-align:right;flex-shrink:0">
          <p style="font-size:.72rem;color:var(--gray-500)">{{ $h->usuario->name ?? 'Sistema' }}</p>
          <p style="font-size:.68rem;color:var(--gray-400);margin-top:.15rem" title="{{ $h->created_at->format('d/m/Y H:i') }}">{{ $h->created_at->diffForHumans() }}</p>
        </div>
      </div>
    @endforeach
  @empty
    <div class="empty-state">
      <div class="empty-icon">🕓</div>
      <p class="empty-text">
        @if(request()->anyFilled(['buscar','modulo']))
          Sin resultados para los filtros seleccionados.
        @else
          Aún no hay actividad registrada.
        @endif
      </p>
    </div>
  @endforelse
  @if($historial->hasPages())
    <div class="pagination-wrap" style="padding:1rem 1.25rem">{{ $historial->withQueryString()->links() }}</div>
  @endif
</div>

@endsection
