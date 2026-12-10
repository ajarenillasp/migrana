<?php
// Infografías interactivas: cada una resume uno o varios capítulos con datos del propio libro.
declare(strict_types=1);

const VISUALS = [
    'fases'           => ['Las cuatro fases del ataque', 'Qué ocurre antes, durante y después del dolor, y qué hacer en cada momento.', 'clock', '#7B5EA7', [4, 6]],
    'mecanismo'       => ['Qué pasa en el cerebro', 'Del hipotálamo al dolor en siete pasos, y dónde actúa cada tratamiento.', 'brain', '#3E6FA8', [6, 7, 8, 9, 14]],
    'desencadenantes' => ['Mapa de desencadenantes', 'Qué factores están demostrados y cuáles son mito. Marca los tuyos.', 'traffic', '#C98A1E', [17, 46]],
    'tratamiento'     => ['Tratamientos de un vistazo', 'La escalera del ataque, los preventivos comparados y lo que se hace en urgencias.', 'pill', '#C4553D', [24, 25, 26, 27, 28]],
    'acupresion'      => ['Mapa de puntos de presión', 'Dónde presionar, cómo y con qué evidencia. Toca cada punto.', 'hand', '#7B5EA7', [49]],
    'complementos'    => ['Complementos comparados', 'Dosis estudiada, evidencia, cuánto tardan y con qué tener cuidado.', 'leaf', '#3C8D5A', [32, 50]],
    'dispositivos'    => ['Dispositivos y tecnología', 'Dónde se colocan, para qué sirven y qué evidencia tienen.', 'waves', '#2F7F86', [29, 53, 60]],
    'alarma'          => ['Señales de alarma', 'Cuándo un dolor de cabeza no es una migraña más.', 'alert', '#C4553D', [18, 28]],
    'cifras'          => ['La migraña en cifras', 'Cuántas personas la tienen y cuánto pesa en la vida diaria.', 'users', '#3E6FA8', [2, 42]],
    'diario'          => ['Mi diario de migraña', 'Anota tus días, cuenta la medicación y detecta el riesgo de uso excesivo. Se guarda solo en tu navegador.', 'calendar', '#2F7F86', [39]],
];

function visual_for_chapter(int $n): array {
    $out = [];
    foreach (VISUALS as $slug => $v) if (in_array($n, $v[4], true)) $out[$slug] = $v;
    return $out;
}

function vx_sources(array $caps): string {
    $l = [];
    foreach ($caps as $n) { $it = find_cap($n); if ($it) $l[] = '<a href="' . h(item_url($it)) . '">' . $n . '. ' . h($it['title']) . '</a>'; }
    return '<p class="vx-src">' . icon('book', 16) . ' Para leer más: ' . implode(' · ', $l) . '</p>';
}

function vx_head(string $slug): void {
    [$t, $d, $ic, $c] = VISUALS[$slug];
    echo '<header class="vx-head" style="--pc:' . $c . '"><nav class="crumbs">' . icon('eye', 18) . '<a href="' . h(url('visual')) . '">Infografías</a></nav>';
    echo '<div class="vx-title"><span class="vx-ico">' . icon($ic, 34) . '</span><div><h1>' . h($t) . '</h1><p>' . h($d) . '</p></div></div></header>';
}

function page_visual_index(): void {
    layout_start('Infografías', 'La guía en imágenes: fases, mecanismo, desencadenantes, tratamientos, puntos de presión, complementos, dispositivos y diario.');
    echo '<div class="page wide"><section class="vx-hero"><picture><source media="(max-width:700px)" srcset="' . h(url('img/visual-hero-movil.webp')) . '" type="image/webp"><source srcset="' . h(url('img/visual-hero.webp')) . '" type="image/webp">'
        . '<img src="' . h(url('img/visual-hero.jpg')) . '" width="1493" height="640" alt="Ilustración: perfil de una cabeza con el cerebro coloreado; desde la parte posterior se expande el aura en zigzag, en tonos dorados, rojos y violetas, y una línea punteada recorre el nervio trigémino. Alrededor flotan iconos de frío, sueño, plantas, masaje, medicación, calendario, dispositivos, agua y semáforo."></picture>'
        . '<div class="vx-hero-text"><h1>La guía en imágenes</h1><p class="lead">Diez infografías que resumen lo esencial del libro. Cada una enlaza con los capítulos donde se explica a fondo.</p></div></section><div class="vx-grid">';
    foreach (VISUALS as $slug => [$t, $d, $ic, $c]) {
        echo '<a class="vx-card" href="' . h(url('visual/' . $slug)) . '" style="--pc:' . $c . '"><span class="vx-ico">' . icon($ic, 28) . '</span><strong>' . h($t) . '</strong><span>' . h($d) . '</span></a>';
    }
    echo '</div></div>';
    layout_end();
}

function page_visual(string $slug): void {
    if (!isset(VISUALS[$slug])) { page_404(); return; }
    layout_start(VISUALS[$slug][0], VISUALS[$slug][1]);
    echo '<div class="vx">';
    vx_head($slug);
    ('vx_' . $slug)();
    echo vx_sources(VISUALS[$slug][4]);
    ap_render('v-' . $slug);
    echo '</div>';
    layout_end(['visual' => $slug]);
}

