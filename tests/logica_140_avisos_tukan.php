<?php
/**
 * Avisos de Tukán (4 dic 2026): el módulo «avisos_tukan» sin precio, que TODO plan trae (Modulos::INCLUIDOS_EN_TODOS), no se ofrece a la venta,
 * no gasta los módulos a elegir del Básico, se apaga por negocio (sin descuento) y no se guarda en la lista del plan.
 * La pantalla (ventana, campanita, quién la ve) se prueba con un navegador: tests/prueba_web_avisos.sh.
 */
use TuPlanner\Modulos;

$db = base_limpia();
$mods = new Modulos($db);
$cuenta = fn(string $sql) => (int) $db->query($sql)->fetchColumn();
$cat = $mods->catalogo();

titulo('1. El módulo');
check('Existe, con ícono, sin precio y sin dependencias', ['Avisos de Tukán', '🔔', 0.0, []], [$cat['avisos_tukan']['nombre'], $cat['avisos_tukan']['icono'], $cat['avisos_tukan']['precio_mensual'], $cat['avisos_tukan']['depende_de']]);
check('Todo plan lo trae (INCLUIDOS_EN_TODOS)', ['avisos_tukan', 'bienvenida_tukan', 'acortador'], Modulos::INCLUIDOS_EN_TODOS);
check('Es de «*» (todos) pero no es «solo a pedido»', [true, false], [in_array('avisos_tukan', Modulos::parse('*'), true), in_array('avisos_tukan', Modulos::SOLO_A_PEDIDO, true)]);
check('Cada plan lo trae en su lista de módulos', [true, true], array_map(fn($p) => in_array('avisos_tukan', $p['modulos'], true), array_values($mods->planes())));
check('No se ofrece a la venta (aLaVenta lo quita)', [['paquetes']], [Modulos::aLaVenta(['avisos_tukan', 'paquetes'])]);
check('Los planes con lista corta lo traen igual (conIncluidos)', ['paquetes', 'avisos_tukan', 'bienvenida_tukan', 'acortador'], Modulos::conIncluidos(['paquetes']));

titulo('2. Lista del plan: no se guarda');
check('csvPlan de «todos» sigue siendo «*» (con o sin Avisos)', ['*', '*'], [Modulos::csvPlan(Modulos::todos()), Modulos::csvPlan(Modulos::aLaVenta(Modulos::todos()))]);
check('csvPlan de una lista corta no guarda Avisos', 'paquetes', Modulos::csvPlan(['paquetes', 'avisos_tukan']));
$mods->guardarCatalogo([], ['esencial' => ['paquetes', 'avisos_tukan']]);
check('Guardar un plan con Avisos marcado no lo escribe en la base y el plan lo sigue trayendo', ['paquetes', ['paquetes', 'avisos_tukan', 'bienvenida_tukan', 'acortador']],
      [$db->query("SELECT modulos FROM planes WHERE codigo = 'esencial'")->fetchColumn(), (new Modulos($db))->planes()['esencial']['modulos']]);

titulo('3. Un negocio: encendido, apagado y sin costo');
$a = (new \TuPlanner\Altas($db))->crearNegocioConDueno('Agencia Avisos', 'Dueña Avisos', '0990000000', 'avisos@prueba.ec', 'claveSegura1', 'esencial', 'Quito', 'super');
$nid = (int) $a['negocio_id'];
$db->exec("UPDATE negocios SET estado = 'activo', activo_hasta = CURRENT_DATE + 30 WHERE id = $nid");
$e = $mods->estado($nid);
check('El negocio del Básico lo tiene encendido, del plan, sin gastar módulos a elegir', [true, ['paquetes', 'avisos_tukan', 'bienvenida_tukan', 'acortador'], [], $e['modulos_elegir']], [$mods->activo($nid, 'avisos_tukan'), $e['del_plan'], $e['elegidos'], $e['por_elegir']]);
$precio = $e['mensual'];
check('No suma al precio (los extras valen 0)', 0.0, $e['precio_extra']);
$r = $mods->cambiar($nid, [], ['avisos_tukan']);
check('Se apaga por negocio: queda «quitado», sin descuento y el precio no cambia', [false, ['avisos_tukan'], 0.0, $precio],
      [$mods->activo($nid, 'avisos_tukan'), $r['estado']['quitados'], $r['estado']['descuento'], $r['estado']['mensual']]);
check('Apagarlo no toca otros módulos (los a elegir siguen igual)', $e['por_elegir'], $mods->estado($nid)['por_elegir']);
$mods->cambiar($nid, ['avisos_tukan'], []);
check('Vuelve a encenderse', [true, []], [$mods->activo($nid, 'avisos_tukan'), $mods->estado($nid)['quitados']]);

titulo('4. Demo con módulos elegidos: Avisos sigue la regla de «quitados»');
$db->exec("UPDATE negocios SET estado = 'prueba', modulos_prueba = 'plano' WHERE id = $nid");
check('Demo con módulos elegidos: también trae Avisos', ['plano', 'avisos_tukan', 'bienvenida_tukan', 'acortador'], (new Modulos($db))->activos($nid));
