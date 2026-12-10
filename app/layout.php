<?php
// Plantilla común: cabecera, menú lateral, pie.
declare(strict_types=1);
require_once __DIR__ . '/ui.php';

function layout_start(string $title, string $desc = '', ?array $current = null, bool $home = false, bool $nosidebar = false): void {
    $full = $title === 'Inicio' ? SITE_TITLE : $title . ' · ' . SITE_TITLE;
    $v = @filemtime(dirname(__DIR__) . '/assets/style.css') ?: 1;
    ?><!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($full) ?></title>
<meta name="description" content="<?= h($desc) ?>">
<meta property="og:title" content="<?= h($full) ?>">
<meta property="og:description" content="<?= h($desc) ?>">
<meta property="og:image" content="<?= h(url('img/fig_semaforo.png')) ?>">
<meta name="theme-color" content="#22303F">
<link rel="icon" href="<?= h(url('assets/favicon.svg')) ?>" type="image/svg+xml">
<link rel="preload" href="<?= h(url('assets/fonts/atkinson-hyperlegible-latin-400-normal.woff2')) ?>" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= h(url('assets/style.css')) ?>?v=<?= $v ?>">
<script>try{var t=localStorage.getItem('tema');if(t)document.documentElement.setAttribute('data-theme',t);}catch(e){}</script>
</head>
<body class="<?= $home ? 'home' : '' ?><?= $nosidebar ? ' nosidebar' : '' ?>">
<div class="progress" aria-hidden="true"></div>
<a class="skip" href="#main">Saltar al contenido</a>
<header class="top">
  <button class="icon-btn menu-btn" aria-label="Abrir el índice" aria-expanded="false" aria-controls="sidebar"><?= icon('list', 20) ?></button>
  <a class="brand" href="<?= h(url('')) ?>"><img class="logo" src="<?= h(url('assets/favicon.svg')) ?>" alt="" aria-hidden="true">Migraña <small>Guía de referencia</small></a>
  <form class="top-search" action="<?= h(url('buscar')) ?>" method="get" role="search">
    <?= icon('search', 18) ?><input type="search" name="q" placeholder="Buscar: magnesio, frío, regla…" aria-label="Buscar en la guía">
  </form>
  <div class="top-actions">
    <a class="icon-btn pain" href="<?= h(url('ahora')) ?>" title="Qué hacer si te duele ahora"><?= icon('alert', 18) ?><span class="label">Me duele ahora</span></a>
    <?php if (ai_configured()): ?><a class="icon-btn ai" href="<?= h(url('asistente')) ?>"><?= icon('chat', 18) ?><span class="label">Asistente</span></a><?php endif; ?>
    <button class="icon-btn theme-btn" type="button" aria-label="Cambiar a modo penumbra o claro" title="Modo penumbra: menos luz para ojos sensibles"><?= icon('moon', 18) ?></button>
  </div>
</header>
<div class="wrap">
<?php if (!$nosidebar): ?>
<aside id="sidebar" class="sidebar" aria-label="Índice de la guía">
  <nav>
    <a href="<?= h(url('')) ?>"><?= icon('compass', 18) ?> Inicio</a>
    <a class="now-link" href="<?= h(url('ahora')) ?>"><?= icon('alert', 18) ?> Me duele ahora</a>
    <a href="<?= h(url('visual')) ?>"><?= icon('eye', 18) ?> Infografías</a>
    <a href="<?= h(url('visual/diario')) ?>"><?= icon('calendar', 18) ?> Mi diario</a>
    <?php
    $open = false;
    foreach (items() as $it) {
        if ($it['kind'] === 'parte') {
            if ($open) echo '</ul></details>';
            [$col] = part_theme($it['slug']);
            $isOpen = $current && ($current['part'] === $it['slug']);
            echo '<details class="side-part" style="--pc:' . $col . '"' . ($isOpen ? ' open' : '') . '><summary><span class="dot"></span>' . h(nice_part_title($it)) . '</summary><ul>';
            echo '<li><a href="' . h(item_url($it)) . '"><em>Presentación</em></a></li>';
            $open = true;
            continue;
        }
        $cur = $current && $current['file'] === $it['file'];
        if (!$open) { echo '<a href="' . h(item_url($it)) . '">' . icon('book', 18) . ' ' . h($it['title']) . '</a>'; continue; }
        echo '<li><a href="' . h(item_url($it)) . '"' . ($cur ? ' aria-current="page" class="current"' : '') . '>' . h(item_label($it)) . '</a></li>';
    }
    if ($open) echo '</ul></details>';
    ?>
    <a href="<?= h(url('indice')) ?>"><?= icon('list', 18) ?> Índice completo</a>
    <a href="<?= h(url('pagina/sobre-esta-guia')) ?>"><?= icon('shield', 18) ?> Sobre esta guía</a>
    <a href="https://cerebro.smasp.org"><?= icon('brain', 18) ?> Guía hermana: el cerebro</a>
    <a href="<?= h(url('completo')) ?>"><?= icon('print', 18) ?> Versión para imprimir</a>
  </nav>
</aside>
<?php endif; ?>
<main id="main" class="main">
<?php
}

function layout_end(array $opts = []): void {
    $c = config();
    ?>
</main>
</div>
<footer class="foot">
  <p><strong>Aviso:</strong> esta guía es divulgativa y de consulta. No sustituye el diagnóstico ni el tratamiento de un profesional sanitario. Ante una urgencia, llama al 112.</p>
  <p>Una utilidad de <a href="<?= h($c['web_smasp']) ?>">SMASP</a>. Edición de diciembre de 2026. <a href="<?= h(url('pagina/sobre-esta-guia')) ?>">Cómo se elabora y cómo citarla</a>. Guía hermana: <a href="https://cerebro.smasp.org">El cerebro</a>. Sin cookies ni seguimiento.<?php if ($c['contacto']): ?> <a href="mailto:<?= h($c['contacto']) ?>">Contacto y sugerencias</a>.<?php endif; ?></p>
</footer>
<script src="<?= h(url('assets/app.js')) ?>?v=<?= @filemtime(dirname(__DIR__) . '/assets/app.js') ?: 1 ?>" defer></script>
<?php if (!empty($opts['visual'])): ?><script src="<?= h(url('assets/visual.js')) ?>?v=<?= @filemtime(dirname(__DIR__) . '/assets/visual.js') ?: 1 ?>" defer></script><?php endif; ?>
<?php if (!empty($opts['assistant'])): ?>
<script>window.MIGRANA_API = <?= json_encode(url('asistente.php')) ?>;</script>
<?php endif; ?>
</body>
</html>
<?php
}