// ---------------------------------------------------------------- 1. Fases
function vx_fases(): void {
    $ph = [
        ['Pródromo', 'Horas o hasta 2 días antes', 'Entre un tercio y tres cuartas partes de los pacientes lo notan', '#7B5EA7', 'var(--tint-violet)', 'moon',
            ['Cansancio y bostezos', 'Irritabilidad o euforia', 'Antojo de dulce', 'Rigidez de cuello', 'Orinar a menudo', 'Cuesta concentrarse', 'Primera molestia con la luz'],
            'Apúntalo en el diario. Evita sumar desencadenantes ese día, cena a tu hora y duerme a tu hora. Con algunos fármacos se puede tratar ya en esta fase (ensayo de ubrogepant, 2023).'],
        ['Aura', '5-60 minutos por síntoma', 'Aparece en un tercio de las personas con migraña', '#E0A93B', 'var(--tint-amber)', 'eye',
            ['Zigzag luminoso que crece', 'Punto ciego', 'Hormigueo que sube por mano y cara', 'Dificultad para encontrar palabras'],
            'Si conduces, para. Prepara la medicación: el dolor suele empezar durante el aura o en la hora siguiente. Si el aura es nueva, distinta o dura más de una hora, consulta.'],
        ['Cefalea', '4-72 horas sin tratamiento', 'Unilateral en un 60 %; puede cambiar de lado', '#C4553D', 'var(--tint-red)', 'alert',
            ['Dolor pulsátil', 'Empeora al moverse', 'Náuseas, a veces vómitos', 'Molestan la luz y el ruido', 'Molestan los olores', 'Molesta el roce del pelo'],
            'Trata pronto, cuando el dolor aún es leve. Oscuridad, frío en la frente o el cuello y descanso. Revisa a las 2 horas y usa la segunda opción de tu plan si hace falta.'],
        ['Posdromo', 'Horas o 1-2 días', 'La mayoría lo experimenta', '#2F7F86', 'var(--tint-blue)', 'drop',
            ['Agotamiento', 'Niebla mental', 'Sensibilidad residual', 'Dolor al mover la cabeza de golpe', 'A veces, euforia'],
            'Bebe agua, come algo y vuelve a la actividad poco a poco. No es buen día para compensar el trabajo perdido. Anota en el diario cómo te fue.'],
    ];
    // Curva de intensidad del dolor
    echo '<figure class="vx-figure"><svg class="vx-curve" viewBox="0 0 1000 250" role="img" aria-label="Curva de intensidad a lo largo de las cuatro fases: baja en el pródromo, aura sin dolor o con dolor leve, pico en la cefalea y descenso en el posdromo">';
    echo '<defs><linearGradient id="cg" x1="0" x2="1"><stop offset="0" stop-color="#7B5EA7"/><stop offset=".28" stop-color="#E0A93B"/><stop offset=".55" stop-color="#C4553D"/><stop offset="1" stop-color="#2F7F86"/></linearGradient>';
    echo '<linearGradient id="cf" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#C4553D" stop-opacity=".35"/><stop offset="1" stop-color="#C4553D" stop-opacity="0"/></linearGradient></defs>';
    $bands = [[0, 250, '#7B5EA7'], [250, 370, '#E0A93B'], [370, 760, '#C4553D'], [760, 1000, '#2F7F86']];
    foreach ($bands as [$a, $b, $c]) echo '<rect x="' . $a . '" y="0" width="' . ($b - $a) . '" height="210" fill="' . $c . '" opacity=".07"/>';
    $p = 'M0,200 C120,196 200,186 250,182 C290,180 330,176 370,168 C430,150 470,60 540,38 C600,22 660,40 700,90 C740,140 760,170 820,182 C880,192 940,196 1000,198';
    echo '<path d="' . $p . ' L1000,210 L0,210Z" fill="url(#cf)"/><path d="' . $p . '" fill="none" stroke="url(#cg)" stroke-width="5" stroke-linecap="round"/>';
    echo '<polyline points="268,128 280,112 292,128 304,112 316,128 328,112 340,128 352,112" fill="none" stroke="#E0A93B" stroke-width="3"/>';
    foreach ([[125, 'Pródromo'], [310, 'Aura'], [565, 'Cefalea'], [880, 'Posdromo']] as [$x, $l]) echo '<text x="' . $x . '" y="236" text-anchor="middle" class="vx-axis">' . $l . '</text>';
    echo '<text x="8" y="18" class="vx-axis small">Intensidad del dolor</text><text x="992" y="18" text-anchor="end" class="vx-axis small">Tiempo · hasta 3 días o más en total</text>';
    echo '</svg><figcaption>Esquema orientativo: no todas las personas tienen las cuatro fases, ni en todos los ataques.</figcaption></figure>';

    echo '<ol class="phases">';
    foreach ($ph as $i => [$t, $dur, $who, $c, $tt, $ic, $sy, $todo]) {
        echo '<li style="--tc:' . $c . ';--tt:' . $tt . '"><div class="ph-top"><span class="step-ico">' . icon($ic, 26) . '</span><div><h2>' . $t . '</h2><span class="dur">' . icon('clock', 15) . ' ' . h($dur) . '</span></div></div>';
        echo '<p class="who">' . h($who) . '</p><ul class="sym">';
        foreach ($sy as $s) echo '<li>' . h($s) . '</li>';
        echo '</ul><div class="todo"><strong>Qué hacer</strong><p>' . h($todo) . '</p></div></li>';
    }
    echo '</ol>';
    echo '<div class="box box-practico"><p><strong>La trampa del pródromo.</strong> El antojo de chocolate suele ser un síntoma del ataque que ya empieza, no su causa. Por eso conviene apuntar los síntomas del pródromo durante unos meses antes de culpar a un alimento.</p></div>';
}

