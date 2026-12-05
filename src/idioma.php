<?php
declare(strict_types=1);

/**
 * Idiomas de TuPlanner (Tukán Idiomas v2): idioma del negocio y del cliente final, nombres de días y meses y fechas escritas.
 * Funciones sueltas (como tukan_idiomas.php) para que también las usen las clases de src/ y las tareas programadas.
 */
require_once __DIR__ . '/tukan_idiomas.php';

/**
 * Idioma del NEGOCIO (Configuración → Idioma): el de lo que ve su cliente final (PDF, WhatsApp, avisos). No depende de quien mira la pantalla.
 * Sin id: el negocio del usuario con sesión o el de la página pública que se está abriendo.
 */
function idioma_negocio(?int $negocioId = null, ?PDO $pdo = null): string
{
    static $cache = [];
    $negocioId ??= (int) ((!empty($_SESSION['usuario_id']) && function_exists('usuario') ? (usuario()['negocio_id'] ?? 0) : 0) ?: ($GLOBALS['idioma_negocio_publico'] ?? 0));
    if ($negocioId <= 0) return 'es';
    if (!array_key_exists($negocioId, $cache)) {
        try {
            $st = ($pdo ?? db())->prepare('SELECT idioma FROM negocios WHERE id = ?');
            $st->execute([$negocioId]);
            $v = (string) $st->fetchColumn();
        } catch (Throwable) { $v = ''; }
        $cache[$negocioId] = isset(tukan_idiomas()[$v]) ? $v : 'es';
    }
    return $cache[$negocioId];
}

/**
 * Idioma de lo que sale para el CLIENTE FINAL (PDF, WhatsApp, avisos): si el personal lo arma, el del negocio; si lo abre el cliente
 * desde su enlace, el que eligió con 🌐 (o, si no eligió, el del negocio).
 */
function idioma_cliente(?int $negocioId = null, ?PDO $pdo = null): string
{
    if ($pdo !== null || PHP_SAPI === 'cli') return $negocioId ? idioma_negocio($negocioId, $pdo) : 'es';   // cron y pruebas: el del negocio
    if (!empty($_SESSION['usuario_id']) && usuario()) return idioma_negocio($negocioId);
    if ($negocioId !== null && empty($GLOBALS['idioma_negocio_publico'])) $GLOBALS['idioma_negocio_publico'] = $negocioId;
    return tukan_idioma_actual();
}

/** Idioma con el que se escriben fechas y números en letras: el que fijó un PDF, o el de la pantalla. */
function idioma_salida(): string
{
    return $GLOBALS['idioma_salida'] ?? tukan_idioma_actual();
}

/** Nombre del día (0 = domingo) en un idioma (por defecto el de salida). */
function dia_nombre(int $i, bool $corto = false, ?string $idioma = null): string
{
    static $es = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
    static $cortos = ['dom', 'lun', 'mar', 'mié', 'jue', 'vie', 'sáb'];
    $idioma ??= idioma_salida();
    $n = $es[$i % 7];
    $t = tukan_tr($n, $idioma);
    if (!$corto) return $t;
    if ($idioma === 'es') return $cortos[$i % 7];
    return mb_substr($t, 0, 3);
}

