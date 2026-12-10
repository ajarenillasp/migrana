<?php
// Migraña · Guía de referencia — páginas públicas.
declare(strict_types=1);
require __DIR__ . '/app/lib.php';
require __DIR__ . '/app/layout.php';
require __DIR__ . '/app/visual.php';
require __DIR__ . '/app/aportes.php';

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

$route = trim((string)($_GET['r'] ?? ''), '/');
if ($route === '' && isset($_GET['c'])) $route = 'capitulo/' . (int)$_GET['c'];

if ($route === '') { page_home(); exit; }
if (preg_match('#^capitulo/(\d+)$#', $route, $m)) { ($it = find_cap((int)$m[1])) ? page_item($it) : page_404(); exit; }
if ($route === 'visual') { page_visual_index(); exit; }
if (preg_match('#^visual/([a-z]+)$#', $route, $m)) { page_visual($m[1]); exit; }
if (preg_match('#^pagina/([a-z0-9-]+)$#', $route, $m)) { ($it = find_slug($m[1])) ? page_item($it) : page_404(); exit; }
match ($route) {
    'ahora' => page_now(),
    'aportar' => ap_submit(),
    'admin' => page_admin(),
    'indice' => page_index(),
    'buscar' => page_search((string)($_GET['q'] ?? '')),
    'asistente' => page_assistant(),
    'completo' => page_full(),
    'sitemap.xml' => page_sitemap(),
    default => page_404(),
};

// ---------- Ilustración: el aura (espectro de fortificación) ----------
function aura_svg(): string {
    $cx = 220; $cy = 220;
    $zig = function (float $r, float $amp, float $a0, float $a1, int $n) use ($cx, $cy): string {
        $pts = [];
        for ($i = 0; $i <= $n; $i++) {
            $a = deg2rad($a0 + ($a1 - $a0) * $i / $n);
            $rr = $r + ($i % 2 ? $amp : -$amp);
            $pts[] = round($cx + $rr * cos($a), 1) . ',' . round($cy + $rr * sin($a), 1);
        }
        return implode(' ', $pts);
    };
    return '<svg class="aura" viewBox="0 0 440 440" role="img" aria-label="Ilustración del aura visual de la migraña: un arco luminoso en zigzag">'
        . '<defs><linearGradient id="ag" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#E0A93B"/><stop offset=".5" stop-color="#C4553D"/><stop offset="1" stop-color="#7B5EA7"/></linearGradient>'
        . '<radialGradient id="sc" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#22303F" stop-opacity=".22"/><stop offset=".7" stop-color="#22303F" stop-opacity=".06"/><stop offset="1" stop-color="#22303F" stop-opacity="0"/></radialGradient></defs>'
        . '<circle cx="' . $cx . '" cy="' . $cy . '" r="150" fill="url(#sc)"/>'
        . '<polyline class="zig" stroke="url(#ag)" points="' . $zig(168, 13, 150, 395, 64) . '"/>'
        . '<polyline class="zig zig2" stroke="url(#ag)" points="' . $zig(128, 9, 170, 370, 52) . '"/>'
        . '<circle cx="' . $cx . '" cy="' . $cy . '" r="5" fill="#22303F" opacity=".5"/>'
        . '</svg>';
}

