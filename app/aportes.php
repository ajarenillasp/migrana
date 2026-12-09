<?php
// Aportaciones de lectores: formulario público sin cookies, almacenamiento privado y moderación previa.
declare(strict_types=1);

const AP_TIPOS = [
    'correccion' => 'Corrección',
    'anadido'    => 'Propuesta de añadido',
    'experiencia'=> 'Mi experiencia',
    'pregunta'   => 'Duda o sugerencia',
];
const AP_MAX = 1500;

// ---------- Almacenamiento ----------
function ap_dir(): string {
    static $d = null;
    if ($d !== null) return $d;
    $base = dirname(__DIR__, 2) . '/migrana_private';
    $d = $base . '/aportes';
    if (!is_dir($d)) {
        @mkdir($d, 0750, true);
    }
    // La carpeta privada está dentro de public_html: se bloquea siempre su acceso web.
    foreach ([$base, $d] as $x) {
        if (is_dir($x) && !is_file($x . '/.htaccess')) @file_put_contents($x . '/.htaccess', "Require all denied\n");
        if (is_dir($x) && !is_file($x . '/index.html')) @file_put_contents($x . '/index.html', '');
    }
    return $d;
}
function ap_ready(): bool { return is_dir(ap_dir()) && is_writable(ap_dir()); }

function ap_secret(): string {
    $f = ap_dir() . '/secreto.key';
    if (!is_file($f)) @file_put_contents($f, bin2hex(random_bytes(32)), LOCK_EX);
    return (string)@file_get_contents($f);
}

