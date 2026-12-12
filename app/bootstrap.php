<?php
declare(strict_types=1);

/**
 * Arranque de TuPlanner: configuración, sesión, conexión y funciones de ayuda.
 * La configuración vive en config/.env (fuera de la carpeta pública y fuera de GitHub).
 * Misma forma de trabajar que TuSalón (familia Tukán).
 */

define('RAIZ', dirname(__DIR__));
define('COOKIE_APP', 'tp_app');   // cookie que deja la app de Android (?app=play)
define('COOKIE_CANAL', 'canal');  // cookie que deja la app de iPhone (?app=ios): canal=ios
date_default_timezone_set('America/Guayaquil');

// 1) Configuración: config/.env -> variables de entorno
$envFile = RAIZ . '/config/.env';
if (is_file($envFile)) {
    foreach (parse_ini_file($envFile, false, INI_SCANNER_RAW) ?: [] as $k => $v) {
        if (getenv($k) === false) {
            putenv("$k=$v");
        }
    }
}

// 2) Cargar clases de src/ y librerías de composer (TCPDF para los PDF)
spl_autoload_register(function (string $clase): void {
    if (str_starts_with($clase, 'TuPlanner\\')) {
        $archivo = RAIZ . '/src/' . substr($clase, 10) . '.php';
        if (is_file($archivo)) {
            require $archivo;
        }
    }
});
if (is_file(RAIZ . '/vendor/autoload.php')) {
    require RAIZ . '/vendor/autoload.php';
}