// ---------- Portada ----------
function page_home(): void {
    layout_start('Inicio', 'Guía de referencia sobre la migraña: entenderla, prevenir los ataques y aliviar el dolor, con cada remedio clasificado según la evidencia.', null, true);
    $partVII = find_cap(45)['part'] ?? '';
    ?>
    <section class="hero">
      <div>
        <h1><span>Entender la migraña.</span><span>Prevenir los ataques.</span><span>Aliviar el dolor.</span></h1>
        <p class="sub">Una guía gratuita con lo que la ciencia sabe hoy, escrita para quien la sufre, su familia y los profesionales. Cada remedio lleva su grado de evidencia, y lo que no funciona se señala como chisme.</p>
        <form class="hero-search" action="<?= h(url('buscar')) ?>" method="get" role="search">
          <?= icon('search', 20) ?><input type="search" name="q" placeholder="¿Qué quieres saber? Magnesio, frío, regla…" aria-label="Buscar en la guía">
          <button type="submit">Buscar</button>
        </form>
        <div class="hero-cta">
          <a class="btn btn-pain" href="<?= h(url('ahora')) ?>"><?= icon('alert', 20) ?> Me duele ahora</a>
          <?php if (ai_configured()): ?><a class="btn btn-ai" href="<?= h(url('asistente')) ?>"><?= icon('chat', 20) ?> Pregunta a la guía</a><?php endif; ?>
          <a class="btn" href="<?= h(url('pagina/' . $partVII)) ?>"><?= icon('heart', 20) ?> Manual práctico</a>
        </div>
      </div>
      <?= aura_svg() ?>
    </section>

    <section class="band">
      <h2>La guía en imágenes</h2>
      <p class="intro">Diez infografías interactivas con lo esencial del libro, y un diario para llevar la cuenta de tus días.</p>
      <div class="vx-grid">
        <?php foreach (VISUALS as $slug => [$t, $d, $ic, $c]): ?>
          <a class="vx-card" href="<?= h(url('visual/' . $slug)) ?>" style="--pc:<?= $c ?>"><span class="vx-ico"><?= icon($ic, 26) ?></span><strong><?= h($t) ?></strong><span><?= h($d) ?></span></a>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="band">
      <h2>Herramientas para el día a día</h2>
      <p class="intro">Lo práctico, sin rodeos: qué hacer en casa, cómo prevenir y qué merece la pena comprar.</p>
      <div class="bento">
        <a class="tile big" href="<?= h(url('capitulo/59')) ?>">
          <span class="tile-ico"><?= icon('calendar', 26) ?></span>
          <div><strong>Programa de 30 días para prevenir la migraña</strong><span class="d">Un cambio nuevo cada semana, con casillas para marcar y un balance final para llevar al médico.</span></div>
          <div class="weeks"><i><b>1</b>La base: sueño y comidas</i><i><b>2</b>Desencadenantes y entorno</i><i><b>3</b>Ejercicio y relajación</i><i><b>4</b>Plan y balance</i></div>
        </a>
        <?php
        $tiles = [
            [48, 'snow', 'Remedios caseros', 'Frío, oscuridad, cafeína y respiración, con su evidencia.', '#3E6FA8', 'var(--tint-blue)'],
            [46, 'shield', 'Prevenir', 'Desencadenantes, diez hábitos y calendario de riesgo.', '#3C8D5A', 'var(--tint-green)'],
            [49, 'hand', 'Masaje y estiramientos', 'Automasaje de 10 minutos y puntos de acupresión.', '#7B5EA7', 'var(--tint-violet)'],
            [50, 'leaf', 'Complementos', 'Magnesio, B2, Q10: cómo elegirlos y leer la etiqueta.', '#3C8D5A', 'var(--tint-green)'],
            [58, 'sun', 'Rutinas diarias', 'Mañana, trabajo, noche y yoga suave.', '#B57A12', 'var(--tint-amber)'],
            [53, 'waves', 'Dispositivos', 'Cefaly, Nerivio, gammaCore y opciones baratas.', '#2F7F86', 'var(--tint-blue)'],
            [51, 'wind', 'Mente y cuerpo', 'Relajación, biofeedback, mindfulness y tai chi.', '#7B5EA7', 'var(--tint-violet)'],
            [52, 'run', 'Ejercicio', 'Un programa de 12 semanas que no desencadena ataques.', '#C4553D', 'var(--tint-red)'],
        ];
        foreach ($tiles as [$n, $ic, $t, $d, $c, $tt]): ?>
          <a class="tile" href="<?= h(url('capitulo/' . $n)) ?>" style="--tc:<?= $c ?>;--tt:<?= $tt ?>">
            <span class="tile-ico"><?= icon($ic, 24) ?></span>
            <div><strong><?= h($t) ?></strong><span class="d"><?= h($d) ?></span></div>
          </a>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="band">
      <h2>El semáforo de los remedios</h2>
      <p class="intro">Qué está demostrado, qué promete, qué es dudoso y qué es puro chisme. Toca cualquier remedio para leer los detalles.</p>
      <div class="semaforo">
        <?php
        $sem = [
            ['Constatado', 'Varios ensayos; recomendado', '#3C8D5A', [['Sueño y comidas regulares', 46], ['Ejercicio aeróbico y de fuerza', 52], ['Relajación y biofeedback', 51], ['Magnesio y riboflavina', 50], ['Frío local en el ataque', 48], ['Cefaly, Nerivio, gammaCore', 53], ['Tratar pronto el ataque', 25]]],
            ['Prometedor', 'Algún ensayo favorable', '#E0B43A', [['Yoga y tai chi', 51], ['Coenzima Q10, melatonina', 50], ['Dieta rica en omega-3', 55], ['Estímulo vagal en la oreja', 60], ['Luz verde', 53], ['Acupresión para la náusea', 49], ['Masaje terapéutico', 49]]],
            ['Dudoso', 'Poca evidencia o de baja calidad', '#D9822B', [['Ventosas', 61], ['Luz roja y láser', 60], ['Aceites de CBD de tienda', 61], ['Punción seca, osteopatía', 49], ['Magnesio por la piel', 61], ['Pistolas de masaje', 60], ['Kinesiotape', 61]]],
            ['Chisme', 'Sin pruebas o refutado', '#C4553D', [['Piercing daith', 61], ['Pulseras magnéticas', 61], ['Collares de ámbar', 61], ['Test de intolerancias IgG', 61], ['Homeopatía y reiki', 61], ['Detox y «limpiezas»', 61], ['Sueros de vitaminas', 61]]],
        ];
        foreach ($sem as [$t, $w, $c, $list]): ?>
          <div class="sem-col" style="--sc:<?= $c ?>">
            <h3><span class="light"></span><?= h($t) ?></h3>
            <p class="what"><?= h($w) ?></p>
            <ul><?php foreach ($list as [$name, $cap]): ?><li><a href="<?= h(url('capitulo/' . $cap)) ?>"><?= h($name) ?></a></li><?php endforeach; ?></ul>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="band">
      <h2>El libro, de principio a fin</h2>
      <p class="intro">Siete partes que van de lo básico a lo práctico. Puedes empezar por cualquiera.</p>
      <div class="journey">
        <?php foreach (items() as $it): if ($it['kind'] !== 'parte' || !preg_match('/^parte-([ivx]+)-/', $it['slug'], $mm)) continue;
            [$col, $ic] = part_theme($it['slug']);
            $label = preg_replace('/^Parte [IVX]+ · /u', '', nice_part_title($it));
            $count = count(array_filter(items(), fn($x) => $x['part'] === $it['slug'] && $x['kind'] === 'cap')); ?>
          <a class="stop" href="<?= h(item_url($it)) ?>" style="--pc:<?= $col ?>">
            <span class="roman"><?= strtoupper($mm[1]) ?> <?= icon($ic, 22) ?></span>
            <strong><?= h($label) ?></strong>
            <span><?= $count ?> capítulos</span>
          </a>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="band">
      <h2>Cómo leer el grado de evidencia</h2>
      <p class="intro">Junto a cada remedio verás una de estas marcas.</p>
      <div class="scale">
        <div><b style="background:#3C8D5A">A</b><strong>Sólida</strong><p>Varios ensayos de calidad; recomendado en guías.</p></div>
        <div><b style="background:#2F7F86">B</b><strong>Moderada</strong><p>Al menos un buen ensayo clínico.</p></div>
        <div><b style="background:#B57A12">C</b><strong>Limitada</strong><p>Ensayos pequeños o con resultados contradictorios.</p></div>
        <div><b style="background:#7A8592">D</b><strong>Hipótesis</strong><p>Datos de laboratorio o práctica habitual sin estudios.</p></div>
        <div><b style="background:#C4553D">Chisme</b><strong>Sin pruebas</strong><p>Se vende o se difunde sin estudios que lo respalden.</p></div>
      </div>
    </section>

    <section class="sister">
      <span class="vx-ico" style="--pc:#1F3A5F"><?= icon('brain', 30) ?></span>
      <div><h2>Guía hermana: el cerebro</h2>
      <p>¿Cómo convierte el ojo la luz en imágenes? ¿Por qué no duele el cerebro? ¿Qué hace la dopamina? La guía <em>El cerebro: cómo percibimos, pensamos y sentimos</em> explica el órgano que sufre la migraña, con infografías interactivas y la misma escala de evidencia.</p>
      <a class="btn" href="https://cerebro.smasp.org"><?= icon('brain', 18) ?> Ir a la guía del cerebro</a></div>
    </section>

    <section class="alarm">
      <?= icon('alert', 34) ?>
      <div><h2>Llama al 112 si…</h2>
      <p>tienes el peor dolor de cabeza de tu vida y llega a su máximo en segundos, fiebre con rigidez de nuca, debilidad, pérdida de visión, dificultad para hablar o confusión que no son tu aura habitual, una cefalea tras un golpe, o una cefalea nueva en el embarazo o el posparto. <a href="<?= h(url('capitulo/18')) ?>">Más señales de alarma</a>.</p></div>
    </section>

    <section class="band">
      <h2>Llévatelo</h2>
      <div class="downloads">
        <a class="btn" href="<?= h(url('descargas/Migrana_Guia_de_Referencia_2026.docx')) ?>"><?= icon('download', 20) ?> Descargar el libro en Word</a>
        <a class="btn" href="<?= h(url('completo')) ?>"><?= icon('print', 20) ?> Versión completa para imprimir o PDF</a>
        <a class="btn" href="<?= h(url('indice')) ?>"><?= icon('list', 20) ?> Índice completo</a>
      </div>
    </section>
    <?php
    layout_end();
}

