<?php
// Migraña · Guía de referencia — núcleo: configuración, contenidos, conversión a HTML, búsqueda.
declare(strict_types=1);

require_once __DIR__ . '/vendor/Parsedown.php';
require_once __DIR__ . '/vendor/ParsedownExtra.php';

const SITE_TITLE = 'Migraña · Guía de referencia';
const CONTENT_DIR = __DIR__ . '/../content';

// ---------- Configuración ----------
// El archivo de configuración NO va en el repositorio. Se busca, por orden, en:
//   1) la ruta de la variable de entorno MIGRANA_CONFIG
//   2) ../migrana_private/config.php (carpeta hermana, fuera de la web)
//   3) ../private/config.php
//   4) ./config.php (bloqueado por .htaccess)
function config(): array {
    static $c = null;
    if ($c !== null) return $c;
    $defaults = [
        'ai_url' => '', 'ai_key' => '', 'ai_model' => '',
        'ai_max_tokens' => 700, 'ai_timeout' => 55,
        'limite_hora' => 15, 'limite_dia' => 40, 'limite_global_dia' => 400,
        'datos_dir' => '',           // carpeta para contadores (por defecto, junto a la configuración o temporal)
        'web_smasp' => 'https://smasp.org',
        'contacto' => '',
    ];
    $root = dirname(__DIR__);
    $paths = array_filter([getenv('MIGRANA_CONFIG') ?: '', dirname($root) . '/migrana_private/config.php',
        dirname($root) . '/private/config.php', $root . '/config.php']);
    $c = $defaults;
    foreach ($paths as $p) {
        if (is_file($p)) { $loaded = include $p; if (is_array($loaded)) $c = array_merge($defaults, $loaded); $c['_file'] = $p; break; }
    }
    return $c;
}

function ai_configured(): bool {
    $c = config();
    return $c['ai_url'] !== '' && $c['ai_key'] !== '' && $c['ai_model'] !== '';
}