// ---------------------------------------------------------------- 2. Mecanismo
function vx_mecanismo(): void {
    $steps = [
        ['Hipotálamo', 'El reloj interno se desajusta', 'Horas o días antes del dolor, el hipotálamo cambia su actividad. Explica el pródromo, el vínculo con el sueño, las comidas y las hormonas, y por qué la regularidad protege.', ['Rutinas regulares', 'Sueño estable'], '#7B5EA7', 250, 205],
        ['Tronco encefálico', 'Baja el umbral', 'Los centros que filtran las señales sensoriales y controlan el dolor pierden eficacia. El cerebro con migraña procesa los estímulos con más intensidad, sobre todo antes de un ataque.', ['Ejercicio aeróbico', 'Relajación y biofeedback', 'Nerivio'], '#3E6FA8', 285, 290],
        ['Corteza', 'La onda del aura', 'En un tercio de las personas, una onda de actividad seguida de silencio eléctrico recorre la corteza a 2-6 mm por minuto: es la depresión cortical propagada, la base del aura.', ['Estimulación magnética (sTMS)', 'Topiramato'], '#E0A93B', 470, 150],
        ['Nervio trigémino', 'Se activan las fibras del dolor', 'Las fibras del trigémino que rodean los vasos de las meninges se activan, por la onda cortical o por otros mecanismos aún en estudio.', ['Triptanes', 'Ditanes', 'Cefaly', 'Bloqueo occipital'], '#C98A1E', 165, 120],
        ['CGRP', 'Se liberan mensajeros', 'Las terminaciones liberan CGRP y otros neuropéptidos, como el PACAP. Dilatan los vasos y crean una inflamación local estéril que alimenta el dolor.', ['Gepantes', 'Anticuerpos anti-CGRP', 'Anti-PACAP en ensayo'], '#C4553D', 120, 175],
        ['Tálamo y corteza', 'El dolor se hace consciente', 'La señal sube por el tronco y el tálamo hasta la corteza, que la percibe como dolor pulsátil junto con náuseas y molestia ante la luz, el ruido y los olores.', ['AINE y paracetamol', 'Antieméticos'], '#2F7F86', 350, 210],
        ['Sensibilización', 'El sistema se queda encendido', 'Si el ataque se prolonga, las neuronas centrales se sensibilizan: aparece la alodinia (molesta el roce del pelo) y los fármacos funcionan peor. Por eso conviene tratar pronto.', ['Tratar al inicio', 'Evitar el uso excesivo de analgésicos'], '#5F6B7A', 320, 330],
    ];
    echo '<div class="mech">';
    echo '<figure class="vx-figure mech-fig"><svg viewBox="0 0 560 420" role="img" aria-label="Esquema del cerebro visto de lado con los siete puntos del mecanismo de la migraña">';
    echo '<path class="brain-o" d="M110,230 C80,150 140,70 240,55 C330,40 430,60 480,120 C520,170 515,240 470,275 C440,300 400,300 370,292 C350,300 330,305 310,300 C270,300 240,290 215,285 C170,285 125,270 110,230Z"/>';
    echo '<path class="brain-g" d="M170,120 C210,100 250,130 290,105 M300,80 C330,110 370,95 410,115 M180,190 C220,170 260,200 300,175 M330,160 C370,190 410,160 450,190 M230,240 C270,225 300,250 340,232 M380,235 C410,250 440,235 465,245"/>';
    echo '<path class="brain-s" d="M300,295 C298,330 292,365 285,405 L320,405 C322,370 330,335 340,300Z"/>';
    echo '<path class="brain-c" d="M380,290 C410,320 460,320 485,290 C470,270 420,272 380,290Z"/>';
    echo '<path class="trig" d="M290,300 C240,300 180,250 165,200 C155,170 150,140 160,115"/>';
    echo '<path class="vessel" d="M90,150 C110,110 140,90 175,85"/>';
    echo '<path class="dcp" d="M440,120 C470,140 480,170 478,200" />';
    foreach ($steps as $i => $s) {
        [$x, $y] = [$s[5], $s[6]];
        echo '<g class="hot" data-step="' . $i . '" tabindex="0" role="button" aria-label="Paso ' . ($i + 1) . ': ' . h($s[0]) . '"><circle cx="' . $x . '" cy="' . $y . '" r="17" fill="' . $s[4] . '"/><text x="' . $x . '" y="' . ($y + 6) . '" text-anchor="middle">' . ($i + 1) . '</text></g>';
    }
    echo '<text x="18" y="200" class="vx-axis small">meninges y vasos</text><text x="326" y="400" class="vx-axis small">tronco</text><text x="470" y="320" class="vx-axis small">cerebelo</text>';
    echo '</svg><figcaption>Esquema simplificado. Toca un número para ver ese paso.</figcaption></figure>';
    echo '<ol class="mech-steps">';
    foreach ($steps as $i => [$where, $t, $d, $tx, $c]) {
        echo '<li id="paso-' . $i . '" style="--tc:' . $c . '"><span class="n">' . ($i + 1) . '</span><div><small>' . h($where) . '</small><h2>' . h($t) . '</h2><p>' . h($d) . '</p><div class="tx">';
        foreach ($tx as $x) echo '<span>' . icon('shield', 14) . h($x) . '</span>';
        echo '</div></div></li>';
    }
    echo '</ol></div>';
    echo '<div class="box box-ciencia"><p><strong>Lo que aún no se sabe.</strong> Cómo arranca exactamente un ataque sin aura, y por qué la onda cortical activa el trigémino solo en algunas personas, siguen siendo preguntas abiertas. El esquema resume el modelo con más apoyo hoy, no una explicación cerrada.</p></div>';
}

