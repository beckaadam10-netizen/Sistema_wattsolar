<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
<title>{{ $title ?? 'WattSolar' }} — WattSolar</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="app-shell">

<div class="sidebar-backdrop" id="sidebar-backdrop"></div>

<!-- Sidebar -->
<nav class="sidebar" id="sidebar">
  <div class="sidebar-header">
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
      <div class="sidebar-icon">
        <img src="{{ asset('imagenes/wattsolar-icon.png') }}" alt="WattSolar" style="width:100%;height:100%;object-fit:contain">
      </div>
      <span class="sidebar-name">WATTSOLAR</span>
    </a>
    <button type="button" class="sidebar-toggle" data-sidebar-toggle title="Colapsar menú">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
    </button>
  </div>

  <div class="sidebar-nav">
    <div class="nav-section"><span class="nav-section-label">Principal</span></div>
    <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
      <span class="nav-icon"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg></span>
      <span class="nav-label">Dashboard</span>
    </a>
    @permiso('contratos.ver')
    <a href="{{ route('contratos.index') }}" class="nav-item {{ request()->routeIs('contratos.*') ? 'active' : '' }}">
      <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></span>
      <span class="nav-label">Contratos</span>
    </a>
    @endpermiso
    @permiso('clientes.ver')
    <a href="{{ route('clientes.index') }}" class="nav-item {{ request()->routeIs('clientes.*') ? 'active' : '' }}">
      <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
      <span class="nav-label">Clientes</span>
    </a>
    @endpermiso
    @permiso('ingenieros.ver')
    <a href="{{ route('ingenieros.index') }}" class="nav-item {{ request()->routeIs('ingenieros.*') ? 'active' : '' }}">
      <span class="nav-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 1 0-16 0"/></svg></span>
      <span class="nav-label">Ingenieros</span>
    </a>
    @endpermiso

    <div class="nav-divider"></div>
    <div class="nav-section"><span class="nav-section-label">Seguimiento</span></div>
    @permiso('documentos.ver')
    <a href="{{ route('documentos.index') }}" class="nav-item {{ request()->routeIs('documentos.*') ? 'active' : '' }}">
      <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg></span>
      <span class="nav-label">Documentos</span>
    </a>
    @endpermiso
    <a href="{{ route('historial.index') }}" class="nav-item {{ request()->routeIs('historial.*') ? 'active' : '' }}">
      <span class="nav-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>
      <span class="nav-label">Historial</span>
    </a>
    @permiso('reportes.ver')
    <a href="{{ route('reportes.contratos') }}" class="nav-item {{ request()->routeIs('reportes.*') ? 'active' : '' }}">
      <span class="nav-icon"><svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg></span>
      <span class="nav-label">Reportes</span>
    </a>
    @endpermiso

    @if(auth()->user()?->tienePermiso('productos.ver') || auth()->user()?->tienePermiso('categorias.ver'))
    <div class="nav-divider"></div>
    <div class="nav-section"><span class="nav-section-label">Catálogos</span></div>
    @permiso('productos.ver')
    <a href="{{ route('productos.index') }}" class="nav-item {{ request()->routeIs('productos.*') ? 'active' : '' }}">
      <span class="nav-icon"><svg viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg></span>
      <span class="nav-label">Productos</span>
    </a>
    @endpermiso
    @permiso('categorias.ver')
    <a href="{{ route('categorias.index') }}" class="nav-item {{ request()->routeIs('categorias.*') ? 'active' : '' }}">
      <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg></span>
      <span class="nav-label">Categorías</span>
    </a>
    @endpermiso
    @endif

    @if(auth()->user()?->tienePermiso('usuarios.ver') || auth()->user()?->tienePermiso('roles.ver') || auth()->user()?->tienePermiso('configuracion.ver'))
    <div class="nav-divider"></div>
    <div class="nav-section"><span class="nav-section-label">Administración</span></div>
    @if(auth()->user()?->tienePermiso('usuarios.ver'))
    <a href="{{ route('usuarios.index') }}" class="nav-item {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
      <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
      <span class="nav-label">Usuarios</span>
    </a>
    @endif
    @if(auth()->user()?->tienePermiso('roles.ver'))
    <a href="{{ route('roles.index') }}" class="nav-item {{ request()->routeIs('roles.*') ? 'active' : '' }}">
      <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></span>
      <span class="nav-label">Roles y Permisos</span>
    </a>
    @endif
    @if(auth()->user()?->tienePermiso('configuracion.ver'))
    <a href="{{ route('config.index') }}" class="nav-item {{ request()->routeIs('config.*') ? 'active' : '' }}">
      <span class="nav-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg></span>
      <span class="nav-label">Configuración</span>
    </a>
    @endif
    @endif
  </div>

  <div class="sidebar-user">
    <div class="user-avatar">{{ auth()->user()?->iniciales }}</div>
    <div class="user-info">
      <div class="user-name">{{ auth()->user()?->name }}</div>
      <div class="user-role">{{ auth()->user()?->role?->nombre }}</div>
    </div>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="user-logout" title="Cerrar sesión">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
      </button>
    </form>
  </div>
