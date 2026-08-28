<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
  @page { margin: 90px 34px 60px 34px; }
  * { box-sizing: border-box; }
  body { font-family: 'Helvetica', 'Arial', sans-serif; color: #1f2937; font-size: 9.5px; line-height: 1.4; }

  header {
    position: fixed; top: -70px; left: 0; right: 0; height: 60px;
    border-bottom: 2px solid #0C1A2E; padding-bottom: 8px;
  }
  header table { width: 100%; border-collapse: collapse; }
  header td { vertical-align: middle; }
  .brand-mark { width: 26px; height: 26px; background: #0C1A2E; border-radius: 6px; text-align: center; color: #F5A623; font-size: 14px; font-weight: bold; line-height: 26px; }
  .brand-name { font-size: 13px; font-weight: bold; color: #0C1A2E; letter-spacing: 0.5px; padding-left: 8px; }
  .brand-sub { font-size: 7.5px; color: #9ca3af; letter-spacing: 1px; text-transform: uppercase; padding-left: 8px; }
  .header-right { text-align: right; font-size: 8.5px; color: #6b7280; }
  .header-right strong { color: #1A4FA3; font-size: 10px; }

  footer {
    position: fixed; bottom: -50px; left: 0; right: 0; height: 30px;
    border-top: 1px solid #e5e7eb; padding-top: 6px; font-size: 7.5px; color: #9ca3af;
  }
  footer table { width: 100%; }
  .footer-page:after { content: "Página " counter(page) " de " counter(pages); }

  .report-title { font-size: 18px; font-weight: bold; color: #0C1A2E; margin-bottom: 2px; }
  .report-sub { font-size: 9.5px; color: #6b7280; margin-bottom: 14px; }

  .kpi-table { width: 100%; border-collapse: separate; border-spacing: 8px 0; margin-bottom: 14px; }
  .kpi-cell { width: 25%; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 9px 11px; }
  .kpi-label { font-size: 7px; text-transform: uppercase; letter-spacing: 0.6px; color: #9ca3af; margin-bottom: 3px; }
  .kpi-value { font-size: 13px; font-weight: bold; color: #111827; }
  .kpi-value.green { color: #059669; }

  .section-title {
    font-size: 10px; font-weight: bold; color: #0C1A2E; text-transform: uppercase;
    letter-spacing: 0.5px; border-bottom: 1.5px solid #0C1A2E; padding-bottom: 4px; margin: 16px 0 8px;
  }

  .breakdown-wrap { width: 100%; border-collapse: separate; border-spacing: 10px 0; margin-bottom: 6px; }
  .breakdown-wrap > tr > td { width: 50%; vertical-align: top; }
  .bd-row { font-size: 8.5px; padding: 3px 0; }
  .bd-dot { display: inline-block; width: 6px; height: 6px; border-radius: 3px; margin-right: 5px; }
  .bd-bar-bg { background: #f3f4f6; height: 5px; border-radius: 3px; }
  .bd-bar-fg { height: 5px; border-radius: 3px; }

  table.clientes { width: 100%; border-collapse: collapse; margin-top: 6px; }
  table.clientes thead td {
    background: #0C1A2E; color: #fff; font-size: 7.5px; text-transform: uppercase;
    letter-spacing: 0.4px; padding: 6px 6px; font-weight: bold;
  }
  table.clientes tbody td { padding: 5px 6px; border-bottom: 1px solid #f0f0f0; font-size: 8.5px; color: #374151; }
  table.clientes tbody tr.odd td { background: #f9fafb; }
  .num { text-align: right; font-family: 'Courier New', monospace; }
  .badge-pdf { display: inline-block; padding: 1.5px 6px; border-radius: 8px; font-size: 7px; font-weight: bold; }
</style>
</head>
<body>

<header>
  <table>
    <tr>
      <td style="width:30px"><img src="{{ public_path('imagenes/wattsolar-icon.png') }}" style="height:26px;width:auto"></td>
      <td style="width:200px">
        <div class="brand-name">WATTSOLAR</div>
        <div class="brand-sub">Sistema de Gestión</div>
      </td>
      <td class="header-right">
        <strong>Reporte de Clientes</strong><br>
        Generado el {{ now()->translatedFormat('d \d\e F \d\e Y, H:i') }}
      </td>
    </tr>
  </table>
</header>

<footer>
  <table>
    <tr>
      <td style="text-align:left">WattSolar — Sistema de Gestión Solar</td>
      <td class="footer-page" style="text-align:right"></td>
    </tr>
  </table>
</footer>

<div class="report-title">Reporte de Clientes</div>
<div class="report-sub">{{ $clientes->count() }} clientes — Generado por {{ $generadoPor }}</div>

@php
  $totalClValor  = $clientes->sum(fn($c) => $c->contratos->sum('valor'));
  $totalClPagado = $clientes->sum(fn($c) => $c->contratos->sum('pagado'));
  $activosCount  = $clientes->where('activo', true)->count();
@endphp

<table class="kpi-table">
  <tr>
    <td class="kpi-cell">
      <div class="kpi-label">Clientes</div>
      <div class="kpi-value">{{ $clientes->count() }}</div>
    </td>
    <td class="kpi-cell">
      <div class="kpi-label">Contratos totales</div>
      <div class="kpi-value">{{ $clientes->sum('contratos_count') }}</div>
    </td>
    <td class="kpi-cell">
      <div class="kpi-label">Valor en cartera</div>
      <div class="kpi-value">Bs {{ number_format($totalClValor, 0, ',', '.') }}</div>
    </td>
    <td class="kpi-cell">
      <div class="kpi-label">Cobrado</div>
      <div class="kpi-value green">Bs {{ number_format($totalClPagado, 0, ',', '.') }}</div>
    </td>
  </tr>
</table>

@php
  $porDep = $clientes->groupBy(fn($c) => $c->departamento ?: 'Sin especificar')->sortByDesc(fn($g) => $g->count());
  $porTipo = $clientes->groupBy('tipo_label');
  $totalCl = max(1, $clientes->count());
  $maxValorTipo = max(1, $porTipo->max(fn($g) => $g->sum(fn($c) => $c->contratos->sum('valor'))));
@endphp

<div class="section-title">Resumen</div>
<table class="breakdown-wrap">
  <tr>
    <td>
      <div style="font-size:8px;font-weight:bold;color:#6b7280;margin-bottom:6px;text-transform:uppercase;letter-spacing:.4px">Por departamento</div>
      @foreach($porDep as $dep => $grupo)
        <div class="bd-row">
          <span class="bd-dot" style="background:#1A4FA3"></span>{{ $dep }} — {{ $grupo->count() }}
          <div class="bd-bar-bg"><div class="bd-bar-fg" style="background:#1A4FA3;width:{{ round($grupo->count()/$totalCl*100) }}%"></div></div>
        </div>
      @endforeach
    </td>
    <td>
      <div style="font-size:8px;font-weight:bold;color:#6b7280;margin-bottom:6px;text-transform:uppercase;letter-spacing:.4px">Valor por tipo de cliente</div>
      @foreach($porTipo as $tipo => $grupo)
        @php $valorTipo = $grupo->sum(fn($c) => $c->contratos->sum('valor')); @endphp
        <div class="bd-row">
          <span class="bd-dot" style="background:#7c3aed"></span>{{ $tipo }} — Bs {{ number_format($valorTipo, 0, ',', '.') }}
          <div class="bd-bar-bg"><div class="bd-bar-fg" style="background:#7c3aed;width:{{ round($valorTipo/$maxValorTipo*100) }}%"></div></div>
        </div>
      @endforeach
    </td>
  </tr>
</table>

<div class="section-title">Detalle de clientes</div>
<table class="clientes">
  <thead>
    <tr>
      <td>#</td>
      <td>Nombre</td>
      <td>Tipo</td>
      <td>Ciudad</td>
      <td class="num">Contratos</td>
      <td class="num">Valor total</td>
      <td class="num">Cobrado</td>
      <td>Estado</td>
    </tr>
  </thead>
  <tbody>
    @forelse($clientes as $i => $cl)
    <tr class="{{ $i % 2 === 1 ? 'odd' : '' }}">
      <td>{{ $i + 1 }}</td>
      <td>{{ $cl->nombre_completo }}</td>
      <td>{{ $cl->tipo_label }}</td>
      <td>{{ $cl->ciudad ?? '—' }}</td>
      <td class="num">{{ $cl->contratos_count }}</td>
      <td class="num">{{ number_format($cl->contratos->sum('valor'), 0, ',', '.') }}</td>
      <td class="num">{{ number_format($cl->contratos->sum('pagado'), 0, ',', '.') }}</td>
      <td>
        @if($cl->activo)
          <span class="badge-pdf" style="background:#d1fae5;color:#047857">Activo</span>
        @else
          <span class="badge-pdf" style="background:#f3f4f6;color:#6b7280">Inactivo</span>
        @endif
      </td>
    </tr>
    @empty
    <tr><td colspan="8" style="text-align:center;color:#9ca3af;padding:14px">Sin resultados.</td></tr>
    @endforelse
  </tbody>
</table>

</body>
</html>
