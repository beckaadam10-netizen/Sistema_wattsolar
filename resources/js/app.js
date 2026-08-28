import '../css/app.css';

/* WattSolar — JavaScript de interfaz */

// Live search: auto-submit filter forms while the user types (debounced)
(function () {
  document.querySelectorAll('.filter-row .search-input').forEach(function (input) {
    var form = input.form;
    if (!form) return;
    var timer;
    input.addEventListener('input', function () {
      clearTimeout(timer);
      timer = setTimeout(function () {
        form.requestSubmit ? form.requestSubmit() : form.submit();
      }, 450);
    });
    // Keep focus + caret at the end after a live-filter reload
    if (document.activeElement !== input && input.value) {
      var params = new URLSearchParams(window.location.search);
      if (params.get('buscar') === input.value) {
        input.focus();
        var v = input.value;
        input.value = '';
        input.value = v;
      }
    }
  });
})();

// Sidebar collapse (desktop) + mobile drawer
(function () {
  var sidebar   = document.getElementById('sidebar');
  var backdrop  = document.getElementById('sidebar-backdrop');
  var toggles   = document.querySelectorAll('[data-sidebar-toggle]');
  var mobileToggles = document.querySelectorAll('[data-sidebar-mobile-toggle]');
  if (!sidebar) return;

  try {
    if (localStorage.getItem('wattsolar-sidebar-collapsed') === '1') {
      sidebar.classList.add('collapsed');
    }
  } catch (e) {}

  toggles.forEach(function (btn) {
    btn.addEventListener('click', function () {
      sidebar.classList.toggle('collapsed');
      try {
        localStorage.setItem('wattsolar-sidebar-collapsed', sidebar.classList.contains('collapsed') ? '1' : '0');
      } catch (e) {}
    });
  });

  function closeMobile() {
    sidebar.classList.remove('mobile-open');
    backdrop && backdrop.classList.remove('open');
  }

  mobileToggles.forEach(function (btn) {
    btn.addEventListener('click', function () {
      sidebar.classList.toggle('mobile-open');
      backdrop && backdrop.classList.toggle('open');
    });
  });
  backdrop && backdrop.addEventListener('click', closeMobile);
  sidebar.querySelectorAll('a').forEach(function (a) {
    a.addEventListener('click', closeMobile);
  });
})();

// User dropdown menu
(function () {
  var btn  = document.getElementById('user-menu-btn');
  var menu = document.getElementById('user-menu');
  if (!btn || !menu) return;

  btn.addEventListener('click', function (e) {
    e.stopPropagation();
    menu.classList.toggle('open');
  });
  document.addEventListener('click', function () {
    menu.classList.remove('open');
  });
})();

// Password visibility toggle (login forms)
(function () {
  document.querySelectorAll('[data-pass-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var input = document.getElementById(btn.dataset.passToggle);
      if (!input) return;
      input.type = input.type === 'password' ? 'text' : 'password';
    });
  });
})();

// Auto-dismiss flash messages
(function () {
  var flash = document.getElementById('flash-msg');
  if (flash) {
    setTimeout(function () {
      flash.style.transition = 'opacity .4s';
      flash.style.opacity = '0';
      setTimeout(function () { flash.remove(); }, 400);
    }, 4000);
  }
})();

// Dropzone (documentos/create) — reusable so it can be re-initialized inside the form modal
function initDropzone(root) {
  root = root || document;
  var zone = root.querySelector('#dropzone');
  if (!zone || zone.dataset.dzInit) return;
  zone.dataset.dzInit = '1';
  var input    = root.querySelector('#doc-file');
  var idle     = root.querySelector('#dz-idle');
  var selected = root.querySelector('#dz-selected');
  var fname    = root.querySelector('#dz-fname');
  var fsize    = root.querySelector('#dz-fsize');
  if (!input || !idle || !selected) return;

  function fmtSize(bytes) {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
  }

  function showFile(file) {
    if (!file) return;
    zone.classList.add('has-file');
    idle.style.display = 'none';
    selected.style.display = '';
    fname.textContent = file.name;
    fsize.textContent = fmtSize(file.size);
  }

  input.addEventListener('change', function () {
    if (input.files[0]) showFile(input.files[0]);
  });

  ['dragenter', 'dragover'].forEach(function (evt) {
    zone.addEventListener(evt, function (e) {
      e.preventDefault();
      zone.classList.add('drag-over');
    });
  });
  ['dragleave', 'dragend'].forEach(function (evt) {
    zone.addEventListener(evt, function () {
      zone.classList.remove('drag-over');
    });
  });
  zone.addEventListener('drop', function (e) {
    e.preventDefault();
    zone.classList.remove('drag-over');
    var file = e.dataTransfer.files[0];
    if (!file) return;
    input.files = e.dataTransfer.files;
    showFile(file);
  });
}
initDropzone();

