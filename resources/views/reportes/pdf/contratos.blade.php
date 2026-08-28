<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
  @page {
    margin: 90px 34px 60px 34px;
  }

  * { box-sizing: border-box; }
  body {
    font-family: 'Helvetica', 'Arial', sans-serif;
    color: #1f2937;
    font-size: 9.5px;
    line-height: 1.4;
  }

  /* ── Running header on every page ── */
  header {
    position: fixed;
    top: -70px;
    left: 0;
    right: 0;
    height: 60px;
    border-bottom: 2px solid #0C1A2E;
    padding-bottom: 8px;
  }
  header table { width: 100%; border-collapse: collapse; }
  header td { vertical-align: middle; }
  .brand-mark {
    width: 26px; height: 26px; background: #0C1A2E; border-radius: 6px;
    text-align: center; color: #F5A623; font-size: 14px; font-weight: bold;
    line-height: 26px;
  }
  .brand-name { font-size: 13px; font-weight: bold; color: #0C1A2E; letter-spacing: 0.5px; padding-left: 8px; }
  .brand-sub { font-size: 7.5px; color: #9ca3af; letter-spacing: 1px; text-transform: uppercase; padding-left: 8px; }
  .header-right { text-align: right; font-size: 8.5px; color: #6b7280; }
  .header-right strong { color: #1A4FA3; font-size: 10px; }

  /* ── Running footer ── */
  footer {
    position: fixed;
    bottom: -50px;
    left: 0;
    right: 0;
    height: 30px;
    border-top: 1px solid #e5e7eb;
    padding-top: 6px;
    font-size: 7.5px;
    color: #9ca3af;
  }
  footer table { width: 100%; }
  .footer-page:after { content: "Página " counter(page) " de " counter(pages); }

  /* ── Title block ── */
  .report-title { font-size: 18px; font-weight: bold; color: #0C1A2E; margin-bottom: 2px; }
  .report-sub { font-size: 9.5px; color: #6b7280; margin-bottom: 10px; }
  .filters-line { font-size: 8px; color: #1A4FA3; background: #eff6ff; border-radius: 4px; padding: 5px 9px; margin-bottom: 14px; }

  /* ── KPI cards ── */
  .kpi-table { width: 100%; border-collapse: separate; border-spacing: 8px 0; margin-bottom: 14px; }
  .kpi-cell {
    width: 25%; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px;
    padding: 9px 11px;
  }
  .kpi-label { font-size: 7px; text-transform: uppercase; letter-spacing: 0.6px; color: #9ca3af; margin-bottom: 3px; }
  .kpi-value { font-size: 13px; font-weight: bold; color: #111827; }
  .kpi-value.green { color: #059669; }
  .kpi-value.amber { color: #b45309; }

  /* ── Section titles ── */
  .section-title {
    font-size: 10px; font-weight: bold; color: #0C1A2E; text-transform: uppercase;
    letter-spacing: 0.5px; border-bottom: 1.5px solid #0C1A2E; padding-bottom: 4px; margin: 16px 0 8px;
  }

  /* ── Breakdown tables (por estado / por tipo) ── */
  .breakdown-wrap { width: 100%; border-collapse: separate; border-spacing: 10px 0; margin-bottom: 6px; }
  .breakdown-wrap > tr > td { width: 50%; vertical-align: top; }
  .bd-row { font-size: 8.5px; padding: 3px 0; }
  .bd-dot { display: inline-block; width: 6px; height: 6px; border-radius: 3px; margin-right: 5px; }
  .bd-bar-bg { background: #f3f4f6; height: 5px; border-radius: 3px; }
  .bd-bar-fg { height: 5px; border-radius: 3px; }

  /* ── Main table ── */
  table.contratos { width: 100%; border-collapse: collapse; margin-top: 6px; }
  table.contratos thead td {
    background: #0C1A2E; color: #fff; font-size: 7.5px; text-transform: uppercase;
    letter-spacing: 0.4px; padding: 6px 6px; font-weight: bold;
  }
  table.contratos tbody td {
    padding: 5px 6px; border-bottom: 1px solid #f0f0f0; font-size: 8.5px; color: #374151;
  }
  table.contratos tbody tr.odd td { background: #f9fafb; }
  .num { text-align: right; font-family: 'Courier New', monospace; }
  .badge-pdf {
    display: inline-block; padding: 1.5px 6px; border-radius: 8px; font-size: 7px; font-weight: bold;
  }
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
        <strong>Reporte de Contratos</strong><br>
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

<div class="report-title">Reporte de Contratos</div>
<div class="report-sub">{{ $contratos->count() }} contratos — Generado por {{ $generadoPor }}</div>

@if(count($filtros))
<div class="filters-line">Filtros aplicados: {{ implode(' · ', $filtros) }}</div>
@endif

<table class="kpi-table">
  <tr>
    <td class="kpi-cell">
      <div class="kpi-label">Contratos</div>
      <div class="kpi-value">{{ $contratos->count() }}</div>
    </td>
    <td class="kpi-cell">
      <div class="kpi-label">Valor total</div>
      <div class="kpi-value">Bs {{ number_format($valTotal, 0, ',', '.') }}</div>
    </td>
    <td class="kpi-cell">
      <div class="kpi-label">Cobrado</div>
      <div class="kpi-value green">Bs {{ number_format($valPagado, 0, ',', '.') }}</div>
    </td>
    <td class="kpi-cell">
      <div class="kpi-label">Pendiente</div>
      <div class="kpi-value amber">Bs {{ number_format($valTotal - $valPagado, 0, ',', '.') }}</div>
    </td>
  </tr>
</table>

@php
  $porEstado = $contratos->groupBy('estado');
  $porTipo   = $contratos->groupBy('tipo_label');
  $totalCt   = max(1, $contratos->count());
@endphp

<div class="section-title">Resumen</div>
<table class="breakdown-wrap">
  <tr>
    <td>
      <div style="font-size:8px;font-weight:bold;color:#6b7280;margin-bottom:6px;text-transform:uppercase;letter-spacing:.4px">Por estado</div>
      @foreach($porEstado as $estado => $grupo)
        <div class="bd-row">
          <span class="bd-dot" style="background:{{ $grupo->first()->estado_color }}"></span>{{ $grupo->first()->estado_label }} — {{ $grupo->count() }}
          <div class="bd-bar-bg"><div class="bd-bar-fg" style="background:{{ $grupo->first()->estado_color }};width:{{ round($grupo->count()/$totalCt*100) }}%"></div></div>
        </div>
      @endforeach
    </td>
    <td>
      <div style="font-size:8px;font-weight:bold;color:#6b7280;margin-bottom:6px;text-transform:uppercase;letter-spacing:.4px">Por tipo</div>
      @foreach($porTipo as $tipoLabel => $grupo)
        <div class="bd-row">
          <span class="bd-dot" style="background:#7c3aed"></span>{{ $tipoLabel }} — {{ $grupo->count() }}
          <div class="bd-bar-bg"><div class="bd-bar-fg" style="background:#7c3aed;width:{{ round($grupo->count()/$totalCt*100) }}%"></div></div>
        </div>
      @endforeach
    </td>
  </tr>
</table>

<div class="section-title">Detalle de contratos</div>
<table class="contratos">
  <thead>
    <tr>
      <td>#</td>
      <td>N° Contrato</td>
      <td>Cliente</td>
      <td>Ingeniero</td>
      <td>Tipo</td>
      <td>Estado</td>
      <td>Inicio</td>
      <td class="num">Valor</td>
      <td class="num">Cobrado</td>
      <td class="num">%</td>
    </tr>
  </thead>
  <tbody>
    @forelse($contratos as $i => $c)
    <tr class="{{ $i % 2 === 1 ? 'odd' : '' }}">
      <td>{{ $i + 1 }}</td>
      <td>{{ $c->numero }}</td>
      <td>{{ $c->cliente?->nombre_completo ?? '—' }}</td>
      <td>{{ $c->ingeniero?->nombre_completo ?? '—' }}</td>
      <td>{{ $c->tipo_label }}</td>
      <td>
        <span class="badge-pdf" style="background:{{ $c->estado_color }}22;color:{{ $c->estado_color }}">{{ $c->estado_label }}</span>
      </td>
      <td>{{ $c->inicio?->format('d/m/Y') ?? '—' }}</td>
      <td class="num">{{ number_format($c->valor, 0, ',', '.') }}</td>
      <td class="num">{{ number_format($c->pagado, 0, ',', '.') }}</td>
      <td class="num">{{ $c->pct_cobrado }}%</td>
    </tr>
    @empty
    <tr><td colspan="10" style="text-align:center;color:#9ca3af;padding:14px">Sin resultados para los filtros seleccionados.</td></tr>
    @endforelse
  </tbody>
</table>

</body>
</html>
