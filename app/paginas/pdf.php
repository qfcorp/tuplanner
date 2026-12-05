<?php
/**
 * PDF del sistema: /?r=pdf&tipo=<tipo>&id=<id>
 * Cada tipo está en app/pdf/<tipo>.php (cotizacion, contrato, recibo, hoja, invitados, mesas...).
 * El archivo recibe $u (usuario), $negocio (fila de negocios) e $id, y debe terminar con \TuPlanner\Pdf::enviar(...).
 */
$tipo = (string) ($_GET['tipo'] ?? '');
$id = (int) ($_GET['id'] ?? 0);
if (!preg_match('/^[a-z_]+$/', $tipo) || !is_file(RAIZ . "/app/pdf/$tipo.php")) {
    http_response_code(404);
    vista('error', ['mensaje' => 'Ese documento no existe.'], 'PDF · TuPlanner');
    return;
}
// Anexo B: cada PDF es de la base o de un módulo (Modulos::PDFS); con el módulo apagado se explica cómo agregarlo
$moduloPdf = \TuPlanner\Modulos::PDFS[$tipo] ?? null;
if ($moduloPdf === null) {
    http_response_code(404);
    vista('error', ['mensaje' => 'Ese documento no existe.'], 'PDF · TuPlanner');
    return;
}
if (!requiere_modulo($u, $moduloPdf)) return;
$st = db()->prepare('SELECT * FROM negocios WHERE id = ?');
$st->execute([$u['negocio_id']]);
$negocio = $st->fetch();
\TuPlanner\Pdf::$idioma = idioma_pdf($tipo, $id, (int) $u['negocio_id']);   // el cliente final recibe su documento en SU idioma
try {
    require RAIZ . "/app/pdf/$tipo.php";
} catch (RuntimeException $e) {
    vista('error', ['mensaje' => $e->getMessage()], 'PDF · TuPlanner');
}