// ---------- Me duele ahora ----------
function page_now(): void {
    layout_start('Me duele ahora', 'Qué hacer cuando empieza un ataque de migraña: pasos sencillos y señales de alarma.');
    $steps = [
        ['pill', 'Minuto 0', 'Toma tu medicación', 'La de tu plan, cuando el dolor aún es leve. Si tienes náuseas, usa la forma nasal o bucodispersable, o el antiemético antes.', '#C4553D', 'var(--tint-red)'],
        ['moon', 'Minutos 1-5', 'Busca oscuridad y silencio', 'Túmbate con la cabeza un poco elevada. Antifaz, tapones y el móvil en silencio.', '#3E6FA8', 'var(--tint-blue)'],
        ['snow', 'Minutos 5-20', 'Aplica frío', 'En la frente, las sienes o la parte delantera del cuello, 15-20 minutos, siempre con una tela. Es el remedio casero con más respaldo.', '#2F7F86', 'var(--tint-blue)'],
        ['drop', 'Cuando puedas', 'Bebe y come algo suave', 'Agua a sorbos y algo ligero si lo toleras, sobre todo si has vomitado o llevas horas sin comer.', '#3C8D5A', 'var(--tint-green)'],
        ['wind', 'Minutos 15-45', 'Respira despacio y descansa', 'Inspira en 4 segundos y espira en 6, durante unos minutos. Si puedes, duerme: muchos ataques terminan así.', '#7B5EA7', 'var(--tint-violet)'],
        ['clock', 'A las 2 horas', 'Revisa cómo estás', 'Si sigue moderado o intenso, usa la segunda opción de tu plan. Anota en el diario qué tomaste y cómo te fue.', '#B57A12', 'var(--tint-amber)'],
    ];
    ?>
    <section class="now">
      <h1>Te duele ahora: qué hacer, paso a paso</h1>
      <p class="sub">Los remedios caseros acompañan a la medicación; en un ataque moderado o intenso no la sustituyen. <button class="btn theme-btn" type="button" style="padding:6px 14px;font-size:.9rem"><?= icon('moon', 16) ?> Bajar la luz de la pantalla</button></p>
      <ol class="steps">
        <?php foreach ($steps as [$ic, $when, $t, $d, $c, $tt]): ?>
          <li style="--tc:<?= $c ?>;--tt:<?= $tt ?>"><span class="step-ico"><?= icon($ic, 28) ?></span><span class="when"><?= h($when) ?></span><strong><?= h($t) ?></strong><p><?= h($d) ?></p></li>
        <?php endforeach; ?>
      </ol>
      <section class="alarm">
        <?= icon('alert', 34) ?>
        <div><h2>No es un ataque como los demás: llama al 112</h2>
        <p>Si es el peor dolor de tu vida y llegó de golpe, si hay fiebre con rigidez de nuca, debilidad, pérdida de visión, dificultad para hablar o confusión distintas de tu aura habitual, si sigue a un golpe en la cabeza, o si estás embarazada o en el posparto y es nuevo.</p></div>
      </section>
      <div class="now-links">
        <a class="btn" href="<?= h(url('capitulo/48')) ?>"><?= icon('snow', 20) ?> Todos los remedios caseros</a>
        <a class="btn" href="<?= h(url('capitulo/49')) ?>"><?= icon('hand', 20) ?> Acupresión para la náusea</a>
        <a class="btn" href="<?= h(url('capitulo/47')) ?>"><?= icon('kit', 20) ?> Prepara tu plan y tu botiquín</a>
        <a class="btn" href="<?= h(url('capitulo/28')) ?>"><?= icon('stethoscope', 20) ?> Qué hacen en urgencias</a>
      </div>
    </section>
    <?php
    layout_end();
}