/** Lee y modifica el archivo de aportaciones con bloqueo exclusivo. */
function ap_update(callable $fn): mixed {
    $f = ap_dir() . '/aportes.json';
    $h = @fopen($f, 'c+');
    if (!$h) return null;
    flock($h, LOCK_EX);
    $raw = stream_get_contents($h);
    $all = $raw ? (json_decode($raw, true) ?: []) : [];
    $res = $fn($all);
    ftruncate($h, 0); rewind($h);
    fwrite($h, json_encode($all, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    fflush($h); flock($h, LOCK_UN); fclose($h);
    return $res;
}
function ap_all(): array {
    $f = ap_dir() . '/aportes.json';
    if (!is_file($f)) return [];
    $h = fopen($f, 'r'); flock($h, LOCK_SH); $raw = stream_get_contents($h); flock($h, LOCK_UN); fclose($h);
    return $raw ? (json_decode($raw, true) ?: []) : [];
}
function ap_published(string $page): array {
    return array_values(array_filter(ap_all(), fn($a) => $a['page'] === $page && $a['estado'] === 'publicada'));
}

// ---------- Páginas válidas ----------
function ap_page_label(string $page): ?string {
    if (preg_match('/^c(\d+)$/', $page, $m)) { $it = find_cap((int)$m[1]); return $it ? 'Capítulo ' . $it['num'] . '. ' . $it['title'] : null; }
    if (preg_match('/^v-([a-z]+)$/', $page, $m)) return isset(VISUALS[$m[1]]) ? 'Infografía: ' . VISUALS[$m[1]][0] : null;
    if (preg_match('/^p-([a-z0-9-]+)$/', $page, $m)) { $it = find_slug($m[1]); return $it ? $it['title'] : null; }
    return null;
}
function ap_page_url(string $page): string {
    if (preg_match('/^c(\d+)$/', $page, $m)) return url('capitulo/' . $m[1]);
    if (preg_match('/^v-([a-z]+)$/', $page, $m)) return url('visual/' . $m[1]);
    if (preg_match('/^p-([a-z0-9-]+)$/', $page, $m)) return url('pagina/' . $m[1]);
    return url('');
}

// ---------- Formulario público ----------
function ap_token(string $page): string {
    $t = (string)time();
    return $t . '.' . hash_hmac('sha256', $t . '|' . $page, ap_secret());
}

function ap_render(string $page): void {
    if (!ap_ready() || ap_page_label($page) === null) return;
    $pub = ap_published($page);
    $st = $_GET['aporte'] ?? '';
    echo '<section class="aportes" id="aportar"><h2>' . icon('users', 26) . ' Aportaciones de lectores</h2>';
    if ($pub) {
        echo '<ol class="ap-list">';
        foreach ($pub as $a) {
            echo '<li><header><span class="ap-tipo ap-' . h($a['tipo']) . '">' . h(AP_TIPOS[$a['tipo']] ?? '') . '</span><strong>' . h($a['alias'] ?: 'Lector anónimo') . '</strong><time>' . h(fecha_es(substr($a['fecha'], 0, 10))) . '</time></header>';
            echo '<p>' . nl2br(h($a['texto'])) . '</p>';
            if (!empty($a['incorporada'])) echo '<p class="ap-inc">' . icon('shield', 15) . ' Incorporada al texto de la guía.</p>';
            if (!empty($a['respuesta'])) echo '<div class="ap-resp"><strong>Respuesta de la guía:</strong> ' . nl2br(h($a['respuesta'])) . '</div>';
            echo '</li>';
        }
        echo '</ol><p class="muted small">Las aportaciones son opiniones y experiencias de lectores, revisadas antes de publicarse. No son consejo médico.</p>';
    } else {
        echo '<p class="muted">Todavía no hay aportaciones publicadas en esta página.</p>';
    }
    if ($st === 'ok') echo '<div class="box box-practico" role="status"><p><strong>Gracias.</strong> Hemos recibido tu aportación. La revisaremos antes de publicarla; si propone una corrección, la comprobaremos con las fuentes.</p></div>';
    elseif ($st !== '') echo '<div class="box box-alerta" role="alert"><p>' . h(match ($st) {
        'corto' => 'El texto es demasiado corto: escribe al menos 20 caracteres.',
        'largo' => 'El texto supera los ' . AP_MAX . ' caracteres.',
        'consent' => 'Marca la casilla de aceptación para poder enviarla.',
        'limite' => 'Has enviado varias aportaciones hoy. Vuelve a intentarlo mañana.',
        'enlaces' => 'Por seguridad, no se admiten más de dos enlaces.',
        default => 'No se ha podido enviar. Vuelve a cargar la página e inténtalo de nuevo.',
    }) . '</p></div>';
    ?>
    <details class="ap-form-wrap"<?= $st !== '' && $st !== 'ok' ? ' open' : '' ?>>
      <summary class="btn"><?= icon('chat', 18) ?> Proponer una corrección, un añadido o contar tu experiencia</summary>
      <form class="ap-form" method="post" action="<?= h(url('aportar')) ?>">
        <input type="hidden" name="page" value="<?= h($page) ?>">
        <input type="hidden" name="tk" value="<?= h(ap_token($page)) ?>">
        <div class="ap-hp" aria-hidden="true"><label>Web <input type="text" name="web" tabindex="-1" autocomplete="off"></label></div>
        <fieldset><legend>Tipo de aportación</legend>
          <?php foreach (AP_TIPOS as $k => $l): ?><label><input type="radio" name="tipo" value="<?= $k ?>"<?= $k === 'anadido' ? ' checked' : '' ?>> <?= h($l) ?></label><?php endforeach; ?>
        </fieldset>
        <label>Tu aportación <span class="muted small">(si es una corrección, indica la fuente si puedes)</span>
          <textarea name="texto" rows="5" minlength="20" maxlength="<?= AP_MAX ?>" required></textarea></label>
        <div class="ap-row">
          <label>Nombre o alias para publicar <span class="muted small">(opcional)</span><input type="text" name="alias" maxlength="40" autocomplete="nickname"></label>
          <label>Correo para responderte <span class="muted small">(opcional, nunca se publica)</span><input type="email" name="email" maxlength="120" autocomplete="email"></label>
        </div>
        <label class="ck"><input type="checkbox" name="consent" value="1" required> Acepto que mi texto y mi alias se publiquen si se aprueban. No incluyo datos de salud que me identifiquen ni datos de otras personas.</label>
        <p class="muted small">Se revisa todo antes de publicar. No se publican datos personales, publicidad ni consejos médicos peligrosos. Tu correo solo se usa para responderte y puedes pedir que se borre tu aportación escribiendo a la guía. No se guardan cookies ni tu dirección IP completa.</p>
        <button class="btn btn-ai" type="submit">Enviar aportación</button>
      </form>
    </details>
    </section>
    <?php
}

function ap_ip_hash(): string {
    return substr(hash_hmac('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . '|' . gmdate('Y-m-d'), ap_secret()), 0, 16);
}

function ap_submit(): void {
    $page = (string)($_POST['page'] ?? '');
    $back = function (string $code) use ($page) {
        $u = ap_page_label($page) !== null ? ap_page_url($page) : url('');
        header('Location: ' . $u . '?aporte=' . $code . '#aportar', true, 303); exit;
    };
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !ap_ready() || ap_page_label($page) === null) $back('error');
    // Trampa para robots: campo oculto relleno o envío demasiado rápido → se descarta sin avisar.
    if (trim((string)($_POST['web'] ?? '')) !== '') $back('ok');
    $tk = explode('.', (string)($_POST['tk'] ?? ''), 2);
    if (count($tk) !== 2 || !hash_equals(hash_hmac('sha256', $tk[0] . '|' . $page, ap_secret()), $tk[1])) $back('error');
    $age = time() - (int)$tk[0];
    if ($age < 4) $back('ok');
    if ($age > 86400) $back('error');
    $texto = trim(preg_replace("/\r\n?/", "\n", strip_tags((string)($_POST['texto'] ?? ''))) ?? '');
    $texto = preg_replace("/\n{3,}/", "\n\n", $texto) ?? $texto;
    if (mb_strlen($texto) < 20) $back('corto');
    if (mb_strlen($texto) > AP_MAX) $back('largo');
    if (preg_match_all('#https?://#i', $texto) > 2) $back('enlaces');
    if (empty($_POST['consent'])) $back('consent');
    $tipo = (string)($_POST['tipo'] ?? '');
    if (!isset(AP_TIPOS[$tipo])) $tipo = 'anadido';
    $alias = mb_substr(trim(strip_tags((string)($_POST['alias'] ?? ''))), 0, 40);
    $email = trim((string)($_POST['email'] ?? ''));
    $email = filter_var($email, FILTER_VALIDATE_EMAIL) ? mb_substr($email, 0, 120) : '';
    $ip = ap_ip_hash();
    $ok = ap_update(function (array &$all) use ($page, $tipo, $texto, $alias, $email, $ip) {
        $hoy = gmdate('Y-m-d');
        $n = count(array_filter($all, fn($a) => ($a['ip'] ?? '') === $ip && str_starts_with($a['fecha'], $hoy)));
        if ($n >= 5) return 'limite';
        $pend = count(array_filter($all, fn($a) => $a['estado'] === 'pendiente'));
        if ($pend >= 500) return 'limite';
        $all[] = ['id' => bin2hex(random_bytes(6)), 'page' => $page, 'tipo' => $tipo, 'texto' => $texto, 'alias' => $alias,
                  'email' => $email, 'fecha' => gmdate('c'), 'estado' => 'pendiente', 'ip' => $ip, 'respuesta' => '', 'incorporada' => false];
        return 'ok';
    });
    if ($ok === 'ok') {
        $to = (string)(config()['aportes_aviso'] ?? '');
        if ($to !== '' && filter_var($to, FILTER_VALIDATE_EMAIL)) {
            @mail($to, 'Nueva aportación en la guía de migraña', "Página: " . ap_page_label($page) . "\nTipo: " . AP_TIPOS[$tipo] . "\n\n" . mb_substr($texto, 0, 600) . "\n\nModera en: https://" . ($_SERVER['HTTP_HOST'] ?? '') . url('admin'), 'Content-Type: text/plain; charset=UTF-8');
        }
    }
    $back($ok ?? 'error');
}

// ---------- Panel de moderación ----------
function ad_file(string $n): string { return ap_dir() . '/' . $n; }

function ad_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_name('migrana_admin');
    session_set_cookie_params(['lifetime' => 0, 'path' => url('admin'), 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'httponly' => true, 'samesite' => 'Strict']);
    session_start();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
}
function ad_csrf_ok(): bool { return isset($_POST['csrf']) && hash_equals($_SESSION['csrf'] ?? '', (string)$_POST['csrf']); }
function ad_csrf(): string { return '<input type="hidden" name="csrf" value="' . h($_SESSION['csrf']) . '">'; }

function ad_throttle(bool $fail = false): bool {
    $f = ad_file('intentos.json');
    $d = is_file($f) ? (json_decode((string)file_get_contents($f), true) ?: []) : [];
    $ip = ap_ip_hash(); $now = time();
    $d = array_filter($d, fn($v) => $now - $v['t'] < 900);
    if ($fail) { $d[$ip] = ['n' => ($d[$ip]['n'] ?? 0) + 1, 't' => $now]; @file_put_contents($f, json_encode($d), LOCK_EX); }
    return ($d[$ip]['n'] ?? 0) >= 5;
}

function page_admin(): void {
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store');
    if (!ap_ready()) { layout_start('Moderación', '', null, false, true); echo '<div class="page"><h1>Moderación</h1><div class="box box-alerta"><p>No se puede crear la carpeta privada <code>migrana_private/aportes</code>. Créala a mano en el servidor junto a la carpeta <code>migrana</code>.</p></div></div>'; layout_end(); return; }
    ad_session();
    $authFile = ad_file('admin.json');
    $msg = '';
    // Primera vez: código de instalación que solo puede leer quien tiene acceso al servidor.
    if (!is_file($authFile)) {
        $codeFile = ad_file('codigo-instalacion.txt');
        if (!is_file($codeFile)) @file_put_contents($codeFile, strtoupper(bin2hex(random_bytes(5))), LOCK_EX);
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ad_csrf_ok()) {
            if (ad_throttle()) $msg = 'Demasiados intentos. Espera 15 minutos.';
            elseif (!hash_equals(trim((string)file_get_contents($codeFile)), strtoupper(trim((string)($_POST['codigo'] ?? ''))))) { ad_throttle(true); $msg = 'El código no es correcto.'; }
            elseif (mb_strlen((string)($_POST['pass'] ?? '')) < 12) $msg = 'La contraseña debe tener al menos 12 caracteres.';
            elseif (($_POST['pass'] ?? '') !== ($_POST['pass2'] ?? '')) $msg = 'Las contraseñas no coinciden.';
            else {
                file_put_contents($authFile, json_encode(['hash' => password_hash((string)$_POST['pass'], PASSWORD_DEFAULT)]), LOCK_EX);
                @unlink($codeFile);
                session_regenerate_id(true); $_SESSION['admin'] = true;
                header('Location: ' . url('admin'), true, 303); exit;
            }
        }
        layout_start('Moderación · Primera configuración', '', null, false, true);
        echo '<div class="page ad"><h1>Configurar la moderación</h1><p>Para crear la contraseña necesitas el código de instalación. Está en el servidor, en el archivo <code>public_html/migrana_private/aportes/codigo-instalacion.txt</code>. Ábrelo desde el Administrador de archivos de Hostinger.</p>';
        if ($msg) echo '<div class="box box-alerta"><p>' . h($msg) . '</p></div>';
        echo '<form method="post" class="ad-login">' . ad_csrf() . '<label>Código de instalación<input name="codigo" required autocomplete="off"></label><label>Nueva contraseña (mínimo 12 caracteres)<input type="password" name="pass" minlength="12" required autocomplete="new-password"></label><label>Repite la contraseña<input type="password" name="pass2" minlength="12" required autocomplete="new-password"></label><button class="btn btn-ai">Guardar contraseña</button></form></div>';
        layout_end(); return;
    }
    $auth = json_decode((string)file_get_contents($authFile), true) ?: [];
    if (isset($_GET['salir'])) { $_SESSION = []; session_destroy(); header('Location: ' . url('admin'), true, 303); exit; }
    if (empty($_SESSION['admin'])) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ad_csrf_ok()) {
            if (ad_throttle()) $msg = 'Demasiados intentos. Espera 15 minutos.';
            elseif (password_verify((string)($_POST['pass'] ?? ''), $auth['hash'] ?? '')) { session_regenerate_id(true); $_SESSION['admin'] = true; header('Location: ' . url('admin'), true, 303); exit; }
            else { ad_throttle(true); $msg = 'Contraseña incorrecta.'; }
        }
        layout_start('Moderación', '', null, false, true);
        echo '<div class="page ad"><h1>Moderación de aportaciones</h1>';
        if ($msg) echo '<div class="box box-alerta"><p>' . h($msg) . '</p></div>';
        echo '<form method="post" class="ad-login">' . ad_csrf() . '<label>Contraseña<input type="password" name="pass" required autocomplete="current-password" autofocus></label><button class="btn btn-ai">Entrar</button></form><p class="muted small">¿Has olvidado la contraseña? Borra el archivo <code>migrana_private/aportes/admin.json</code> en el servidor y vuelve a esta página para crear una nueva.</p></div>';
        layout_end(); return;
    }
    // Acciones
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!ad_csrf_ok()) { http_response_code(400); exit('Solicitud no válida'); }
        $id = (string)($_POST['id'] ?? ''); $act = (string)($_POST['act'] ?? '');
        ap_update(function (array &$all) use ($id, $act) {
            foreach ($all as $k => &$a) {
                if ($a['id'] !== $id) continue;
                match ($act) {
                    'publicar' => $a['estado'] = 'publicada',
                    'rechazar' => $a['estado'] = 'rechazada',
                    'pendiente' => $a['estado'] = 'pendiente',
                    'incorporada' => $a['incorporada'] = empty($a['incorporada']),
                    'responder' => $a['respuesta'] = mb_substr(trim(strip_tags((string)($_POST['respuesta'] ?? ''))), 0, 1000),
                    'borrar' => null,
                    default => null,
                };
                if ($act === 'borrar') unset($all[$k]);
                break;
            }
            $all = array_values($all);
        });
        header('Location: ' . url('admin') . '?ver=' . urlencode((string)($_POST['ver'] ?? 'pendiente')), true, 303); exit;
    }
    $ver = in_array($_GET['ver'] ?? '', ['pendiente', 'publicada', 'rechazada'], true) ? $_GET['ver'] : 'pendiente';
    $all = ap_all();
    $count = fn($e) => count(array_filter($all, fn($a) => $a['estado'] === $e));
    $list = array_reverse(array_values(array_filter($all, fn($a) => $a['estado'] === $ver)));
    layout_start('Moderación', '', null, false, true);
    echo '<div class="page wide ad"><div class="ad-top"><h1>Moderación de aportaciones</h1><a class="btn" href="' . h(url('admin')) . '?salir=1">Salir</a></div><nav class="ad-tabs">';
    foreach (['pendiente' => 'Pendientes', 'publicada' => 'Publicadas', 'rechazada' => 'Rechazadas'] as $k => $l) echo '<a class="chip' . ($k === $ver ? ' on' : '') . '" href="?ver=' . $k . '">' . $l . ' <b>' . $count($k) . '</b></a>';
    echo '</nav><p class="muted small">Antes de publicar: que no haya datos personales ni de salud que identifiquen a nadie, publicidad, insultos ni consejos peligrosos (dejar la medicación, dosis no indicadas, productos milagro). Las correcciones confirmadas con una fuente pásalas al texto de la guía y márcalas como incorporadas.</p>';
    if (!$list) echo '<p class="muted">No hay aportaciones en esta lista.</p>';
    foreach ($list as $a) {
        echo '<article class="ad-item"><header><span class="ap-tipo ap-' . h($a['tipo']) . '">' . h(AP_TIPOS[$a['tipo']] ?? '') . '</span><a href="' . h(ap_page_url($a['page'])) . '#aportar" target="_blank" rel="noopener">' . h(ap_page_label($a['page']) ?? $a['page']) . '</a><time>' . h((new DateTime($a['fecha']))->setTimezone(new DateTimeZone('Europe/Madrid'))->format('d/m/Y H:i')) . '</time></header>';
        echo '<p class="ad-text">' . nl2br(h($a['texto'])) . '</p><p class="muted small">Alias: ' . h($a['alias'] ?: '—') . ($a['email'] ? ' · Correo: <a href="mailto:' . h($a['email']) . '">' . h($a['email']) . '</a>' : '') . ($a['incorporada'] ? ' · <strong>Incorporada</strong>' : '') . '</p>';
        $btn = fn($act, $label, $cls = '') => '<form method="post">' . ad_csrf() . '<input type="hidden" name="id" value="' . h($a['id']) . '"><input type="hidden" name="ver" value="' . $ver . '"><button class="btn ' . $cls . '" name="act" value="' . $act . '">' . $label . '</button></form>';
        echo '<div class="ad-actions">';
        if ($a['estado'] !== 'publicada') echo $btn('publicar', 'Publicar', 'btn-ai');
        if ($a['estado'] !== 'rechazada') echo $btn('rechazar', 'Rechazar');
        if ($a['estado'] !== 'pendiente') echo $btn('pendiente', 'Volver a pendientes');
        echo $btn('incorporada', $a['incorporada'] ? 'Desmarcar incorporada' : 'Marcar incorporada al texto');
        echo '<form method="post" onsubmit="return confirm(\'¿Borrar definitivamente esta aportación?\')">' . ad_csrf() . '<input type="hidden" name="id" value="' . h($a['id']) . '"><input type="hidden" name="ver" value="' . $ver . '"><button class="btn btn-pain" name="act" value="borrar">Borrar</button></form>';
        echo '</div><form method="post" class="ad-resp">' . ad_csrf() . '<input type="hidden" name="id" value="' . h($a['id']) . '"><input type="hidden" name="ver" value="' . $ver . '"><label>Respuesta pública de la guía (opcional)<textarea name="respuesta" rows="2" maxlength="1000">' . h($a['respuesta'] ?? '') . '</textarea></label><button class="btn" name="act" value="responder">Guardar respuesta</button></form></article>';
    }
    echo '</div>';
    layout_end();
}
