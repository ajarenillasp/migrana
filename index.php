<?php
// Migraña · Guía de referencia — páginas públicas.
declare(strict_types=1);
require __DIR__ . '/app/lib.php';
require __DIR__ . '/app/layout.php';

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

$route = trim((string)($_GET['r'] ?? ''), '/');

// Rutas: '' portada · capitulo/N · pagina/slug · indice · buscar?q= · asistente · completo · sitemap.xml
if ($route === '' && isset($_GET['c'])) $route = 'capitulo/' . (int)$_GET['c'];

if ($route === '') { page_home(); exit; }
if (preg_match('#^capitulo/(\d+)$#', $route, $m)) {
    $it = find_cap((int)$m[1]);
    $it ? page_item($it) : page_404();
    exit;
}
if (preg_match('#^pagina/([a-z0-9-]+)$#', $route, $m)) {
    $it = find_slug($m[1]);
    $it ? page_item($it) : page_404();
    exit;
}
match ($route) {
    'indice' => page_index(),
    'buscar' => page_search((string)($_GET['q'] ?? '')),
    'asistente' => page_assistant(),
    'completo' => page_full(),
    'sitemap.xml' => page_sitemap(),
    default => page_404(),
};

// ---------- Páginas ----------
function page_home(): void {
    layout_start('Inicio', 'Guía de referencia sobre la migraña: qué es, cómo prevenirla, remedios con evidencia, tratamientos y vida diaria.', null, true);
    $quick = [
        [43, 'Remedios caseros para el ataque', 'Frío, oscuridad, cafeína, acupresión… y su grado de evidencia.'],
        [41, 'Prevenir: desencadenantes y hábitos', 'Qué evitar, diez hábitos y el calendario de riesgo.'],
        [53, 'Rutinas diarias', 'Mañana, trabajo, noche y una secuencia de yoga suave.'],
        [54, 'Programa de 30 días', 'Un cambio por semana para prevenir los ataques.'],
        [44, 'Masaje, acupresión y estiramientos', 'Automasaje de 10 minutos, puntos y ejercicios de cuello.'],
        [45, 'Complementos y plantas', 'Magnesio, B2, Q10… cómo elegirlos y leer la etiqueta.'],
        [48, 'Dispositivos y tecnología', 'Cefaly, Nerivio, gammaCore y opciones de bajo coste.'],
        [56, 'Chismes, modas y mitos', 'Piercing daith, pulseras, detox… el veredicto.'],
    ];
    ?>
    <section class="hero">
      <p class="kicker">Edición revisada 2026 · de libre acceso</p>
      <h1>Migraña: del gen a la sinapsis, del síntoma al tratamiento</h1>
      <p class="lead">Una guía de referencia para entender la migraña, prevenir los ataques y aliviar el dolor, con cada recomendación clasificada según la evidencia científica. Escrita para pacientes, familias, curiosos y profesionales.</p>
      <form class="hero-search" action="<?= h(url('buscar')) ?>" method="get" role="search">
        <input type="search" name="q" placeholder="Busca: magnesio, frío, regla, Nerivio…" aria-label="Buscar en la guía">
        <button type="submit">Buscar</button>
      </form>
      <?php if (ai_configured()): ?>
      <p class="hero-ai">¿Prefieres preguntar? <a class="btn btn-ai" href="<?= h(url('asistente')) ?>">Pregunta al asistente de la guía</a></p>
      <?php endif; ?>
    </section>

    <section class="doors">
      <a class="door door-1" href="<?= h(url('pagina/' . (find_cap(40)['part'] ?? ''))) ?>">
        <span class="door-tag">Tengo migraña</span>
        <strong>Quiero soluciones prácticas</strong>
        <span>Manual práctico de autocuidado: prevenir, prepararse y aliviar el dolor.</span>
      </a>
      <a class="door door-2" href="<?= h(url('capitulo/2')) ?>">
        <span class="door-tag">Quiero entenderla</span>
        <strong>Qué es y por qué ocurre</strong>
        <span>Desde lo básico hasta la neurobiología, sin necesidad de ser científico.</span>
      </a>
      <a class="door door-3" href="<?= h(url('indice')) ?>">
        <span class="door-tag">Soy profesional</span>
        <strong>Índice completo y bibliografía</strong>
        <span>Fisiopatología, diagnóstico ICHD-3, tratamientos y referencias.</span>
      </a>
    </section>

    <section>
      <h2 class="section-title">Lo más consultado</h2>
      <div class="cards">
        <?php foreach ($quick as [$n, $t, $d]): if (!find_cap($n)) continue; ?>
          <a class="card" href="<?= h(url('capitulo/' . $n)) ?>"><span class="card-num">Cap. <?= $n ?></span><strong><?= h($t) ?></strong><span><?= h($d) ?></span></a>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="evidence-legend">
      <h2 class="section-title">Cómo leer el grado de evidencia</h2>
      <ul class="legend">
        <li><span class="badge badge-ev"><b>A</b></span> Sólida: varios ensayos de calidad; recomendado en guías.</li>
        <li><span class="badge badge-ev"><b>B</b></span> Moderada: al menos un buen ensayo.</li>
        <li><span class="badge badge-ev"><b>C</b></span> Limitada: ensayos pequeños o contradictorios.</li>
        <li><span class="badge badge-ev"><b>D</b></span> Hipótesis o práctica habitual sin estudios.</li>
        <li><span class="badge badge-chisme">CHISME</span> Se vende o se difunde sin pruebas.</li>
      </ul>
    </section>

    <section class="alarm">
      <h2>Acude a urgencias (112) si…</h2>
      <p>tienes el peor dolor de cabeza de tu vida y llega a su máximo en segundos; fiebre con rigidez de nuca; debilidad, pérdida de visión, dificultad para hablar o confusión que no son tu aura habitual o duran más de una hora; una cefalea tras un golpe en la cabeza; o una cefalea nueva o distinta en el embarazo o el posparto. <a href="<?= h(url('capitulo/18')) ?>">Más información en el capítulo 18</a>.</p>
    </section>

    <section class="downloads">
      <h2 class="section-title">Descargas y lectura completa</h2>
      <p><a class="btn" href="<?= h(url('descargas/Migrana_Guia_de_Referencia_2026.docx')) ?>">Descargar en Word (.docx)</a>
         <a class="btn btn-ghost" href="<?= h(url('completo')) ?>">Versión completa para imprimir o guardar en PDF</a></p>
    </section>
    <?php
    layout_end();
}