// ---------------------------------------------------------------- 3. Desencadenantes
function vx_desencadenantes(): void {
    $lv = ['solido' => ['Sólido', '#3C8D5A'], 'probable' => ['Probable', '#2F7F86'], 'discutido' => ['Discutido', '#C98A1E'], 'mito' => ['Casi siempre mito', '#C4553D']];
    $cats = ['ritmo' => ['Ritmos', 'clock'], 'hormonas' => ['Hormonas', 'heart'], 'comida' => ['Comida y bebida', 'apple'], 'entorno' => ['Entorno', 'eye'], 'mente' => ['Mente y cuerpo', 'wind'], 'farmacos' => ['Medicación', 'pill']];
    $T = [
        ['Bajada del estrés', 'mente', 'probable', 'El riesgo sube cuando el estrés cede: fines de semana, vacaciones.', 'Bajar el ritmo poco a poco; mantener horarios en vacaciones.'],
        ['Estrés mantenido', 'mente', 'probable', 'El desencadenante más citado.', 'Relajación diaria, pausas, ejercicio.'],
        ['Ciclo menstrual', 'hormonas', 'solido', 'El mejor demostrado en mujeres: la caída de estrógenos antes de la regla.', 'Calendario de riesgo; miniprofilaxis con tu médico.'],
        ['Anticonceptivos con estrógenos (con aura)', 'hormonas', 'solido', 'No desencadena, pero sube el riesgo vascular si hay aura.', 'Con aura, evitar los combinados con estrógenos.'],
        ['Saltarse comidas', 'comida', 'probable', 'Más de la mitad lo refiere; coherente con la hipótesis energética.', 'Desayunar siempre; tentempié a media mañana.'],
        ['Retirada de cafeína', 'comida', 'solido', 'La retirada brusca da cefalea, por ejemplo el café tardío del fin de semana.', 'Cafeína regular, menos de unos 200 mg al día.'],
        ['Mucha cafeína', 'comida', 'probable', 'El consumo alto favorece la cefalea y la cronificación.', 'Dos cafés al día como máximo, a la misma hora.'],
        ['Alcohol, sobre todo vino tinto', 'comida', 'probable', 'Cualquier bebida puede actuar; muchos toleran poca cantidad.', 'Poca cantidad, con comida y agua, en días tranquilos.'],
        ['Deshidratación', 'comida', 'probable', 'Plausible y frecuente; un ensayo pequeño mejoró la calidad de vida.', 'Agua a lo largo del día, más con calor o ejercicio.'],
        ['Chocolate', 'comida', 'mito', 'El antojo suele ser parte del pródromo, no la causa.', 'Comprueba con el diario antes de eliminarlo.'],
        ['Quesos curados y embutidos', 'comida', 'discutido', 'Pocos pacientes los señalan; las pruebas controladas no lo confirman.', 'Solo evitarlos si el diario lo muestra una y otra vez.'],
        ['Glutamato y aspartamo', 'comida', 'discutido', 'Las pruebas de provocación dan resultados inconsistentes.', 'Sin dietas de eliminación amplias.'],
        ['Dormir poco', 'ritmo', 'probable', 'El cambio de horario pesa más que las horas.', 'Misma hora de acostarse y levantarse, también el fin de semana.'],
        ['Dormir de más', 'ritmo', 'probable', 'La «resaca» de sueño del domingo.', 'No alargar más de una hora la mañana del fin de semana.'],
        ['Viajes y cambios de huso', 'ritmo', 'probable', 'Suma desajuste de sueño, comidas y estrés.', 'Adelantar el horario unos días; llevar el botiquín.'],
        ['Luz intensa o parpadeante', 'entorno', 'probable', 'La sensibilidad aumenta los días previos al ataque.', 'Gafas de sol, pantallas sin parpadeo, pausas.'],
        ['Olores fuertes', 'entorno', 'probable', 'Perfume, humo, disolventes.', 'Ventilar; pedir un entorno sin perfume en el trabajo.'],
        ['Ruido', 'entorno', 'probable', 'Molesta durante el ataque y puede precipitarlo.', 'Tapones o cascos con cancelación de ruido.'],
        ['Cambios de tiempo', 'entorno', 'discutido', 'Solo un subgrupo muestra una relación constante; mecanismo desconocido.', 'Usar el diario para saber si eres de ese grupo.'],
        ['Ejercicio intenso sin entrenar', 'mente', 'probable', 'El esfuerzo brusco puede desencadenar; el ejercicio regular previene.', 'Calentar y progresar despacio; hidratarse.'],
        ['Abuso de analgésicos', 'farmacos', 'solido', 'No desencadena un ataque, pero cronifica: 10 o más días al mes con triptanes, 15 o más con analgésicos simples.', 'Contar los días en el diario; hablar de prevención.'],
    ];
    echo '<div class="trg-legend">';
    foreach ($lv as $k => [$l, $c]) echo '<span style="--sc:' . $c . '"><i></i>' . $l . '</span>';
    echo '</div><div class="trg-filter" role="toolbar" aria-label="Filtrar por tipo"><button class="chip on" data-cat="">Todos</button>';
    foreach ($cats as $k => [$l, $ic]) echo '<button class="chip" data-cat="' . $k . '">' . icon($ic, 16) . h($l) . '</button>';
    echo '<button class="chip" data-cat="mine">' . icon('heart', 16) . 'Los míos <b class="mine-n">0</b></button></div>';
    echo '<div class="trg-grid">';
    foreach ($T as $i => [$t, $cat, $lev, $why, $how]) {
        [$ll, $lc] = $lv[$lev];
        echo '<article class="trg" data-cat="' . $cat . '" data-id="t' . $i . '" style="--sc:' . $lc . '"><header><span class="tc">' . icon($cats[$cat][1], 20) . '</span><span class="lvl">' . $ll . '</span></header>';
        echo '<h3>' . h($t) . '</h3><p>' . h($why) . '</p><p class="how">' . icon('shield', 15) . h($how) . '</p>';
        echo '<label class="mine"><input type="checkbox"> Me afecta</label></article>';
    }
    echo '</div>';
    echo '<div class="box box-practico"><p><strong>Cómo usar esta lista.</strong> Un desencadenante rara vez actúa solo: suelen sumarse varios el mismo día hasta superar tu umbral. Busca patrones en las 24-48 horas previas a cada ataque durante dos o tres meses, y prioriza la regularidad de sueño, comidas, cafeína y actividad antes que las dietas de eliminación.</p></div>';
}