function base_path(): string {
    static $b = null;
    if ($b === null) {
        $b = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    }
    return $b;
}
function url(string $path = ''): string { return base_path() . '/' . ltrim($path, '/'); }
function h(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

// ---------- Contenidos ----------
// Cada archivo de content/ es un capítulo, una parte o una página extra.
// Nombre: NNN-tipo-slug.md  (tipo: cNN = capítulo numerado, parte = separador de parte, extra = página sin número)
function items(): array {
    static $items = null;
    if ($items !== null) return $items;
    $items = [];
    $files = glob(CONTENT_DIR . '/*.md') ?: [];
    sort($files, SORT_STRING);
    $part = null;
    foreach ($files as $f) {
        $base = basename($f, '.md');
        if (!preg_match('/^(\d+)-(parte|extra|c(\d+))-(.+)$/', $base, $m)) continue;
        $raw = (string)file_get_contents($f);
        $title = '';
        if (preg_match('/^# (.+)$/m', $raw, $tm)) $title = trim(preg_replace('/\s*\{[^}]*\}\s*$/', '', $tm[1]));
        $rev = preg_match('/<!--\s*revisado:\s*([0-9-]+)\s*-->/', $raw, $rm) ? $rm[1] : '';
        $kind = $m[2] === 'parte' ? 'parte' : ($m[2] === 'extra' ? 'extra' : 'cap');
        $it = ['file' => $f, 'order' => (int)$m[1], 'kind' => $kind, 'num' => $kind === 'cap' ? (int)$m[3] : 0,
               'slug' => $m[4], 'title' => $title, 'rev' => $rev, 'part' => null];
        if ($kind === 'parte') { $part = $it['slug']; $it['part'] = $part; }
        else $it['part'] = $part;
        $items[] = $it;
    }
    return $items;
}
function part_title_short(string $t): string {
    return preg_replace('/^PARTE\s+([IVX]+)\.\s*/u', 'Parte $1 · ', mb_convert_case(mb_strtolower($t), MB_CASE_TITLE)) ?? $t;
}
function nice_part_title(array $it): string {
    // «PARTE VII. MANUAL PRÁCTICO DE AUTOCUIDADO» → «Parte VII · Manual práctico de autocuidado»
    $t = $it['title'];
    if (preg_match('/^PARTE\s+([IVX]+)\.\s*(.+)$/u', $t, $m)) return 'Parte ' . $m[1] . ' · ' . ucfirst_u(mb_strtolower($m[2]));
    return ucfirst_u(mb_strtolower($t));
}
function ucfirst_u(string $s): string { return mb_strtoupper(mb_substr($s, 0, 1)) . mb_substr($s, 1); }
function find_cap(int $n): ?array { foreach (items() as $it) if ($it['kind'] === 'cap' && $it['num'] === $n) return $it; return null; }
function find_slug(string $slug): ?array { foreach (items() as $it) if ($it['slug'] === $slug) return $it; return null; }
function item_url(array $it): string {
    return match ($it['kind']) {
        'cap' => url('capitulo/' . $it['num']),
        default => url('pagina/' . $it['slug']),
    };
}
function item_label(array $it): string {
    return match ($it['kind']) {
        'cap' => $it['num'] . '. ' . $it['title'],
        'parte' => nice_part_title($it),
        default => $it['title'],
    };
}
function cap_count(): int { $n = 0; foreach (items() as $it) if ($it['kind'] === 'cap') $n = max($n, $it['num']); return $n; }

// ---------- Markdown → HTML ----------
const BOX_CLASSES = ['Recuadro Clave' => 'clave', 'Recuadro Ciencia' => 'ciencia', 'Recuadro Practico' => 'practico',
                     'Recuadro Alerta' => 'alerta', 'Recuadro Chisme' => 'chisme', 'Subtitulo portada' => 'portada'];

function md_source(array $it): string {
    $raw = (string)file_get_contents($it['file']);
    $raw = preg_replace('/\A---\n.*?\n---\n/s', '', $raw);          // YAML (solo en la primera página)
    $raw = preg_replace('/<!--.*?-->/s', '', $raw);                 // comentarios
    $raw = preg_replace('/^# .+$/m', '', $raw, 1);                  // el título se pinta aparte
    return $raw;
}

function md_preprocess(string $md): string {
    $out = [];
    foreach (explode("\n", $md) as $line) {
        if (preg_match('/^:::\s*\{custom-style="([^"]+)"\}\s*$/', $line, $m)) {
            $cls = BOX_CLASSES[$m[1]] ?? 'clave';
            $out[] = ''; $out[] = '<div class="box box-' . $cls . '" markdown="1">'; $out[] = '';
            continue;
        }
        if (preg_match('/^:::\s*$/', $line)) { $out[] = ''; $out[] = '</div>'; $out[] = ''; continue; }
        if (preg_match('/^!\[(.*)\]\((img\/[^)]+)\)(\{[^}]*\})?\s*$/', $line, $m)) {
            $out[] = ''; $out[] = figure_html($m[2], $m[1]); $out[] = '';
            continue;
        }
        $line = preg_replace('/^(#{1,4} .+?)\s*\{[^}]*\}\s*$/', '$1', $line);   // atributos de títulos
        $out[] = $line;
    }
    return implode("\n", $out);
}

function figure_html(string $src, string $caption): string {
    $webp = preg_replace('/\.(png|jpe?g)$/i', '.webp', $src);
    $hasWebp = is_file(dirname(__DIR__) . '/' . $webp);
    $cap = h(strip_tags($caption));
    $img = '<img src="' . h(url($src)) . '" alt="' . $cap . '" loading="lazy">';
    $pic = $hasWebp ? '<picture><source srcset="' . h(url($webp)) . '" type="image/webp">' . $img . '</picture>' : $img;
    return '<figure><a href="' . h(url($src)) . '" target="_blank" rel="noopener">' . $pic . '</a><figcaption>' . $cap . '</figcaption></figure>';
}

function render_item(array $it): array {
    $pd = new ParsedownExtra();
    $html = $pd->text(md_preprocess(md_source($it)));
    $toc = [];
    $n2 = 0;
    $html = preg_replace_callback('/<h([23])>(.*?)<\/h\1>/s', function ($m) use (&$toc, &$n2, $it) {
        $text = trim(strip_tags($m[2]));
        $id = slugify($text);
        $label = $m[2];
        if ($m[1] === '2') {
            $n2++;
            if ($it['kind'] === 'cap') $label = '<span class="secnum">' . $it['num'] . '.' . $n2 . '</span> ' . $m[2];
            $toc[] = ['id' => $id, 'text' => ($it['kind'] === 'cap' ? $it['num'] . '.' . $n2 . ' ' : '') . $text];
        }
        return '<h' . $m[1] . ' id="' . h($id) . '">' . $label . ' <a class="anchor" href="#' . h($id) . '" aria-label="Enlace a esta sección">#</a></h' . $m[1] . '>';
    }, $html) ?? $html;
    $html = postprocess($html);
    return ['html' => $html, 'toc' => $toc];
}

function postprocess(string $html): string {
    // Tablas desplazables en móvil
    $html = preg_replace('/<table>/', '<div class="table-wrap"><table>', $html);
    $html = preg_replace('/<\/table>/', '</table></div>', $html);
    // Distintivos de evidencia y veredictos
    $html = preg_replace_callback('/<strong>(Evidencia(?: global)?:\s*)([^<]+)<\/strong>/u', function ($m) {
        $g = strtolower(substr(trim(strip_tags($m[2])), 0, 1));
        $cls = in_array($g, ['a', 'b', 'c', 'd'], true) ? ' ev-' . $g : '';
        return '<span class="badge badge-ev' . $cls . '" title="Grado de evidencia: A sólida, B moderada, C limitada, D hipótesis">' . h(trim(strip_tags($m[1]))) . ' ' . trim($m[2]) . '</span>';
    }, $html);
    $html = preg_replace_callback('/<strong>(CHISME[^<]*|Dudoso[^<]*|Constatado[^<]*|Prometedor[^<]*)<\/strong>/u', function ($m) {
        $t = $m[1];
        $cls = str_starts_with($t, 'CHISME') ? 'chisme' : (str_starts_with($t, 'Dudoso') ? 'dudoso' : (str_starts_with($t, 'Constatado') ? 'ok' : 'prom'));
        return '<span class="badge badge-' . $cls . '">' . $t . '</span>';
    }, $html);
    return link_chapters($html);
}

// Convierte «capítulo 41» o «capítulos 52 y 56» en enlaces (sin tocar enlaces ni etiquetas existentes)
function link_chapters(string $html): string {
    $max = cap_count();
    $parts = preg_split('/(<[^>]+>)/', $html, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$html];
    $inA = 0; $inH = 0;
    foreach ($parts as $i => $p) {
        if ($p === '') continue;
        if ($p[0] === '<') {
            if (preg_match('/^<a[\s>]/i', $p)) $inA++;
            elseif (preg_match('/^<\/a>/i', $p)) $inA = max(0, $inA - 1);
            elseif (preg_match('/^<h1[\s>]/i', $p)) $inH++;
            elseif (preg_match('/^<\/h1>/i', $p)) $inH = max(0, $inH - 1);
            continue;
        }
        if ($inA || $inH) continue;
        $parts[$i] = preg_replace_callback('/\b(cap[íi]tulos?|cap\.)(\s+)(\d{1,2}(?:\s*(?:,|y|e|a|-)\s*\d{1,2})*)/u', function ($m) use ($max) {
            $nums = preg_replace_callback('/\d{1,2}/', function ($n) use ($max) {
                $v = (int)$n[0];
                return ($v >= 1 && $v <= $max) ? '<a class="xref" href="' . h(url('capitulo/' . $v)) . '">' . $v . '</a>' : $n[0];
            }, $m[3]);
            return $m[1] . $m[2] . $nums;
        }, $p) ?? $p;
    }
    return implode('', $parts);
}

function slugify(string $t): string {
    $t = fold(mb_strtolower($t));
    $t = preg_replace('/[^a-z0-9]+/', '-', $t) ?? $t;
    return trim(substr($t, 0, 60), '-') ?: 's';
}

function fold(string $s): string {
    return strtr($s, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
        'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u', 'Ü' => 'u', 'Ñ' => 'n', 'à' => 'a', 'è' => 'e', 'ò' => 'o', 'ç' => 'c']);
}