// ---------- Capítulos y páginas ----------
function page_item(array $it): void {
    if ($it['kind'] === 'parte') { page_part($it); return; }
    $r = render_item($it);
    [$col, $ic] = part_theme($it['part']);
    $partIt = $it['part'] ? find_slug($it['part']) : null;
    layout_start(item_label($it), excerpt($it, 160), $it);
    ?>
    <div style="--pc:<?= $col ?>">
      <header class="ch-head">
        <?php if ($it['kind'] === 'cap'): ?><span class="num" aria-hidden="true"><?= $it['num'] ?></span><?php endif; ?>
        <nav class="crumbs"><?= icon($ic, 18) ?><?php if ($partIt): ?><a href="<?= h(item_url($partIt)) ?>"><?= h(nice_part_title($partIt)) ?></a><?php else: ?><a href="<?= h(url('')) ?>">Inicio</a><?php endif; ?></nav>
        <h1><?php if ($it['kind'] === 'cap'): ?><span class="sr-num">Capítulo <?= $it['num'] ?>. </span><?php endif; ?><?= h($it['title']) ?></h1>
        <div class="meta">
          <span><?= icon('clock', 15) ?> <?= reading_minutes($it) ?> min de lectura</span>
          <?php if ($it['rev']): ?><span><?= icon('calendar', 15) ?> Revisado el <?= h(fecha_es($it['rev'])) ?></span><?php endif; ?>
        </div>
      </header>
      <div class="ch-body<?= count($r['toc']) > 2 ? '' : ' no-toc' ?>">
        <article>
          <?php if (count($r['toc']) > 2): ?>
            <details class="mini-toc"><summary>En este capítulo</summary><ol>
              <?php foreach ($r['toc'] as $t): ?><li><a href="#<?= h($t['id']) ?>"><?= h($t['text']) ?></a></li><?php endforeach; ?>
            </ol></details>
          <?php endif; ?>
          <?php if ($it['kind'] === 'cap' && ($vis = visual_for_chapter((int)$it['num']))): ?>
            <div class="vx-links"><?php foreach ($vis as $slug => [$t, $d, $ic, $c]): ?><a href="<?= h(url('visual/' . $slug)) ?>" style="--pc:<?= $c ?>"><span class="vx-ico"><?= icon($ic, 22) ?></span><span><small>Infografía</small><strong><?= h($t) ?></strong></span></a><?php endforeach; ?></div>
          <?php endif; ?>
          <div class="prose"><?= $r['html'] ?></div>
          <?php if ($it['kind'] !== 'parte'): $cita = 'SMASP. Migraña: guía de referencia 2026. ' . ($it['kind'] === 'cap' ? 'Capítulo ' . $it['num'] . '. ' : '') . $it['title'] . '.' . ($it['rev'] ? ' Revisado el ' . fecha_es($it['rev']) . '.' : '') . ' https://migrana.smasp.org' . item_url($it); ?>
            <details class="cite"><summary><?= icon('book', 16) ?> Cómo citar esta página</summary><p><?= h($cita) ?></p></details>
          <?php endif; ?>
          <?php ap_render($it['kind'] === 'cap' ? 'c' . $it['num'] : 'p-' . $it['slug']); ?>
          <?php prev_next($it); ?>
        </article>
        <?php if (count($r['toc']) > 2): ?>
          <aside class="toc" aria-label="En este capítulo"><h2>En este capítulo</h2><ol>
            <?php foreach ($r['toc'] as $t): ?><li><a href="#<?= h($t['id']) ?>"><?= h($t['text']) ?></a></li><?php endforeach; ?>
          </ol></aside>
        <?php endif; ?>
      </div>
    </div>
    <?php
    layout_end();
}