// ---------------------------------------------------------------- 4. Tratamiento
function vx_tratamiento(): void {
    echo '<h2 class="vx-h2">Durante el ataque: la escalera</h2><div class="ladder">';
    $L = [
        ['Ataque leve o moderado', '#3C8D5A', 'var(--tint-green)', 'AINE o paracetamol', ['Ibuprofeno 400-600 mg', 'Naproxeno 550 mg', 'Dexketoprofeno 25 mg', 'Aspirina 1.000 mg', 'Con náuseas: metoclopramida o domperidona']],
        ['Moderado o intenso', '#C98A1E', 'var(--tint-amber)', 'Triptán, solo o con AINE', ['Sumatriptán, rizatriptán, zolmitriptán, eletriptán, almotriptán…', 'Nasal o subcutáneo si hay vómitos', 'Si uno no funciona en 3 ataques, probar otro']],
        ['Si los triptanes fallan o están contraindicados', '#7B5EA7', 'var(--tint-violet)', 'Gepantes o ditanes', ['Rimegepant, atogepant (UE)', 'Útiles con riesgo vascular', 'Lasmiditán: eficaz pero da mareo; no conducir en 8 h']],
        ['Urgencias', '#C4553D', 'var(--tint-red)', 'Tratamiento intravenoso', ['Proclorperazina IV (nivel A)', 'Bloqueo del nervio occipital (nivel A)', 'Dexketoprofeno o ketorolaco IV (nivel B)', 'Dexametasona: menos recaídas', 'Opioides: no (hidromorfona, nivel A en contra)']],
    ];
    foreach ($L as $i => [$t, $c, $tt, $what, $li]) {
        echo '<div class="rung" style="--tc:' . $c . ';--tt:' . $tt . ';--i:' . $i . '"><small>' . h($t) . '</small><strong>' . h($what) . '</strong><ul>';
        foreach ($li as $x) echo '<li>' . h($x) . '</li>';
        echo '</ul></div>';
    }
    echo '</div>';
    echo '<div class="limits"><div style="--tc:#C98A1E"><b>10</b><span>días al mes, como máximo, con triptanes, ergóticos o combinados</span></div><div style="--tc:#C4553D"><b>15</b><span>días al mes, como máximo, con analgésicos simples o AINE</span></div><div style="--tc:#2F7F86"><b>2 h</b><span>es el momento de valorar si el tratamiento ha funcionado</span></div></div>';

    echo '<h2 class="vx-h2">Para prevenir: los preventivos comparados</h2>';
    echo '<p class="lead small"><span class="cf cf2"></span> recomendado · — no recomendado o sin datos. La columna «Respaldo» indica de dónde sale la recomendación: la guía estadounidense AAN/AHS de 2026 o las guías europeas, que siguen los neurólogos en España.</p>';
    $P = [
        ['Anticuerpos anti-CGRP', 'Erenumab, fremanezumab, galcanezumab, eptinezumab', 'Inyección mensual o trimestral', 'drop', 1, 1, 'AAN/AHS 2026 y europeas', 'Bien tolerados. En España, financiados con 8 o más días al mes y 3 fracasos previos.'],
        ['Atogepant', 'Gepante oral', 'Pastilla diaria', 'pill', 1, 1, 'AAN/AHS 2026 y europeas', 'Náuseas y estreñimiento. Mismos criterios de financiación.'],
        ['Toxina botulínica', 'OnabotulinumtoxinA', '31-39 inyecciones cada 12 semanas', 'drop', 0, 1, 'AAN/AHS 2026 y europeas', 'Solo migraña crónica. Valorar a las 24 semanas.'],
        ['Topiramato', 'Antiepiléptico', 'Pastilla diaria', 'pill', 1, 1, 'AAN/AHS 2026 y europeas', 'Hormigueos, lentitud mental, pérdida de peso. Evitar si puede haber embarazo.'],
        ['Propranolol', 'Betabloqueante', 'Pastilla diaria', 'pill', 1, 0, 'AAN/AHS 2026 y europeas', 'Cansancio, frío en las manos. No con asma.'],
        ['Valproato', 'Antiepiléptico', 'Pastilla diaria', 'pill', 1, 1, 'AAN/AHS 2026 y europeas', 'Evitar en mujeres que pueden quedarse embarazadas.'],
        ['Amitriptilina', 'Antidepresivo a dosis bajas', 'Pastilla nocturna', 'pill', 1, 0, 'Guías europeas', 'Útil si además hay insomnio, dolor cervical o fibromialgia. Sueño, boca seca.'],
        ['Flunarizina', 'Antagonista del calcio', 'Pastilla nocturna', 'pill', 1, 0, 'Guías europeas', 'Muy usada en España. Sueño, aumento de peso; limitar la duración.'],
        ['Candesartán', 'Antihipertensivo', 'Pastilla diaria', 'pill', 1, 0, 'Guías europeas', 'Útil si hay hipertensión. Contraindicado en el embarazo.'],
        ['Rimegepant', 'Gepante oral', 'Cada 48 horas', 'pill', 1, 0, 'Aprobado en la UE (2022)', 'Sirve también para el ataque. No figura en la guía AAN/AHS.'],
    ];
    $dot = fn(int $v) => $v ? '<span class="cf cf2" title="Recomendado"></span>' : '<span class="cf cf0">—</span>';
    echo '<div class="table-wrap"><table class="prev-t"><thead><tr><th>Tratamiento</th><th>Cómo se toma</th><th>Episódica</th><th>Crónica</th><th>Respaldo</th><th>A tener en cuenta</th></tr></thead><tbody>';
    foreach ($P as [$n, $k, $how, $ic, $e, $c, $src, $note]) echo '<tr><td><strong>' . h($n) . '</strong><small>' . h($k) . '</small></td><td>' . icon($ic, 16) . ' ' . h($how) . '</td><td class="c">' . $dot($e) . '</td><td class="c">' . $dot($c) . '</td><td><small>' . h($src) . '</small></td><td>' . h($note) . '</td></tr>';
    echo '</tbody></table></div>';
    echo '<div class="box box-clave"><p><strong>Cuándo plantear un preventivo.</strong> A partir de 4 días de migraña al mes, o antes si los ataques son muy incapacitantes, si el tratamiento del ataque no funciona o si se usa demasiados días. Se valora la respuesta tras 8-12 semanas a dosis adecuada (24 semanas con la toxina botulínica); se considera buena si reduce los días de migraña a la mitad, o en un 30 % en la migraña crónica.</p></div>';
}

// ---------------------------------------------------------------- 5. Acupresión
function vx_acupresion(): void {
    $pts = [
        'pc6' => ['PC6 · Neiguan', 'Cara interna del antebrazo, tres dedos por encima del pliegue de la muñeca, entre los dos tendones centrales.', 'Náuseas', 'C', 'Ninguna relevante. Existen muñequeras de presión en farmacias.', '#3C8D5A'],
        'li4' => ['LI4 · Hegu', 'Dorso de la mano, en lo más alto del músculo que se abulta al juntar pulgar e índice.', 'Dolor de cabeza en general', 'C-D', 'No en el embarazo.', '#C98A1E'],
        'gb20' => ['GB20 · Fengchi', 'Huecos bajo la base del cráneo, a ambos lados de los músculos de la nuca.', 'Dolor con componente cervical', 'D', 'Presión suave.', '#7B5EA7'],
        'gb21' => ['GB21 · Jianjing', 'Lo más alto del trapecio, a mitad de camino entre cuello y hombro.', 'Tensión de hombros', 'D', 'No en el embarazo.', '#7B5EA7'],
        'taiyang' => ['Taiyang', 'Sienes, en la depresión detrás del extremo de la ceja.', 'Dolor en las sienes', 'D', 'Suave; evitar si molesta el roce (alodinia).', '#3E6FA8'],
        'yintang' => ['Yintang', 'Entrecejo.', 'Relajación, dolor frontal', 'D', 'Suave.', '#3E6FA8'],
    ];
    $dot = function (string $id, float $x, float $y) use ($pts) {
        return '<g class="pt" data-pt="' . $id . '" tabindex="0" role="button" aria-label="' . h($pts[$id][0]) . '"><circle class="halo" cx="' . $x . '" cy="' . $y . '" r="15" fill="' . $pts[$id][5] . '"/><circle cx="' . $x . '" cy="' . $y . '" r="7" fill="' . $pts[$id][5] . '"/></g>';
    };
    echo '<div class="acu"><div class="acu-panels">';
    // Cara
    echo '<figure><svg viewBox="0 0 200 230" role="img" aria-label="Cara de frente"><ellipse class="body" cx="100" cy="112" rx="66" ry="88"/><path class="line" d="M62,92 Q78,84 92,92 M108,92 Q122,84 138,92 M72,112 Q80,107 88,112 M112,112 Q120,107 128,112 M100,118 L96,146 L104,146 M84,170 Q100,180 116,170"/>' . $dot('yintang', 100, 92) . $dot('taiyang', 44, 100) . $dot('taiyang', 156, 100) . '</svg><figcaption>Cara</figcaption></figure>';
    // Nuca
    echo '<figure><svg viewBox="0 0 220 230" role="img" aria-label="Cabeza y hombros por detrás"><ellipse class="body" cx="110" cy="80" rx="58" ry="66"/><path class="body" d="M84,138 L82,165 C40,170 12,185 8,228 L212,228 C208,185 180,170 138,165 L136,138Z"/><path class="line" d="M98,140 L96,170 M122,140 L124,170"/>' . $dot('gb20', 88, 136) . $dot('gb20', 132, 136) . $dot('gb21', 52, 180) . $dot('gb21', 168, 180) . '</svg><figcaption>Nuca y hombros</figcaption></figure>';
    // Mano
    echo '<figure><svg viewBox="0 0 200 230" role="img" aria-label="Dorso de la mano"><path class="body" d="M70,228 L66,150 C50,130 26,110 22,92 C20,82 32,78 40,86 L72,118 L74,40 C74,30 88,30 88,40 L90,104 L94,26 C94,16 108,16 108,26 L110,104 L116,34 C116,24 130,24 130,34 L130,108 L138,52 C138,42 152,42 152,52 L150,150 L146,228Z"/>' . $dot('li4', 78, 132) . '</svg><figcaption>Dorso de la mano</figcaption></figure>';
    // Antebrazo
    echo '<figure><svg viewBox="0 0 200 230" role="img" aria-label="Cara interna del antebrazo"><path class="body" d="M64,228 L70,60 C70,40 130,40 130,60 L136,228Z"/><path class="line" d="M72,70 Q100,78 128,70 M92,80 L92,200 M108,80 L108,200"/>' . $dot('pc6', 100, 118) . '<text x="140" y="74" class="vx-axis small">muñeca</text></svg><figcaption>Antebrazo, cara interna</figcaption></figure>';
    echo '</div><div class="acu-cards">';
    foreach ($pts as $id => [$t, $where, $for, $ev, $care, $c]) {
        echo '<article class="acu-card" id="pt-' . $id . '" style="--tc:' . $c . '"><header><h3>' . h($t) . '</h3><span class="badge badge-ev ev-' . strtolower($ev[0]) . '">Evidencia ' . h($ev) . '</span></header>';
        echo '<p><strong>Dónde:</strong> ' . h($where) . '</p><p><strong>Para qué:</strong> ' . h($for) . '</p><p class="care">' . icon('alert', 15) . ' ' . h($care) . '</p></article>';
    }
    echo '</div></div>';
    echo '<div class="tech"><div>' . icon('hand', 26) . '<strong>1. Localiza</strong><span>El punto suele notarse algo más sensible.</span></div><div>' . icon('clock', 26) . '<strong>2. Presiona 1-2 min</strong><span>Con la yema del pulgar, presión firme o pequeños círculos.</span></div><div>' . icon('wind', 26) . '<strong>3. Respira despacio</strong><span>Inspira en 4 segundos y espira en 6.</span></div><div>' . icon('alert', 26) . '<strong>4. Si duele más, para</strong><span>Repite en el otro lado; varias veces al día.</span></div></div>';
    echo '<div class="box box-ciencia"><p><strong>Qué dice la ciencia.</strong> La medicina tradicional china explica la acupresión con «meridianos» y «energía», conceptos sin respaldo científico. Lo que se ha medido en ensayos es su efecto: el dato más sólido es el del punto PC6 para la náusea; para el dolor, los estudios son pequeños.</p></div>';
}

