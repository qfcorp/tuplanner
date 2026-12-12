<?php
/**
 * 🔗 Achicar enlaces (pieza src/tukan_acortador.php). public/index.php ya revisó la sesión y que el módulo «acortador» esté encendido.
 * POST: pedidos de la pantalla y del botón bajo las cajas de texto → JSON (si el CSRF no cuadra: JSON con 403, nunca una página).
 * GET: la pantalla dentro del diseño del programa.
 */
if (es_post()) {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    if (!hash_equals(token_csrf(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'La página caducó. Recárguela e intente de nuevo.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    echo json_encode(tukan_acortador_atender($_POST), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
vista('acortador', [], 'Achicar enlaces · TuPlanner');
