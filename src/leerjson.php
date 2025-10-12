<?php
// Encabezados para devolver JSON y permitir CORS (si se necesita)
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *'); // quitar o restringir en producción
include "conex.php";
// Consulta
$sql = "SELECT id, vendedor, direccion, fechaventa FROM vendedor";
$con_sql = mysqli_query($conexion, $sql);

// Comprobar error en la consulta
if (!$con_sql) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Error en la consulta: ' . mysqli_error($conexion)
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Recorrer resultados y armar array
$data = [];
while ($row = mysqli_fetch_assoc($con_sql)) {
    $data[] = $row;
}

// Respuesta
echo json_encode([
    'success' => true,
    'count' => count($data),
    'data' => $data
], JSON_UNESCAPED_UNICODE);