// ---------------------------------------------------------------- 6. Complementos
function vx_complementos(): void {
    $S = [
        ['Magnesio', 'B', '400-600 mg/día de magnesio elemental', 12, 'Prevención', 'Diarrea. Cuidado con insuficiencia renal. Separar 2-4 h de quinolonas, tetraciclinas, levotiroxina.', 'Mira «magnesio elemental» en la etiqueta: «citrato de magnesio 500 mg» aporta mucho menos.'],
        ['Riboflavina (B2)', 'B', '400 mg/día', 12, 'Prevención', 'Orina amarillo intenso, sin importancia.', 'Un multivitamínico lleva 1,4 mg: no sirve.'],
        ['Coenzima Q10', 'C', '100 mg tres veces al día (o 150-300 mg/día)', 12, 'Prevención', 'Puede reducir el efecto de la warfarina.', 'Mejor con comida grasa.'],
        ['Matricaria', 'B', 'Extracto con partenolida, según producto', 8, 'Prevención', 'Contraindicada en el embarazo. Más sangrado con anticoagulantes. Retirar poco a poco.', 'Efecto modesto.'],
        ['Melatonina', 'C', '3 mg por la noche', 8, 'Prevención', 'Somnolencia matutina; sedantes; fluvoxamina.', 'En España, los complementos llevan menos de 2 mg.'],
        ['Vitamina D', 'C', '1.000-2.000 UI/día', 12, 'Si hay déficit', 'Dosis altas solo con análisis.', 'Solo si un análisis muestra déficit o hay poca exposición al sol.'],
        ['Jengibre', 'C', '250-500 mg de polvo de raíz', 0, 'En el ataque', 'Acidez; precaución con anticoagulantes.', 'Ayuda con la náusea.'],
        ['Petasita', 'Chisme', '—', 0, 'Nunca', 'Casos de daño hepático grave.', 'No usar ningún producto que la contenga.'],
    ];
    echo '<div class="pyr"><div style="--w:40%;--c:#3C8D5A"><b>1</b> Lo que tiene ensayos: magnesio y riboflavina</div><div style="--w:60%;--c:#2F7F86"><b>2</b> Coenzima Q10 y matricaria</div><div style="--w:80%;--c:#C98A1E"><b>3</b> Según tu caso: vitamina D si hay déficit, melatonina si duermes mal</div><div style="--w:100%;--c:#C4553D"><b>4</b> Nunca: petasita ni productos sin composición clara</div></div>';
    echo '<div class="sup-list">';
    foreach ($S as [$n, $ev, $dose, $weeks, $use, $care, $tip]) {
        $cls = $ev === 'Chisme' ? 'ev-chisme' : 'ev-' . strtolower($ev[0]);
        echo '<article class="sup"><header><h3>' . h($n) . '</h3><span class="badge badge-ev ' . $cls . '">' . ($ev === 'Chisme' ? 'Chisme' : 'Evidencia ' . h($ev)) . '</span><span class="use">' . h($use) . '</span></header>';
        echo '<div class="sup-row"><div><small>Dosis estudiada</small><strong>' . h($dose) . '</strong></div>';
        if ($weeks) {
            echo '<div class="weeksbar"><small>Tarda en notarse</small><div class="wb"><span style="width:' . round($weeks / 12 * 100) . '%"></span></div><em>hasta ' . $weeks . ' semanas · probar al menos 3 meses</em></div>';
        } else echo '<div class="weeksbar"><small>Tarda en notarse</small><em>' . ($ev === 'Chisme' ? 'No procede' : 'Se toma en el momento') . '</em></div>';
        echo '</div><p class="care">' . icon('alert', 15) . ' ' . h($care) . '</p><p class="tip">' . icon('shield', 15) . ' ' . h($tip) . '</p></article>';
    }
    echo '</div>';
    echo '<div class="box box-practico"><p><strong>Protocolo de prueba de 12 semanas.</strong> Elige un solo complemento cada vez, anota en el diario un mes antes de empezar y compara con el tercer mes. Si no reduces al menos un tercio los días de migraña, déjalo. Consulta antes si estás embarazada, das el pecho, tomas anticoagulantes o tienes una enfermedad renal o hepática.</p></div>';
}

