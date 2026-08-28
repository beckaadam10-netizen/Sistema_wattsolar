@extends('layouts.app')
@php $title = 'Roles y Permisos'; $breadcrumb = ['Roles y Permisos' => route('roles.index')]; @endphp

@section('content')

<div class="page-header">
  <div>
    <h1 class="page-title">Roles y Permisos</h1>
    <p class="page-sub">Define qué puede hacer cada tipo de usuario</p>
  </div>
  @if(auth()->user()?->tienePermiso('roles.crear'))
  <a href="{{ route('roles.create') }}" class="btn btn-primary">+ Nuevo rol</a>
  @endif
</div>

<div style="display:flex;flex-direction:column;gap:.75rem">
  @foreach($roles as $rol)
    <div class="card">
      <div style="display:flex;align-items:center;gap:1rem;padding:1rem 1.25rem;border-bottom:1px solid var(--gray-50);flex-wrap:wrap">
        <div style="width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;{{ $rol->es_sistema ? 'background:var(--navy)' : 'background:#eff6ff' }}">
          @if($rol->es_sistema)
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#F5A623" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          @else
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--blue)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          @endif
        </div>
        <div style="flex:1;min-width:200px">
          <div style="display:flex;align-items:center;gap:.5rem">
            <span style="font-size:.88rem;font-weight:700;color:var(--gray-900)">{{ $rol->nombre }}</span>
            @if($rol->es_sistema)
              <span class="badge" style="background:var(--navy);color:#fff">Sistema</span>
            @endif
          </div>
          @if($rol->descripcion)
            <p style="font-size:.73rem;color:var(--gray-400);margin-top:.15rem">{{ $rol->descripcion }}</p>
          @endif
        </div>
        <div style="display:flex;align-items:center;gap:2rem;flex-shrink:0">
          <div style="text-align:center">
            <div style="font-size:1.1rem;font-weight:800;color:var(--gray-900)">{{ $rol->usuarios_count }}</div>
            <div style="font-size:.65rem;color:var(--gray-400)">usuarios</div>
          </div>
          <div style="text-align:center">
            <div style="font-size:1.1rem;font-weight:800;color:var(--gray-900)">{{ $rol->es_sistema ? '∞' : count($rol->permisos ?? []) }}</div>
            <div style="font-size:.65rem;color:var(--gray-400)">permisos</div>
          </div>
          @if(!$rol->es_sistema)
            <div style="display:flex;gap:.4rem">
              @if(auth()->user()?->tienePermiso('roles.editar'))
              <a href="{{ route('roles.edit', $rol) }}" class="btn btn-sm btn-outline">Editar</a>
              @endif
              @if(auth()->user()?->tienePermiso('roles.eliminar'))
              <form method="POST" action="{{ route('roles.destroy', $rol) }}" onsubmit="return confirm('¿Eliminar rol «{{ $rol->nombre }}»?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
              </form>
              @endif
            </div>
          @endif
        </div>
      </div>
      <div style="padding:.6rem 1.25rem">
        @if($rol->es_sistema)
          <p style="font-size:.72rem;color:var(--gray-400)">Acceso total — omite todas las verificaciones de permisos.</p>
        @elseif(count($rol->permisos ?? []))
          <div style="display:flex;flex-wrap:wrap;gap:.4rem">
            @foreach($rol->permisos as $p)
              <span style="padding:.1rem .45rem;border-radius:4px;font-size:.67rem;font-weight:600;background:#eff6ff;color:#1d4ed8">{{ $p }}</span>
            @endforeach
          </div>
        @else
          <span style="font-size:.72rem;color:var(--gray-400);font-style:italic">Sin permisos asignados</span>
        @endif
      </div>
    </div>
  @endforeach
</div>

@endsection
