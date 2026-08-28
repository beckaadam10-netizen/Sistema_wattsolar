@extends(request()->ajax() ? 'layouts.modal' : 'layouts.app')
@php $title = 'Nuevo contrato'; $breadcrumb = ['Contratos' => route('contratos.index'), 'Nuevo' => '#']; @endphp

@section('content')

<div data-modal-size="lg" style="display:none"></div>

<div class="page-header">
  <div>
    <h1 class="page-title">Nuevo contrato</h1>
    <p class="page-sub">El número se genera automáticamente</p>
  </div>
  <a href="{{ route('contratos.index') }}" class="back-btn">← Volver</a>
</div>

<form method="POST" action="{{ route('contratos.store') }}">
@csrf

<div class="row-2col">
  <div class="card">
    <div class="card-header"><span class="card-title">Información general</span></div>
    <div class="card-body">

      <div class="form-group">
        <label class="form-label">Cliente *</label>
        <select name="cliente_id" class="input @error('cliente_id') is-invalid @enderror" required>
          <option value="">Seleccionar cliente…</option>
          @foreach($clientes as $cl)
            <option value="{{ $cl->id }}" @selected(old('cliente_id')==$cl->id)>{{ $cl->nombre_completo }}</option>
          @endforeach
        </select>
        @error('cliente_id')<span class="form-error">{{ $message }}</span>@enderror
      </div>

      <div class="form-group">
        <label class="form-label">Ingeniero asignado</label>
        <select name="ingeniero_id" class="input">
          <option value="">Sin asignar</option>
          @foreach($ingenieros as $ing)
            <option value="{{ $ing->id }}" @selected(old('ingeniero_id')==$ing->id)>{{ $ing->nombre_completo }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-row-2">
        <div class="form-group">
          <label class="form-label">Tipo *</label>
          <select name="tipo" class="input" required>
            <option value="instalacion_solar" @selected(old('tipo','instalacion_solar')=='instalacion_solar')>Instalación solar</option>
            <option value="mantenimiento" @selected(old('tipo')=='mantenimiento')>Mantenimiento</option>
            <option value="revision" @selected(old('tipo')=='revision')>Revisión técnica</option>
            <option value="ampliacion" @selected(old('tipo')=='ampliacion')>Ampliación</option>
            <option value="reparacion" @selected(old('tipo')=='reparacion')>Reparación</option>
            <option value="consultoria" @selected(old('tipo')=='consultoria')>Consultoría</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Estado *</label>
          <select name="estado" class="input" required>
            <option value="activo" @selected(old('estado','activo')=='activo')>Activo</option>
            <option value="en_ejecucion" @selected(old('estado')=='en_ejecucion')>En ejecución</option>
            <option value="completado" @selected(old('estado')=='completado')>Completado</option>
            <option value="pausado" @selected(old('estado')=='pausado')>Pausado</option>
            <option value="cancelado" @selected(old('estado')=='cancelado')>Cancelado</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Departamento</label>
        <input type="text" name="departamento" value="{{ old('departamento') }}" class="input" placeholder="Ej: Cochabamba">
      </div>

      <div class="form-row-2">
        <div class="form-group">
          <label class="form-label">Fecha de inicio</label>
          <input type="date" name="inicio" value="{{ old('inicio', now()->format('Y-m-d')) }}" class="input">
        </div>
        <div class="form-group">
          <label class="form-label">Fecha de fin estimada</label>
          <input type="date" name="fin" value="{{ old('fin') }}" class="input">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="input" rows="3" placeholder="Descripción del proyecto…">{{ old('descripcion') }}</textarea>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><span class="card-title">Valores económicos</span></div>
    <div class="card-body">
      <div class="form-group">
        <label class="form-label">Costos operativos (Bs) *</label>
        <input type="number" name="valor" id="ct-valor" value="{{ old('valor', 0) }}" class="input" step="1" min="0" required>
      </div>
      <div class="form-group">
        <label class="form-label">Monto cobrado (Bs)</label>
        <input type="number" name="pagado" id="ct-pagado" value="{{ old('pagado', 0) }}" class="input" step="1" min="0">
      </div>

      <div class="card-title" style="margin-top:1.5rem;margin-bottom:1rem">Ítems / Equipos</div>

      <div id="items-container"></div>
      <button type="button" class="btn btn-outline btn-sm" id="btn-add-item" style="margin-top:.5rem">+ Agregar ítem</button>

      <template id="item-template">
        <div class="item-row" style="border:1px solid var(--gray-100);border-radius:10px;padding:.6rem;margin-bottom:.5rem">
          <select name="items[IDX][producto_id]" class="input input-sm item-producto-select" style="width:100%;margin-bottom:.5rem">
            <option value="">Producto…</option>
            @foreach($productos as $p)
              <option value="{{ $p->id }}" data-precio="{{ $p->precio }}" data-nombre="{{ $p->nombre }}" data-codigo="{{ $p->codigo }}" data-stock-badge="{{ $p->stock_badge }}" data-stock-corto="{{ $p->stock_corto }}">{{ $p->nombre }} — Bs {{ number_format($p->precio, 2, ',', '.') }} &nbsp;{{ $p->stock_emoji }} {{ $p->stock_corto }}</option>
            @endforeach
          </select>
          <input type="hidden" name="items[IDX][nombre]" class="item-nombre">
          <input type="hidden" name="items[IDX][codigo]" class="item-codigo">
          <div style="display:flex;gap:.5rem;align-items:center">
            <input type="number" name="items[IDX][cantidad]" placeholder="Cant." class="input input-sm" style="width:70px;flex-shrink:0" min="1" value="1">
            <input type="number" name="items[IDX][precio_unit]" placeholder="Precio Bs" class="input input-sm item-precio" style="flex:1;min-width:0" step="0.01" min="0" readonly>
            <span class="badge item-stock-badge" style="display:none;flex-shrink:0;white-space:nowrap"></span>
            <button type="button" class="btn btn-sm btn-danger btn-remove-item" style="flex-shrink:0">✕</button>
          </div>
        </div>
      </template>

      <div style="margin-top:1rem;padding-top:.9rem;border-top:1px solid var(--gray-100)">
        <div style="display:flex;justify-content:space-between;align-items:center">
          <span style="font-size:.78rem;color:var(--gray-500);font-weight:600">Costos operativos</span>
          <span id="ct-pendiente-value" style="font-size:.9rem;font-weight:600;color:var(--gray-700)">0,00Bs</span>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:.5rem">
          <span style="font-size:.78rem;color:var(--gray-500);font-weight:600">Monto total de productos</span>
          <span id="ct-productos-value" style="font-size:.9rem;font-weight:600;color:var(--gray-700)">0,00Bs</span>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:.9rem;padding-top:.9rem;border-top:1px solid var(--gray-100)">
          <span style="font-size:.85rem;color:var(--gray-900);font-weight:700">Total del servicio (contrato)</span>
          <span id="ct-suma-total-value" style="font-size:1.3rem;font-weight:800;color:var(--blue)">0,00Bs</span>
        </div>
      </div>
    </div>
  </div>
</div>

<div style="margin-top:1.25rem;display:flex;gap:.75rem;justify-content:flex-end">
  <a href="{{ route('contratos.index') }}" class="btn btn-outline">Cancelar</a>
  <button type="submit" class="btn btn-primary">Guardar contrato</button>
</div>

</form>
@endsection