// ---------------------------------------------------------------- 7. Dispositivos
function vx_dispositivos(): void {
    $D = [
        ['Cefaly', 'Frente', 'Estimula el nervio supraorbitario (trigémino)', ['Ataque: 60 min', 'Prevención: 20 min al día'], 'B', 'Sin receta', '38 % redujo a la mitad sus días de migraña frente a 12 % con simulación (PREMICE, 2013).', [100, 52]],
        ['Nerivio', 'Brazo', 'Estimula nervios del brazo que activan el control del dolor del tronco', ['Ataque: 45 min', 'Prevención: cada 2 días'], 'B', 'Con receta', '37 % sin dolor a las 2 horas frente a 18 % con simulación (2019).', [62, 128]],
        ['gammaCore', 'Cuello', 'Estimula el nervio vago desde el cuello', ['Ataque: 2-3 estímulos de 2 min', 'También en cefalea en racimos'], 'B-C', 'Con receta', 'Resultados favorables pero no concluyentes en todos los análisis (PRESTO, PREMIUM II).', [112, 90]],
        ['sTMS (SAVI Dual)', 'Nuca', 'Un pulso magnético que podría frenar la onda del aura', ['Sobre todo migraña con aura'], 'B-C', 'Disponibilidad muy limitada', 'Pensado para interrumpir la depresión cortical propagada.', [100, 34]],
        ['Relivion', 'Frente y nuca', 'Estimula a la vez trigémino y nervios occipitales', ['Ataque'], 'B-C', 'Disponibilidad limitada', 'Autorizado por la FDA en 2021.', [100, 46]],
        ['Gorro o cinta de frío', 'Cabeza y cuello', 'Frío local', ['Ataque: 15-20 min con tela'], 'C', 'Bajo coste', 'Es el remedio casero con más respaldo.', [100, 60]],
        ['Gafas FL-41', 'Ojos', 'Filtran parte de la luz azul-verde', ['Fotofobia, fluorescentes'], 'C-D', 'Bajo coste', 'Útiles para algunas personas con mucha fotofobia.', [100, 58]],
        ['Muñequera de acupresión', 'Muñeca', 'Presión en el punto PC6', ['Náuseas'], 'C', 'Farmacia', 'Las mismas que se usan para el mareo.', [138, 150]],
        ['Lámpara de luz verde', 'Habitación', 'Luz verde de banda estrecha', ['1-2 h al día'], 'D', 'Bajo coste', 'Un estudio piloto con 29 pacientes (2021).', [0, 0]],
    ];
    echo '<div class="dev-grid">';
    foreach ($D as [$n, $where, $what, $use, $ev, $access, $data, $xy]) {
        $cls = 'ev-' . strtolower($ev[0]);
        echo '<article class="dev"><div class="dev-body"><svg viewBox="0 0 200 200" aria-hidden="true"><circle class="body" cx="100" cy="46" r="26"/><path class="body" d="M70,78 C60,80 52,90 50,104 L40,170 L58,172 L66,112 L70,196 L130,196 L134,112 L142,172 L160,170 L150,104 C148,90 140,80 130,78Z"/>';
        if ($xy[0]) echo '<circle class="hl" cx="' . $xy[0] . '" cy="' . $xy[1] . '" r="11"/>';
        echo '</svg></div><div><header><h3>' . h($n) . '</h3><span class="badge badge-ev ' . $cls . '">Evidencia ' . h($ev) . '</span></header>';
        echo '<p class="where">' . icon('compass', 15) . ' ' . h($where) . ' · ' . h($access) . '</p><p>' . h($what) . '</p><div class="tags">';
        foreach ($use as $u) echo '<span>' . h($u) . '</span>';
        echo '</div><p class="data">' . h($data) . '</p></div></article>';
    }
    echo '</div>';
    echo '<div class="box box-chisme"><p><strong>Chisme.</strong> Los aparatos TENS genéricos de internet no equivalen a los dispositivos validados ni se han probado en la migraña. Tampoco las pulseras magnéticas ni los parches «energéticos».</p></div>';
}

// ---------------------------------------------------------------- 8. Alarma
function vx_alarma(): void {
    echo '<section class="alarm big">' . icon('alert', 44) . '<div><h2>Llama al 112 o ve a urgencias ahora</h2><ul class="alarm-list">';
    foreach (['El peor dolor de tu vida, que llega a su máximo en segundos', 'Fiebre con rigidez de nuca', 'Debilidad, pérdida de visión, dificultad para hablar o confusión distintas de tu aura habitual, o que duran más de una hora', 'Dolor tras un golpe en la cabeza', 'Cefalea nueva en el embarazo o el posparto', 'Convulsión o pérdida de conocimiento'] as $x) echo '<li>' . h($x) . '</li>';
    echo '</ul></div></section>';
    echo '<h2 class="vx-h2">Consulta pronto con tu médico si…</h2><p class="lead small">Regla SNNOOP10 (Do y cols., <i>Neurology</i> 2019): señales que obligan a descartar otra causa.</p><div class="snoop">';
    $S = [['S', 'Síntomas sistémicos', 'Fiebre, pérdida de peso'], ['N', 'Neoplasia', 'Antecedente de cáncer'], ['N', 'Déficit neurológico', 'Debilidad, habla, confusión'], ['O', 'Inicio brusco', 'Máximo en menos de un minuto'], ['O', 'Edad mayor', 'Primera cefalea tras los 50'], ['P', 'Patrón', 'Cambio de patrón o cefalea nueva'], ['P', 'Posicional', 'Empeora al tumbarse o levantarse'], ['P', 'Precipitada', 'Por tos, esfuerzo o Valsalva'], ['P', 'Papiledema', 'Edema en el fondo de ojo'], ['P', 'Progresiva', 'Empeora sin parar'], ['P', 'Embarazo y posparto', 'Cefalea nueva o distinta'], ['P', 'Ojo doloroso', 'Ojo rojo y doloroso'], ['P', 'Postraumática', 'Tras un golpe'], ['P', 'Inmunidad baja', 'VIH, inmunosupresión'], ['P', 'Analgésicos', 'Uso excesivo o fármaco nuevo']];
    foreach ($S as [$l, $t, $d]) echo '<div><b>' . $l . '</b><strong>' . h($t) . '</strong><span>' . h($d) . '</span></div>';
    echo '</div>';
}