/** Nombre del mes (1 = enero) en un idioma (por defecto el de salida). */
function mes_nombre(int $i, bool $corto = false, ?string $idioma = null): string
{
    static $es = ['', 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    static $cortos = ['', 'ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
    $idioma ??= idioma_salida();
    if ($idioma === 'es') return ($corto ? $cortos : $es)[$i];
    $t = tukan_tr($es[$i], $idioma);
    return $corto ? mb_substr($t, 0, $idioma === 'en' && $i === 9 ? 4 : 3) : $t;
}

/** Nombres de los meses [1 => …] y de los días [0 => …] como listas (para los selectores y calendarios). */
function meses_lista(bool $corto = false, ?string $idioma = null): array
{
    $o = [''];
    for ($i = 1; $i <= 12; $i++) $o[] = mes_nombre($i, $corto, $idioma);
    return $o;
}
function dias_lista(bool $corto = false, ?string $idioma = null): array
{
    $o = [];
    for ($i = 0; $i < 7; $i++) $o[] = dia_nombre($i, $corto, $idioma);
    return $o;
}

/**
 * Fecha escrita en el idioma: 'larga' "sábado 14 de noviembre de 2026", 'dma' "14 de noviembre de 2026", 'dia_mes' "sábado 14 de noviembre", 'corta' "sáb 14 nov 2026".
 * En inglés: "Saturday 14 November 2026". En español y portugués lleva «de».
 */
function fecha_en_idioma(DateTimeInterface|string|null $f, string $estilo = 'larga', ?string $idioma = null): string
{
    if (!$f) return '';
    $d = $f instanceof DateTimeInterface ? $f : new DateTimeImmutable($f);
    $idioma ??= idioma_salida();
    $de = in_array($idioma, ['es', 'pt'], true) ? ' de ' : ' ';
    $w = (int) $d->format('w'); $m = (int) $d->format('n');
    return match ($estilo) {
        'corta'   => dia_nombre($w, true, $idioma) . ' ' . $d->format('j') . ' ' . mes_nombre($m, true, $idioma) . ' ' . $d->format('Y'),
        'dma'     => $d->format('j') . $de . mes_nombre($m, false, $idioma) . $de . $d->format('Y'),
        'dia_mes' => dia_nombre($w, false, $idioma) . ' ' . $d->format('j') . $de . mes_nombre($m, false, $idioma),
        default   => dia_nombre($w, false, $idioma) . ' ' . $d->format('j') . $de . mes_nombre($m, false, $idioma) . $de . $d->format('Y'),
    };
}

/**
 * Traduce un texto de varias líneas (mensaje de WhatsApp, párrafos de un contrato) línea por línea, para no perder los saltos de línea,
 * y escribe las fechas («sáb 14 nov 2026», «14 de noviembre de 2026») en ese idioma.
 */
function tukan_tr_texto(string $texto, string $idioma): string
{
    if ($idioma === 'es' || $texto === '') return $texto;
    $lineas = array_map(fn (string $l) => tukan_tr($l, $idioma), explode("\n", $texto));
    return idioma_fechas_en_texto(implode("\n", $lineas), $idioma);
}

/** Cambia las fechas escritas en español dentro de un texto por las del idioma pedido (ver tukan_tr_texto). */
function idioma_fechas_en_texto(string $texto, string $idioma): string
{
    if ($idioma === 'es' || $texto === '') return $texto;
    static $mesesFull = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    static $mesesCorto = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
    static $diasFull = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
    static $diasCorto = ['dom', 'lun', 'mar', 'mié', 'jue', 'vie', 'sáb'];
    $mes = function (string $m) use ($mesesFull, $mesesCorto, $idioma): string {
        $m = mb_strtolower($m);
        if (($i = array_search($m, $mesesFull, true)) !== false) return mes_nombre($i + 1, false, $idioma);
        return mes_nombre(array_search($m, $mesesCorto, true) + 1, true, $idioma);
    };
    $dia = function (string $d) use ($diasFull, $diasCorto, $idioma): string {
        $d = mb_strtolower($d);
        if (($i = array_search($d, $diasFull, true)) !== false) return dia_nombre($i, false, $idioma);
        return dia_nombre(array_search($d, $diasCorto, true), true, $idioma);
    };
    $de = in_array($idioma, ['es', 'pt'], true) ? ' de ' : ' ';
    $reMes = '(enero|febrero|marzo|abril|mayo|junio|julio|agosto|septiembre|octubre|noviembre|diciembre|ene|feb|mar|abr|may|jun|jul|ago|sep|oct|nov|dic)';
    $reDia = '(domingo|lunes|martes|miércoles|jueves|viernes|sábado|dom|lun|mar|mié|jue|vie|sáb)';
    // «sábado 14 de noviembre de 2026», «sáb 14 nov 2026», «lunes 5 de marzo»
    $texto = preg_replace_callback('/(?<![\p{L}])' . $reDia . '\.? (\d{1,2})(?: de)? ' . $reMes . '(?![\p{L}])(?:(?: de)? (\d{4}))?/iu',
        fn ($m) => $dia($m[1]) . ' ' . $m[2] . $de . $mes($m[3]) . (isset($m[4]) && $m[4] !== '' ? $de . $m[4] : ''), $texto);
    // «14 de noviembre de 2026», «14 nov 2026» (solo si dice «de» o trae el año, para no tocar «5 may» sueltos de otro tipo)
    $texto = preg_replace_callback('/(?<![\p{L}\d])(\d{1,2})(?: de | )' . $reMes . '(?![\p{L}])(?:(?: de)? (\d{4}))?/iu',
        function ($m) use ($mes, $de, $idioma) {
            if (!isset($m[3]) || $m[3] === '') return $m[0] === '' ? '' : $m[1] . $de . $mes($m[2]);
            return $m[1] . $de . $mes($m[2]) . $de . $m[3];
        }, $texto);
    return $texto;
}

/** <script> con TR('texto') y TRF('texto con {s}', valor, …) para el JavaScript del programa (frases en idiomas/frases_js.txt). */
function idioma_js(): string
{
    return tukan_idioma_js(frases_js()) . '<script>window.TRF=function(t){var a=arguments,i=1;return window.TR(t).replace(/\{s\}/g,function(){return a[i++];});};</script>';
}
