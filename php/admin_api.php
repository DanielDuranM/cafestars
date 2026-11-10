<?php
require_once __DIR__ . '/validar_admin.php';
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/csrf.php';

header('Content-Type: application/json; charset=utf-8');

function respuestaApi($datos, int $estado = 200): void
{
    http_response_code($estado);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit();
}

function exigirPost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validarCsrf()) {
        respuestaApi(['error' => 'Solicitud no autorizada'], 403);
    }
}

function idApi(string $campo): int
{
    $id = filter_input(INPUT_POST, $campo, FILTER_VALIDATE_INT);
    if (!$id) $id = filter_input(INPUT_GET, $campo, FILTER_VALIDATE_INT);
    if (!$id || $id <= 0) respuestaApi(['error' => 'Identificador inválido'], 400);
    return (int)$id;
}

function errorApi(Throwable $error): void
{
    error_log('CafeStars: ' . $error->getMessage());
    respuestaApi(['error' => 'No fue posible completar la operación'], 400);
}
