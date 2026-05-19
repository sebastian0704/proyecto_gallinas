<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/http.php';
require_once __DIR__ . '/modules/lotes.php';
require_once __DIR__ . '/modules/produccion.php';
require_once __DIR__ . '/modules/alimentacion.php';
require_once __DIR__ . '/modules/ventas.php';
require_once __DIR__ . '/modules/gastos.php';
require_once __DIR__ . '/modules/reportes.php';
require_once __DIR__ . '/modules/usuarios.php';

try {
    $data = readJsonInput();
    $modulo = (string) requireValue($data, 'modulo');
    $accion = (string) requireValue($data, 'accion');

    $result = match ($modulo) {
        'lotes' => handleLotes($accion, $data),
        'produccion' => handleProduccion($accion, $data),
        'alimentacion' => handleAlimentacion($accion, $data),
        'ventas' => handleVentas($accion, $data),
        'gastos' => handleGastos($accion, $data),
        'reportes' => handleReportes($accion, $data),
        'usuarios' => handleUsuarios($accion, $data),
        default => null,
    };

    if ($result === null) {
        respond(false, null, 'Modulo no soportado', 404);
    }

    respond(true, $result);
} catch (Throwable $e) {
    respond(false, null, $e->getMessage(), 500);
}
