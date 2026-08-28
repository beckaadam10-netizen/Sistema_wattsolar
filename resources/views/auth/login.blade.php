<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
<title>Iniciar sesión — WattSolar</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<div class="login-screen">
  <div class="login-left">
    <div class="login-left-dots"></div>
    <div class="login-left-glow"></div>
    <div class="brand">
      <img src="{{ asset('imagenes/wattsolar-icon.png') }}" alt="WattSolar" style="height:38px;width:auto">
      <span class="brand-name">WATTSOLAR</span>
    </div>
    <div class="login-center">
      <div class="login-eyebrow">Sistema de Gestión</div>
      <h1 class="login-headline">Energía solar,<br>gestión <span>inteligente</span></h1>
      <p class="login-sub">Controla contratos, clientes e ingenieros desde un solo lugar.</p>
    </div>
    <div class="login-stats">
      <div><div class="login-stat-num">{{ \App\Models\Contrato::count() }}</div><div class="login-stat-lbl">Contratos</div></div>
      <div><div class="login-stat-num">{{ \App\Models\Cliente::count() }}</div><div class="login-stat-lbl">Clientes</div></div>
      <div><div class="login-stat-num">{{ \App\Models\Ingeniero::count() }}</div><div class="login-stat-lbl">Ingenieros</div></div>
    </div>
  </div>

  <div class="login-right">
    <div class="login-box">
      <h2 class="login-title">Bienvenido</h2>
      <p class="login-sub2">Ingresa con tus credenciales de acceso.</p>

      @if($errors->any())
        <div class="login-error">{{ $errors->first() }}</div>
      @endif

      <form method="POST" action="{{ route('login') }}">
        @csrf
        <label class="login-field-label">Correo electrónico</label>
        <div class="input-wrap">
          <span class="input-ico"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></span>
          <input id="email" name="email" class="field" type="email" placeholder="correo@wattsolar.com" value="{{ old('email', 'admin@wattsolar.com') }}" required autofocus>
        </div>

        <label class="login-field-label">Contraseña</label>
        <div class="input-wrap">
          <span class="input-ico"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
          <input id="password" name="password" class="field" type="password" placeholder="••••••••" required>
          <button type="button" class="pass-toggle" data-pass-toggle="password"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></button>
        </div>

        <button type="submit" class="btn-login">Iniciar sesión</button>
      </form>

      <p class="login-demo">demo: admin@wattsolar.com / Wattsolar2024!</p>

      <div class="login-portal-link">
        <a href="{{ route('portal.login') }}" class="login-portal-btn">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
          Acceder como cliente →
        </a>
      </div>
    </div>
  </div>
</div>

</body>
</html>