</nav>

<!-- Main -->
<div class="main-wrap">
  <header class="topbar">
    <div class="topbar-left">
      <button type="button" class="nav-toggle" data-sidebar-mobile-toggle aria-label="Abrir menú">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
      </button>
      <div class="breadcrumb">
        <span class="topbar-title">WattSolar</span>
        @isset($breadcrumb)
          @foreach($breadcrumb as $label => $url)
            <span class="bc-sep">›</span>
            @if($loop->last)
              <span class="bc-current">{{ $label }}</span>
            @else
              <a href="{{ $url }}" class="bc-link">{{ $label }}</a>
            @endif
          @endforeach
        @endisset
      </div>
    </div>
    <div class="topbar-right">
      <div class="user-menu-wrap">
        <button type="button" class="user-menu-btn" id="user-menu-btn">
          <span class="user-menu-chip">{{ auth()->user()?->iniciales }}</span>
          {{ auth()->user()?->name }} ▾
        </button>
        <div class="user-menu" id="user-menu">
          <div class="user-menu-email">{{ auth()->user()?->email }}</div>
          <hr>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="user-menu-item">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
              Cerrar sesión
            </button>
          </form>
        </div>
      </div>
    </div>
  </header>

  <main class="content">
    @if(session('success'))
      <div class="flash flash-success" id="flash-msg">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="flash flash-error" id="flash-msg">{{ session('error') }}</div>
    @endif

    @yield('content')
  </main>
</div>

<div class="doc-modal-overlay" id="doc-modal-overlay">
  <div class="doc-modal" onclick="event.stopPropagation()">
    <div class="doc-modal-header">
      <div style="display:flex;align-items:center;gap:.75rem;min-width:0">
        <div class="doc-modal-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
        <div style="min-width:0">
          <p id="doc-modal-title" style="font-size:.9rem;font-weight:700;color:var(--gray-900);white-space:nowrap;overflow:hidden;text-overflow:ellipsis"></p>
          <p id="doc-modal-badge" style="margin-top:.2rem"></p>
        </div>
      </div>
      <button type="button" class="doc-modal-close" data-doc-close>✕</button>
    </div>
    <div class="doc-modal-body" id="doc-modal-body"></div>
    <div class="doc-modal-footer">
      <button type="button" class="btn btn-secondary" data-doc-close>Cerrar</button>
      @permiso('documentos.descargar')
      <a id="doc-modal-download" href="#" class="btn btn-primary" target="_blank">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg> Descargar
      </a>
      @endpermiso
    </div>
  </div>
</div>

<div class="form-modal-overlay" id="form-modal-overlay">
  <div class="form-modal" onclick="event.stopPropagation()">
    <div class="form-modal-header">
      <p id="form-modal-title" style="font-size:.95rem;font-weight:700;color:var(--gray-900)">Cargando…</p>
      <button type="button" class="doc-modal-close" data-form-modal-close>✕</button>
    </div>
    <div class="form-modal-body" id="form-modal-body">
      <div style="padding:2.5rem;text-align:center;color:var(--gray-400);font-size:.85rem">Cargando…</div>
    </div>
  </div>
</div>

</body>
</html>
