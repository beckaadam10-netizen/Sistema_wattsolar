@extends(request()->ajax() ? 'layouts.modal' : 'layouts.app')
@php $title = 'Registrar pago'; $breadcrumb = ['Contratos' => route('contratos.index'), $contrato->numero => route('contratos.show',$contrato), 'Registrar pago' => '#']; @endphp

@section('content')

<div data-modal-size="sm" style="display:none"></div>

<div class="page-header">
  <div><h1 class="page-title">Registrar pago — {{ $contrato->numero }}</h1></div>
  <a href="{{ route('contratos.show', $contrato) }}" class="back-btn">← Volver</a>
</div>

<div class="card">
  <div class="card-body">
    <div style="display:flex;justify-content:space-between;margin-bottom:1.25rem;padding-bottom:1rem;border-bottom:1px solid var(--gray-100)">
      <div>
        <div style="font-size:.68rem;color:var(--gray-400);text-transform:uppercase;letter-spacing:.05em">Pendiente por cobrar</div>
        <div style="font-size:1.3rem;font-weight:800;color:var(--gray-900)">Bs {{ number_format($contrato->pendiente, 2, ',', '.') }}</div>
      </div>
      <div style="text-align:right">
        <div style="font-size:.68rem;color:var(--gray-400);text-transform:uppercase;letter-spacing:.05em">Valor total</div>
        <div style="font-size:1.3rem;font-weight:800;color:var(--gray-500)">Bs {{ number_format($contrato->valor, 2, ',', '.') }}</div>
      </div>
    </div>

    <form method="POST" action="{{ route('contratos.pagos.store', $contrato) }}">
      @csrf

      <div class="form-group" style="margin-bottom:1rem">
        <label class="form-label">Monto a registrar (Bs) *</label>
        <input type="number" name="monto" value="{{ old('monto') }}" class="input" step="0.01" min="0.01" max="{{ $contrato->pendiente > 0 ? $contrato->pendiente : '' }}" required autofocus>
      </div>

      <div class="form-group" style="margin-bottom:1rem">
        <label class="form-label">Método de pago *</label>
        <div class="method-picker">
          <label class="method-option">
            <input type="radio" name="metodo" value="efectivo" checked>
            <span class="method-option-box">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/></svg>
              Efectivo
            </span>
          </label>
          <label class="method-option">
            <input type="radio" name="metodo" value="qr">
            <span class="method-option-box">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><line x1="14" y1="14" x2="14" y2="21"/><line x1="21" y1="14" x2="21" y2="21"/><line x1="14" y1="17.5" x2="21" y2="17.5"/></svg>
              QR
            </span>
          </label>
        </div>
      </div>

      <div class="form-group" style="margin-bottom:1.25rem">
        <label class="form-label">Nota (opcional)</label>
        <input type="text" name="nota" value="{{ old('nota') }}" class="input" placeholder="Ej: Anticipo, cuota 2/3…" maxlength="150">
      </div>

      <div style="display:flex;gap:.75rem;justify-content:flex-end">
        <a href="{{ route('contratos.show', $contrato) }}" class="btn btn-outline">Cancelar</a>
        <button type="submit" class="btn btn-primary">Registrar pago</button>
      </div>
    </form>
  </div>
</div>

@endsection
