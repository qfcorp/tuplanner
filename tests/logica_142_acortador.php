<?php
/**
 * 🔗 Achicar enlaces (12 dic 2026): el módulo «acortador», sin precio, que TODO plan trae (Modulos::INCLUIDOS_EN_TODOS), no se ofrece a la venta,
 * no gasta los módulos a elegir del Básico y se apaga por negocio (sin descuento); la ruta es del módulo y la copia de la pieza es idéntica.
 * La pieza con el acortador DE MENTIRA (opción 'http') y la base de verdad: historial y ajustes por negocio. Las pantallas (GET, POST con y
 * sin CSRF, menú, módulo apagado) y los correos (correo_cuerpo) se prueban por HTTP en tests/web_142_acortador.sh.
 */
use TuPlanner\Modulos;

require_once RAIZ . '/src/tukan_acortador.php';

$db = base_limpia();
$mods = new Modulos($db);
$cat = $mods->catalogo();

titulo('1. El módulo');
check('Existe, con ícono, sin precio y sin dependencias', ['Achicar enlaces', '🔗', 0.0, []], [$cat['acortador']['nombre'], $cat['acortador']['icono'], $cat['acortador']['precio_mensual'], $cat['acortador']['depende_de']]);
check('Todo plan lo trae (INCLUIDOS_EN_TODOS)', true, in_array('acortador', Modulos::INCLUIDOS_EN_TODOS, true));
check('Cada plan lo trae en su lista de módulos', [true, true], array_map(fn($p) => in_array('acortador', $p['modulos'], true), array_values($mods->planes())));
check('No se ofrece a la venta (aLaVenta lo quita)', [['paquetes']], [Modulos::aLaVenta(['acortador', 'paquetes'])]);
check('csvPlan no lo guarda', 'paquetes', Modulos::csvPlan(['paquetes', 'acortador']));
check('La ruta /?r=acortador es del módulo', 'acortador', Modulos::RUTAS['acortador'] ?? null);
check('Las 2 tablas están en la migración', [true, true], [(bool) $db->query("SELECT to_regclass('tukan_acortador_enlaces') IS NOT NULL")->fetchColumn(), (bool) $db->query("SELECT to_regclass('tukan_acortador_ajustes') IS NOT NULL")->fetchColumn()]);

titulo('2. Un negocio: encendido, apagado y sin costo');
$a = (new \TuPlanner\Altas($db))->crearNegocioConDueno('Eventos Enlaces', 'Dueña Enlaces', '0990000000', 'enlaces' . random_int(100, 999) . '@prueba.ec', 'claveSegura1', 'esencial', 'Quito', 'super');
$nid = (int) $a['negocio_id'];
$db->exec("UPDATE negocios SET estado = 'activo', activo_hasta = CURRENT_DATE + 30 WHERE id = $nid");
$e = $mods->estado($nid);
check('Encendido por defecto y del plan, sin gastar módulos a elegir', [true, true, []], [$mods->activo($nid, 'acortador'), in_array('acortador', $e['del_plan'], true), $e['elegidos']]);
$precio = $e['mensual'];
$r = $mods->cambiar($nid, [], ['acortador']);
check('Se apaga por negocio: «quitado», sin descuento y el precio no cambia', [false, ['acortador'], 0.0, $precio], [$mods->activo($nid, 'acortador'), $r['estado']['quitados'], $r['estado']['descuento'], $r['estado']['mensual']]);
$mods->cambiar($nid, ['acortador'], []);
check('Vuelve a encenderse', [true, []], [$mods->activo($nid, 'acortador'), $mods->estado($nid)['quitados']]);

titulo('3. La pieza compartida');
$compartida = '/home/claude/tukan-central/compartido/tukan_acortador.php';
check('Idéntica a la compartida (si tukan-central está a mano)', true, !is_file($compartida) || hash_file('sha256', RAIZ . '/src/tukan_acortador.php') === hash_file('sha256', $compartida));
$cuenta = (string) $nid;
$activo = true;
tukan_acortador_config(['programa' => 'TuPlanner', 'pdo' => fn () => $db, 'cliente' => function () use (&$cuenta) { return $cuenta; }, 'usuario' => fn () => '1',
    'activo' => function () use (&$activo) { return $activo; }, 'admin' => fn () => true, 'url' => '/?r=acortador', 'csrf' => fn () => 'tok', 'csrf_campo' => 'csrf', 'idioma' => fn () => 'es',
    'http' => fn (array $d) => $d['action'] === 'shorturl' ? [200, ['status' => 'success', 'url' => ['keyword' => $d['keyword'], 'url' => $d['url']]]] : [200, ['db-stats' => ['total_links' => 0]]]]);
$r = tukan_acortador_atender(['accion' => 'achicar', 'url' => 'https://tuplanner.tukanec.com/?r=cot&t=0123456789abcdef0123', 'dominio' => 'ir.qfcorp.pro']);
check('Achica con el acortador de mentira', 1, preg_match('~^https://ir\.qfcorp\.pro/[a-z2-9]{7}$~', $r['corto'] ?? ''));
check('El historial queda en la base del programa, con el negocio', [(string) $nid, 'manual'], array_values($db->query('SELECT cliente_ref, origen FROM tukan_acortador_enlaces ORDER BY id DESC LIMIT 1')->fetch(PDO::FETCH_NUM)));
check('Ajustes por negocio', true, tukan_acortador_guardar_ajustes(['auto_correo' => '0']) && tukan_acortador_ajustes()['auto_correo'] === '0' && tukan_acortador_ajustes('999999')['auto_correo'] === '1');
$activo = false;
check('Módulo apagado: sin botón y la pantalla avisa', ['', true], [tukan_acortador_html(), str_contains(tukan_acortador_pagina_html(), 'no está encendido')]);