function page_item(array $it): void {
    if ($it['kind'] === 'parte') { page_part($it); return; }
    $r = render_item($it);
    $desc = mb_substr(preg_replace('/\s+/', ' ', strip_tags($r['html'])), 0, 160);
    layout_start(item_label($it), $desc, $it);
    $partIt = $it['part'] ? find_slug($it['part']) : null;
    ?>
    <article class="chapter">
      <nav class="crumbs"><a href="<?= h(url('')) ?>">Inicio</a><?php if ($partIt): ?> › <a href="<?= h(item_url($partIt)) ?>"><?= h(nice_part_title($partIt)) ?></a><?php endif; ?></nav>
      <h1><?php if ($it['kind'] === 'cap'): ?><span class="capnum">Capítulo <?= $it['num'] ?></span><?php endif; ?><?= h($it['title']) ?></h1>
      <?php if ($it['rev']): ?><p class="rev">Última revisión: <?= h(fecha_es($it['rev'])) ?></p><?php endif; ?>
      <?php if (count($r['toc']) > 2): ?>
        <details class="mini-toc"><summary>En este capítulo</summary><ol>
          <?php foreach ($r['toc'] as $t): ?><li><a href="#<?= h($t['id']) ?>"><?= h($t['text']) ?></a></li><?php endforeach; ?>
        </ol></details>
      <?php endif; ?>
      <div class="prose"><?= $r['html'] ?></div>
      <?php prev_next($it); ?>
    </article>
    <?php
    layout_end();
}

