<?php
session_start();
require_once('conexion.php');
require_once('csrf.php');
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(["error" => "no_session"]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validarCsrf()) {
    http_response_code(403);
    echo json_encode(['error' => 'solicitud_invalida']);
    exit();
}

$con = retornarConexion();
$id_usuario = $_SESSION['id_usuario'];
$id_producto = (int)($_POST['id_producto'] ?? 0);
$accion = $_POST['accion'] ?? '';
if ($id_producto <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'producto_invalido']);
    exit();
}

if ($accion === 'agregar') {
    $stmt = mysqli_prepare($con, "INSERT IGNORE INTO favoritos (id_usuario, id_producto) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ii", $id_usuario, $id_producto);
    mysqli_stmt_execute($stmt);
    echo json_encode(["ok" => true, "accion" => "agregado"]);
} elseif ($accion === 'eliminar') {
    $stmt = mysqli_prepare($con, "DELETE FROM favoritos WHERE id_usuario = ? AND id_producto = ?");
    mysqli_stmt_bind_param($stmt, "ii", $id_usuario, $id_producto);
    mysqli_stmt_execute($stmt);
    echo json_encode(["ok" => true, "accion" => "eliminado"]);
} else {
    echo json_encode(["error" => "accion_invalida"]);
}
?>
