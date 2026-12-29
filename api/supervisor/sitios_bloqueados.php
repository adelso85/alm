<?php
header('Content-Type: application/json; charset=utf-8');

$deviceId = isset($_GET['device_id']) ? trim($_GET['device_id']) : '';
if ($deviceId === '') {
    http_response_code(400);
    echo json_encode(['error' => 'device_id requerido']);
    exit;
}

$mysqli = new mysqli('127.0.0.1', 'usuario_db', 'clave_db', 'supervisor_db');
if ($mysqli->connect_errno) {
    http_response_code(500);
    echo json_encode(['error' => 'Error de conexion DB']);
    exit;
}
$mysqli->set_charset('utf8mb4');

$stmt = $mysqli->prepare(
    'SELECT dominio FROM sitios_bloqueados WHERE dispositivo_id = ? AND activo = 1'
);
$stmt->bind_param('s', $deviceId);
$stmt->execute();
$result = $stmt->get_result();

$dominios = [];
while ($row = $result->fetch_assoc()) {
    $dom = strtolower(trim($row['dominio'], " \t\n\r\0\x0B."));
    if (str_starts_with($dom, 'www.')) {
        $dom = substr($dom, 4);
    }
    if ($dom !== '') {
        $dominios[] = $dom;
    }
}

echo json_encode([
    'device_id' => $deviceId,
    'domains' => array_values(array_unique($dominios))
]);
