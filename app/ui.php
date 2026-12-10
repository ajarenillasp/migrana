<?php
// Elementos visuales: iconos SVG, colores por parte, extractos y tiempo de lectura.
declare(strict_types=1);

// Iconos de trazo (24×24). Se pintan con currentColor.
function icon(string $name, int $size = 24, string $cls = ''): string {
    $p = [
        'snow' => '<path d="M12 2v20M4.9 6l14.2 12M19.1 6 4.9 18"/><path d="m9 4 3 2 3-2M9 20l3-2 3 2M3.5 9.5l3.4.8.6 3.3M20.5 14.5l-3.4-.8-.6-3.3M3.5 14.5l3.4-.8.6-3.3M20.5 9.5l-3.4.8-.6 3.3"/>',
        'moon' => '<path d="M20 14.5A8.5 8.5 0 1 1 9.5 4a7 7 0 0 0 10.5 10.5z"/>',
        'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
        'leaf' => '<path d="M5 19c9 0 14-5 14-15C9 4 4 9 4 15c0 1.5.4 3 1 4z"/><path d="M5 19c3-5 6-8 10-10"/>',
        'hand' => '<path d="M8 13V5.5a1.5 1.5 0 0 1 3 0V11M11 10.5V4a1.5 1.5 0 0 1 3 0v6.5M14 10.5V5.5a1.5 1.5 0 0 1 3 0V13"/><path d="M17 9.5a1.5 1.5 0 0 1 3 0V14a8 8 0 0 1-8 8h-.5A7.5 7.5 0 0 1 5 18.2L3.3 15a1.6 1.6 0 0 1 2.6-1.8L8 15.5"/>',
        'waves' => '<rect x="8" y="6" width="8" height="12" rx="2"/><path d="M5 9a5 5 0 0 0 0 6M19 9a5 5 0 0 1 0 6M2.5 7a9 9 0 0 0 0 10M21.5 7a9 9 0 0 1 0 10"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/><path d="m9 15 2 2 4-4"/>',
        'traffic' => '<rect x="7" y="2" width="10" height="20" rx="3"/><circle cx="12" cy="7" r="1.6"/><circle cx="12" cy="12" r="1.6"/><circle cx="12" cy="17" r="1.6"/>',
        'pill' => '<path d="M10.5 20.5a5 5 0 0 1-7-7l7-7a5 5 0 0 1 7 7z"/><path d="m7 10 7 7"/>',
        'brain' => '<path d="M9 3a3 3 0 0 0-3 3 3 3 0 0 0-2 5 3 3 0 0 0 1 5 3 3 0 0 0 4 4h0a2 2 0 0 0 3-1V5a2 2 0 0 0-3-2z"/><path d="M15 3a3 3 0 0 1 3 3 3 3 0 0 1 2 5 3 3 0 0 1-1 5 3 3 0 0 1-4 4 2 2 0 0 1-3-1"/>',
        'book' => '<path d="M4 4.5A2.5 2.5 0 0 1 6.5 2H20v17H6.5A2.5 2.5 0 0 0 4 21.5z"/><path d="M4 19.5V4.5M20 19v3H6.5"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
        'chat' => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20.5l1.4-4.9A8 8 0 1 1 21 12z"/><path d="M8.5 12h.01M12 12h.01M15.5 12h.01"/>',
        'alert' => '<path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/>',
        'heart' => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8z"/>',
        'drop' => '<path d="M12 2.7C9 7 6 10.3 6 14a6 6 0 0 0 12 0c0-3.7-3-7-6-11.3z"/>',
        'wind' => '<path d="M3 8h11a3 3 0 1 0-3-3M3 12h16a3 3 0 1 1-3 3M3 16h7"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'eye' => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'run' => '<circle cx="14" cy="4.5" r="2"/><path d="m6 21 3-6 3 2v5M8 10l3-3 4 1 2 4h3M11 7l-1 5"/>',
        'apple' => '<path d="M12 7c-1-2-3-3-5-2.5C4 5.3 3 9 4 12.5 5 16.5 8 21 12 19c4 2 7-2.5 8-6.5 1-3.5 0-7.2-3-8C15 4 13 5 12 7z"/><path d="M12 7c0-2 1-4 3-5"/>',
        'shield' => '<path d="M12 22s8-3.5 8-10V5l-8-3-8 3v7c0 6.5 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
        'kit' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2M12 11v5M9.5 13.5h5"/>',
        'flask' => '<path d="M9 3h6M10 3v6L4.5 18.5A2 2 0 0 0 6.2 21.5h11.6a2 2 0 0 0 1.7-3L14 9V3"/><path d="M7 15h10"/>',
        'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 4.5a3.5 3.5 0 0 1 0 7M18 14a6 6 0 0 1 3.5 6"/>',
        'compass' => '<circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5z"/>',
        'stethoscope' => '<path d="M5 3v5a5 5 0 0 0 10 0V3M5 3h2M13 3h2"/><path d="M10 13v2a5 5 0 0 0 10 0v-1"/><circle cx="20" cy="12" r="2"/>',
        'download' => '<path d="M12 3v12M7 10l5 5 5-5M4 20h16"/>',
        'print' => '<path d="M6 9V3h12v6M6 17H4a2 2 0 0 1-2-2v-4a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="7"/>',
        'list' => '<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>',
        'yoga' => '<circle cx="12" cy="4.5" r="2"/><path d="M12 7v6M6 10l6 2 6-2M8 21l4-8 4 8M5 21h14"/>',
    ][$name] ?? '<circle cx="12" cy="12" r="9"/>';
    return '<svg class="ico ' . $cls . '" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p . '</svg>';
}

