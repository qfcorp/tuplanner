<?php
// Acortador (YOURLS) DE MENTIRA para tests/web_142_acortador.sh: contesta como yourls-api.php y nunca se llama al de verdad.
// shorturl → éxito con la palabra pedida; db-stats → 0 enlaces; token distinto de TokenDePrueba123 → 403.
header('Content-Type: application/json');
if (($_POST['signature'] ?? '') !== 'TokenDePrueba123') { http_response_code(403); echo '{"message":"Please log in"}'; exit; }
$accion = (string) ($_POST['action'] ?? '');
if ($accion === 'db-stats') { echo '{"db-stats":{"total_links":0}}'; exit; }
if ($accion === 'shorturl') {
    echo json_encode(['status' => 'success', 'url' => ['keyword' => (string) ($_POST['keyword'] ?? ''), 'url' => (string) ($_POST['url'] ?? '')]]);
    exit;
}
http_response_code(400);
echo '{"message":"accion"}';