// 3) Sesión segura (el estado para el Panel Tukán Central no la necesita: define TUKAN_SIN_SESION)
if (PHP_SAPI !== 'cli') {
    if (!defined('TUKAN_SIN_SESION')) {
        session_name('tuplanner');
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => es_https(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
    // App de Android (Google Play): abre /?r=inicio&app=play. Se recuerda con una cookie (1 año) para saber que estamos dentro de la app.
    // ?app=web la quita (para probar en un celular que tiene la app y la web a la vez).
    $appParam = (string) ($_GET['app'] ?? '');
    if ($appParam === 'play' || $appParam === 'web') {
        $play = $appParam === 'play';
        setcookie(COOKIE_APP, $play ? 'play' : '', ['expires' => $play ? time() + 60 * 60 * 24 * 365 : time() - 3600, 'path' => '/',
            'httponly' => true, 'samesite' => 'Lax', 'secure' => es_https()]);
        if ($play) $_COOKIE[COOKIE_APP] = 'play'; else unset($_COOKIE[COOKIE_APP]);
    }
    // App de iPhone (App Store, 13 nov 2026): abre con ?app=ios (u ?origen=ios) y manda «TukanIOS» en el navegador.
    // Se recuerda con la cookie canal=ios (1 año), sin depender de que el modo Google Play esté prendido.
    if ((string) ($_GET['app'] ?? $_GET['origen'] ?? '') === 'ios') {
        setcookie(COOKIE_CANAL, 'ios', ['expires' => time() + 60 * 60 * 24 * 365, 'path' => '/',
            'httponly' => true, 'samesite' => 'Lax', 'secure' => es_https()]);
        $_COOKIE[COOKIE_CANAL] = 'ios';
    }
}

// 4) Idiomas (Tukán Idiomas, copia sin cambios de tukan-central/compartido): español, inglés, francés, portugués e italiano.
//    La página se arma en español y se traduce al final con idiomas/xx.php (docs/IDIOMAS.md).
//    Orden: ?lang= (y se recuerda) › cookie › idioma del usuario › idioma del negocio › español.
//    Lo que ve el cliente final (portal, PDF, correos, WhatsApp) sale en SU idioma (clientes.idioma › negocios.idioma).
require_once RAIZ . '/src/tukan_idiomas.php';
require_once RAIZ . '/src/idioma_extra.php';
tukan_idioma_config([
    'dir'       => RAIZ . '/idiomas',
    'usuario'   => function (): ?string {
        if (empty($_SESSION['usuario_id'])) return null;
        $st = db()->prepare('SELECT idioma FROM usuarios WHERE id = ?');
        $st->execute([(int) $_SESSION['usuario_id']]);
        return ($v = $st->fetchColumn()) ? (string) $v : null;
    },
    'guardar'   => function (string $l): void {
        if (!empty($_SESSION['usuario_id'])) db()->prepare('UPDATE usuarios SET idioma = ? WHERE id = ?')->execute([$l, (int) $_SESSION['usuario_id']]);
    },
    // Sin elegir: lo que fija la página (idioma del cliente en el portal), el del negocio del usuario, o IDIOMA_PRUEBA (solo pruebas)
    'defecto'   => function (): ?string {
        if ($p = getenv('IDIOMA_PRUEBA')) return (string) $p;
        if (!empty($GLOBALS['te_idioma_pagina'])) return (string) $GLOBALS['te_idioma_pagina'];
        if (!empty($_SESSION['usuario_id'])) {
            $st = db()->prepare('SELECT n.idioma FROM usuarios u JOIN negocios n ON n.id = u.negocio_id WHERE u.id = ?');
            $st->execute([(int) $_SESSION['usuario_id']]);
            if ($v = $st->fetchColumn()) return (string) $v;
        }
        return null;
    },
    'faltantes' => getenv('IDIOMA_FALTANTES') ?: null,   // SOLO en pruebas: anota lo que no tiene traducción
]);
if (getenv('IDIOMA_FALTANTES')) register_shutdown_function(fn() => tukan_idioma_faltante('', true));   // pruebas: guardar también lo de los PDF

// 5) Avisos de Tukán (copia sin cambios de tukan-central/compartido/tukan_avisos.php; guía: compartido/LEEME_AVISOS.md; docs/AVISOS_TUKAN.md).
//    Solo el DUEÑO y los ADMINISTRADORES de un negocio real ven los avisos que Dimitry escribe en el Panel Tukán Central: una ventana al entrar
//    (máximo una por día) y la campanita 🔔. No los ven: vendedores, coordinadores y consulta, las demos (estado «prueba», incluida la cuenta del
//    revisor de Google Play), el súper usuario mirando un negocio ni la app de iPhone (Apple 3.1.1: nada de promociones ni pagos).
//    El módulo «avisos_tukan» (sin precio, en todos los planes) se apaga por negocio desde el Panel Tukán Central o el panel de Tukán.
//    Si el Panel Tukán Central no contesta, todo sigue igual: la consulta se hace desde el JavaScript, con tiempos cortos.
require_once RAIZ . '/src/tukan_avisos.php';
tukan_avisos_config([
    'dir'     => getenv('TUPLANNER_AVISOS') ?: RAIZ . '/datos/avisos',   // fuera de public/, con permiso de escribir (deploy/instalar.sh la crea)
    'admin'   => function (): ?array {
        if (empty($_SESSION['usuario_id']) || !empty($_SESSION['admin_viendo']) || en_app_ios()) return null;
        $u = usuario();
        if (!$u || !es_admin_total($u) || ($u['estado'] ?? '') === 'prueba' || ($u['negocio'] ?? '') === \TuPlanner\DemoGoogle::NEGOCIO) return null;
        return ['id' => (string) $u['id'], 'nombre' => (string) $u['nombre']];
    },
    'cliente' => function (): ?array {
        $u = usuario();
        return $u ? ['ref' => (string) $u['negocio_id'], 'plan' => (string) $u['plan_codigo']] : null;
    },
    'activo'  => function (): bool {
        $u = usuario();
        return $u !== null && modulo_activo($u, 'avisos_tukan');   // el módulo por negocio (sin precio, en todos los planes)
    },
]);

// 6) Bienvenida de Tukán (11 dic 2026; copia sin cambios de tukan-central/compartido/tukan_bienvenida.php; guía: compartido/LEEME_BIENVENIDA.md; docs/BIENVENIDA_TUKAN.md).
//    Al DUEÑO o ADMINISTRADOR de un negocio CREADO hace 30 días o menos (demo o de pago) le sale «Estamos para ayudarte en tus primeros pasos» con un
//    botón al WhatsApp de Tukán, y luego un botoncito «¿Ayuda?». No la ven: vendedores, coordinadores y consulta, la cuenta del revisor de Google Play
//    ni el súper usuario mirando un negocio. SÍ sale en las demos (justo cuando se crea la cuenta) y en la app de iPhone (es un contacto de soporte).
//    «creado» = negocios.creado_en. El módulo «bienvenida_tukan» (sin precio, en todos los planes) se apaga por negocio. Sin CSP con nonce.
require_once RAIZ . '/src/tukan_bienvenida.php';
tukan_bienvenida_config([
    'programa' => 'TuPlanner',
    'usuario'  => function (): ?array {
        if (empty($_SESSION['usuario_id']) || !empty($_SESSION['admin_viendo'])) return null;
        $u = usuario();
        if (!$u || !es_admin_total($u) || ($u['negocio'] ?? '') === \TuPlanner\DemoGoogle::NEGOCIO) return null;
        return ['id' => (string) $u['id'], 'nombre' => (string) $u['nombre']];
    },
    'cliente'  => function (): ?array {
        $u = usuario();
        if (!$u) return null;
        $st = db()->prepare('SELECT creado_en FROM negocios WHERE id = ?');
        $st->execute([(int) $u['negocio_id']]);
        $creado = $st->fetchColumn();
        return $creado ? ['ref' => (string) $u['negocio_id'], 'nombre' => (string) $u['negocio'], 'creado' => (string) $creado] : null;
    },
    'activo'   => function (): bool {
        $u = usuario();
        return $u !== null && modulo_activo($u, 'bienvenida_tukan');   // el módulo por negocio (sin precio, en todos los planes)
    },
]);

// 7) 🔗 Achicar enlaces (12 dic 2026; copia sin cambios de tukan-central/compartido/tukan_acortador.php; guía: compartido/LEEME_ACORTADOR.md).
//    Acortador propio de Tukán (YOURLS): pantalla /?r=acortador, botón «🔗 Achicar enlaces» bajo las cajas de texto, botones de WhatsApp (wa.me)
//    achicados y los correos al cliente por correo_cuerpo(). La cuenta es el NEGOCIO; los Ajustes los cambian el dueño y los administradores
//    (es_admin_total; también el súper usuario mirando, que entra como el dueño). El módulo «acortador» (sin precio, en todos los planes) se apaga
//    por negocio. Si el acortador no contesta o el servidor no tiene /etc/tukan-acortador.env, todo sale con el enlace largo. Sin CSP con nonce.
//    Tablas: migración 122_acortador.sql (la pieza también las crea sola si faltan).
require_once RAIZ . '/src/tukan_acortador.php';
tukan_acortador_config([
    'programa'   => 'TuPlanner',
    'pdo'        => fn () => db(),
    'cliente'    => fn () => !empty($_SESSION['usuario_id']) && ($u = usuario()) ? (string) $u['negocio_id'] : null,
    'usuario'    => fn () => !empty($_SESSION['usuario_id']) && ($u = usuario()) ? (string) $u['id'] : null,
    'activo'     => fn () => !empty($_SESSION['usuario_id']) && ($u = usuario()) && modulo_activo($u, 'acortador'),
    'admin'      => fn () => !empty($_SESSION['usuario_id']) && ($u = usuario()) && es_admin_total($u),
    'url'        => '/?r=acortador',
    'csrf'       => fn () => token_csrf(),
    'csrf_campo' => 'csrf',
]);

/**
 * Función ÚNICA para el cuerpo de los correos que el programa manda a un negocio o a sus clientes (🔗 Achicar enlaces, 12 dic 2026):
 * achica solos los enlaces largos si el negocio tiene encendido el módulo «acortador» y su ajuste «correos». Sirve también sin sesión
 * (tareas automáticas): la cuenta es $negocioId. Si el acortador falla, el correo sale igual, con el enlace largo.
 * $unSoloUso = true en correos de contraseña, códigos de acceso, verificación o enlaces de un solo uso: esos NUNCA se achican.
 * (Hoy el único correo que manda TuPlanner es el de la demo, con la contraseña: no pasa por aquí. Todo correo nuevo al cliente, sí.)
 */
function correo_cuerpo(string $cuerpo, int $negocioId, bool $html = false, bool $unSoloUso = false): string
{
    if ($unSoloUso || $cuerpo === '' || stripos($cuerpo, 'http') === false) return $cuerpo;
    $antes = tukan_acortador_config();
    tukan_acortador_config(['cliente' => (string) $negocioId, 'activo' => fn () => modulo_activo($negocioId, 'acortador')]);
    try {
        return $html ? tukan_acortador_auto_html($cuerpo, 'correo') : tukan_acortador_auto($cuerpo, 'correo');
    } finally {
        tukan_acortador_config(['cliente' => $antes['cliente'], 'activo' => $antes['activo']]);
    }
}

/**
 * Idioma del cliente final: clientes.idioma › negocios.idioma › español. Para PDF, correos, WhatsApp y el portal.
 * Si no hay base de datos o falta la columna (antes de la migración 120) devuelve español.
 */
function idioma_del_cliente(?int $clienteId, ?int $negocioId = null): string
{
    return \TuPlanner\Idioma::delCliente(db(), $clienteId, $negocioId);
}

/**
 * Idioma con el que sale un PDF pedido por el personal (/?r=pdf&tipo=…&id=…): los documentos del cliente final (cotización, contrato,
 * anexo, recibo, estado de cuenta, formulario, plano, invitados, mesas) salen en el idioma de ESE cliente; los internos
 * (hoja del evento, cronograma, orden de compra, estado del proveedor) en el idioma del negocio.
 */
function idioma_pdf(string $tipo, int $id, int $negocioId): string
{
    $sql = [
        'cotizacion'    => 'SELECT e.cliente_id FROM cotizaciones x JOIN eventos e ON e.id = x.evento_id WHERE x.id = ? AND x.negocio_id = ?',
        'contrato'      => 'SELECT e.cliente_id FROM contratos x JOIN eventos e ON e.id = x.evento_id WHERE x.id = ? AND x.negocio_id = ?',
        'anexo'         => 'SELECT e.cliente_id FROM contrato_anexos x JOIN eventos e ON e.id = x.evento_id WHERE x.id = ? AND x.negocio_id = ?',
        'recibo'        => 'SELECT e.cliente_id FROM pagos x JOIN eventos e ON e.id = x.evento_id WHERE x.id = ? AND x.negocio_id = ?',
        'estado_cuenta' => 'SELECT cliente_id FROM eventos WHERE id = ? AND negocio_id = ?',
        'formulario'    => 'SELECT cliente_id FROM eventos WHERE id = ? AND negocio_id = ?',
        'invitados'     => 'SELECT cliente_id FROM eventos WHERE id = ? AND negocio_id = ?',
        'mesas'         => 'SELECT cliente_id FROM eventos WHERE id = ? AND negocio_id = ?',
        'plano'         => 'SELECT e.cliente_id FROM planos x JOIN eventos e ON e.id = x.evento_id WHERE x.id = ? AND x.negocio_id = ?',
    ];
    try {
        if (isset($sql[$tipo])) {
            $st = db()->prepare($sql[$tipo]);
            $st->execute([$id, $negocioId]);
            if ($c = $st->fetchColumn()) return idioma_del_cliente((int) $c, $negocioId);
        }
    } catch (\Throwable) { /* sin dato: el idioma del negocio */ }
    return idioma_del_negocio($negocioId);
}

/** Idioma del cliente de un evento (clientes.idioma › negocios.idioma). */
function idioma_del_evento(int $eventoId): string
{
    return \TuPlanner\Idioma::delEvento(db(), $eventoId);
}

/**
 * Para las respuestas JSON de las páginas del cliente final (cuestionario, puerta, cronograma en vivo, disponibilidad):
 * si la persona no eligió idioma, usa el de ese cliente (o el del negocio).
 */
function fijar_idioma_publico(?array $ev, ?int $negocioId = null): void
{
    if (!empty($_COOKIE['idioma']) || isset(tukan_idiomas()[(string) ($_GET['lang'] ?? '')]) || getenv('IDIOMA_PRUEBA')) return;
    $GLOBALS['te_idioma_pagina'] = idioma_del_cliente(isset($ev['cliente_id']) ? (int) $ev['cliente_id'] : null, $negocioId ?? (isset($ev['negocio_id']) ? (int) $ev['negocio_id'] : null));
    tukan_idioma_actual(true);
}

/** Un mensaje (WhatsApp, correo) para el cliente de un evento: sale en el idioma de ese cliente. */
function msg_evento(string $texto, int|string|null $eventoId): string
{
    return $eventoId ? \TuPlanner\Idioma::mensaje($texto, idioma_del_evento((int) $eventoId)) : $texto;
}

/** Un mensaje para el personal o los proveedores: sale en el idioma del negocio. */
function msg_negocio(string $texto, int|string|null $negocioId): string
{
    return $negocioId ? \TuPlanner\Idioma::mensaje($texto, idioma_del_negocio((int) $negocioId)) : $texto;
}

/** Idioma del negocio (para lo que no es de un cliente: proveedores, personal, documentos internos). */
function idioma_del_negocio(?int $negocioId): string
{
    return $negocioId ? \TuPlanner\Idioma::delNegocio(db(), $negocioId) : 'es';
}

/** Frases que escribe el JavaScript con TR('…') (public/assets/*.js). La lista sale de idiomas/js.txt (la arma bin/idiomas.php). */
function frases_js(): array
{
    static $f = null;
    if ($f === null) {
        $a = RAIZ . '/idiomas/js.txt';
        $f = is_file($a) ? array_values(array_filter(array_map(fn($l) => rtrim($l, "\r\n"), file($a) ?: []), fn($l) => $l !== '')) : [];
    }
    return $f;
}

/**
 * ¿Se está usando dentro de la app de Android (Google Play)? Ahí no se muestran precios del software, planes para comprar,
 * «Pedir cotización», «Renovar» ni enlaces para pagar el software por fuera (WhatsApp, transferencia, Payphone).
 * Lo que el ORGANIZADOR le cobra a SUS clientes (cuotas del evento, Payphone del portal) sí se ve: son servicios reales, no contenido
 * digital (ver docs/GOOGLE_PLAY.md).
 */
function en_app_android(): bool
{
    return ($_COOKIE[COOKIE_APP] ?? '') === 'play';
}

/**
 * ¿Se está usando dentro de la app de iPhone (App Store)? Regla 3.1.1 de Apple (regla SIEMPRE de Dimitry, 12 nov 2026): ahí no se ve
 * ningún precio de los planes o módulos de Tukán ni botones, enlaces o formularios para pagar, contratar, cotizar, mejorar o cancelar
 * el plan, ni textos que digan dónde pagar. Se reconoce por «TukanIOS» en el navegador (User-Agent) o por la cookie canal=ios.
 * Lo que el negocio cobra a SUS clientes sí se ve.
 */
function en_app_ios(): bool
{
    return str_contains((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 'TukanIOS') || ($_COOKIE[COOKIE_CANAL] ?? '') === 'ios';
}

/** ¿Dentro de una app de tienda (Google Play o iPhone)? Ahí se esconde todo lo que vende Tukán. Lo propio de Google Play usa en_app_android(). */
function en_app_tienda(): bool
{
    return en_app_android() || en_app_ios();
}

/** Mensaje neutro cuando desde la app de iPhone llega una acción de pago, cancelación o cambio de plan. */
const NO_EN_APP_IOS = 'Esta acción no está disponible en la app.';
/** (29 nov 2026, igual que TuGym) Ayuda en el iPhone: si la respuesta (o la pregunta) habla de precios, planes, demo o cómo pagar/contratar Tukán, va la neutra. */
const AYUDA_VENTA_IOS = '/\$\s?\d|\bUSD\b|d[oó]lares|precios? (del|de los|de tu) (plan|m[oó]dulo)|\bplanes\b|plan (B[aá]sico|Completo|Esencial)|Mi plan|contrat\w* (el|tu|su|un) plan|cotiz\w* (el|tu|su) plan|suscrip|recarg|renov\w* (el|tu|su) plan|'
    . 'Plux|Payphone|Google Play|pagos\.tukanec|wa\.me|366 ?2181|\bdemo\b|grat[i]s|transferencia a Tuk|pag\w* (a|con) Tuk|TuFactura/iu';
const AYUDA_PREGUNTA_PLAN_IOS = '/\bplan(es)?\b|suscrip|\bdemo\b|cu[aá]nto (cuesta|vale)|precio (de|del) (tuplanner|programa|sistema)|comprar/iu';
const AYUDA_NEUTRA_IOS = 'Esa información no está disponible en la app. Pregúntenos cómo hacer algo en TuPlanner: eventos, cotizaciones, contratos, cobros y más.';

/**
 * Cobro del software con Google Play dentro de la app: APAGADO en la versión 1.0.0 (la app es solo para entrar con la cuenta que da Tukán).
 * Se prende con TUPLANNER_GOOGLE_PLAY_COBRO=1 en config/.env, junto con "cobroGooglePlay": true en la app (qfcorp/tukan-apps).
 * Antes hay que programar la compra y su verificación: docs/GOOGLE_PLAY.md, sección «Cobro con Google Play».
 */
function cobro_google_play(): bool
{
    return getenv('TUPLANNER_GOOGLE_PLAY_COBRO') === '1';
}

// ---------------------------------------------------------------------
// Funciones de ayuda
// ---------------------------------------------------------------------

function es_https(): bool
{
    return (($_SERVER['HTTPS'] ?? '') === 'on') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

function db(): PDO
{
    static $pdo = null;
    return $pdo ??= \TuPlanner\Db::conectar();
}

/** Escapa texto para mostrarlo en HTML. */
function e(mixed $v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $ruta, array $params = []): string
{
    $q = http_build_query(array_merge(['r' => $ruta], $params));
    return '/?' . $q;
}

/** Dirección completa (para enlaces que se mandan por WhatsApp o van en un QR). */
function url_completa(string $ruta, array $params = []): string
{
    $base = rtrim((string) (getenv('TUPLANNER_URL') ?: ''), '/');
    if ($base === '') {
        $host = $_SERVER['HTTP_HOST'] ?? 'tuplanner.tukanec.com';
        $base = (es_https() || !str_starts_with($host, '127.') ? 'https://' : 'http://') . $host;
        if (str_starts_with($host, '127.') || str_starts_with($host, 'localhost')) $base = 'http://' . $host;
    }
    return $base . url($ruta, $params);
}

function redirigir(string $ruta, array $params = []): never
{
    header('Location: ' . url($ruta, $params));
    exit;
}

/** Dinero al estilo ecuatoriano: $1.234,50 */
function dinero(float|string|null $v): string
{
    $v = (float) $v;
    return ($v < 0 ? '−$' : '$') . number_format(abs($v), 2, ',', '.');
}

/** Fecha corta en español: "sáb 14 nov 2026". */
function fecha_corta(?string $fecha, bool $conAnio = true): string
{
    if (!$fecha) return '';
    $d = new DateTimeImmutable($fecha);
    $dias = ['dom', 'lun', 'mar', 'mié', 'jue', 'vie', 'sáb'];
    $meses = ['', 'ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
    return $dias[(int) $d->format('w')] . ' ' . $d->format('j') . ' ' . $meses[(int) $d->format('n')] . ($conAnio ? ' ' . $d->format('Y') : '');
}

/** Fecha larga: "sábado 14 de noviembre de 2026". */
function fecha_larga(?string $fecha): string
{
    if (!$fecha) return '';
    $d = new DateTimeImmutable($fecha);
    $dias = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
    $meses = ['', 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    return $dias[(int) $d->format('w')] . ' ' . $d->format('j') . ' de ' . $meses[(int) $d->format('n')] . ' de ' . $d->format('Y');
}

function hora_corta(?string $hora): string
{
    return $hora ? substr($hora, 0, 5) : '';
}

function aviso(string $texto, string $tipo = 'ok'): void
{
    $_SESSION['avisos'][] = ['texto' => $texto, 'tipo' => $tipo];
}

function tomar_avisos(): array
{
    $a = $_SESSION['avisos'] ?? [];
    unset($_SESSION['avisos']);
    return $a;
}

function token_csrf(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function campo_csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e(token_csrf()) . '">';
}

function verificar_csrf(): void
{
    if (!hash_equals(token_csrf(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('La página caducó. Vuelve atrás y recarga antes de enviar.');
    }
}

function es_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/** Usuario con sesión iniciada (o null), con los datos de su negocio. */
function usuario(): ?array
{
    static $u = false;
    if ($u !== false) {
        return $u;
    }
    if (empty($_SESSION['usuario_id'])) {
        return $u = null;
    }
    $st = db()->prepare(
        'SELECT u.id, u.nombre, u.email, u.rol, u.negocio_id, u.telefono,
                n.nombre AS negocio, n.slug, n.plan_codigo, n.estado, n.prueba_hasta, n.activo_hasta, n.color, n.iva_pct,
                n.pausa_tipo, n.pausa_motivo, n.logo, pl.nombre AS plan_nombre
           FROM usuarios u JOIN negocios n ON n.id = u.negocio_id JOIN planes pl ON pl.codigo = n.plan_codigo
          WHERE u.id = ? AND u.activo AND n.eliminado_en IS NULL'
    );
    $st->execute([$_SESSION['usuario_id']]);
    return $u = ($st->fetch() ?: null);
}

function requiere_sesion(): array
{
    $u = usuario();
    if (!$u) {
        redirigir('login');
    }
    return $u;
}

/** ¿El usuario puede cambiar cosas? (consulta solo mira) */
function puede_editar(array $u): bool
{
    return $u['rol'] !== 'consulta';
}

/** Dueño, administrador o vendedor: ventas, cotizaciones, contratos y cobros. */
function es_comercial(array $u): bool
{
    return in_array($u['rol'], ['dueno', 'admin', 'vendedor'], true);
}

/**
 * Dueño o administrador: el nivel más alto dentro del negocio (menú, Usuarios, Configuración, Mi plan, dinero…).
 * Úsalo para TODOS los permisos. Los administradores (máx. 4) tienen el mismo nivel que el dueño.
 */
function es_admin_total(array $u): bool
{
    return in_array($u['rol'] ?? '', ['dueno', 'admin'], true);
}

/**
 * Solo el dueño original (la cuenta registrada ante Tukán). NO es un permiso: los permisos van con es_admin_total().
 * Exclusivo del dueño: ser el contacto del negocio ante el Panel Tukán Central y no poder ser cambiado ni desactivado.
 */
function es_dueno(array $u): bool
{
    return ($u['rol'] ?? '') === 'dueno';
}

/** Corta la página si el usuario no tiene permiso. */
function exigir(bool $permitido, string $mensaje = 'Tu usuario no tiene permiso para esta acción.'): void
{
    if (!$permitido) {
        http_response_code(403);
        vista('error', ['mensaje' => $mensaje], 'Sin permiso · TuPlanner');
        exit;
    }
}

/** Días que le quedan a la demo (null si ya pagó). */
function dias_prueba(array $u): ?int
{
    if ($u['estado'] !== 'prueba' || !$u['prueba_hasta']) {
        return null;
    }
    $hoy = new DateTimeImmutable('today');
    $fin = new DateTimeImmutable($u['prueba_hasta']);
    return $hoy > $fin ? -1 : (int) $hoy->diff($fin)->days;
}

/** Muestra una vista dentro del diseño general. */
function vista(string $nombre, array $datos = [], string $titulo = 'TuPlanner'): void
{
    extract($datos, EXTR_SKIP);
    $u = usuario();
    ob_start();
    require RAIZ . "/app/vistas/$nombre.php";
    $contenido = ob_get_clean();
    require RAIZ . '/app/vistas/_diseno.php';
}

/** Vista del panel del super administrador (Tukán). */
function vista_admin(string $nombre, array $datos = [], string $titulo = 'Panel Tukán'): void
{
    extract($datos, EXTR_SKIP);
    $admin = superadmin();
    ob_start();
    require RAIZ . "/app/vistas/$nombre.php";
    $contenido = ob_get_clean();
    require RAIZ . '/app/vistas/_admin.php';
}

/**
 * Vista pública (página del negocio, portal del cliente, invitación, firma), sin menú del sistema.
 * $marca = datos del negocio para pintar su nombre y color.
 */
function vista_publica(string $nombre, array $datos = [], string $titulo = 'TuPlanner', ?array $marca = null): void
{
    extract($datos, EXTR_SKIP);
    // Idioma del cliente final: si no eligió uno (?lang= o cookie), el de su ficha de cliente o, si no, el del negocio
    $i18nSin = empty($_COOKIE['idioma']) && !isset(tukan_idiomas()[(string) ($_GET['lang'] ?? '')]);
    if ($i18nSin && !getenv('IDIOMA_PRUEBA')) {
        $i18nCid = $i18nNid = null;
        $i18nFuentes = $datos + ['marca' => $marca];
        foreach (['ev', 'c', 'k', 'i', 'oc', 'negocio', 'neg', 'marca'] as $i18nK) {
            $i18nF = $i18nFuentes[$i18nK] ?? null;
            if (!is_array($i18nF)) continue;
            $i18nCid ??= isset($i18nF['cliente_id']) ? (int) $i18nF['cliente_id'] : null;
            $i18nNid ??= isset($i18nF['negocio_id']) ? (int) $i18nF['negocio_id'] : (in_array($i18nK, ['negocio', 'neg'], true) && isset($i18nF['id']) ? (int) $i18nF['id'] : null);
        }
        $GLOBALS['te_idioma_pagina'] = idioma_del_cliente($i18nCid, $i18nNid);
        tukan_idioma_actual(true);
    }
    ob_start();
    require RAIZ . "/app/vistas/$nombre.php";
    $contenido = ob_get_clean();
    // Si el idioma no se pudo saber al arrancar (se sabe recién aquí), la página pública se traduce aquí mismo
    $i18nManual = !isset($GLOBALS['__tukan_traduciendo']) && tukan_idioma_actual() !== 'es';
    if ($i18nManual) ob_start();
    require RAIZ . '/app/vistas/_publico.php';
    if ($i18nManual) echo i18n_html((string) ob_get_clean(), tukan_idioma_actual());
}

function planes(): \TuPlanner\Planes
{
    static $p = null;
    return $p ??= new \TuPlanner\Planes(db());
}

/** WhatsApp de ventas de Tukán (se cambia en el panel del super administrador). */
function whatsapp_ventas(): string
{
    return planes()->ajuste('whatsapp_ventas') ?: '593983662181';
}

function precio_plan(string $codigo): string
{
    foreach (planes()->lista() as $p) {
        if ($p['codigo'] === $codigo) return dinero($p['precio_mensual']);
    }
    return '';
}

/** Super administrador con sesión (o null). */
function superadmin(): ?array
{
    static $a = false;
    if ($a !== false) return $a;
    if (empty($_SESSION['admin_id'])) return $a = null;
    $st = db()->prepare('SELECT id, nombre, email FROM superadmins WHERE id = ? AND activo');
    $st->execute([$_SESSION['admin_id']]);
    return $a = ($st->fetch() ?: null);
}

function registrar_admin(string $accion, ?int $negocioId = null): void
{
    $a = superadmin();
    db()->prepare('INSERT INTO registro_admin (admin_id, negocio_id, accion) VALUES (?,?,?)')
        ->execute([$a['id'] ?? null, $negocioId, mb_substr($accion, 0, 300)]);
}

/** Ayuda e IA del programa (src/Ia.php con la librería compartida src/tukan_ia.php). */
function ia(): \TuPlanner\Ia
{
    static $i = null;
    return $i ??= new \TuPlanner\Ia(db(), modulos());
}

function modulos(): \TuPlanner\Modulos
{
    static $m = null;
    return $m ??= new \TuPlanner\Modulos(db());
}

/** Módulos encendidos de un negocio (se calcula una vez por página; modulos_olvidar() lo vuelve a leer). */
function modulos_de(int $negocioId, bool $olvidar = false): array
{
    static $cache = [];
    if ($olvidar) { $cache = []; return []; }
    return $cache[$negocioId] ??= modulos()->activos($negocioId);
}

function modulos_olvidar(): void
{
    modulos_de(0, true);
}

/**
 * ¿El negocio tiene encendido este módulo? (Anexo B: la única pregunta que se hace en todo el programa.)
 * $negocio: el usuario (negocio_id), una fila de negocios (id) o el id. $id = '' es la base: siempre true.
 */
function modulo_activo(array|int|null $negocio, string $id): bool
{
    if ($id === '') return true;
    $nid = is_int($negocio) ? $negocio : (int) ($negocio['negocio_id'] ?? $negocio['id'] ?? 0);
    if ($nid <= 0) return false;
    return in_array($id, modulos_de($nid), true);
}

/** Si el módulo está apagado, muestra "Este módulo no está en tu plan" (403) y devuelve false. Los datos no se tocan. */
function requiere_modulo(array $u, string $id): bool
{
    if (modulo_activo($u, $id)) return true;
    http_response_code(403);
    vista('modulo_apagado', ['modulo' => $id], \TuPlanner\Modulos::nombre($id) . ' · TuPlanner');
    return false;
}

/** Número escrito con coma o punto -> float (o null si está vacío). */
function numero(mixed $v): ?float
{
    $v = trim((string) $v);
    if ($v === '') return null;
    $v = str_replace(' ', '', $v);
    // 1.234,50 -> 1234.50 ; 1234,50 -> 1234.50 ; 1234.50 -> 1234.50
    if (str_contains($v, ',') && str_contains($v, '.')) $v = str_replace('.', '', $v);
    elseif (preg_match('/^-?\d{1,3}(\.\d{3})+$/', $v)) $v = str_replace('.', '', $v);   // 12.000 = doce mil
    return (float) str_replace(',', '.', $v);
}

/** Texto de un campo del formulario, sin espacios a los lados. */
function campo(string $nombre, string $defecto = ''): string
{
    return trim((string) ($_POST[$nombre] ?? $defecto));
}

/** Formas de pago que se muestran en las listas. */
function metodos_pago(): array
{
    return \TuPlanner\Pagos::METODOS;
}

/** Guarda en el historial del evento quién hizo qué. */
function registrar_cambio(int $negocioId, ?int $eventoId, string $accion, ?array $quien = null, ?string $nombre = null): void
{
    $quien ??= usuario();
    db()->prepare('INSERT INTO registro_cambios (negocio_id, evento_id, usuario_id, quien, accion) VALUES (?,?,?,?,?)')
        ->execute([$negocioId, $eventoId, $quien['id'] ?? null, $nombre ?? ($quien['nombre'] ?? 'Sistema'), mb_substr($accion, 0, 400)]);
}

/** IP del visitante (detrás del túnel de Cloudflare). */
function ip_visitante(): string
{
    return substr((string) ($_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);
}

// Menú de la identidad gráfica común Tukán (docs/LINEA_GRAFICA.md): tk_menu() lo usan el diseño y la pantalla «Más»
require_once __DIR__ . '/menu.php';