// Texto plano de un fragmento markdown (para búsquedas y para el asistente)
function md_plain(string $md): string {
    $t = preg_replace('/^:::.*$/m', '', $md);
    $t = preg_replace('/!\[([^\]]*)\]\([^)]+\)(\{[^}]*\})?/', 'Figura: $1', $t);
    $t = preg_replace('/\[([^\]]+)\]\([^)]+\)/', '$1', $t);
    $t = preg_replace('/\{[^}]*\}/', '', $t);
    $t = preg_replace('/^\|?[-:| ]+\|?$/m', '', $t);
    $t = str_replace(['**', '__', '`'], '', $t);
    $t = preg_replace('/^\s*#{1,6}\s*/m', '', $t);
    $t = preg_replace('/[ \t]*\|[ \t]*/', ' · ', $t);
    $t = preg_replace('/\n{3,}/', "\n\n", $t);
    return trim((string)$t);
}

// ---------- Secciones (búsqueda y asistente) ----------
function sections(): array {
    static $secs = null;
    if ($secs !== null) return $secs;
    $secs = [];
    foreach (items() as $it) {
        if ($it['kind'] === 'parte') continue;
        $md = md_source($it);
        $chunks = preg_split('/^(?=## )/m', $md) ?: [$md];
        $n2 = 0;
        foreach ($chunks as $ch) {
            $title = $it['title'];
            $id = '';
            if (preg_match('/^## (.+)$/m', $ch, $m)) {
                $n2++;
                $sec = trim(preg_replace('/\s*\{[^}]*\}\s*$/', '', $m[1]));
                $title = $sec; $id = slugify($sec);
            }
            $plain = md_plain($ch);
            if (mb_strlen($plain) < 40) continue;
            $secs[] = ['it' => $it, 'sec' => $title, 'id' => $id, 'text' => $plain];
        }
    }
    return $secs;
}

