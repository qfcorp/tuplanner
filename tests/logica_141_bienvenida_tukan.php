<?php
/**
 * Bienvenida de Tukán (11 dic 2026): el módulo «bienvenida_tukan», sin precio, que TODO plan trae (Modulos::INCLUIDOS_EN_TODOS), no se ofrece
 * a la venta, no gasta los módulos a elegir del Básico y se apaga por negocio (sin descuento). La pantalla (quién ve la ventana) se prueba
 * por HTTP en tests/web_141_bienvenida_tukan.sh. Aquí también: la copia de la pieza es idéntica a la compartida y decide bien.
 */
use TuPlanner\Modulos;

require_once RAIZ . '/src/tukan_bienvenida.php';

$db = base_limpia();
$mods = new Modulos($db);
$cat = $mods->catalogo();

titulo('1. El módulo');
check('Existe, con ícono, sin precio y sin dependencias', ['Bienvenida de Tukán', '👋', 0.0, []], [$cat['bienvenida_tukan']['nombre'], $cat['bienvenida_tukan']['icono'], $cat['bienvenida_tukan']['precio_mensual'], $cat['bienvenida_tukan']['depende_de']]);
check('Todo plan lo trae (INCLUIDOS_EN_TODOS)', true, in_array('bienvenida_tukan', Modulos::INCLUIDOS_EN_TODOS, true));
check('Cada plan lo trae en su lista de módulos', [true, true], array_map(fn($p) => in_array('bienvenida_tukan', $p['modulos'], true), array_values($mods->planes())));
check('No se ofrece a la venta (aLaVenta lo quita)', [['paquetes']], [Modulos::aLaVenta(['bienvenida_tukan', 'paquetes'])]);
check('csvPlan no lo guarda', 'paquetes', Modulos::csvPlan(['paquetes', 'bienvenida_tukan']));

titulo('2. Un negocio: encendido, apagado y sin costo');
$a = (new \TuPlanner\Altas($db))->crearNegocioConDueno('Quinta Bienvenida', 'Dueña Bienvenida', '0990000000', 'bienvenida' . random_int(100, 999) . '@prueba.ec', 'claveSegura1', 'esencial', 'Quito', 'super');
$nid = (int) $a['negocio_id'];
$db->exec("UPDATE negocios SET estado = 'activo', activo_hasta = CURRENT_DATE + 30 WHERE id = $nid");
$e = $mods->estado($nid);
check('Encendido por defecto y del plan, sin gastar módulos a elegir', [true, true, []], [$mods->activo($nid, 'bienvenida_tukan'), in_array('bienvenida_tukan', $e['del_plan'], true), $e['elegidos']]);
check('Sin guardar nada propio en el negocio (los que ya existían también la tienen: no hay migración)', 0, (int) $db->query("SELECT count(*) FROM negocios WHERE id = $nid AND modulos_extra LIKE '%bienvenida_tukan%'")->fetchColumn());
$precio = $e['mensual'];
$r = $mods->cambiar($nid, [], ['bienvenida_tukan']);
check('Se apaga por negocio: «quitado», sin descuento y el precio no cambia', [false, ['bienvenida_tukan'], 0.0, $precio], [$mods->activo($nid, 'bienvenida_tukan'), $r['estado']['quitados'], $r['estado']['descuento'], $r['estado']['mensual']]);
check('Avisos de Tukán sigue encendido', true, $mods->activo($nid, 'avisos_tukan'));
$mods->cambiar($nid, ['bienvenida_tukan'], []);
check('Vuelve a encenderse', [true, []], [$mods->activo($nid, 'bienvenida_tukan'), $mods->estado($nid)['quitados']]);

titulo('3. La pieza compartida');
check('Trae las funciones', [true, true, true], [function_exists('tukan_bienvenida_config'), function_exists('tukan_bienvenida_html'), function_exists('tukan_bienvenida_decidir')]);
check('Idéntica a la compartida (si tukan-central está a mano)', true, !is_file('/home/claude/tukan-central/compartido/tukan_bienvenida.php') || md5_file(RAIZ . '/src/tukan_bienvenida.php') === md5_file('/home/claude/tukan-central/compartido/tukan_bienvenida.php'));
$ctx = fn(int $dias) => ['activo' => true, 'usuario' => ['id' => '1', 'nombre' => 'Ana'], 'cliente' => ['ref' => '5', 'nombre' => 'Quinta Ana', 'creado' => time() - $dias * 86400], 'dias' => 30, 'ahora' => time()];
check('Cuenta de hace 2 días sí; de hace 40 días no; sin usuario no', [true, true, true], [tukan_bienvenida_decidir($ctx(2)) !== null, tukan_bienvenida_decidir($ctx(40)) === null, tukan_bienvenida_decidir(['usuario' => null] + $ctx(2)) === null]);
