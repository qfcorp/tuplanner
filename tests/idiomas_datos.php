<?php
declare(strict_types=1);
/**
 * Datos de ejemplo para recorrer TODAS las pantallas en otro idioma (tests/idiomas_recorrido.sh).
 * Crea un negocio (plan quinta), un cliente con idioma propio (argumento 1, por defecto en), un evento con cotización aceptada,
 * contrato firmado, pagos, invitados, mesas, plano, formulario, personal, proveedor, orden de compra y extras.
 * Imprime una línea por dato: «clave=valor» (ids y enlaces secretos) para que el recorrido los use.
 * Uso: TUPLANNER_DB_NAME=tuplanner_idiomas_prueba … php tests/idiomas_datos.php [idioma_del_cliente]
 */
require __DIR__ . '/base.php';
use TuPlanner\{Anexos, Compras, Contratos, Cotizaciones, Cuestionarios, DiaEvento, Eventos, Idioma, Invitados, Pagos, Planos};

$idioma = $argv[1] ?? 'en';
$db = base_limpia();
[$nid, $dueno] = negocio_prueba($db);
$salon = espacio_id($db, $nid, 'Salón principal');
$hoy = new DateTimeImmutable('today');
$ev = new Eventos($db); $cot = new Cotizaciones($db); $pag = new Pagos($db); $con = new Contratos($db);
$inv = new Invitados($db); $dia = new DiaEvento($db); $cues = new Cuestionarios($db); $pl = new Planos($db); $co = new Compras($db);
$db->prepare('UPDATE usuarios SET telefono = ? WHERE id = ?')->execute(['0991234567', $dueno['id']]);

$cliente = $ev->guardarCliente($nid, ['nombre' => 'Cliente de Muestra', 'telefono' => '0991112233', 'email' => 'cliente' . bin2hex(random_bytes(2)) . '@prueba.ec', 'identificacion' => '1710034065']);
Idioma::guardarCliente($db, $nid, $cliente, $idioma);
$e1 = $ev->crear($nid, ['cliente_id' => $cliente, 'tipo' => 'boda', 'nombre' => 'Boda de Muestra', 'fecha' => $hoy->modify('+40 days')->format('Y-m-d'),
    'hora_inicio' => '18:00', 'hora_fin' => '23:00', 'invitados' => 120, 'espacios' => [$salon]], (int) $dueno['id'], $hoy);
$paq = (int) $db->query("SELECT id FROM paquetes WHERE negocio_id = $nid AND nombre = 'Paquete Boda Oro'")->fetchColumn();
$c1 = $cot->crear($nid, $e1, $paq ?: null, (int) $dueno['id'], $hoy);
$cot->enviar($nid, $c1, $dueno);
$cot->aceptar($nid, $c1, 'Cliente de Muestra', '1.2.3.4', null, $hoy);
$reserva = (float) $pag->cuotas($e1, $hoy)[0]['monto'];
$pag->registrar($nid, $e1, ['monto' => $reserva, 'metodo' => 'transferencia'], $dueno);
$k = $con->generar($nid, $e1, null, $dueno, $hoy);
$con->enviar($nid, $k, $dueno);
$K = $con->obtener($nid, $k);
$con->firmar($K['token'], 'Cliente de Muestra', '1710034065', firma_png(), true, '9.8.7.6', 'Prueba');
// Invitados y mesas
$inv->crearMesas($nid, $e1, 3, 10);
foreach (['Ana Pérez' => 2, 'Luis Mora' => 1, 'Familia Soto' => 4] as $n => $p) $inv->guardar($nid, $e1, null, ['nombre' => $n, 'pases' => $p, 'grupo' => 'Familia', 'telefono' => '0987654321']);
// Plano del evento
try { $pl->crearParaEvento($nid, $e1, null, 12, 20, $dueno); } catch (Throwable $e) { fwrite(STDERR, 'plano: ' . $e->getMessage() . "\n"); }
// Formulario
$cues->copiarPlantilla($nid, $e1);
// Día del evento: cronograma de ejemplo, personal, proveedor
try { $dia->cargarEjemplo($nid, $e1); } catch (Throwable $e) { fwrite(STDERR, 'cronograma: ' . $e->getMessage() . "\n"); }
$p1 = $dia->guardarPersona($nid, null, ['nombre' => 'María Capitana', 'rol' => 'capitan', 'telefono' => '0991234567', 'pago_evento' => 60]);
$dia->asignar($nid, $e1, $p1, ['hora_entrada' => '15:30', 'hora_salida' => '23:30', 'pago' => 60]);
$pv = $dia->guardarProveedor($nid, null, ['nombre' => 'DJ Sonido Total', 'servicio' => 'musica', 'telefono' => '0990001122']);
$dia->agregarProveedorEvento($nid, $e1, ['proveedor_id' => $pv, 'servicio' => 'musica', 'costo' => 300, 'hora_llegada' => '15:00']);
try { $c = $co->crear($nid, ['proveedor_id' => $pv, 'evento_id' => $e1, 'estado' => 'cotizacion'], [['descripcion' => 'Sonido y luces', 'cantidad' => 1, 'precio_unitario' => 300]], $dueno, $hoy); echo "compra=$c\n"; } catch (Throwable $e) { fwrite(STDERR, 'compra: ' . $e->getMessage() . "\n"); }

$f = fn(string $sql) => $db->query($sql)->fetchColumn();
echo "nid=$nid\nemail=" . $dueno['email'] . "\ncliente=$cliente\nevento=$e1\ncot=$c1\ncontrato=$k\npersonal=$p1\nproveedor=$pv\n";
echo 'tok_portal=' . $f("SELECT token_cliente FROM eventos WHERE id = $e1") . "\n";
echo 'tok_cot=' . $f("SELECT token FROM cotizaciones WHERE id = $c1") . "\n";
echo 'tok_contrato=' . $K['token'] . "\n";
echo 'tok_puerta=' . $f("SELECT token_puerta FROM eventos WHERE id = $e1") . "\n";
echo 'tok_vivo=' . $f("SELECT token_vivo FROM eventos WHERE id = $e1") . "\n";
echo 'tok_encuesta=' . $f("SELECT token_encuesta FROM eventos WHERE id = $e1") . "\n";
echo 'tok_invitado=' . $f("SELECT token FROM invitados WHERE evento_id = $e1 ORDER BY id LIMIT 1") . "\n";
echo 'tok_staff=' . $f("SELECT token FROM personal WHERE id = $p1") . "\n";
echo 'slug=' . $f("SELECT slug FROM negocios WHERE id = $nid") . "\n";
echo 'plano=' . $f("SELECT id FROM planos WHERE evento_id = $e1") . "\n";
echo 'pago=' . $f("SELECT id FROM pagos WHERE evento_id = $e1 ORDER BY id LIMIT 1") . "\n";
echo 'tok_proveedor=' . $f("SELECT token FROM proveedores WHERE id = $pv") . "\n";