const STOP = ['de','la','que','el','en','y','a','los','del','se','las','por','un','para','con','no','una','su','al','lo','como','mas','pero','sus','le','ya','o','este','si','porque','esta','entre','cuando','muy','sin','sobre','tambien','me','hasta','hay','donde','quien','desde','todo','nos','durante','todos','uno','les','ni','contra','otros','ese','eso','ante','ellos','e','esto','mi','antes','algunos','que','unos','yo','otro','otras','otra','el','tanto','esa','estos','mucho','quienes','nada','muchos','cual','poco','ella','estar','estas','algunas','algo','nosotros','es','son','ser','tengo','tiene','puedo','puede','hacer','hago','debo','sirve','bien','mejor','cosas','como','cuanto','cuantos','cual','cuales','hola','gracias','quiero','saber','algun','alguna','tomar'];

function tokens(string $s): array {
    $s = fold(mb_strtolower($s));
    $s = preg_replace('/[^a-z0-9]+/', ' ', $s) ?? $s;
    $out = [];
    foreach (explode(' ', $s) as $w) {
        if ($w === '' || strlen($w) < 2 || in_array($w, STOP, true)) continue;
        $out[] = stem($w);
    }
    return $out;
}
function stem(string $w): string {
    if (strlen($w) > 5) { $w = preg_replace('/(es|s)$/', '', $w) ?? $w; }
    return strlen($w) > 7 ? substr($w, 0, 7) : $w;
}

// Sinónimos coloquiales → términos del libro
const SYNONYMS = [
    'dolor de cabeza' => 'cefalea migraña', 'jaqueca' => 'migraña', 'pastilla' => 'fármaco medicación', 'pastillas' => 'fármaco medicación',
    'regla' => 'menstruación menstrual', 'periodo' => 'menstruación', 'vitamina b2' => 'riboflavina', 'b2' => 'riboflavina',
    'suplemento' => 'complemento suplementos magnesio riboflavina coenzima', 'suplementos' => 'complementos magnesio riboflavina coenzima', 'complemento' => 'magnesio riboflavina coenzima', 'complementos' => 'magnesio riboflavina coenzima', 'niño' => 'infancia niños pediatra', 'niña' => 'infancia niños',
    'hijo' => 'infancia niños', 'hija' => 'infancia niños', 'embarazada' => 'embarazo', 'lactancia' => 'lactancia', 'dormir' => 'sueño',
    'insomnio' => 'sueño insomnio', 'cuello' => 'cervical cuello', 'nuca' => 'cervical suboccipital', 'hielo' => 'frío',
    'aparato' => 'dispositivo', 'aparatos' => 'dispositivos', 'cafe' => 'cafeína', 'café' => 'cafeína', 'vino' => 'alcohol',
    'chocolate' => 'alimentos chocolate', 'comida' => 'alimentos comidas', 'evitar' => 'desencadenantes prevenir',
    'prevenir' => 'prevención preventivo', 'quitar' => 'aliviar ataque', 'casero' => 'remedios caseros', 'caseros' => 'remedios caseros',
    'natural' => 'plantas complementos', 'naturales' => 'plantas complementos', 'herbolario' => 'plantas complementos',
    'piercing' => 'daith chisme', 'mareo' => 'vértigo vestibular', 'vomitos' => 'náuseas vómitos', 'nauseas' => 'náuseas',
    'luz' => 'fotofobia luz', 'ruido' => 'fonofobia ruido', 'ejercicio' => 'ejercicio deporte', 'yoga' => 'yoga', 'masaje' => 'masaje automasaje',
    'estiramientos' => 'estiramientos cuello', 'triptan' => 'triptanes', 'ibuprofeno' => 'ibuprofeno aine', 'paracetamol' => 'paracetamol',
];