// Document preview modal (documentos index/show)
(function () {
  var overlay = document.getElementById('doc-modal-overlay');
  if (!overlay) return;
  var body   = document.getElementById('doc-modal-body');
  var title  = document.getElementById('doc-modal-title');
  var badge  = document.getElementById('doc-modal-badge');
  var download = document.getElementById('doc-modal-download');

  function close() {
    overlay.classList.remove('open');
    body.innerHTML = '';
  }

  document.querySelectorAll('[data-doc-preview]').forEach(function (trigger) {
    trigger.addEventListener('click', function (e) {
      e.preventDefault();
      var url  = trigger.dataset.docPreview;
      var kind = trigger.dataset.docKind;
      title.textContent = trigger.dataset.docNombre || '';
      badge.innerHTML = trigger.dataset.docBadge || '';
      if (download) download.href = trigger.dataset.docDownload || url;

      if (kind === 'image') {
        body.innerHTML = '<img src="' + url + '" alt="">';
      } else if (kind === 'pdf') {
        body.innerHTML = '<iframe src="' + url + '"></iframe>';
      } else {
        body.innerHTML = '<p style="padding:2rem;text-align:center;color:var(--gray-400);font-size:.85rem">Vista previa no disponible para este tipo de archivo. Usa Descargar para abrirlo.</p>';
      }
      overlay.classList.add('open');
    });
  });

  overlay.addEventListener('click', function (e) {
    if (e.target === overlay) close();
  });
  document.querySelectorAll('[data-doc-close]').forEach(function (btn) {
    btn.addEventListener('click', close);
  });
})();

// Dynamic items table (contratos/create + edit) — reusable so it can be re-initialized inside the form modal
function initItemsTable(root) {
  root = root || document;
  var container = root.querySelector('#items-container');
  var btnAdd    = root.querySelector('#btn-add-item');
  var template  = root.querySelector('#item-template');
  if (!container || !btnAdd || !template || btnAdd.dataset.itInit) return;
  btnAdd.dataset.itInit = '1';

  var idx = container.children.length;

  function wireRemove(div) {
    var btn = div.querySelector('.btn-remove-item');
    if (btn) btn.addEventListener('click', function () { div.remove(); container.dispatchEvent(new Event('itemsChanged')); });
  }

  function addRow() {
    var clone = template.content.cloneNode(true);
    var div   = clone.querySelector('.item-row');
    div.querySelectorAll('[name]').forEach(function (el) {
      el.name = el.name.replace('IDX', idx);
    });
    wireRemove(div);
    container.appendChild(div);
    idx++;
    container.dispatchEvent(new Event('itemsChanged'));
  }

  Array.prototype.forEach.call(container.children, wireRemove);

  btnAdd.addEventListener('click', addRow);
  if (!container.children.length) addRow();
}
initItemsTable();