function page_part(array $part): void {
    $r = render_item($part);
    layout_start(nice_part_title($part), 'Capítulos de ' . nice_part_title($part), $part);
    ?>
    <article class="chapter part-page">
      <nav class="crumbs"><a href="<?= h(url('')) ?>">Inicio</a></nav>
      <h1><?= h(nice_part_title($part)) ?></h1>
      <div class="prose"><?= $r['html'] ?></div>
      <div class="cards cards-list">
        <?php foreach (items() as $it): if ($it['part'] !== $part['slug'] || $it['kind'] === 'parte') continue; ?>
          <a class="card" href="<?= h(item_url($it)) ?>"><?php if ($it['kind'] === 'cap'): ?><span class="card-num">Cap. <?= $it['num'] ?></span><?php endif; ?><strong><?= h($it['title']) ?></strong></a>
        <?php endforeach; ?>
      </div>
      <?php prev_next($part); ?>
    </article>
    <?php
    layout_end();
}

function page_index(): void {
    layout_start('Índice', 'Índice completo de la guía de referencia sobre la migraña.');
    echo '<article class="chapter"><h1>Índice</h1><div class="full-index">';
    foreach (items() as $it) {
        if ($it['kind'] === 'parte') { echo '<h2><a href="' . h(item_url($it)) . '">' . h(nice_part_title($it)) . '</a></h2>'; continue; }
        echo '<p class="ix-item"><a href="' . h(item_url($it)) . '">' . h(item_label($it)) . '</a></p>';
    }
    echo '</div></article>';
    layout_end();
}

function page_search(string $q): void {
    $q = mb_substr(trim($q), 0, 120);
    layout_start($q !== '' ? 'Buscar: ' . $q : 'Buscar', 'Buscador de la guía.');
    $res = $q !== '' ? search($q) : [];
    ?>
    <article class="chapter">
      <h1>Buscar en la guía</h1>
      <form class="hero-search" action="<?= h(url('buscar')) ?>" method="get" role="search">
        <input type="search" name="q" value="<?= h($q) ?>" placeholder="Escribe una o varias palabras" aria-label="Buscar" autofocus>
        <button type="submit">Buscar</button>
      </form>
      <?php if ($q !== ''): ?>
        <p class="muted"><?= count($res) ?> resultado<?= count($res) === 1 ? '' : 's' ?> para «<?= h($q) ?>».<?php if (ai_configured()): ?> También puedes <a href="<?= h(url('asistente')) ?>?q=<?= urlencode($q) ?>">preguntárselo al asistente</a>.<?php endif; ?></p>
        <ol class="results">
        <?php foreach ($res as $s): $u = item_url($s['it']) . ($s['id'] ? '#' . $s['id'] : ''); ?>
          <li><a href="<?= h($u) ?>"><strong><?= h(item_label($s['it'])) ?></strong><?php if ($s['sec'] !== $s['it']['title']): ?> › <?= h($s['sec']) ?><?php endif; ?></a>
            <p><?= $s['snippet'] ?></p></li>
        <?php endforeach; ?>
        </ol>
      <?php endif; ?>
    </article>
    <?php
    layout_end();
}

