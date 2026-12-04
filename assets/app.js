// Migraña · Guía de referencia — menú, modo penumbra, progreso de lectura, índice activo y asistente
(function () {
  var root = document.documentElement;

  // Menú lateral en móvil
  var mb = document.querySelector('.menu-btn');
  if (mb) mb.addEventListener('click', function () {
    var open = document.body.classList.toggle('menu-open');
    mb.setAttribute('aria-expanded', open ? 'true' : 'false');
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') document.body.classList.remove('menu-open'); });

  // Modo penumbra (se recuerda solo en este navegador; sin cookies)
  function isDark() {
    var t = root.getAttribute('data-theme');
    if (t) return t === 'penumbra';
    return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
  }
  document.querySelectorAll('.theme-btn').forEach(function (b) {
    b.addEventListener('click', function () {
      var next = isDark() ? 'claro' : 'penumbra';
      root.setAttribute('data-theme', next);
      try { localStorage.setItem('tema', next); } catch (e) {}
    });
  });

  // Barra de progreso de lectura
  var bar = document.querySelector('.progress');
  var prose = document.querySelector('.prose');
  if (bar && prose) {
    var onScroll = function () {
      var r = prose.getBoundingClientRect();
      var total = r.height - window.innerHeight * 0.6;
      var done = Math.min(1, Math.max(0, -r.top / Math.max(1, total)));
      bar.style.width = (done * 100) + '%';
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // Índice lateral: resaltar la sección visible
  var tocLinks = document.querySelectorAll('.toc a');
  if (tocLinks.length && 'IntersectionObserver' in window) {
    var map = {};
    tocLinks.forEach(function (a) { map[a.getAttribute('href').slice(1)] = a; });
    var obs = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting && map[en.target.id]) {
          tocLinks.forEach(function (a) { a.classList.remove('active'); });
          map[en.target.id].classList.add('active');
        }
      });
    }, { rootMargin: '-80px 0px -70% 0px' });
    document.querySelectorAll('.prose h2[id]').forEach(function (h) { obs.observe(h); });
  }

  // Asistente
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
      .then(function (r) { return r.json().catch(function () { return { error: 'El servidor ha devuelto una respuesta no válida. Inténtalo de nuevo.' }; }); })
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
