<?php
// Plantilla común: cabecera, menú lateral, pie.
declare(strict_types=1);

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
<meta name="theme-color" content="#1F3A5F">
<link rel="icon" href="<?= h(url('assets/favicon.svg')) ?>" type="image/svg+xml">
<link rel="stylesheet" href="<?= h(url('assets/style.css')) ?>?v=<?= $v ?>">
</head>
<body class="<?= $home ? 'home' : '' ?><?= $nosidebar ? ' nosidebar' : '' ?>">
<a class="skip" href="#main">Saltar al contenido</a>
<header class="top">
  <button class="menu-btn" aria-label="Abrir el índice" aria-expanded="false" aria-controls="sidebar">☰</button>
  <a class="brand" href="<?= h(url('')) ?>"><img class="logo" src="<?= h(url('assets/favicon.svg')) ?>" alt="" aria-hidden="true"> Migraña <span class="brand-sub">· Guía de referencia</span></a>
  <form class="top-search" action="<?= h(url('buscar')) ?>" method="get" role="search">
    <input type="search" name="q" placeholder="Buscar en la guía…" aria-label="Buscar en la guía">
  </form>
  <nav class="top-links">
    <?php if (ai_configured()): ?><a class="btn btn-ai btn-sm" href="<?= h(url('asistente')) ?>">Asistente</a><?php endif; ?>
    <a class="smasp" href="<?= h(config()['web_smasp']) ?>" title="Volver a SMASP">SMASP</a>
  </nav>
</header>
<div class="wrap">
<?php if (!$nosidebar): ?>
<aside id="sidebar" class="sidebar" aria-label="Índice de la guía">
  <nav>
    <a class="side-home" href="<?= h(url('')) ?>">Inicio</a>
    <?php
    $open = null;
    foreach (items() as $it) {
        if ($it['kind'] === 'parte') {
            if ($open !== null) echo '</ul></details>';
            $isOpen = $current && ($current['part'] === $it['slug']);
            echo '<details class="side-part"' . ($isOpen ? ' open' : '') . '><summary>' . h(nice_part_title($it)) . '</summary><ul>';
            echo '<li><a href="' . h(item_url($it)) . '" class="side-partlink">Presentación de la parte</a></li>';
            $open = $it['slug'];
            continue;
        }
        if ($open === null) { echo '<ul class="side-top">'; $open = '__top__'; }
        $cur = $current && $current['file'] === $it['file'];
        echo '<li><a href="' . h(item_url($it)) . '"' . ($cur ? ' aria-current="page" class="current"' : '') . '>' . h(item_label($it)) . '</a></li>';
        if ($open === '__top__') { echo '</ul>'; $open = null; }
    }
    if ($open !== null) echo '</ul></details>';
    ?>
    <a class="side-extra" href="<?= h(url('indice')) ?>">Índice completo</a>
    <a class="side-extra" href="<?= h(url('completo')) ?>">Versión para imprimir</a>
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
  <p>Una utilidad de <a href="<?= h($c['web_smasp']) ?>">SMASP</a> · Edición 2026 · Sin cookies ni seguimiento<?php if ($c['contacto']): ?> · <a href="mailto:<?= h($c['contacto']) ?>">Contacto y sugerencias</a><?php endif; ?></p>
</footer>
<script src="<?= h(url('assets/app.js')) ?>?v=<?= @filemtime(dirname(__DIR__) . '/assets/app.js') ?: 1 ?>" defer></script>
<?php if (!empty($opts['assistant'])): ?>
<script>window.MIGRANA_API = <?= json_encode(url('asistente.php')) ?>;</script>
<?php endif; ?>
</body>
</html>
<?php
}