function page_part(array $part): void {
    $r = render_item($part);
    [$col, $ic] = part_theme($part['slug']);
    $chs = array_values(array_filter(items(), fn($x) => $x['part'] === $part['slug'] && $x['kind'] !== 'parte'));
    $title = nice_part_title($part);
    $label = preg_replace('/^Parte ([IVX]+) · /u', '', $title);
    layout_start($title, 'Capítulos de ' . $title, $part);
    ?>
    <div style="--pc:<?= $col ?>">
      <header class="part-hero">
        <?= icon($ic, 64) ?>
        <div>
          <h1><?php if (preg_match('/^Parte ([IVX]+)/u', $title, $m)): ?><small>Parte <?= $m[1] ?></small><?php endif; ?><?= h($label) ?></h1>
          <p><?= count($chs) ?> <?= count($chs) === 1 ? 'capítulo' : 'capítulos' ?></p>
        </div>
      </header>
      <?php if (trim(strip_tags($r['html'])) !== ''): ?><div class="part-intro prose"><?= $r['html'] ?></div><?php endif; ?>
      <div class="ch-grid">
        <?php foreach ($chs as $it): ?>
          <a class="ch-card" href="<?= h(item_url($it)) ?>">
            <span class="ci"><?= icon($it['kind'] === 'cap' ? chapter_icon($it['num']) : 'book', 24) ?></span>
            <div><?php if ($it['kind'] === 'cap'): ?><small>Capítulo <?= $it['num'] ?></small><?php endif; ?><strong><?= h($it['title']) ?></strong><span><?= h(excerpt($it, 120)) ?></span></div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php
    layout_end();
}