// Color e icono de cada parte (por número romano en el título)
function part_theme(?string $partSlug): array {
    $themes = [
        'i' => ['#3E6FA8', 'book', 'Entender'], 'ii' => ['#7B5EA7', 'brain', 'Ciencia'], 'iii' => ['#2F7F86', 'stethoscope', 'Clínica'],
        'iv' => ['#3C8D5A', 'pill', 'Tratamiento'], 'v' => ['#B5683A', 'users', 'Poblaciones'], 'vi' => ['#B38A2E', 'sun', 'Vivir'],
        'vii' => ['#C4553D', 'heart', 'Autocuidado'], 'epilogo' => ['#5F6B7A', 'compass', 'Epílogo'], 'anexos' => ['#5F6B7A', 'list', 'Anexos'],
    ];
    if ($partSlug === null) return ['#3E6FA8', 'book', ''];
    if (preg_match('/^parte-([ivx]+)-/', $partSlug, $m)) return $themes[$m[1]] ?? ['#3E6FA8', 'book', ''];
    if (str_contains($partSlug, 'epilogo')) return $themes['epilogo'];
    if (str_contains($partSlug, 'anexos')) return $themes['anexos'];
    return ['#3E6FA8', 'book', ''];
}

// Icono temático por capítulo (para tarjetas)
function chapter_icon(int $n): string {
    $map = [1 => 'eye', 2 => 'brain', 3 => 'book', 4 => 'clock', 5 => 'brain', 6 => 'brain', 7 => 'waves', 8 => 'brain', 9 => 'flask', 10 => 'flask', 11 => 'flask', 12 => 'flask', 13 => 'flask', 14 => 'brain', 15 => 'users', 16 => 'apple', 17 => 'alert', 18 => 'stethoscope', 19 => 'eye', 20 => 'heart', 21 => 'pill', 22 => 'eye', 23 => 'heart', 24 => 'compass', 25 => 'pill', 26 => 'shield', 27 => 'pill', 28 => 'alert', 29 => 'waves', 30 => 'yoga', 31 => 'apple', 32 => 'leaf', 33 => 'users', 34 => 'heart', 35 => 'users', 36 => 'users', 37 => 'moon', 38 => 'sun', 39 => 'list', 40 => 'compass', 41 => 'stethoscope', 42 => 'users', 43 => 'shield', 44 => 'flask', 45 => 'brain', 46 => 'shield', 47 => 'kit', 48 => 'snow', 49 => 'hand', 50 => 'leaf', 51 => 'wind', 52 => 'run', 53 => 'waves', 54 => 'stethoscope', 55 => 'apple', 56 => 'compass', 57 => 'search', 58 => 'sun', 59 => 'calendar', 60 => 'waves', 61 => 'traffic', 62 => 'book'];
    return $map[$n] ?? 'book';
}

// Primer párrafo de texto, recortado (para tarjetas y descripciones)
function excerpt(array $it, int $len = 150): string {
    $md = md_source($it);
    foreach (preg_split('/\n\s*\n/', $md) ?: [] as $para) {
        $p = trim($para);
        if ($p === '' || $p[0] === '#' || $p[0] === '|' || $p[0] === '!' || str_starts_with($p, ':::') || str_starts_with($p, '<')) continue;
        if (str_starts_with($p, '- ') || preg_match('/^\d+\./', $p)) continue;
        $t = trim(preg_replace('/\s+/', ' ', strip_tags(md_plain($p))));
        if (mb_strlen($t) < 40) continue;
        if (mb_strlen($t) <= $len) return $t;
        $cut = mb_substr($t, 0, $len);
        $cut = mb_substr($cut, 0, (int)mb_strrpos($cut, ' '));
        return rtrim($cut, ',;:') . '…';
    }
    return '';
}

function reading_minutes(array $it): int {
    $words = str_word_count(fold(md_plain(md_source($it))));
    return max(1, (int)round($words / 200));
}