function page_assistant(): void {
    layout_start('Asistente', 'Pregunta a la guía: respuestas basadas solo en el contenido del libro.');
    $q = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 600);
    ?>
    <article class="chapter assistant">
      <h1>Pregunta a la guía</h1>
      <?php if (!ai_configured()): ?>
        <div class="box box-alerta"><p><strong>El asistente todavía no está configurado.</strong> Mientras tanto, usa el <a href="<?= h(url('buscar')) ?>">buscador</a>.</p></div>
      <?php else: ?>
      <p class="lead">Responde <strong>solo con el contenido de este libro</strong> e indica el capítulo de donde sale cada dato. No sustituye a tu médico ni puede valorar tu caso concreto.</p>
      <div id="chat" class="chat" aria-live="polite"></div>
      <form id="ask" class="ask">
        <textarea id="q" name="q" rows="3" maxlength="600" placeholder="Por ejemplo: ¿qué puedo hacer en casa cuando empieza el dolor?" required><?= h($q) ?></textarea>
        <button type="submit" id="send">Preguntar</button>
      </form>
      <div class="chips">
        <?php foreach (['¿Qué remedios caseros funcionan durante un ataque?', '¿Qué hábitos ayudan a prevenir la migraña?', '¿Qué complementos tienen evidencia y en qué dosis?', '¿Sirve el piercing daith?', '¿Qué estiramientos y masajes puedo hacer?', '¿Qué puedo tomar si estoy embarazada?'] as $c): ?>
          <button type="button" class="chip"><?= h($c) ?></button>
        <?php endforeach; ?>
      </div>
      <p class="muted small">Las preguntas se envían a un servicio de inteligencia artificial para generar la respuesta. No escribas datos personales (nombre, teléfono, historial). Si tienes una urgencia, llama al 112.</p>
      <?php endif; ?>
    </article>
    <?php
    layout_end(['assistant' => true]);
}

function page_full(): void {
    layout_start('Versión completa', 'Toda la guía en una sola página, para imprimir o guardar como PDF.', null, false, true);
    echo '<article class="chapter full"><p class="no-print"><button class="btn" onclick="window.print()">Imprimir o guardar como PDF</button></p>';
    foreach (items() as $it) {
        $r = render_item($it);
        if ($it['kind'] === 'parte') { echo '<h1 class="part-title">' . h(nice_part_title($it)) . '</h1>' . $r['html']; continue; }
        echo '<section class="full-ch"><h1>' . ($it['kind'] === 'cap' ? '<span class="capnum">Capítulo ' . $it['num'] . '</span>' : '') . h($it['title']) . '</h1>' . $r['html'] . '</section>';
    }
    echo '</article>';
    layout_end();
}

function page_sitemap(): void {
    header('Content-Type: application/xml; charset=utf-8');
    $host = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
    echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    echo '<url><loc>' . h($host . url('')) . '</loc></url>';
    foreach (items() as $it) echo '<url><loc>' . h($host . item_url($it)) . '</loc>' . ($it['rev'] ? '<lastmod>' . h($it['rev']) . '</lastmod>' : '') . '</url>';
    echo '</urlset>';
}

function page_404(): void {
    http_response_code(404);
    layout_start('Página no encontrada', '');
    echo '<article class="chapter"><h1>Página no encontrada</h1><p>Vuelve al <a href="' . h(url('')) . '">inicio</a> o usa el <a href="' . h(url('buscar')) . '">buscador</a>.</p></article>';
    layout_end();
}

function prev_next(array $it): void {
    $all = items(); $idx = null;
    foreach ($all as $i => $x) if ($x['file'] === $it['file']) $idx = $i;
    if ($idx === null) return;
    $prev = $all[$idx - 1] ?? null; $next = $all[$idx + 1] ?? null;
    echo '<nav class="prevnext">';
    echo $prev ? '<a class="pn prev" href="' . h(item_url($prev)) . '"><span>← Anterior</span>' . h(item_label($prev)) . '</a>' : '<span></span>';
    echo $next ? '<a class="pn next" href="' . h(item_url($next)) . '"><span>Siguiente →</span>' . h(item_label($next)) . '</a>' : '<span></span>';
    echo '</nav>';
}

function fecha_es(string $d): string {
    $m = ['', 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $d, $x)) return $d;
    return (int)$x[3] . ' de ' . $m[(int)$x[2]] . ' de ' . $x[1];
}
