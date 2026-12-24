<?php
declare(strict_types=1);

/**
 * Apoyo de idiomas de TuPlanner (lo que NO va en la pieza compartida src/tukan_idiomas.php, que no se toca):
 *  - fechas en el idioma de la persona ("sábado 14 de noviembre de 2026" → "Saturday, November 14, 2026")
 *  - i18n_texto() / i18n_html(): traducir con diccionario + fechas, con el idioma que se pida (el del cliente final en PDF, correos y WhatsApp)
 *  - i18n_fechas_iniciar(): deja las fechas de la página en el idioma elegido (se pone DESPUÉS de tukan_idioma_iniciar())
 */

/** Nombres de días y meses por idioma (la base es español). */
function i18n_nombres(string $l): array
{
    static $n = [
        'es' => [['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'], ['dom', 'lun', 'mar', 'mié', 'jue', 'vie', 'sáb'],
                 ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'],
                 ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic']],
        'en' => [['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'], ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                 ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
                 ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']],
        'fr' => [['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'], ['dim.', 'lun.', 'mar.', 'mer.', 'jeu.', 'ven.', 'sam.'],
                 ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'],
                 ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.']],
        'pt' => [['domingo', 'segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sábado'], ['dom', 'seg', 'ter', 'qua', 'qui', 'sex', 'sáb'],
                 ['janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'],
                 ['jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez']],
        'it' => [['domenica', 'lunedì', 'martedì', 'mercoledì', 'giovedì', 'venerdì', 'sabato'], ['dom', 'lun', 'mar', 'mer', 'gio', 'ven', 'sab'],
                 ['gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno', 'luglio', 'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre'],
                 ['gen', 'feb', 'mar', 'apr', 'mag', 'giu', 'lug', 'ago', 'set', 'ott', 'nov', 'dic']],
    ];
    return $n[$l] ?? $n['es'];
}

/** Cambia las fechas escritas en español de un texto al formato del idioma $l (si $l es es, no toca nada). */
function i18n_fechas(string $t, string $l): string
{
    if ($l === 'es' || $t === '' || !preg_match('/\d/', $t)) return $t;
    // Lo marcado «notr» (texto legal, lo que escribió la persona) y los <script>/<style> no se tocan
    if (str_contains($t, '<!--notr-->') || stripos($t, '<script') !== false || stripos($t, '<style') !== false) {
        $partes = preg_split('#(<!--notr-->.*?<!--/notr-->|<script\b.*?</script>|<style\b.*?</style>)#si', $t, -1, PREG_SPLIT_DELIM_CAPTURE);
        foreach ($partes as $i => $p) if ($i % 2 === 0) $partes[$i] = i18n_fechas_texto($p, $l);
        return implode('', $partes);
    }
    return i18n_fechas_texto($t, $l);
}

/** (interna) las fechas de un trozo de texto sin zonas protegidas */
function i18n_fechas_texto(string $t, string $l): string
{
    [$dL, $dC, $mL, $mC] = i18n_nombres($l);
    [$esDL, $esDC, $esML, $esMC] = i18n_nombres('es');
    $mesL = implode('|', $esML);
    $diaL = implode('|', $esDL);
    $dia = fn (string $d): ?string => ($i = array_search(mb_strtolower($d), $esDL, true)) === false ? null : $dL[$i];
    $mes = fn (string $m): string => $mL[array_search(mb_strtolower($m), $esML, true)];
    $fmt = function (?string $wd, string $d, string $m, ?string $y) use ($l, $mes): string {
        $m = $mes($m);
        $d = (string) (int) $d;
        $w = $wd !== null ? $wd : '';
        return match ($l) {
            'en' => ($w !== '' ? $w . ', ' : '') . $m . ' ' . $d . ($y !== null ? ', ' . $y : ''),
            'pt' => ($w !== '' ? $w . ', ' : '') . $d . ' de ' . $m . ($y !== null ? ' de ' . $y : ''),
            default => ($w !== '' ? $w . ' ' : '') . $d . ' ' . $m . ($y !== null ? ' ' . $y : ''),
        };
    };
    // Larga: "sábado 14 de noviembre de 2026" (con o sin día de la semana y con o sin año)
    $t = preg_replace_callback('/(?:\b(' . $diaL . ') )?\b(\d{1,2}) de (' . $mesL . ')(?: de (\d{4}))?\b/iu', function ($m) use ($dia, $fmt) {
        $wd = ($m[1] ?? '') !== '' ? $dia($m[1]) : null;
        return $fmt($wd, $m[2], $m[3], ($m[4] ?? '') !== '' ? $m[4] : null);
    }, $t) ?? $t;
    // Corta: "sáb 14 nov 2026"
    $diaC = implode('|', array_map('preg_quote', $esDC));
    $mesC = implode('|', array_map('preg_quote', $esMC));
    $t = preg_replace_callback('/\b(' . $diaC . ') (\d{1,2}) (' . $mesC . ')\b(?: (\d{4})\b)?/u', function ($m) use ($dC, $mC, $esDC, $esMC, $l) {
        $w = $dC[array_search($m[1], $esDC, true)];
        $mm = $mC[array_search($m[3], $esMC, true)];
        $d = (string) (int) $m[2];
        $y = ($m[4] ?? '') !== '' ? $m[4] : null;
        return $l === 'en' ? "$w, $mm $d" . ($y ? ", $y" : '') : "$w $d $mm" . ($y ? " $y" : '');
    }, $t) ?? $t;
    // Celda de una tabla con solo «24 dic» (Inicio → Próximos 7 días)
    $t = preg_replace_callback('/(?<=>)(\d{1,2}) (' . $mesC . ')(?=<)/u', function ($m) use ($mC, $esMC, $l) {
        $mm = $mC[array_search($m[2], $esMC, true)];
        return $l === 'en' ? $mm . ' ' . (int) $m[1] : (int) $m[1] . ' ' . $mm;
    }, $t) ?? $t;
    // "noviembre de 2026" / "noviembre 2026" (títulos de mes)
    $t = preg_replace_callback('/\b(' . $mesL . ')(?: de)? (\d{4})\b/iu', fn ($m) => ucfirst($mes($m[1])) . ' ' . $m[2], $t) ?? $t;
    return $t;
}

/** Texto suelto en el idioma $l: fechas + diccionario (para PDF, correos, WhatsApp, mensajes). */
function i18n_texto(string $t, ?string $l = null): string
{
    $l ??= tukan_idioma_actual();
    return $l === 'es' ? $t : tukan_tr(i18n_fechas($t, $l), $l);
}

/** HTML en el idioma $l (PDF con writeHTML, correos): fechas + diccionario. */
function i18n_html(string $h, ?string $l = null): string
{
    $l ??= tukan_idioma_actual();
    return $l === 'es' ? $h : tukan_traducir_html(i18n_fechas($h, $l), $l);
}

/** Deja las fechas de la página en el idioma elegido. Poner DESPUÉS de tukan_idioma_iniciar() (así se aplica antes del diccionario). */
function i18n_fechas_iniciar(): void
{
    if (PHP_SAPI === 'cli' || empty($GLOBALS['__tukan_traduciendo'])) return;
    $l = tukan_idioma_actual();
    ob_start(function (string $buf) use ($l) {
        foreach (headers_list() as $h) {
            if ((stripos($h, 'Content-Type:') === 0 && stripos($h, 'text/html') === false) || stripos($h, 'Content-Disposition:') === 0) return $buf;
        }
        return i18n_fechas($buf, $l);
    });
}

/**
 * Un mensaje largo (WhatsApp, correo) en el idioma $l, frase por frase: así una frase como «Hola {s}, te saludamos de {s}.» se traduce
 * una sola vez para todos los mensajes. Los enlaces (http…) no se tocan. Lo que no tiene traducción queda en español.
 */
function i18n_mensaje(string $t, string $l): string
{
    if ($l === 'es' || trim($t) === '') return $t;
    // Primero el diccionario (línea por línea y frase por frase) y al final las fechas: así una línea «📅 miércoles 13 de enero» no estorba
    $partes = preg_split('#(https?://\S+)#u', $t, -1, PREG_SPLIT_DELIM_CAPTURE);
    foreach ($partes as $i => $p) {
        if ($i % 2 === 1 || trim($p) === '') continue;      // enlaces y espacios
        $trozos = preg_split('/((?<=[.!?])[ \t]+|\s*\n\s*)/u', $p, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$p];
        foreach ($trozos as $j => $x) if ($j % 2 === 0 && trim($x) !== '') {
            // los íconos del principio y del final (✨ 📅 🎟️) quedan donde están; se traduce lo de en medio
            preg_match('/^([\p{So}\p{Sk}\x{FE0F}\x{200D}\s]*)(.*?)([\p{So}\p{Sk}\x{FE0F}\x{200D}\s]*)$/su', $x, $m);
            $trozos[$j] = $m[1] . ($m[2] === '' ? '' : tukan_tr($m[2], $l)) . $m[3];
        }
        $partes[$i] = implode('', $trozos);
    }
    return i18n_fechas(implode('', $partes), $l);
}

/** Respuesta JSON para el cliente final: traduce los textos que se le muestran (error, mensaje, texto…) al idioma de la página. */
function tr_json(array $d, ?string $l = null): array
{
    $l ??= tukan_idioma_actual();
    if ($l === 'es') return $d;
    foreach ($d as $k => $v) {
        if (is_array($v)) $d[$k] = tr_json($v, $l);
        elseif (is_string($v) && in_array($k, ['error', 'mensaje', 'texto', 'texto_atraso', 'aviso', 'ayuda'], true)) $d[$k] = i18n_texto($v, $l);
    }
    return $d;
}
