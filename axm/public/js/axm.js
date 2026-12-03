/* AXM · JavaScript del cliente
 * - Funciones, arrays/matrices, objetos propios (Toast, FavStore, Api) y predefinidos (URLSearchParams, FormData, Intl, JSON, Date…)
 * - Manipulación dinámica del DOM (crear, modificar y eliminar elementos)
 * - Manipulación de ventanas (window.open, print, close, location, scrollTo)
 * - Comunicación con el servidor mediante fetch() (JSON)
 */
(function () {
  'use strict';

  // ------------------------------------------------------------------ utilidades
  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
  const BASE = ($('meta[name="base-url"]') || {}).content || '';
  const CSRF = ($('meta[name="csrf-token"]') || {}).content || '';
  const url = (path) => BASE + path;

  // Objeto predefinido Intl para dar formato de moneda igual que el servidor
  const eur = new Intl.NumberFormat('es-ES', { style: 'currency', currency: 'EUR' });

  /** Objeto propio: notificaciones flotantes (crea y elimina nodos del DOM). */
  const Toast = {
    show(message, type = 'ok') {
      const box = $('#toasts');
      if (!box || !message) return;
      const el = document.createElement('div');
      el.className = 'toast' + (type === 'error' ? ' error' : '');
      el.textContent = message;
      box.appendChild(el);
      setTimeout(() => el.remove(), 3200);
    },
  };

  /** Objeto propio: cliente de la API del servidor (fetch + JSON + CSRF). */
  const Api = {
    async post(path, data = {}) {
      const res = await fetch(url(path), {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': CSRF,
          'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify(data),
      });
      let json = {};
      try { json = await res.json(); } catch (e) { /* respuesta sin JSON */ }
      if (!res.ok) {
        const firstError = json.errors ? Object.values(json.errors)[0][0] : null;
        const err = new Error(json.message && !json.errors ? json.message : (firstError || 'Error del servidor'));
        err.status = res.status;
        throw err;
      }
      return json;
    },
    async get(path) {
      const res = await fetch(url(path), { headers: { 'Accept': 'application/json' } });
      if (!res.ok) throw new Error('Error del servidor');
      return res.json();
    },
  };

  function setCartBadge(n) {
    const b = $('#cartBadge');
    if (b) b.textContent = n;
  }

  // ------------------------------------------------------------------ menú móvil
  const menuBtn = $('#menuToggle');
  if (menuBtn) {
    menuBtn.addEventListener('click', () => {
      const open = $('#mainNav').classList.toggle('open');
      menuBtn.setAttribute('aria-expanded', String(open));
    });
  }

  // ------------------------------------------------------------------ favoritos (localStorage)
  class FavStore {
    constructor(key) { this.key = key; this.items = this.load(); }
    load() {
      try { return JSON.parse(localStorage.getItem(this.key)) || []; } catch (e) { return []; }
    }
    save() { try { localStorage.setItem(this.key, JSON.stringify(this.items)); } catch (e) { /* sin storage */ } }
    has(id) { return this.items.includes(id); }
    toggle(id) {
      this.items = this.has(id) ? this.items.filter((x) => x !== id) : [...this.items, id];
      this.save();
      return this.has(id);
    }
  }
  const favs = new FavStore('axm_favs');
  function paintFavs() {
    $$('[data-fav]').forEach((btn) => btn.setAttribute('aria-pressed', String(favs.has(Number(btn.dataset.fav)))));
    const c = $('#favCount');
    if (c) c.textContent = '♥ ' + favs.items.length;
  }
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-fav]');
    if (!btn) return;
    const on = favs.toggle(Number(btn.dataset.fav));
    paintFavs();
    Toast.show(on ? 'Añadido a favoritos' : 'Quitado de favoritos');
  });
  paintFavs();

  // ------------------------------------------------------------------ validación de formularios (cliente)
  $$('form[data-validate]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      let ok = true;
      $$('input, select, textarea', form).forEach((field) => {
        const old = field.parentElement.querySelector('.error.js');
        if (old) old.remove();
        field.classList.remove('invalid');
        if (field.type !== 'hidden' && !field.checkValidity()) {
          ok = false;
          field.classList.add('invalid');
          const msg = document.createElement('div');
          msg.className = 'error js';
          msg.textContent = field.validationMessage || 'Campo no válido';
          field.insertAdjacentElement('afterend', msg);
        }
      });
      if (!ok) {
        e.preventDefault();
        const first = $('.invalid', form);
        if (first) first.focus();
      }
    });
  });

  // ------------------------------------------------------------------ catálogo
  // Añadir al carrito desde la tarjeta
  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('.js-quick-add');
    if (!btn) return;
    const select = document.getElementById(btn.dataset.select);
    btn.disabled = true;
    try {
      const data = await Api.post('/carrito/anadir', { variant_id: Number(select.value), qty: 1 });
      setCartBadge(data.count);
      Toast.show(data.message);
    } catch (err) {
      Toast.show(err.message, 'error');
    } finally {
      btn.disabled = false;
    }
  });

  const filterForm = $('#filterForm');
  if (filterForm) {
    const range = $('#max_price');
    range.addEventListener('input', () => { $('#priceOut').textContent = range.value; });
    const sortForm = $('#sortForm');
    $('#sort').addEventListener('change', () => sortForm.submit());

    // Chips de filtros activos construidos desde la URL (URLSearchParams)
    const chipsBox = $('#activeChips');
    const brandNames = JSON.parse(chipsBox.dataset.brands || '{}');
    const params = new URLSearchParams(window.location.search);
    const labels = { q: 'Búsqueda', category: 'Categoría', size: 'Talla', color: 'Color', max_price: 'Hasta', in_stock: 'Con stock' };
    const chips = []; // matriz de pares [clave, valor, texto]
    params.forEach((value, key) => {
      if (!value || ['sort', 'page'].includes(key)) return;
      if (key === 'max_price' && Number(value) >= 250) return;
      if (key === 'brand[]') chips.push([key, value, 'Marca: ' + (brandNames[value] || value)]);
      else if (labels[key]) chips.push([key, value, labels[key] + ': ' + (key === 'max_price' ? value + ' €' : value)]);
    });
    chips.forEach(([key, value, text]) => {
      const chip = document.createElement('span');
      chip.className = 'chip';
      chip.append(text);
      const x = document.createElement('button');
      x.type = 'button';
      x.setAttribute('aria-label', 'Quitar filtro ' + text);
      x.textContent = '×';
      x.addEventListener('click', () => {
        const next = new URLSearchParams();
        params.forEach((v, k) => { if (!(k === key && v === value) && k !== 'page') next.append(k, v); });
        window.location.search = next.toString(); // cambia la URL (objeto window.location)
      });
      chip.appendChild(x);
      chipsBox.appendChild(chip);
    });
  }

  // ------------------------------------------------------------------ ficha de producto
  if (window.AXM_VARIANTS) {
    const variants = window.AXM_VARIANTS;          // array de objetos {id,size,color,stock}
    const colors = [...new Set(variants.map((v) => v.color))];
    const colorBox = $('#colorPills');
    const sizeBox = $('#sizePills');
    const note = $('#stockNote');
    const addBtn = $('#addBtn');
    const state = { color: null, variant: null };

    const pill = (text, pressed, disabled, onClick) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'pill';
      b.textContent = text;
      b.disabled = disabled;
      b.setAttribute('aria-pressed', String(pressed));
      b.addEventListener('click', onClick);
      return b;
    };

    function renderColors() {
      colorBox.replaceChildren(...colors.map((c) => {
        const hasStock = variants.some((v) => v.color === c && v.stock > 0);
        return pill(c, state.color === c, !hasStock, () => { state.color = c; state.variant = null; render(); });
      }));
    }
    function renderSizes() {
      const list = variants.filter((v) => v.color === state.color).sort((a, b) => a.size - b.size);
      sizeBox.replaceChildren(...list.map((v) =>
        pill(v.size, state.variant === v, v.stock < 1, () => { state.variant = v; render(); })));
    }
    function renderNote() {
      note.className = 'stock-note';
      if (!state.variant) { note.textContent = 'Elige color y talla.'; addBtn.disabled = true; return; }
      const s = state.variant.stock;
      note.textContent = s <= 3 ? '¡Solo quedan ' + s + '!' : 'En stock (' + s + ' uds.)';
      note.classList.add(s <= 3 ? 'low' : 'ok');
      addBtn.disabled = false;
    }
    function render() { renderColors(); renderSizes(); renderNote(); }

    state.color = (colors.find((c) => variants.some((v) => v.color === c && v.stock > 0))) || colors[0];
    render();

    addBtn.addEventListener('click', async () => {
      if (!state.variant) return;
      addBtn.disabled = true;
      try {
        const data = await Api.post('/carrito/anadir', { variant_id: state.variant.id, qty: 1 });
        setCartBadge(data.count);
        Toast.show(data.message);
      } catch (err) { Toast.show(err.message, 'error'); }
      addBtn.disabled = false;
    });

    // Manipulación de ventanas: guía de tallas en ventana emergente centrada
    $('#openSizeGuide').addEventListener('click', () => {
      const w = 480, h = 620;
      const left = Math.round(window.screenX + (window.outerWidth - w) / 2);
      const top = Math.round(window.screenY + (window.outerHeight - h) / 2);
      const popup = window.open(url('/guia-tallas'), 'guiaTallas', `width=${w},height=${h},left=${left},top=${top},resizable=yes,scrollbars=yes`);
      if (popup) popup.focus(); else Toast.show('Permite las ventanas emergentes para ver la guía.', 'error');
    });
  }

  // ------------------------------------------------------------------ carrito
  const cartLines = $('#cartLines');
  if (cartLines) {
    function paintCart(data) {
      setCartBadge(data.count);
      const present = new Set(data.lines.map((l) => String(l.variant_id)));
      $$('.cart-line', cartLines).forEach((row) => {
        if (!present.has(row.dataset.variant)) { row.remove(); return; }
        const l = data.lines.find((x) => String(x.variant_id) === row.dataset.variant);
        $('.qty span', row).textContent = l.qty;
        $('[data-act=inc]', row).disabled = l.qty >= l.stock;
        $('.price', row).textContent = eur.format(l.total);
      });
      const empty = data.lines.length === 0;
      $('#cartEmpty').hidden = !empty;
      $('#cartLayout').hidden = empty;

      const t = data.totals;
      $('#sSubtotal').textContent = eur.format(t.subtotal);
      $('#sDiscount').textContent = '− ' + eur.format(t.discount);
      $('#sShipping').textContent = t.shipping > 0 ? eur.format(t.shipping) : 'Gratis';
      $('#sTotal').textContent = eur.format(t.total);
      $('#freeBar').style.width = Math.min(100, Math.max(0, 100 - t.missing_free)) + '%';
      $('#freeMsg').textContent = t.missing_free > 0
        ? 'Te faltan ' + eur.format(t.missing_free) + ' para el envío gratis.' : '¡Tienes envío gratis!';
    }

    cartLines.addEventListener('click', async (e) => {
      const btn = e.target.closest('[data-act]');
      if (!btn) return;
      const row = btn.closest('.cart-line');
      const id = Number(row.dataset.variant);
      const qty = Number($('.qty span', row).textContent);
      try {
        let data;
        if (btn.dataset.act === 'remove') data = await Api.post('/carrito/quitar', { variant_id: id });
        else data = await Api.post('/carrito/actualizar', { variant_id: id, qty: qty + (btn.dataset.act === 'inc' ? 1 : -1) });
        paintCart(data);
      } catch (err) { Toast.show(err.message, 'error'); }
    });

    $('#couponForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const msg = $('#couponMsg');
      msg.textContent = '';
      try {
        const data = await Api.post('/carrito/cupon', { code: $('#code').value });
        paintCart(data);
        Toast.show(data.message);
      } catch (err) { msg.textContent = err.message; }
    });
  }

  // ------------------------------------------------------------------ checkout en 6 pasos
  const checkout = $('#checkoutForm');
  if (checkout) {
    const steps = $$('.step', checkout);
    const titles = [...steps.map((s) => s.dataset.title), 'Confirmación']; // array de 6 títulos
    const stepper = $('#stepper');
    const prev = $('#prevBtn'), next = $('#nextBtn'), confirmBtn = $('#confirmBtn'), err = $('#stepError');
    let current = 0;

    function paintStepper() {
      const nodes = [];
      titles.forEach((t, i) => {
        const li = document.createElement('li');
        li.className = 'step-dot' + (i === current ? ' current' : i < current ? ' done' : '');
        li.innerHTML = '<b></b><span></span>';
        li.firstChild.textContent = i < current ? '✓' : String(i + 1);
        li.lastChild.textContent = t;
        nodes.push(li);
        if (i < titles.length - 1) {
          const sep = document.createElement('li');
          sep.className = 'step-sep';
          nodes.push(sep);
        }
      });
      stepper.replaceChildren(...nodes);
    }

    function show(i) {
      current = i;
      steps.forEach((s, idx) => s.classList.toggle('active', idx === i));
      prev.style.visibility = i === 0 ? 'hidden' : 'visible';
      next.hidden = i === steps.length - 1;
      confirmBtn.hidden = i !== steps.length - 1;
      err.textContent = '';
      if (i === steps.length - 1) paintReview();
      paintStepper();
      window.scrollTo({ top: 0, behavior: 'smooth' }); // manipulación de ventana
    }

    function validStep() {
      let ok = true;
      $$('input, select', steps[current]).forEach((f) => {
        f.classList.remove('invalid');
        if (!f.checkValidity()) { ok = false; f.classList.add('invalid'); }
      });
      return ok;
    }

    function paintReview() {
      const f = new FormData(checkout);
      const pay = { tarjeta: 'Tarjeta (simulado)', paypal: 'PayPal (simulado)', contrareembolso: 'Contrareembolso' };
      const rows = [ // matriz [etiqueta, valor]
        ['Nombre', f.get('customer_name')], ['Email', f.get('customer_email')],
        ['Dirección', `${f.get('address')}, ${f.get('zip')} ${f.get('city')}`],
        ['Entrega', f.get('delivery') === 'express' ? 'Express (24-48 h)' : 'Estándar (3-5 días)'],
        ['Pago', pay[f.get('payment')]],
        ['Total', $('#coTotal').textContent],
      ];
      const dl = document.createElement('dl');
      rows.forEach(([k, v]) => {
        const dt = document.createElement('dt'); dt.textContent = k;
        const dd = document.createElement('dd'); dd.textContent = v;
        dl.append(dt, dd);
      });
      $('#reviewBox').replaceChildren(dl);
    }

    next.addEventListener('click', () => {
      if (!validStep()) { err.textContent = 'Revisa los campos marcados en rojo.'; return; }
      show(current + 1);
    });
    prev.addEventListener('click', () => show(current - 1));
    checkout.addEventListener('submit', (e) => {
      if (!$('#terms').checked) { e.preventDefault(); err.textContent = 'Debes aceptar las condiciones.'; }
    });

    // Recalcular envío/total al cambiar la entrega (servidor calcula, cliente pinta)
    $$('input[name=delivery]', checkout).forEach((r) => r.addEventListener('change', async () => {
      try {
        const t = await Api.post('/checkout/totales', { delivery: r.value });
        $('#coShipping').textContent = t.shipping > 0 ? eur.format(t.shipping) : 'Gratis';
        $('#coTotal').textContent = eur.format(t.total);
      } catch (e) { Toast.show(e.message, 'error'); }
    }));

    show(0);
  }

  // ------------------------------------------------------------------ ticket: imprimir en ventana nueva
  const printBtn = $('#printTicket');
  if (printBtn) {
    printBtn.addEventListener('click', () => {
      const w = window.open('', 'ticket', 'width=720,height=820');
      if (!w) { Toast.show('Permite las ventanas emergentes para imprimir.', 'error'); return; }
      w.document.write('<!doctype html><html lang="es"><head><meta charset="utf-8"><title>Ticket AXM</title>' +
        '<link rel="stylesheet" href="' + url('/css/axm.css') + '"></head><body style="padding:1rem">' +
        $('#ticket').outerHTML + '<p style="text-align:center;color:#888">Impreso el ' + new Date().toLocaleString('es-ES') + '</p></body></html>');
      w.document.close();
      w.onload = () => { w.focus(); w.print(); };
      setTimeout(() => { try { w.focus(); w.print(); } catch (e) { /* ya impreso */ } }, 600);
    });
  }

  // ------------------------------------------------------------------ reventa: tasación en vivo
  const resale = $('#resaleForm');
  if (resale) {
    const out = $('#estimateOut'), msg = $('#estimateMsg'), box = $('#estimateBox');
    $('#condition').addEventListener('input', (e) => { $('#condOut').textContent = e.target.value; });
    let timer = null;

    async function estimate() {
      const f = resale.elements;
      const payload = {
        brand: f.brand.value || 'x', model: f.model.value || 'x',
        size: Number(f.size.value), condition: Number(f.condition.value),
        demand: f.demand.value, retail_price: Number(f.retail_price.value),
        has_box: f.has_box.checked ? 1 : 0, has_accessories: f.has_accessories.checked ? 1 : 0,
        authenticity_proof: f.authenticity_proof.checked ? 1 : 0,
      };
      try {
        const data = await Api.post('/reventa/estimar', payload);
        out.textContent = data.range.min + ' – ' + data.range.max + ' €';
        box.classList.toggle('reject', !data.meets_minimum);
        msg.textContent = data.meets_minimum
          ? 'Pendiente de revisión por un empleado.'
          : 'Con este estado (< 4/10) la solicitud se rechazará.';
      } catch (e) { out.textContent = '—'; msg.textContent = e.message; }
    }
    resale.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(estimate, 250); });
    estimate();
  }

  // ------------------------------------------------------------------ inventario (personal): filtros en el DOM
  const inv = $('#invTable');
  if (inv) {
    const text = $('#invFilter'), low = $('#onlyLow');
    const apply = () => {
      const q = text.value.trim().toLowerCase();
      $$('tbody tr', inv).forEach((tr) => {
        const okText = tr.dataset.name.includes(q);
        const okLow = !low.checked || Number(tr.dataset.stock) <= 3;
        tr.hidden = !(okText && okLow);
      });
    };
    text.addEventListener('input', apply);
    low.addEventListener('change', apply);
  }

  // ------------------------------------------------------------------ admin: filas de variantes dinámicas
  const rowsBox = $('#variantRows');
  if (rowsBox) {
    let counter = $$('.variant-row', rowsBox).length;
    $('#addVariant').addEventListener('click', () => {
      const row = document.createElement('div');
      row.className = 'variant-row';
      row.innerHTML =
        `<input type="number" name="variants[${counter}][size]" value="42" min="30" max="50" aria-label="Talla" required>` +
        `<input type="text" name="variants[${counter}][color]" placeholder="Color" aria-label="Color" required>` +
        `<input type="number" name="variants[${counter}][stock]" value="5" min="0" aria-label="Stock" required>` +
        '<button type="button" class="btn btn-sm btn-ghost js-del-variant">Quitar</button>';
      rowsBox.appendChild(row);
      counter++;
      $('input[type=text]', row).focus();
    });
    rowsBox.addEventListener('click', (e) => {
      if (!e.target.classList.contains('js-del-variant')) return;
      if ($$('.variant-row', rowsBox).length <= 1) { Toast.show('Debe haber al menos una variante.', 'error'); return; }
      e.target.closest('.variant-row').remove();
    });
  }

  // ------------------------------------------------------------------ dashboard de socios: gráfico en canvas
  const canvas = $('#chart');
  if (canvas && window.AXM_DATA_URL) {
    let series = [];
    function draw() {
      const dpr = window.devicePixelRatio || 1;
      const w = canvas.clientWidth, h = canvas.clientHeight;
      canvas.width = w * dpr; canvas.height = h * dpr;
      const ctx = canvas.getContext('2d');
      ctx.scale(dpr, dpr);
      ctx.clearRect(0, 0, w, h);
      if (!series.length) return;
      const pad = { l: 56, r: 10, t: 10, b: 28 };
      const max = Math.max(1, ...series.map((m) => Math.max(m.revenue, m.profit))) * 1.1;
      const innerH = h - pad.t - pad.b, innerW = w - pad.l - pad.r;
      ctx.font = '12px Helvetica, Arial, sans-serif';
      ctx.textAlign = 'right'; ctx.fillStyle = '#8a8a93'; ctx.strokeStyle = '#e4e4e7';
      for (let i = 0; i <= 4; i++) {
        const y = pad.t + innerH - (innerH * i) / 4;
        ctx.beginPath(); ctx.moveTo(pad.l, y); ctx.lineTo(w - pad.r, y); ctx.stroke();
        ctx.fillText(Math.round((max * i) / 4).toLocaleString('es-ES'), pad.l - 6, y + 4);
      }
      const group = innerW / series.length, bar = Math.min(34, group / 3);
      series.forEach((m, i) => {
        const x0 = pad.l + group * i + group / 2;
        [[m.revenue, '#0b0b0c', -bar], [m.profit, '#e10600', 0]].forEach(([val, color, dx]) => {
          const bh = (val / max) * innerH;
          ctx.fillStyle = color;
          ctx.fillRect(x0 + dx, pad.t + innerH - bh, bar, bh);
        });
        ctx.fillStyle = '#0b0b0c'; ctx.textAlign = 'center';
        ctx.fillText(m.label, x0, h - 8);
      });
    }
    Api.get('/socios/datos').then((d) => { series = d.monthly; draw(); }).catch(() => Toast.show('No se pudo cargar el gráfico', 'error'));
    window.addEventListener('resize', draw);
  }
})();
