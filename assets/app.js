// Migraña · Guía de referencia — menú móvil y asistente
(function () {
  var btn = document.querySelector('.menu-btn');
  if (btn) btn.addEventListener('click', function () {
    var open = document.body.classList.toggle('menu-open');
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') document.body.classList.remove('menu-open'); });

  var mt = document.querySelector('.mini-toc'); if (mt && window.innerWidth > 980) mt.open = true;

  var form = document.getElementById('ask');
  if (!form || !window.MIGRANA_API) return;
  var chat = document.getElementById('chat'), q = document.getElementById('q'), send = document.getElementById('send');
  var prev = '';

  function add(cls, html) {
    var d = document.createElement('div'); d.className = 'msg ' + cls; d.innerHTML = html; chat.appendChild(d);
    d.scrollIntoView({ behavior: 'smooth', block: 'end' }); return d;
  }
  function esc(s) { return s.replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }

  function ask(text) {
    text = text.trim(); if (!text) return;
    add('user', esc(text));
    var wait = add('bot typing', 'Buscando en la guía y preparando la respuesta…');
    send.disabled = true; q.value = '';
    fetch(window.MIGRANA_API, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ q: text, prev: prev }) })
      .then(function (r) { return r.json().catch(function () { return { error: 'Respuesta no válida del servidor.' }; }); })
      .then(function (data) {
        wait.remove();
        if (data.error) { add('bot err', esc(data.error)); return; }
        var html = data.html;
        if (data.fuentes && data.fuentes.length) {
          html += '<div class="fuentes"><strong>Para leer más en la guía:</strong>' + data.fuentes.map(function (f) {
            return '<a href="' + f.url + '">' + esc(f.titulo) + (f.seccion ? ' › ' + esc(f.seccion) : '') + '</a>';
          }).join('') + '</div>';
        }
        add('bot', html);
        prev = text;
      })
      .catch(function () { wait.remove(); add('bot err', 'No se ha podido contactar con el asistente. Revisa tu conexión e inténtalo de nuevo.'); })
      .finally(function () { send.disabled = false; q.focus(); });
  }

  form.addEventListener('submit', function (e) { e.preventDefault(); ask(q.value); });
  q.addEventListener('keydown', function (e) { if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); ask(q.value); } });
  document.querySelectorAll('.chip').forEach(function (c) { c.addEventListener('click', function () { ask(c.textContent); }); });
  if (q.value.trim()) ask(q.value);
})();
