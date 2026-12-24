<?php
declare(strict_types=1);
/**
 * Pruebas de los 5 idiomas de TuPlanner (español, inglés, francés, portugués e italiano):
 * cada diccionario carga, tiene todas las claves de idiomas/claves.txt y de idiomas/js.txt, los {n} y {s} coinciden,
 if ($l === 'en') check('en: tiene también las pantallas del equipo (claves_equipo.txt)', [], array_values(array_diff($lee('claves_equipo.txt'), array_keys($d))));
 * las frases de muestra se traducen (cotización, portal, plano, mensajes), las fechas cambian de formato y el texto
 * legal del contrato (marcado «notr») no se toca. Uso: php tests/prueba_idiomas.php
 */
require __DIR__ . '/../src/tukan_idiomas.php';
require __DIR__ . '/../src/idioma_extra.php';
$ok = 0; $fallos = [];
function check(string $n, $e, $r): void { global $ok, $fallos; if ($e === $r) { $ok++; echo "  OK    $n\n"; } else { $fallos[] = $n; echo "  FALLA $n — esperado " . var_export($e, true) . ', salió ' . var_export($r, true) . "\n"; } }
$dir = dirname(__DIR__) . '/idiomas';
tukan_idioma_config(['dir' => $dir]);
$lee = fn(string $f) => array_values(array_filter(array_map(fn($l) => rtrim($l, "\r\n"), file("$dir/$f") ?: []), fn($l) => trim($l) !== ''));
$claves = array_merge($lee('claves.txt'), $lee('js.txt'));
check('La pieza de idiomas es la versión 2', 2, TUKAN_IDIOMAS_VERSION);
check('Cinco idiomas', ['es', 'en', 'fr', 'pt', 'it'], array_keys(tukan_idiomas()));
check('Hay frases del sitio y del JavaScript', true, count($claves) > 500);
foreach (['en', 'fr', 'pt', 'it'] as $l) {
    $d = tukan_idioma_diccionario($l);
    check("$l: el diccionario carga", true, count($d) > 500);
    check("$l: tiene todas las claves", [], array_values(array_diff($claves, array_keys($d))));
    $mal = [];
    foreach ($d as $es => $tr) foreach (['{n}', '{s}'] as $p) if (substr_count((string) $es, $p) !== substr_count((string) $tr, $p)) $mal[] = $es;
    check("$l: {n} y {s} coinciden", [], $mal);
    check("$l: ninguna traducción vacía", [], array_keys(array_filter($d, fn($v) => trim((string) $v) === '')));
    $letras = [];
    foreach ($d as $es => $tr) if (preg_match('/@|https?:\/\//', (string) $tr) && !preg_match('/@|https?:\/\//', (string) $es)) $letras[] = $es;
    check("$l: sin correos ni enlaces inventados", [], $letras);
}
check('Inglés: texto exacto', 'Your payments', tukan_tr('Tus pagos', 'en'));
check('Inglés: con números', 'Installment 2', tukan_tr('Cuota 2', 'en'));
check('Inglés: con un nombre', 'Event form · Boda de Ana', tukan_tr('Formulario del evento · Boda de Ana', 'en'));
check('Francés: plan de pagos', 'Échéancier de paiement', tukan_tr('Plan de pagos', 'fr'));
check('Portugués: invitados', 'Seus convidados', tukan_tr('Tus invitados', 'pt'));
check('Italiano: cotización aceptada', '✓ Preventivo accettato', tukan_tr('✓ Cotización aceptada', 'it'));
check('Un nombre que escribió la persona no se toca', 'Salón Los Alamos', tukan_tr('Salón Los Alamos', 'en'));
// Fechas
check('Fechas en inglés', true, str_contains(i18n_fechas('el sábado 12 de octubre de 2030', 'en'), 'October'));
check('Fechas en español no cambian', 'el sábado 12 de octubre de 2030', i18n_fechas('el sábado 12 de octubre de 2030', 'es'));
// HTML y texto legal
$h = '<html lang="es"><body><h2>Tus pagos</h2><div class="texto-contrato"><!--notr-->PRIMERA — OBJETO. El 12 de octubre de 2030 Tus pagos<!--/notr--></div></body></html>';
$t = tukan_traducir_html(i18n_fechas($h, 'en'), 'en');
check('HTML: traduce lo normal', true, str_contains($t, '<h2>Your payments</h2>') && str_contains($t, 'lang="en"'));
check('HTML: el texto legal del contrato queda en español y con su fecha', true, str_contains($t, 'PRIMERA — OBJETO. El 12 de octubre de 2030 Tus pagos'));
// i18n_html / i18n_texto (usados por los PDF)
check('PDF texto', 'Your payments', i18n_texto('Tus pagos', 'en'));
check('PDF html', true, str_contains(i18n_html('<b>Tus pagos</b>', 'fr'), 'Vos paiements'));
check('PDF: en español no toca nada', 'Tus pagos', i18n_texto('Tus pagos', 'es'));
// Mensajes de WhatsApp (frase por frase, íconos y fechas)
$m = i18n_mensaje("✨ ¡Hola, Ana! ✨\n\nCon mucha alegría te invitamos a *Boda de Ana*.\n\n📅 miércoles 13 de enero de 2027\n🎟️ Tu invitación es para 2 personas.\n\nConfirma tu asistencia aquí (ahí también está tu código QR para la entrada):\nhttps://x.ec/a?t=1\n\n¡Te esperamos!", 'en');
check('WhatsApp invitación en inglés', true, str_contains($m, '✨ Hi, Ana! ✨') && str_contains($m, 'invite you to *Boda de Ana*') && str_contains($m, 'Wednesday, January 13, 2027') && str_contains($m, 'We look forward to seeing you!') && str_contains($m, 'https://x.ec/a?t=1'));
check('WhatsApp recordatorio de pago en francés', true, str_contains(i18n_mensaje('Hola Luis, te saludamos de Quinta Sol. Te recordamos que tu pago "Cuota 2" por $50,00 vence el 17/12.', 'fr'), 'Bonjour Luis'));
check('WhatsApp en español no cambia', 'Hola Luis, ¡Gracias!', i18n_mensaje('Hola Luis, ¡Gracias!', 'es'));
check('Inglés: pantalla del equipo', 'Cancel event', tukan_tr('Cancelar evento', 'en'));

echo "\n==================================================\n";
echo "Resultado: $ok correctas, " . count($fallos) . " fallidas\n";
foreach ($fallos as $f) echo "  - $f\n";
exit($fallos ? 1 : 0);