// ---------------------------------------------------------------- 9. Cifras
function vx_cifras(): void {
    echo '<div class="stats">';
    $S = [['1.100-1.200', 'millones de personas con migraña en el mundo (14-15 %)', 'GBD 2021', '#3E6FA8'], ['2.ª', 'causa mundial de años vividos con discapacidad, y 1.ª en mujeres menores de 50 años', 'GBD 2019', '#7B5EA7'], ['13 %', 'de la población española tiene migraña: 18 % de las mujeres y 8 % de los hombres', 'AEMPS 2026', '#C4553D'], ['+5', 'millones de personas en España; más de 1,5 millones en su forma crónica', 'SEN', '#2F7F86'], ['1.ª', 'causa de discapacidad en adultos menores de 50 años en España', 'SEN', '#C98A1E'], ['111.000', 'millones de euros al año cuesta en Europa (estimación de 2010)', 'Eurolight', '#5F6B7A']];
    foreach ($S as [$n, $t, $src, $c]) echo '<div class="stat" style="--tc:' . $c . '"><b>' . h($n) . '</b><span>' . h($t) . '</span><small>' . h($src) . '</small></div>';
    echo '</div>';
    // Gráfico de personas: 100 iconos, 13 coloreados
    echo '<figure class="vx-figure"><div class="people" role="img" aria-label="De cada 100 personas en España, unas 13 tienen migraña">';
    for ($i = 0; $i < 100; $i++) echo '<i class="' . ($i < 13 ? 'on' : '') . '"></i>';
    echo '</div><figcaption>De cada 100 personas en España, unas 13 tienen migraña.</figcaption></figure>';
    echo '<figure class="vx-figure"><div class="sexbars"><div><span>Mujeres</span><div class="bar"><i style="width:' . (18 / 20 * 100) . '%;background:#7B5EA7"></i></div><b>18 %</b></div><div><span>Hombres</span><div class="bar"><i style="width:' . (8 / 20 * 100) . '%;background:#3E6FA8"></i></div><b>8 %</b></div></div><figcaption>Prevalencia en España según el sexo. Las hormonas sexuales explican buena parte de la diferencia (capítulo 15).</figcaption></figure>';
}

// ---------------------------------------------------------------- 10. Diario
function vx_diario(): void {
    ?>
    <div class="privacy">
      <span class="vx-ico" style="--pc:#3C8D5A"><?= icon('shield', 28) ?></span>
      <div><strong>Tu diario es solo tuyo.</strong> Se guarda únicamente en este navegador, en este dispositivo. No se envía a ningún servidor, no lo ve nadie de la guía y no se comparte con otros usuarios ni con el asistente. Funciona incluso sin conexión.
      <ul><li>Si usas un ordenador compartido, otra persona que abra este navegador podría verlo: usa «Borrar todo» al terminar o una ventana privada.</li><li>No pasa de un dispositivo a otro: usa «Guardar copia» y «Cargar copia» para llevarlo al móvil o al ordenador.</li><li>Si borras los datos del navegador, se pierde: guarda una copia de vez en cuando.</li></ul></div>
    </div>
    <div id="diary" class="diary">
      <div class="dy-bar">
        <button type="button" class="btn" data-mv="-1" aria-label="Mes anterior">‹</button>
        <h2 id="dy-month">Mes</h2>
        <button type="button" class="btn" data-mv="1" aria-label="Mes siguiente">›</button>
      </div>
      <div class="dy-week"><span>L</span><span>M</span><span>X</span><span>J</span><span>V</span><span>S</span><span>D</span></div>
      <div id="dy-grid" class="dy-grid"></div>
      <div class="dy-legend"><span><i style="background:var(--tint-green)"></i>Sin dolor</span><span><i style="background:#F2C14E"></i>Leve</span><span><i style="background:#E07B39"></i>Moderado</span><span><i style="background:#C4553D"></i>Intenso</span><span><b>●</b> Medicación</span></div>
      <div id="dy-stats" class="dy-stats"></div>
      <div id="dy-alerts"></div>
      <form id="dy-form" class="dy-form" hidden>
        <h3 id="dy-date">Día</h3>
        <fieldset><legend>Dolor de cabeza</legend>
          <label><input type="radio" name="p" value="0"> Sin dolor</label>
          <label><input type="radio" name="p" value="1"> Leve</label>
          <label><input type="radio" name="p" value="2"> Moderado</label>
          <label><input type="radio" name="p" value="3"> Intenso</label>
        </fieldset>
        <label class="ck"><input type="checkbox" name="mig"> Fue migraña (pulsátil, náuseas, molesta la luz…)</label>
        <fieldset><legend>Medicación para el dolor</legend>
          <label class="ck"><input type="checkbox" name="an"> Analgésico o AINE</label>
          <label class="ck"><input type="checkbox" name="tr"> Triptán, gepante o combinado</label>
        </fieldset>
        <label class="ck"><input type="checkbox" name="reg"> Regla</label>
        <label>Notas (sueño, posibles desencadenantes, cómo funcionó el tratamiento)<textarea name="note" rows="2" maxlength="300"></textarea></label>
        <div class="dy-actions"><button class="btn btn-ai" type="submit">Guardar</button><button class="btn" type="button" id="dy-clear">Borrar día</button><button class="btn" type="button" id="dy-close">Cerrar</button></div>
      </form>
      <div class="dy-tools">
        <button class="btn" type="button" onclick="window.print()"><?= icon('print', 18) ?> Imprimir para el médico</button>
        <button class="btn" type="button" id="dy-csv"><?= icon('download', 18) ?> Descargar en hoja de cálculo (CSV)</button>
        <button class="btn" type="button" id="dy-bak"><?= icon('download', 18) ?> Guardar copia</button>
        <label class="btn" for="dy-load"><?= icon('book', 18) ?> Cargar copia</label><input type="file" id="dy-load" accept=".json,application/json" hidden>
        <button class="btn btn-pain" type="button" id="dy-wipe"><?= icon('alert', 18) ?> Borrar todo</button>
      </div>
      <p id="dy-msg" class="muted small" role="status"></p>
    </div>
    <?php
}