// Contrato items: auto-fill price/name from the selected product, and keep
// "Pendiente por cobrar" in sync with "Valor total" / "Monto cobrado".
// NOTE: "Valor total" is NOT derived from the items sum — a contract can
// include labor/installation costs beyond the priced products, so it stays
// a manually-set field.
function initContratoCalc(root) {
  root = root || document;
  var container   = root.querySelector('#items-container');
  var valorInput  = root.querySelector('#ct-valor');
  var pagadoInput = root.querySelector('#ct-pagado');
  var pendienteEl = root.querySelector('#ct-pendiente-value');
  var cobradoEl   = root.querySelector('#ct-cobrado-value');
  var valorEl     = root.querySelector('#ct-valor-value');
  var pctEl       = root.querySelector('#ct-pct-value');
  var barEl       = root.querySelector('#ct-progress-bar');
  var productosEl = root.querySelector('#ct-productos-value');
  var sumaTotalEl = root.querySelector('#ct-suma-total-value');
  if (!valorInput || !pagadoInput || pagadoInput.dataset.calcInit) return;
  pagadoInput.dataset.calcInit = '1';

  function fmtMoney(n) {
    return 'Bs ' + (Math.round(n * 100) / 100).toLocaleString('es-BO', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }

  function productosTotal() {
    var total = 0;
    if (!container) return total;
    container.querySelectorAll('.item-row').forEach(function (row) {
      var cantEl   = row.querySelector('[name*="[cantidad]"]');
      var precioEl = row.querySelector('.item-precio');
      var cant   = parseFloat(cantEl ? cantEl.value : 0) || 0;
      var precio = parseFloat(precioEl ? precioEl.value : 0) || 0;
      total += cant * precio;
    });
    return total;
  }

  function updatePendiente() {
    if (!pendienteEl) return;
    var valor  = parseFloat(valorInput.value) || 0;
    var pagado = parseFloat(pagadoInput.value) || 0;
    var pendiente = Math.max(0, valor - pagado);
    var pct = valor > 0 ? Math.round((pagado / valor) * 100) : 0;
    pct = Math.max(0, Math.min(100, pct));

    pendienteEl.textContent = fmtMoney(pendiente);
    if (cobradoEl) cobradoEl.textContent = fmtMoney(pagado);
    if (valorEl) valorEl.textContent = fmtMoney(valor);
    if (pctEl) pctEl.textContent = pct;
    if (barEl) barEl.style.width = pct + '%';

    var productos = productosTotal();
    if (productosEl) productosEl.textContent = fmtMoney(productos);
    if (sumaTotalEl) sumaTotalEl.textContent = fmtMoney(valor + productos);
  }

  valorInput.addEventListener('input', updatePendiente);
  pagadoInput.addEventListener('input', updatePendiente);

  if (container) {
    container.addEventListener('change', function (e) {
      var select = e.target.closest('.item-producto-select');
      if (!select) return;
      var row = select.closest('.item-row');
      var opt = select.selectedOptions[0];
      var precioEl = row.querySelector('.item-precio');
      var nombreEl = row.querySelector('.item-nombre');
      var codigoEl = row.querySelector('.item-codigo');
      var stockEl  = row.querySelector('.item-stock-badge');
      if (opt && opt.value) {
        if (precioEl) precioEl.value = opt.dataset.precio || 0;
        if (nombreEl) nombreEl.value = opt.dataset.nombre || '';
        if (codigoEl) codigoEl.value = opt.dataset.codigo || '';
        if (stockEl) {
          stockEl.className = 'badge item-stock-badge badge-' + (opt.dataset.stockBadge || 'gray');
          stockEl.textContent = opt.dataset.stockCorto || '';
          stockEl.style.display = '';
        }
      } else {
        if (precioEl) precioEl.value = '';
        if (nombreEl) nombreEl.value = '';
        if (codigoEl) codigoEl.value = '';
        if (stockEl) { stockEl.style.display = 'none'; stockEl.textContent = ''; }
      }
      updatePendiente();
    });
    container.addEventListener('input', function (e) {
      if (e.target.matches('[name*="[cantidad]"]')) updatePendiente();
    });
    container.addEventListener('itemsChanged', updatePendiente);
  }

  updatePendiente();
}
initContratoCalc();

// Floating create/edit form modal — opens create/edit forms as an overlay instead of navigating away
(function () {
  var overlay = document.getElementById('form-modal-overlay');
  if (!overlay) return;
  var dialog = overlay.querySelector('.form-modal');
  var body  = document.getElementById('form-modal-body');
  var title = document.getElementById('form-modal-title');
  var MODAL_RE = /^\/(categorias|clientes|contratos|documentos|ingenieros|productos|roles|usuarios)\/(create|[^\/?]+\/edit|[^\/?]+\/pagos\/create)(\?.*)?$/;

  function open(url) {
    title.textContent = 'Cargando…';
    body.innerHTML = '<div style="padding:2.5rem;text-align:center;color:var(--gray-400);font-size:.85rem">Cargando…</div>';
    overlay.classList.add('open');
    document.body.style.overflow = 'hidden';

    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (r) {
        if (!r.ok) throw new Error('http-' + r.status);
        return r.text();
      })
      .then(function (html) {
        body.innerHTML = html;
        var h1 = body.querySelector('.page-title, h1');
        title.textContent = h1 ? h1.textContent.trim() : '';
        if (dialog) {
          var sizeMarker = body.querySelector('[data-modal-size]');
          var size = sizeMarker ? sizeMarker.dataset.modalSize : '';
          dialog.classList.toggle('form-modal-sm', size === 'sm');
          dialog.classList.toggle('form-modal-lg', size === 'lg');
        }
        initDropzone(body);
        initItemsTable(body);
        initContratoCalc(body);
        wireForms(body);
      })
      .catch(function () {
        body.innerHTML = '<div class="form-modal-error">No se pudo cargar el formulario. Verifica tu conexión o tus permisos.</div>';
      });
  }

  function close() {
    overlay.classList.remove('open');
    document.body.style.overflow = '';
    body.innerHTML = '';
  }

  document.addEventListener('click', function (e) {
    var a = e.target.closest('a[href]');
    if (!a || e.defaultPrevented) return;
    if (e.ctrlKey || e.metaKey || e.shiftKey || a.target === '_blank') return;
    var url;
    try { url = new URL(a.href, window.location.origin); } catch (err) { return; }
    if (url.origin !== window.location.origin) return;
    if (!MODAL_RE.test(url.pathname + url.search)) return;
    e.preventDefault();
    open(url.pathname + url.search);
  });

  overlay.addEventListener('click', function (e) {
    if (e.target === overlay) close();
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && overlay.classList.contains('open')) close();
  });
  overlay.querySelectorAll('[data-form-modal-close]').forEach(function (btn) {
    btn.addEventListener('click', close);
  });

  function clearFieldErrors(form) {
    form.querySelectorAll('.field-error-msg').forEach(function (el) { el.remove(); });
    form.querySelectorAll('.field-error').forEach(function (el) { el.classList.remove('field-error'); });
    var banner = form.querySelector('.form-modal-error');
    if (banner) banner.remove();
  }

  function showErrors(form, errors, fallbackMessage) {
    var messages = [];
    Object.keys(errors || {}).forEach(function (field) {
      errors[field].forEach(function (msg) { messages.push(msg); });
      var input = form.querySelector('[name="' + field + '"], [name="' + field + '[]"]');
      if (input) {
        input.classList.add('field-error');
        var msgEl = document.createElement('span');
        msgEl.className = 'field-error-msg';
        msgEl.textContent = errors[field][0];
        input.insertAdjacentElement('afterend', msgEl);
      }
    });
    var banner = document.createElement('div');
    banner.className = 'form-modal-error';
    banner.textContent = messages.length ? 'Revisa los campos marcados en rojo.' : (fallbackMessage || 'Ocurrió un error al guardar.');
    form.prepend(banner);
  }

  function wireForms(root) {
    root.querySelectorAll('form').forEach(function (form) {
      if (form.dataset.modalWired) return;
      form.dataset.modalWired = '1';
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        clearFieldErrors(form);

        var submitBtn = form.querySelector('[type="submit"]');
        var originalText = submitBtn ? submitBtn.textContent : '';
        if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = 'Guardando…'; }

        var fd = new FormData(form);
        fetch(form.getAttribute('action'), {
          method: 'POST',
          body: fd,
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        })
          .then(function (r) {
            return r.json().then(function (json) { return { status: r.status, json: json }; });
          })
          .then(function (res) {
            if (res.json && res.json.ok) {
              close();
              window.location.href = res.json.redirect || window.location.href;
              return;
            }
            if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = originalText; }
            if (res.status === 422) {
              showErrors(form, res.json.errors || {});
            } else {
              showErrors(form, {}, res.json && res.json.message ? res.json.message : 'Ocurrió un error al guardar.');
            }
          })
          .catch(function () {
            if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = originalText; }
            showErrors(form, {}, 'Ocurrió un error al guardar. Intenta nuevamente.');
          });
      });
    });
  }
})();
