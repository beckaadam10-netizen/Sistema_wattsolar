@extends(request()->ajax() ? 'layouts.modal' : 'layouts.app')
@php $title = 'Nuevo rol'; $breadcrumb = ['Roles y Permisos' => route('roles.index'), 'Nuevo' => '#']; @endphp

@section('content')

<div class="page-header">
  <div><h1 class="page-title">Nuevo rol</h1></div>
  <a href="{{ route('roles.index') }}" class="back-btn">← Volver</a>
</div>

<form method="POST" action="{{ route('roles.store') }}">
@csrf
<div class="card" style="max-width:680px">
  <div class="card-body">
    <div class="form-group">
      <label class="form-label">Nombre *</label>
      <input type="text" name="nombre" value="{{ old('nombre') }}" class="input @error('nombre') is-invalid @enderror" placeholder="Ej: Técnico de campo" required>
      @error('nombre')<span class="form-error">{{ $message }}</span>@enderror
    </div>
    <div class="form-group">
      <label class="form-label">Descripción</label>
      <input type="text" name="descripcion" value="{{ old('descripcion') }}" class="input" placeholder="Breve descripción…">
    </div>

    <div class="form-section-title" style="margin-top:1rem">Permisos</div>
    @foreach($modulos as $modulo => $acciones)
      <div style="display:flex;align-items:flex-start;gap:1rem;padding:.6rem 0;border-bottom:1px solid var(--gray-100)">
        <div style="width:110px;flex-shrink:0;padding-top:2px">
          <span style="font-size:.72rem;font-weight:700;text-transform:capitalize;color:var(--gray-700)">{{ $modulo }}</span>
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:.9rem">
          @foreach($acciones as $accion)
            <label style="display:flex;align-items:center;gap:.35rem;cursor:pointer;font-size:.78rem;color:var(--gray-600)">
              <input type="checkbox" name="permisos[]" value="{{ $modulo }}.{{ $accion }}" @checked(in_array("$modulo.$accion", old('permisos', [])))>
              {{ $accion }}
            </label>
          @endforeach
        </div>
      </div>
    @endforeach
  </div>
</div>

<div style="margin-top:1rem;display:flex;gap:.75rem;justify-content:flex-end;max-width:680px">
  <a href="{{ route('roles.index') }}" class="btn btn-outline">Cancelar</a>
  <button type="submit" class="btn btn-primary">Guardar rol</button>
</div>
</form>

@endsection
