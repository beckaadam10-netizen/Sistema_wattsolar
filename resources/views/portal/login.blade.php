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
  <a href="{{ route('login') }}" style="font-size:.75rem;color:#6b7280;border:1px solid #e5e7eb;padding:.3rem .7rem;border-radius:8px;text-decoration:none">← Acceso interno</a>
</div>

<div class="portal-body" style="display:flex;align-items:center;justify-content:center">
  <div class="portal-login-card">
    <div style="text-align:center;margin-bottom:1.75rem">
      <div style="width:48px;height:48px;background:#0C1A2E;border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto .75rem">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F5A623" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
      </div>
      <h2 style="font-size:1.1rem;font-weight:800;color:#0C1A2E;margin-bottom:.25rem">Portal del Cliente</h2>
      <p style="font-size:.78rem;color:#9ca3af">Ingresa con tu nombre completo y tu NIT/CI para ver tu proyecto solar.</p>
    </div>

    @if($errors->any())
      <div style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;font-size:.75rem;padding:.6rem .85rem;border-radius:10px;margin-bottom:1rem">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('portal.login') }}">
      @csrf
      <div style="margin-bottom:1rem">
        <label style="font-size:.72rem;font-weight:600;color:#4b5563;display:block;margin-bottom:.4rem">Nombre completo</label>
        <input name="nombre_completo" type="text" value="{{ old('nombre_completo') }}" required placeholder="Como aparece en tu contrato"
               style="width:100%;padding:.625rem .875rem;font-size:.82rem;border:1px solid #e5e7eb;border-radius:10px;outline:none;font-family:inherit;box-sizing:border-box;color:#111827;background:#fff">
      </div>
      <div style="margin-bottom:1.25rem">
        <label style="font-size:.72rem;font-weight:600;color:#4b5563;display:block;margin-bottom:.4rem">NIT / CI</label>
        <input name="nit" type="text" value="{{ old('nit') }}" required
               style="width:100%;padding:.625rem .875rem;font-size:.82rem;border:1px solid #e5e7eb;border-radius:10px;outline:none;font-family:inherit;box-sizing:border-box;color:#111827;background:#fff">
      </div>
      <button type="submit"
              style="width:100%;background:#1A4FA3;color:#fff;font-weight:700;font-size:.85rem;padding:.7rem;border-radius:10px;border:none;cursor:pointer;font-family:inherit">
        Ingresar al portal
      </button>
    </form>
  </div>
</div>

</body>
</html>