function expand_query(string $q): string {
    $lq = mb_strtolower($q);
    $extra = [];
    foreach (SYNONYMS as $k => $v) if (preg_match('/\b' . preg_quote($k, '/') . '\b/u', $lq)) $extra[] = $v;
    return $q . ' ' . implode(' ', $extra);
}

// Recuperación tipo BM25 sobre secciones
function retrieve(string $q, int $k = 6): array {
    $secs = sections();
    $qt = array_unique(tokens(expand_query($q)));
    if (!$qt) return [];
    $N = count($secs); $df = []; $docs = []; $avg = 0;
    foreach ($secs as $i => $s) {
        $tt = tokens($s['sec'] . ' ' . $s['sec'] . ' ' . $s['sec'] . ' ' . $s['it']['title'] . ' ' . $s['text']);
        $tf = array_count_values($tt);
        $docs[$i] = [$tf, count($tt)];
        $avg += count($tt);
        foreach ($qt as $t) if (isset($tf[$t])) $df[$t] = ($df[$t] ?? 0) + 1;
    }
    $avg = $avg / max(1, $N);
    $scores = [];
    foreach ($docs as $i => [$tf, $len]) {
        $s = 0.0;
        foreach ($qt as $t) {
            if (!isset($tf[$t])) continue;
            $idf = log(1 + ($N - $df[$t] + 0.5) / ($df[$t] + 0.5));
            $s += $idf * ($tf[$t] * 2.2) / ($tf[$t] + 1.2 * (0.25 + 0.75 * $len / $avg));
        }
        if ($s > 0) $scores[$i] = $s;
    }
    arsort($scores);
    $res = [];
    foreach (array_slice($scores, 0, $k, true) as $i => $sc) $res[] = $secs[$i] + ['score' => $sc];
    return $res;
}

// Búsqueda para el buscador: párrafos que contienen todas las palabras
function search(string $q, int $limit = 40): array {
    $words = array_filter(preg_split('/\s+/', fold(mb_strtolower(trim($q)))) ?: [], fn($w) => mb_strlen($w) >= 2);
    if (!$words) return [];
    $res = [];
    foreach (sections() as $s) {
        $plainF = fold(mb_strtolower($s['text'] . ' ' . $s['sec']));
        $hits = 0;
        foreach ($words as $w) { $c = substr_count($plainF, $w); if ($c === 0) { $hits = -1; break; } $hits += $c; }
        if ($hits <= 0) continue;
        $res[] = $s + ['hits' => $hits, 'snippet' => snippet($s['text'], $words)];
    }
    usort($res, fn($a, $b) => $b['hits'] <=> $a['hits']);
    return array_slice($res, 0, $limit);
}

function snippet(string $text, array $words): string {
    $flat = preg_replace('/\s+/', ' ', $text);
    $f = fold(mb_strtolower($flat));
    $pos = mb_strpos($f, $words[0]);
    if ($pos === false) $pos = 0;
    $start = max(0, $pos - 90);
    $snip = mb_substr($flat, $start, 260);
    $out = h(($start > 0 ? '… ' : '') . $snip . ' …');
    foreach ($words as $w) {
        // resaltado insensible a acentos: construir patrón con alternativas de vocales
        $pat = preg_replace_callback('/[aeioun]/', fn($m) => ['a' => '[aá]', 'e' => '[eé]', 'i' => '[ií]', 'o' => '[oó]', 'u' => '[uúü]', 'n' => '[nñ]'][$m[0]], preg_quote($w, '/'));
        $out = preg_replace('/(' . $pat . ')/iu', '<mark>$1</mark>', $out) ?? $out;
    }
    return $out;
}