function page_index(): void {
    layout_start('Índice', 'Índice completo de la guía de referencia sobre la migraña.');
    echo '<div class="page"><h1>Índice completo</h1>';
    $open = false;
    foreach (items() as $it) {
        if ($it['kind'] === 'parte') {
            if ($open) echo '</div>';
            [$col] = part_theme($it['slug']);
            echo '<div class="ix-part" style="--pc:' . $col . '"><h2><a href="' . h(item_url($it)) . '">' . h(nice_part_title($it)) . '</a></h2>';
            $open = true; continue;
        }
        echo '<p><a href="' . h(item_url($it)) . '">' . h(item_label($it)) . '</a></p>';
    }
    if ($open) echo '</div>';
    echo '</div>';
    layout_end();
}

function page_search(string $q): void {
    $q = mb_substr(trim($q), 0, 120);
    layout_start($q !== '' ? 'Buscar: ' . $q : 'Buscar', 'Buscador de la guía.');
    $res = $q !== '' ? search($q) : [];
    ?>
    <div class="page">
      <h1>Buscar en la guía</h1>
      <form class="hero-search" action="<?= h(url('buscar')) ?>" method="get" role="search">
        <?= icon('search', 20) ?><input type="search" name="q" value="<?= h($q) ?>" placeholder="Escribe una o varias palabras" aria-label="Buscar" autofocus>
        <button type="submit">Buscar</button>
      </form>
      <?php if ($q !== ''): ?>
        <p class="muted"><?= count($res) ?> resultado<?= count($res) === 1 ? '' : 's' ?> para «<?= h($q) ?>».<?php if (ai_configured()): ?> También puedes <a href="<?= h(url('asistente')) ?>?q=<?= urlencode($q) ?>">preguntárselo al asistente</a>.<?php endif; ?></p>
        <ol class="results">
        <?php foreach ($res as $s): $u = item_url($s['it']) . ($s['id'] ? '#' . $s['id'] : ''); ?>
          <li><a href="<?= h($u) ?>"><?= h(item_label($s['it'])) ?><?php if ($s['sec'] !== $s['it']['title']): ?> › <?= h($s['sec']) ?><?php endif; ?></a><p><?= $s['snippet'] ?></p></li>
        <?php endforeach; ?>
        </ol>
      <?php endif; ?>
    </div>
    <?php
    layout_end();
}

