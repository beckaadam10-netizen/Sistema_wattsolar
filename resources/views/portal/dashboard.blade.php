<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
<title>Portal del Cliente — WattSolar</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<div class="portal-topbar">
  <div style="display:flex;align-items:center;gap:.625rem">
    <img src="{{ asset('imagenes/wattsolar-icon.png') }}" alt="WattSolar" style="height:30px;width:auto">
    <span style="font-weight:900;color:#0C1A2E;font-size:.95rem;letter-spacing:-.02em">WATTSOLAR</span>
    <span style="font-size:.7rem;color:#9ca3af;margin-left:.25rem">· Portal del Cliente</span>
  </div>
  <div style="display:flex;align-items:center;gap:.75rem">
    <div style="width:32px;height:32px;border-radius:50%;background:#1A4FA3;color:#fff;display:flex;align-items:center;justify-content:center;font-size:.7rem;font-weight:700">{{ $cliente->iniciales ?? strtoupper(substr($cliente->nombre,0,1)) }}</div>
    <form method="POST" action="{{ route('portal.logout') }}">
      @csrf
      <button type="submit" style="font-size:.75rem;color:#6b7280;background:none;border:1px solid #e5e7eb;padding:.3rem .7rem;border-radius:8px;cursor:pointer;font-family:inherit">
        Salir del portal
      </button>
    </form>
  </div>
</div>

<div class="portal-body">

  @if(session('success'))
    <div class="flash flash-success" id="flash-msg">{{ session('success') }}</div>
  @endif

  <div style="margin-bottom:1.5rem">
    <h1 style="font-size:1.4rem;font-weight:800;color:#0C1A2E">Hola, {{ $cliente->nombre }}</h1>
    <p style="font-size:.82rem;color:#9ca3af;margin-top:.25rem">Aquí puedes consultar el estado de tu proyecto solar.</p>
  </div>

  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
      <div><div class="stat-value">{{ $contratos->count() }}</div><div class="stat-label">Contratos</div></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon emerald"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
      <div><div class="stat-value">Bs {{ number_format($valCobrado,0,',','.') }}</div><div class="stat-label">Cobrado</div></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
      <div><div class="stat-value">Bs {{ number_format($valTotal - $valCobrado,0,',','.') }}</div><div class="stat-label">Pendiente</div></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon violet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg></div>
      <div><div class="stat-value">{{ $pctCobrado }}%</div><div class="stat-label">Del total pagado</div></div>
    </div>
  </div>

  <div class="portal-pay-bar">
    <div style="height:10px;border-radius:999px;background:var(--gray-100);overflow:hidden;display:flex">
      <div style="height:100%;background:#059669;width:{{ $pctCobrado }}%;transition:width .6s"></div>
    </div>
    <p style="font-size:.72rem;color:var(--gray-400);margin-top:.5rem">Bs {{ number_format($valCobrado,0,',','.') }} cobrados de Bs {{ number_format($valTotal,0,',','.') }}</p>
  </div>

  <div style="margin-bottom:.75rem">
    <p style="font-size:.8rem;font-weight:700;color:#374151">Mis contratos</p>
  </div>

  <div class="card">
    @forelse($contratos as $c)
      <a href="{{ route('portal.contrato', $c) }}" style="display:flex;align-items:center;justify-content:space-between;padding:1rem 1.25rem;border-bottom:1px solid var(--gray-50);text-decoration:none;color:inherit">
        <div>
          <div style="font-size:.85rem;font-weight:700;color:var(--gray-900)">{{ $c->numero }} — {{ $c->tipo_label }}</div>
          <div style="font-size:.75rem;color:var(--gray-400);margin-top:.15rem">Ingeniero: {{ $c->ingeniero?->nombre_completo ?? '—' }}</div>
        </div>
        <span class="badge badge-{{ $c->estado_badge }}">{{ $c->estado_label }}</span>
      </a>
    @empty
      <div class="empty-state">
        <div class="empty-icon">📄</div>
        <p class="empty-text">Aún no tienes contratos registrados.</p>
      </div>
    @endforelse
  </div>

</div>

</body>
</html>
