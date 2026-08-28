<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
<title>{{ $contrato->numero }} — Portal WattSolar</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<div class="portal-topbar">
  <div style="display:flex;align-items:center;gap:.625rem">
    <img src="{{ asset('imagenes/wattsolar-icon.png') }}" alt="WattSolar" style="height:30px;width:auto">
    <span style="font-weight:900;color:#0C1A2E;font-size:.95rem;letter-spacing:-.02em">WATTSOLAR</span>
    <span style="font-size:.7rem;color:#9ca3af;margin-left:.25rem">· Portal del Cliente</span>
  </div>
  <form method="POST" action="{{ route('portal.logout') }}">
    @csrf
    <button type="submit" style="font-size:.75rem;color:#6b7280;background:none;border:1px solid #e5e7eb;padding:.3rem .7rem;border-radius:8px;cursor:pointer;font-family:inherit">Salir del portal</button>
  </form>
</div>

<div class="portal-body">
  <a href="{{ route('portal.dashboard') }}" class="back-btn" style="margin-bottom:1.25rem">← Volver a mis contratos</a>

  <div class="page-header">
    <div class="page-header-left">
      <h1>{{ $contrato->numero }}</h1>
      <p>{{ $contrato->tipo_label }}</p>
    </div>
    <span class="badge badge-{{ $contrato->estado_badge }}">{{ $contrato->estado_label }}</span>
  </div>

  <div class="detail-grid">
    <div style="display:flex;flex-direction:column;gap:1.1rem">
      <div class="card card-p">
        <p style="font-size:.8rem;font-weight:700;color:var(--gray-700);margin-bottom:.85rem">Detalle del proyecto</p>
        <div class="detail-list">
          <div class="dl-row"><dt>Dirección</dt><dd>{{ $contrato->direccion ?? '—' }}</dd></div>
          <div class="dl-row"><dt>Municipio</dt><dd>{{ $contrato->municipio ?? '—' }}</dd></div>
          <div class="dl-row"><dt>Paneles</dt><dd>{{ $contrato->paneles ?? '—' }}</dd></div>
          <div class="dl-row"><dt>Inicio</dt><dd>{{ $contrato->inicio?->format('d/m/Y') ?? '—' }}</dd></div>
          <div class="dl-row"><dt>Fin estimado</dt><dd>{{ $contrato->fin_est?->format('d/m/Y') ?? '—' }}</dd></div>
        </div>
      </div>

      @if($contrato->ingeniero)
      <div class="card card-p">
        <p style="font-size:.8rem;font-weight:700;color:var(--gray-700);margin-bottom:.85rem">Tu ingeniero</p>
        <div style="display:flex;align-items:center;gap:.65rem;margin-bottom:.85rem">
          <div class="avatar" style="background:var(--violet-50);color:var(--violet-600)">{{ $contrato->ingeniero->iniciales }}</div>
          <div>
            <div style="font-size:.85rem;font-weight:700;color:var(--gray-900)">{{ $contrato->ingeniero->nombre_completo }}</div>
            @if($contrato->ingeniero->especialidad)
              <div style="font-size:.72rem;color:var(--gray-400)">{{ $contrato->ingeniero->especialidad }}</div>
            @endif
          </div>
        </div>
        @if($contrato->ingeniero->telefono)
          <p style="font-size:.78rem;color:var(--gray-600);margin-bottom:.3rem">📞 {{ $contrato->ingeniero->telefono }}</p>
        @endif
        @if($contrato->ingeniero->email)
          <p style="font-size:.78rem;color:var(--gray-600)">✉️ {{ $contrato->ingeniero->email }}</p>
        @endif
      </div>
      @endif

      @if($contrato->items->count())
      <div class="card card-p">
        <p style="font-size:.8rem;font-weight:700;color:var(--gray-700);margin-bottom:.85rem">Ítems del contrato</p>
        <table class="items-table">
          <thead><tr><th>Ítem</th><th>Cant.</th><th>Precio</th><th>Subtotal</th></tr></thead>
          <tbody>
            @foreach($contrato->items as $item)
              <tr>
                <td>{{ $item->nombre }}</td>
                <td>{{ $item->cantidad }}</td>
                <td>Bs {{ number_format($item->precio_unit,0,',','.') }}</td>
                <td>Bs {{ number_format($item->subtotal,0,',','.') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @endif

      @if($contrato->documentos->count())
      <div class="card card-p">
        <p style="font-size:.8rem;font-weight:700;color:var(--gray-700);margin-bottom:.85rem">Documentos</p>
        @foreach($contrato->documentos as $doc)
          <a href="{{ route('portal.documentos.preview', $doc) }}" target="_blank"
             style="display:flex;align-items:center;justify-content:space-between;padding:.6rem 0;border-bottom:1px solid var(--gray-50);text-decoration:none">
            <span style="font-size:.82rem;color:var(--gray-700)">{{ $doc->nombre }}</span>
            <span class="badge badge-{{ $doc->tipo_badge }}">{{ $doc->tipo_label }}</span>
          </a>
        @endforeach
      </div>
      @endif
    </div>

    <div class="card card-p">
      <p style="font-size:.8rem;font-weight:700;color:var(--gray-700);margin-bottom:1rem">Estado de pago</p>
      <div class="mini-stat" style="margin-bottom:.6rem">
        <div class="mini-stat-label">Valor total</div>
        <div class="mini-stat-value">Bs {{ number_format($contrato->valor,0,',','.') }}</div>
      </div>
      <div class="mini-stat" style="margin-bottom:.6rem">
        <div class="mini-stat-label">Cobrado</div>
        <div class="mini-stat-value" style="color:#059669">Bs {{ number_format($contrato->pagado,0,',','.') }}</div>
      </div>
      <div class="mini-stat">
        <div class="mini-stat-label">Pendiente</div>
        <div class="mini-stat-value" style="color:#c2410c">Bs {{ number_format($contrato->pendiente,0,',','.') }}</div>
      </div>
      <div style="height:8px;border-radius:999px;background:var(--gray-100);overflow:hidden;margin-top:1rem">
        <div style="height:100%;background:#059669;width:{{ $contrato->pct_cobrado }}%"></div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
