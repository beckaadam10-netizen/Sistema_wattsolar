@extends(request()->ajax() ? 'layouts.modal' : 'layouts.app')
@php $title = 'Editar '.$contrato->numero; $breadcrumb = ['Contratos' => route('contratos.index'), $contrato->numero => route('contratos.show',$contrato), 'Editar' => '#']; @endphp

@section('content')

<div data-modal-size="lg" style="display:none"></div>

<div class="page-header">
  <div>
    <h1 class="page-title">Editar {{ $contrato->numero }}</h1>
    <p class="page-sub">Modificar datos del contrato</p>
  </div>
  <a href="{{ route('contratos.show', $contrato) }}" class="back-btn">← Volver</a>
</div>

<form method="POST" action="{{ route('contratos.update', $contrato) }}">
@csrf @method('PUT')

<div class="row-2col">
  <div class="card">
    <div class="card-header"><span class="card-title">Información general</span></div>
    <div class="card-body">

      <div class="form-group">
        <label class="form-label">Cliente *</label>
        <select name="cliente_id" class="input" required>
          @foreach($clientes as $cl)
            <option value="{{ $cl->id }}" @selected($contrato->cliente_id==$cl->id)>{{ $cl->nombre_completo }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-group">
        <label class="form-label">Ingeniero asignado</label>
        <select name="ingeniero_id" class="input">
          <option value="">Sin asignar</option>
          @foreach($ingenieros as $ing)
            <option value="{{ $ing->id }}" @selected($contrato->ingeniero_id==$ing->id)>{{ $ing->nombre_completo }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-row-2">
        <div class="form-group">
          <label class="form-label">Tipo *</label>
          <select name="tipo" class="input" required>
            <option value="instalacion_solar" @selected($contrato->tipo=='instalacion_solar')>Instalación solar</option>
            <option value="mantenimiento" @selected($contrato->tipo=='mantenimiento')>Mantenimiento</option>
            <option value="revision" @selected($contrato->tipo=='revision')>Revisión técnica</option>
            <option value="ampliacion" @selected($contrato->tipo=='ampliacion')>Ampliación</option>
            <option value="reparacion" @selected($contrato->tipo=='reparacion')>Reparación</option>
            <option value="consultoria" @selected($contrato->tipo=='consultoria')>Consultoría</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Estado *</label>
          <select name="estado" class="input" required>
            <option value="activo" @selected($contrato->estado=='activo')>Activo</option>
            <option value="en_ejecucion" @selected($contrato->estado=='en_ejecucion')>En ejecución</option>
            <option value="completado" @selected($contrato->estado=='completado')>Completado</option>
            <option value="pausado" @selected($contrato->estado=='pausado')>Pausado</option>
            <option value="cancelado" @selected($contrato->estado=='cancelado')>Cancelado</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Departamento</label>
        <input type="text" name="departamento" value="{{ old('departamento', $contrato->departamento) }}" class="input">
      </div>

      <div class="form-row-2">
        <div class="form-group">
          <label class="form-label">Fecha de inicio</label>
          <input type="date" name="inicio" value="{{ old('inicio', $contrato->inicio?->format('Y-m-d')) }}" class="input">
        </div>
        <div class="form-group">
          <label class="form-label">Fecha de fin estimada</label>
          <input type="date" name="fin" value="{{ old('fin', $contrato->fin?->format('Y-m-d')) }}" class="input">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="input" rows="3">{{ old('descripcion', $contrato->descripcion) }}</textarea>
      </div>

      <div class="form-group">
        <label class="form-label">Notas internas</label>
        <textarea name="notas" class="input" rows="2">{{ old('notas', $contrato->notas) }}</textarea>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><span class="card-title">Valores económicos</span></div>
    <div class="card-body">
      <div class="form-group">
        <label class="form-label">Valor total (Bs) *</label>
        <input type="number" name="valor" id="ct-valor" value="{{ old('valor', $contrato->valor) }}" class="input" step="0.01" min="0" required>
      </div>
      <div class="form-group">
        <label class="form-label">Monto cobrado (Bs)</label>
        <input type="number" name="pagado" id="ct-pagado" value="{{ old('pagado', $contrato->pagado) }}" class="input" step="0.01" min="0">
      </div>

      <div class="card-title" style="margin-top:1.5rem;margin-bottom:1rem">Ítems / Equipos</div>

      <div id="items-container">
        @foreach($contrato->items as $i => $item)
        <div class="item-row" style="border:1px solid var(--gray-100);border-radius:10px;padding:.6rem;margin-bottom:.5rem">
          <select name="items[{{ $i }}][producto_id]" class="input input-sm item-producto-select" style="width:100%;margin-bottom:.5rem">
            <option value="">Producto…</option>
            @foreach($productos as $p)
              <option value="{{ $p->id }}" data-precio="{{ $p->precio }}" data-nombre="{{ $p->nombre }}" data-codigo="{{ $p->codigo }}" data-stock-badge="{{ $p->stock_badge }}" data-stock-corto="{{ $p->stock_corto }}" @selected($item->producto_id==$p->id)>{{ $p->nombre }} — Bs {{ number_format($p->precio, 2, ',', '.') }} &nbsp;{{ $p->stock_emoji }} {{ $p->stock_corto }}</option>
            @endforeach
          </select>
          <input type="hidden" name="items[{{ $i }}][nombre]" class="item-nombre" value="{{ $item->nombre }}">
          <input type="hidden" name="items[{{ $i }}][codigo]" class="item-codigo" value="{{ $item->codigo }}">
          <div style="display:flex;gap:.5rem;align-items:center">
            <input type="number" name="items[{{ $i }}][cantidad]" placeholder="Cant." class="input input-sm" style="width:70px;flex-shrink:0" min="1" value="{{ $item->cantidad }}">
            <input type="number" name="items[{{ $i }}][precio_unit]" placeholder="Precio Bs" class="input input-sm item-precio" style="flex:1;min-width:0" step="0.01" min="0" value="{{ $item->precio_unit }}" readonly>
            @php $prodSel = $productos->firstWhere('id', $item->producto_id); @endphp
            <span class="badge badge-{{ $prodSel?->stock_badge ?? 'gray' }} item-stock-badge" style="{{ $prodSel ? '' : 'display:none;' }}flex-shrink:0;white-space:nowrap">{{ $prodSel?->stock_corto }}</span>
            <button type="button" class="btn btn-sm btn-danger btn-remove-item" style="flex-shrink:0">✕</button>
          </div>
        </div>
        @endforeach
      </div>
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

      <div style="margin-top:1.25rem;padding-top:1rem;border-top:1px solid var(--gray-100)">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.9rem">
          <span style="font-size:.78rem;color:var(--gray-500);font-weight:600">Pendiente por cobrar</span>
          <span id="ct-pendiente-value" style="font-size:1.15rem;font-weight:800;color:var(--gray-900)">Bs 0,00</span>
        </div>
        <div style="background:var(--gray-100);border-radius:4px;height:8px;overflow:hidden">
          <div id="ct-progress-bar" style="background:var(--green);height:100%;width:0%;border-radius:4px;transition:width .4s"></div>
        </div>
        <p style="font-size:.72rem;color:var(--gray-400);margin-top:.5rem"><span id="ct-cobrado-value">Bs 0,00</span> cobrados de <span id="ct-valor-value">Bs 0,00</span> (<span id="ct-pct-value">0</span>%)</p>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:.9rem;padding-top:.9rem;border-top:1px solid var(--gray-100)">
          <span style="font-size:.78rem;color:var(--gray-500);font-weight:600">Monto total de productos</span>
          <span id="ct-productos-value" style="font-size:.95rem;font-weight:700;color:var(--gray-700)">Bs 0,00</span>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:.5rem">
          <span style="font-size:.78rem;color:var(--gray-500);font-weight:600">Suma total del servicio (contrato)</span>
          <span id="ct-suma-total-value" style="font-size:1.15rem;font-weight:800;color:var(--gray-900)">Bs 0,00</span>
        </div>
      </div>
    </div>
  </div>
</div>

<div style="margin-top:1.25rem;display:flex;gap:.75rem;justify-content:flex-end">
  <a href="{{ route('contratos.show', $contrato) }}" class="btn btn-outline">Cancelar</a>
  <button type="submit" class="btn btn-primary">Guardar cambios</button>
</div>

</form>
@endsection
