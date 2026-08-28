@extends('layouts.app')
@php $title = 'Usuarios'; $breadcrumb = ['Usuarios' => route('usuarios.index')]; @endphp

@section('content')

<div class="page-header">
  <div>
    <h1 class="page-title">Usuarios</h1>
    <p class="page-sub">Cuentas de acceso al panel interno</p>
  </div>
  <a href="{{ route('usuarios.create') }}" class="btn btn-primary">+ Nuevo usuario</a>
</div>

<div class="card" style="margin-bottom:1.25rem">
  <form method="GET" action="{{ route('usuarios.index') }}" class="filter-row">
    <div class="search-input-wrap">
      <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></span>
      <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar nombre o correo…" class="search-input">
    </div>
    <select name="role_id" class="input">
      <option value="">Todos los roles</option>
      @foreach($roles as $r)
        <option value="{{ $r->id }}" @selected(request('role_id')==$r->id)>{{ $r->nombre }}</option>
      @endforeach
    </select>
    <select name="activo" class="input">
      <option value="">Todos</option>
      <option value="1" @selected(request('activo')==='1')>Activos</option>
      <option value="0" @selected(request('activo')==='0')>Inactivos</option>
    </select>
    <button type="submit" class="btn btn-primary">Filtrar</button>
    @if(request()->anyFilled(['buscar','role_id','activo']))
      <a href="{{ route('usuarios.index') }}" class="btn btn-outline">Limpiar</a>
    @endif
  </form>
</div>

<div class="card">
  <div style="overflow-x:auto">
    <table class="table">
      <thead><tr><th></th><th>Nombre</th><th>Email</th><th>Rol</th><th>Estado</th><th></th></tr></thead>
      <tbody>
        @forelse($usuarios as $u)
        <tr>
          <td><div class="avatar">{{ $u->iniciales }}</div></td>
          <td class="fw-600">{{ $u->name }}</td>
          <td>{{ $u->email }}</td>
          <td><span class="badge badge-blue">{{ $u->role?->nombre ?? 'Sin rol' }}</span></td>
          <td><span class="badge badge-{{ $u->activo ? 'green' : 'gray' }}">{{ $u->activo ? 'Activo' : 'Inactivo' }}</span></td>
          <td class="td-actions">
            <a href="{{ route('usuarios.edit', $u) }}" class="btn btn-sm btn-outline">Editar</a>
            @if($u->id !== auth()->id())
            <form method="POST" action="{{ route('usuarios.toggle-activo', $u) }}">
              @csrf
              <button type="submit" class="btn btn-sm btn-outline">{{ $u->activo ? 'Desactivar' : 'Activar' }}</button>
            </form>
            <form method="POST" action="{{ route('usuarios.destroy', $u) }}" onsubmit="return confirm('¿Eliminar este usuario?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
            </form>
            @endif
          </td>
        </tr>
        @empty
        <tr><td colspan="6" class="td-empty">No hay usuarios registrados.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($usuarios->hasPages())
    <div class="pagination-wrap">{{ $usuarios->links() }}</div>
  @endif
</div>

@endsection
