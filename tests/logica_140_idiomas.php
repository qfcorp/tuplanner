<?php
declare(strict_types=1);
/**
 * Idiomas (español, inglés, francés, portugués e italiano): diccionarios completos, {n} y {s} que coinciden,
 * textos de muestra, fechas en el idioma del cliente, PDF y WhatsApp en el idioma del negocio.
 * Uso: php tests/run_tests.php logica_140_idiomas   (o directo: php tests/logica_140_idiomas.php)
 */
require_once __DIR__ . '/base.php';
require_once RAIZ . '/src/tukan_idiomas.php';
tukan_idioma_config(['dir' => RAIZ . '/idiomas']);
$dir = RAIZ . '/idiomas';
$claves = array_values(array_filter(array_map(fn($l) => rtrim($l, "\r\n"), file("$dir/claves.txt") ?: []), fn($l) => $l !== ''));
check('La pieza de idiomas es la versión 2', 2, TUKAN_IDIOMAS_VERSION);
check('Cinco idiomas', ['es', 'en', 'fr', 'pt', 'it'], array_keys(tukan_idiomas()));
foreach (['en', 'fr', 'pt', 'it'] as $l) {
    $d = tukan_idioma_diccionario($l);
    check("$l: el diccionario carga", true, count($d) > 300);
    $mal = [];
    foreach ($d as $es => $tr) foreach (['{n}', '{s}'] as $p) if (substr_count((string) $es, $p) !== substr_count((string) $tr, $p)) $mal[] = $es;
    check("$l: {n} y {s} coinciden", [], $mal);
    check("$l: ninguna traducción vacía", [], array_keys(array_filter($d, fn($v) => trim((string) $v) === '')));
    if ($l === 'en') check('en: tiene todas las claves', [], array_values(array_diff($claves, array_keys($d))));
}
check('Inglés: texto exacto', 'Guests', tukan_tr('Invitados', 'en'));
check('Inglés: con un nombre', 'Hi, Andrea', tukan_tr('Hola, Andrea', 'en'));
check('Un nombre que escribió la persona no se toca', 'Quinta Los Cedros', tukan_tr('Quinta Los Cedros', 'en'));
check('Francés: «Hoy»', true, str_starts_with(tukan_tr('Hoy', 'fr'), 'Aujourd'));
check('Portugués: «Hoy»', 'Hoje', tukan_tr('Hoy', 'pt'));
check('Italiano: «Más»', 'Altro', tukan_tr('Más', 'it'));
// Fechas y nombres de días y meses
check('Mes en inglés', 'March', mes_nombre(3, false, 'en'));
check('Mes en francés', 'mars', mb_strtolower(mes_nombre(3, false, 'fr')));
check('Día en portugués (sábado)', true, str_contains(mb_strtolower(dia_nombre(6, false, 'pt')), 'sáb'));
check('Doce meses (más el hueco 0)', 13, count(meses_lista(false, 'en')));
check('Siete días', 7, count(dias_lista(false, 'it')));
check('Fecha larga en inglés', true, str_contains(fecha_en_idioma('2026-03-14', 'larga', 'en'), 'March'));
check('Fecha larga en español', true, str_contains(fecha_en_idioma('2026-03-14', 'larga', 'es'), 'marzo'));
// Letras
check('Letras en español', true, str_contains(strtoupper(\TuPlanner\Letras::dolares(1250.50, 'es')), 'MIL'));
check('Letras en inglés', true, str_contains(strtolower(\TuPlanner\Letras::dolares(1250.50, 'en')), 'thousand'));
check('Letras en francés: cifras y USD', true, str_contains(\TuPlanner\Letras::dolares(1250.5, 'fr'), 'USD'));
// WhatsApp en el idioma del negocio
$GLOBALS['idioma_salida'] = 'en';
$u = \TuPlanner\WhatsApp::enlace('0991234567', 'Hola, Andrea', 'en');
check('WhatsApp en inglés (el enlace trae el texto traducido)', true, str_contains(urldecode($u), 'Hi, Andrea'));
unset($GLOBALS['idioma_salida']);
// El HTML se traduce y el atributo lang cambia
$html = tukan_traducir_html('<html lang="es"><body><h1>Invitados</h1><!--notr-->Invitados<!--/notr--></body></html>', 'en');
check('HTML: traduce, cambia lang y respeta «notr»', true, str_contains($html, '<html lang="en"') && str_contains($html, '<h1>Guests</h1>') && str_contains($html, '<!--notr-->Invitados<!--/notr-->'));