function page_assistant(): void {
    layout_start('Asistente', 'Pregunta a la guía: respuestas basadas solo en el contenido del libro.');
    $q = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 600);
    ?>
    <div class="assistant">
      <h1><?= icon('chat', 40) ?>Pregunta a la guía</h1>
      <?php if (!ai_configured()): ?>
        <div class="box box-alerta"><p><strong>El asistente se está configurando.</strong> Mientras tanto, usa el <a href="<?= h(url('buscar')) ?>">buscador</a>.</p></div>
      <?php else: ?>
      <p class="muted">Responde solo con el contenido de este libro e indica el capítulo de donde sale cada dato. No sustituye a tu médico ni puede valorar tu caso concreto.</p>
      <div id="chat" class="chat" aria-live="polite"></div>
      <form id="ask" class="ask">
        <textarea id="q" name="q" rows="2" maxlength="600" placeholder="Por ejemplo: ¿qué puedo hacer en casa cuando empieza el dolor?" required><?= h($q) ?></textarea>
        <button type="submit" id="send">Preguntar</button>
      </form>
      <div class="chips">
        <?php foreach (['¿Qué remedios caseros funcionan durante un ataque?', '¿Qué hábitos ayudan a prevenir la migraña?', '¿Qué complementos tienen evidencia y en qué dosis?', '¿Sirve el piercing daith?', '¿Qué estiramientos y masajes puedo hacer?', '¿Qué puedo tomar si estoy embarazada?'] as $c): ?>
          <button type="button" class="chip"><?= h($c) ?></button>
        <?php endforeach; ?>
      </div>
      <p class="muted small">Las preguntas se envían a un servicio de inteligencia artificial para generar la respuesta. No escribas datos personales. Si tienes una urgencia, llama al 112.</p>
      <?php endif; ?>
    </div>
    <?php
    layout_end(['assistant' => true]);
}

function page_full(): void {
    layout_start('Versión completa', 'Toda la guía en una sola página, para imprimir o guardar como PDF.', null, false, true);
    echo '<article class="full"><p class="no-print"><button class="btn" onclick="window.print()">' . icon('print', 20) . ' Imprimir o guardar como PDF</button></p>';
    foreach (items() as $it) {
        $r = render_item($it);
        [$col] = part_theme($it['kind'] === 'parte' ? $it['slug'] : $it['part']);
        if ($it['kind'] === 'parte') { echo '<div style="--pc:' . $col . '"><h1 class="part-title">' . h(nice_part_title($it)) . '</h1><div class="prose">' . $r['html'] . '</div></div>'; continue; }
        echo '<section class="full-ch prose" style="--pc:' . $col . '"><h1>' . ($it['kind'] === 'cap' ? $it['num'] . '. ' : '') . h($it['title']) . '</h1>' . $r['html'] . '</section>';
    }
    echo '</article>';
    layout_end();
}

function page_sitemap(): void {
    header('Content-Type: application/xml; charset=utf-8');
    $host = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
    echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach (array_merge(['', 'ahora', 'indice', 'visual'], array_map(fn($k) => 'visual/' . $k, array_keys(VISUALS))) as $p) echo '<url><loc>' . h($host . url($p)) . '</loc></url>';
    foreach (items() as $it) echo '<url><loc>' . h($host . item_url($it)) . '</loc>' . ($it['rev'] ? '<lastmod>' . h($it['rev']) . '</lastmod>' : '') . '</url>';
    echo '</urlset>';
}

function page_404(): void {
    http_response_code(404);
    layout_start('Página no encontrada', '');
    echo '<div class="page"><h1>Esta página no existe</h1><p>Vuelve al <a href="' . h(url('')) . '">inicio</a> o busca lo que necesitas en el <a href="' . h(url('buscar')) . '">buscador</a>.</p></div>';
    layout_end();
}

function prev_next(array $it): void {
    $all = items(); $idx = null;
    foreach ($all as $i => $x) if ($x['file'] === $it['file']) $idx = $i;
    if ($idx === null) return;
    $prev = $all[$idx - 1] ?? null; $next = $all[$idx + 1] ?? null;
    echo '<nav class="prevnext">';
    echo $prev ? '<a class="pn prev" href="' . h(item_url($prev)) . '"><span>Anterior</span><b>' . h(item_label($prev)) . '</b></a>' : '<span></span>';
    echo $next ? '<a class="pn next" href="' . h(item_url($next)) . '"><span>Siguiente</span><b>' . h(item_label($next)) . '</b></a>' : '<span></span>';
    echo '</nav>';
}

function fecha_es(string $d): string {
    $m = ['', 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $d, $x)) return $d;
    return (int)$x[3] . ' de ' . $m[(int)$x[2]] . ' de ' . $x[1];
}
