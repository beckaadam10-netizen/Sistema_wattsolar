@extends('layouts.app')
@php $title = 'Dashboard'; $breadcrumb = ['Dashboard' => route('dashboard')]; @endphp

@section('content')

<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
    <div>
      <div class="stat-label">Contratos activos</div>
      <div class="stat-value">{{ $activos }}</div>
      <div class="stat-sub">de {{ $totalContratos }} totales</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon violet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
    <div>
      <div class="stat-label">Valor total</div>
      <div class="stat-value">Bs {{ number_format($valTotal, 0, ',', '.') }}</div>
      <div class="stat-sub">en cartera</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon emerald"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></div>
    <div>
      <div class="stat-label">Cobrado</div>
      <div class="stat-value">Bs {{ number_format($valCobrado, 0, ',', '.') }}</div>
      <div class="stat-sub">{{ $pctCobrado }}% del total</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
    <div>
      <div class="stat-label">Clientes activos</div>
      <div class="stat-value">{{ $clActivos }}</div>
      <div class="stat-sub">ingenieros: {{ $ingActivos }}</div>
    </div>
  </div>
</div>

<div class="dash-grid" style="margin-top:1.5rem">
  {{-- LEFT: contenido principal --}}
  <div style="display:flex;flex-direction:column;gap:1.1rem">
    <div class="card">
      <div class="card-header">
        <span class="card-title">Estado de contratos</span>
      </div>
      <div class="card-body">
        @php
          $radio = 40; $grosor = 16; $circunferencia = 2 * M_PI * $radio;
          $anguloAcumulado = 0;
        @endphp
        <div style="display:flex;align-items:center;gap:1.75rem;flex-wrap:wrap">
          <div style="position:relative;width:170px;height:170px;flex-shrink:0">
            <svg viewBox="0 0 100 100" style="width:100%;height:100%;transform:rotate(-90deg)">
              @foreach($estadoGroups as $grupo)
                @php
                  $pct = $totalContratos > 0 ? $grupo['count'] / $totalContratos * 100 : 0;
                  $largo = $pct / 100 * $circunferencia;
                  $offset = -($anguloAcumulado / 100 * $circunferencia);
                  $anguloAcumulado += $pct;
                @endphp
                <circle cx="50" cy="50" r="{{ $radio }}" fill="none" stroke="{{ $grupo['color'] }}"
                  stroke-width="{{ $grosor }}" stroke-dasharray="{{ $largo }} {{ $circunferencia - $largo }}"
                  stroke-dashoffset="{{ $offset }}" />
              @endforeach
            </svg>
            @php $anguloAcumulado = 0; @endphp
            @foreach($estadoGroups as $grupo)
              @php
                $pct = $totalContratos > 0 ? $grupo['count'] / $totalContratos * 100 : 0;
                $anguloMedio = ($anguloAcumulado + $pct / 2) / 100 * 360;
                $anguloAcumulado += $pct;
                $rad = deg2rad($anguloMedio - 90);
                $labelR = 48;
                $x = 50 + $labelR * cos($rad);
                $y = 50 + $labelR * sin($rad);
              @endphp
              @if($pct > 0)
              <span style="position:absolute;left:{{ $x }}%;top:{{ $y }}%;transform:translate(-50%,-50%);font-size:.7rem;font-weight:700;color:#374151;background:#fff;padding:1px 5px;border-radius:8px;line-height:1.3;box-shadow:0 1px 2px rgba(0,0,0,.12);white-space:nowrap">{{ round($pct) }}%</span>
              @endif
            @endforeach
          </div>
          <div style="flex:1;min-width:150px;display:flex;flex-direction:column;gap:.55rem">
            @foreach($estadoGroups as $grupo)
            <div style="display:flex;align-items:center;gap:.5rem">
              <span style="width:9px;height:9px;border-radius:50%;background:{{ $grupo['color'] }};flex-shrink:0"></span>
              <span style="font-size:.83rem;font-weight:600;flex:1">{{ $grupo['label'] }}</span>
              <span style="font-size:.83rem;color:var(--gray-500)">{{ $grupo['count'] }}</span>
            </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <span class="card-title">Contratos recientes</span>
        <a href="{{ route('contratos.index') }}" class="btn btn-sm btn-outline">Ver todos</a>
      </div>
      <div style="overflow-x:auto">
        <table class="table">
          <thead><tr><th>#</th><th>Cliente</th><th>Estado</th><th>Valor</th></tr></thead>
          <tbody>
            @forelse($recientes as $c)
            <tr>
              <td><a href="{{ route('contratos.show', $c) }}" class="link-blue">{{ $c->numero }}</a></td>
              <td>{{ $c->cliente?->nombre_completo }}</td>
              <td><span class="badge badge-{{ $c->estado_badge }}">{{ $c->estado_label }}</span></td>
              <td>Bs {{ number_format($c->valor, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr><td colspan="4" style="text-align:center;color:var(--gray-400)">Sin contratos aún</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- RIGHT: barra lateral --}}
  <div style="display:flex;flex-direction:column;gap:1.1rem">
    <div class="card card-p">
      <p style="font-size:.8rem;font-weight:700;color:var(--gray-700);margin-bottom:.85rem">Acceso rápido</p>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:.6rem">
        @permiso('clientes.crear')
        <a href="{{ route('clientes.create') }}" style="padding:.8rem;border-radius:12px;background:#eff6ff;text-align:center;text-decoration:none">
          <div style="margin:0 auto .4rem;width:32px;height:32px;border-radius:8px;background:var(--blue);display:flex;align-items:center;justify-content:center;color:#fff"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/><line x1="12" y1="3" x2="12" y2="11"/><line x1="8" y1="7" x2="16" y2="7"/></svg></div>
          <div style="font-size:.7rem;font-weight:700;color:var(--blue)">Nuevo cliente</div>
        </a>
        @endpermiso
        @permiso('contratos.crear')
        <a href="{{ route('contratos.create') }}" style="padding:.8rem;border-radius:12px;background:#f0fdf4;text-align:center;text-decoration:none">
          <div style="margin:0 auto .4rem;width:32px;height:32px;border-radius:8px;background:#059669;display:flex;align-items:center;justify-content:center;color:#fff"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/></svg></div>
          <div style="font-size:.7rem;font-weight:700;color:#059669">Nuevo contrato</div>
        </a>
        @endpermiso
        @permiso('documentos.crear')
        <a href="{{ route('documentos.create') }}" style="padding:.8rem;border-radius:12px;background:#f5f3ff;text-align:center;text-decoration:none">
          <div style="margin:0 auto .4rem;width:32px;height:32px;border-radius:8px;background:#7c3aed;display:flex;align-items:center;justify-content:center;color:#fff"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg></div>
          <div style="font-size:.7rem;font-weight:700;color:#7c3aed">Subir doc</div>
        </a>
        @endpermiso
        @permiso('reportes.ver')
        <a href="{{ route('reportes.contratos') }}" style="padding:.8rem;border-radius:12px;background:#fffbeb;text-align:center;text-decoration:none">
          <div style="margin:0 auto .4rem;width:32px;height:32px;border-radius:8px;background:#f59e0b;display:flex;align-items:center;justify-content:center;color:#fff"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg></div>
          <div style="font-size:.7rem;font-weight:700;color:#b45309">Reportes</div>
        </a>
        @endpermiso
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <span class="card-title">Actividad reciente</span>
      </div>
      <div class="card-body">
        @forelse($actividad as $h)
        <div style="display:flex;gap:.75rem;margin-bottom:1rem">
          <div style="width:8px;height:8px;border-radius:50%;background:var(--solar);margin-top:.4rem;flex-shrink:0"></div>
          <div>
            <div style="font-size:.83rem">{{ $h->descripcion }}</div>
            <div style="font-size:.73rem;color:var(--gray-400)">{{ $h->created_at->diffForHumans() }}</div>
          </div>
        </div>
        @empty
        <p style="color:var(--gray-400);font-size:.85rem">Sin actividad reciente.</p>
        @endforelse
      </div>
    </div>
  </div>
</div>

@endsection
