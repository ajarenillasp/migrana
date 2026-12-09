// Infografías: interacción del mecanismo, desencadenantes, puntos de presión y diario.
(function () {
  function store(k, v) {
    try {
      if (v === undefined) return JSON.parse(localStorage.getItem(k) || 'null');
      localStorage.setItem(k, JSON.stringify(v));
    } catch (e) { return null; }
  }
  function onKeyClick(el, fn) {
    el.addEventListener('click', fn);
    el.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); fn(); } });
  }

  // Mecanismo: tocar un número resalta el paso
  document.querySelectorAll('.mech .hot').forEach(function (g) {
    onKeyClick(g, function () {
      var li = document.getElementById('paso-' + g.dataset.step);
      document.querySelectorAll('.mech-steps li').forEach(function (x) { x.classList.remove('on'); });
      document.querySelectorAll('.mech .hot').forEach(function (x) { x.classList.remove('on'); });
      g.classList.add('on'); li.classList.add('on');
      li.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });
  });

  // Desencadenantes: filtro y «los míos»
  var grid = document.querySelector('.trg-grid');
  if (grid) {
    var mine = store('migrana-trg') || {};
    var cards = grid.querySelectorAll('.trg');
    var count = function () {
      var n = 0; for (var k in mine) if (mine[k]) n++;
      document.querySelectorAll('.mine-n').forEach(function (b) { b.textContent = n; });
    };
    cards.forEach(function (c) {
      var cb = c.querySelector('input');
      cb.checked = !!mine[c.dataset.id]; c.classList.toggle('is-mine', cb.checked);
      cb.addEventListener('change', function () {
        mine[c.dataset.id] = cb.checked; c.classList.toggle('is-mine', cb.checked); store('migrana-trg', mine); count();
      });
    });
    count();
    document.querySelectorAll('.trg-filter .chip').forEach(function (b) {
      b.addEventListener('click', function () {
        document.querySelectorAll('.trg-filter .chip').forEach(function (x) { x.classList.remove('on'); });
        b.classList.add('on');
        var cat = b.dataset.cat;
        cards.forEach(function (c) {
          var show = !cat || (cat === 'mine' ? c.classList.contains('is-mine') : c.dataset.cat === cat);
          c.hidden = !show;
        });
      });
    });
  }

  // Puntos de presión
  document.querySelectorAll('.acu .pt').forEach(function (g) {
    onKeyClick(g, function () {
      var id = g.dataset.pt;
      document.querySelectorAll('.acu .pt').forEach(function (x) { x.classList.toggle('on', x.dataset.pt === id); });
      document.querySelectorAll('.acu-card').forEach(function (x) { x.classList.toggle('on', x.id === 'pt-' + id); });
      var card = document.getElementById('pt-' + id);
      if (card) card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });
  });

  // Diario
  var dy = document.getElementById('diary');
  if (!dy) return;
  var KEY = 'migrana-diario';
  var data = store(KEY) || {};
  var now = new Date(); var y = now.getFullYear(), m = now.getMonth();
  var MES = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
  var form = document.getElementById('dy-form'), cur = null;
  function key(yy, mm, dd) { return yy + '-' + String(mm + 1).padStart(2, '0') + '-' + String(dd).padStart(2, '0'); }
  function render() {
    document.getElementById('dy-month').textContent = MES[m].charAt(0).toUpperCase() + MES[m].slice(1) + ' de ' + y;
    var g = document.getElementById('dy-grid'); g.innerHTML = '';
    var first = (new Date(y, m, 1).getDay() + 6) % 7, days = new Date(y, m + 1, 0).getDate();
    for (var i = 0; i < first; i++) g.appendChild(document.createElement('span'));
    var st = { dolor: 0, mig: 0, an: 0, tr: 0, med: 0, reg: 0, anot: 0 };
    for (var d = 1; d <= days; d++) {
      var k = key(y, m, d), e = data[k], b = document.createElement('button');
      b.type = 'button'; b.className = 'dy-day'; b.dataset.k = k; b.textContent = d;
      if (k === key(now.getFullYear(), now.getMonth(), now.getDate())) b.classList.add('today');
      if (e) {
        st.anot++;
        b.classList.add('p' + (e.p || 0));
        if (e.p > 0) st.dolor++;
        if (e.mig) st.mig++;
        if (e.an) st.an++;
        if (e.tr) st.tr++;
        if (e.an || e.tr) { st.med++; b.classList.add('med'); }
        if (e.reg) { st.reg++; b.classList.add('reg'); }
        b.setAttribute('aria-label', d + ': dolor ' + ['ninguno', 'leve', 'moderado', 'intenso'][e.p || 0] + (e.an || e.tr ? ', con medicación' : ''));
      }
      b.addEventListener('click', open.bind(null, k));
      g.appendChild(b);
    }
    document.getElementById('dy-stats').innerHTML =
      '<div><b>' + st.anot + '</b><span>días anotados</span></div>' +
      '<div><b>' + st.dolor + '</b><span>días con dolor</span></div>' +
      '<div><b>' + st.mig + '</b><span>días de migraña</span></div>' +
      '<div><b>' + st.med + '</b><span>días con medicación</span></div>';
    var al = [];
    if (st.mig >= 4) al.push(['warn', 'Llevas ' + st.mig + ' días de migraña este mes. A partir de 4, merece la pena hablar con tu médico de un tratamiento preventivo.']);
    if (st.dolor >= 15) al.push(['alert', st.dolor + ' días con dolor: si se repite tres meses seguidos, podría tratarse de migraña crónica.']);
    if (st.tr >= 10) al.push(['alert', st.tr + ' días con triptanes, gepantes o combinados: has llegado al límite de 10 al mes. Riesgo de cefalea por uso excesivo de medicación.']);
    else if (st.tr >= 8) al.push(['warn', st.tr + ' días con triptanes, gepantes o combinados. El límite recomendado es 10 al mes.']);
    if (st.an >= 15) al.push(['alert', st.an + ' días con analgésicos: has llegado al límite de 15 al mes. Riesgo de cefalea por uso excesivo de medicación.']);
    else if (st.an >= 12) al.push(['warn', st.an + ' días con analgésicos. El límite recomendado es 15 al mes.']);
    document.getElementById('dy-alerts').innerHTML = al.map(function (a) {
      return '<div class="box box-' + (a[0] === 'alert' ? 'alerta' : 'practico') + '"><p>' + a[1] + '</p></div>';
    }).join('');
  }
  function open(k) {
    cur = k; var e = data[k] || {};
    var p = k.split('-');
    document.getElementById('dy-date').textContent = parseInt(p[2], 10) + ' de ' + MES[parseInt(p[1], 10) - 1];
    form.p.value = String(e.p || 0);
    form.mig.checked = !!e.mig; form.an.checked = !!e.an; form.tr.checked = !!e.tr; form.reg.checked = !!e.reg;
    form.note.value = e.note || '';
    form.hidden = false; form.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }
  form.addEventListener('submit', function (ev) {
    ev.preventDefault();
    data[cur] = { p: parseInt(form.p.value || '0', 10), mig: form.mig.checked, an: form.an.checked, tr: form.tr.checked, reg: form.reg.checked, note: form.note.value.slice(0, 300) };
    store(KEY, data); form.hidden = true; render();
  });
  document.getElementById('dy-clear').addEventListener('click', function () { delete data[cur]; store(KEY, data); form.hidden = true; render(); });
  document.getElementById('dy-close').addEventListener('click', function () { form.hidden = true; });
  dy.querySelectorAll('[data-mv]').forEach(function (b) {
    b.addEventListener('click', function () { m += parseInt(b.dataset.mv, 10); if (m < 0) { m = 11; y--; } if (m > 11) { m = 0; y++; } form.hidden = true; render(); });
  });
  document.getElementById('dy-csv').addEventListener('click', function () {
    var rows = [['fecha', 'dolor_0a3', 'migraña', 'analgésico', 'triptán_gepante_combinado', 'regla', 'notas']];
    Object.keys(data).sort().forEach(function (k) {
      var e = data[k];
      rows.push([k, e.p || 0, e.mig ? 1 : 0, e.an ? 1 : 0, e.tr ? 1 : 0, e.reg ? 1 : 0, '"' + (e.note || '').replace(/"/g, '""') + '"']);
    });
    var blob = new Blob(['﻿' + rows.map(function (r) { return r.join(';'); }).join('\n')], { type: 'text/csv;charset=utf-8' });
    var a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = 'diario-migrana.csv'; a.click();
    setTimeout(function () { URL.revokeObjectURL(a.href); }, 1000);
  });
  var msg = document.getElementById('dy-msg');
  function say(t) { if (msg) msg.textContent = t; }
  document.getElementById('dy-bak').addEventListener('click', function () {
    var blob = new Blob([JSON.stringify({ app: 'migrana-diario', v: 1, datos: data }, null, 1)], { type: 'application/json' });
    var a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = 'diario-migrana-copia.json'; a.click();
    setTimeout(function () { URL.revokeObjectURL(a.href); }, 1000);
    say('Copia guardada en tu dispositivo.');
  });
  document.getElementById('dy-load').addEventListener('change', function (ev) {
    var f = ev.target.files[0]; if (!f) return;
    var r = new FileReader();
    r.onload = function () {
      try {
        var j = JSON.parse(r.result);
        if (!j || j.app !== 'migrana-diario' || typeof j.datos !== 'object') throw new Error('formato');
        var n = 0;
        Object.keys(j.datos).forEach(function (k) {
          if (!/^\d{4}-\d{2}-\d{2}$/.test(k)) return;
          var e = j.datos[k] || {};
          data[k] = { p: Math.max(0, Math.min(3, parseInt(e.p, 10) || 0)), mig: !!e.mig, an: !!e.an, tr: !!e.tr, reg: !!e.reg, note: String(e.note || '').slice(0, 300) };
          n++;
        });
        store(KEY, data); render(); say('Copia cargada: ' + n + ' días.');
      } catch (e) { say('Ese archivo no es una copia válida del diario.'); }
      ev.target.value = '';
    };
    r.readAsText(f);
  });
  document.getElementById('dy-wipe').addEventListener('click', function () {
    if (!confirm('¿Borrar todo el diario de este navegador? No se puede deshacer. Si quieres conservarlo, guarda antes una copia.')) return;
    data = {};
    try { localStorage.removeItem(KEY); localStorage.removeItem('migrana-trg'); } catch (e) {}
    form.hidden = true; render(); say('Diario borrado de este navegador.');
  });
  render();
})();
