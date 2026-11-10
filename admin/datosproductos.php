<?php
require_once '../php/admin_api.php';
$conexion = retornarConexion();
$accion = $_GET['accion'] ?? '';

try {
    if ($accion === 'listar') {
        $resultado = mysqli_query($conexion, 'SELECT * FROM productos');
        respuestaApi(mysqli_fetch_all($resultado, MYSQLI_ASSOC));
    }
    if ($accion === 'consultar') {
        $id = idApi('id_producto');
        $stmt = mysqli_prepare($conexion, 'SELECT * FROM productos WHERE id_producto = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        respuestaApi(mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC));
    }

    exigirPost();
    if ($accion === 'borrar') {
        $id = idApi('id_producto');
        $stmt = mysqli_prepare($conexion, 'DELETE FROM productos WHERE id_producto = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        respuestaApi(mysqli_stmt_execute($stmt));
    }

    $nombre = trim((string)($_POST['nombre'] ?? ''));
    $tipo = (string)($_POST['tipo'] ?? '');
    $precio = filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT);
    $estado = (string)($_POST['estado'] ?? '');
    $descripcion = trim((string)($_POST['descripcion'] ?? ''));
    if ($nombre === '' || !in_array($tipo, ['Café', 'Queque', 'Bebida', 'Otro'], true)
        || $precio === false || $precio === null || $precio < 0
        || !in_array($estado, ['Activo', 'Inactivo'], true)) {
        respuestaApi(['error' => 'Datos de producto inválidos'], 400);
    }

    if ($accion === 'agregar') {
        $stmt = mysqli_prepare($conexion,
            'INSERT INTO productos (nombre, tipo, precio, estado, descripcion)
             VALUES (?, ?, ?, ?, ?)'
        );
        mysqli_stmt_bind_param($stmt, 'ssdss', $nombre, $tipo, $precio, $estado, $descripcion);
        respuestaApi(mysqli_stmt_execute($stmt));
    }
    if ($accion === 'modificar') {
        $id = idApi('id_producto');
        $stmt = mysqli_prepare($conexion,
            'UPDATE productos
             SET nombre = ?, tipo = ?, precio = ?, estado = ?, descripcion = ?
             WHERE id_producto = ?'
        );
        mysqli_stmt_bind_param($stmt, 'ssdssi', $nombre, $tipo, $precio, $estado, $descripcion, $id);
        respuestaApi(mysqli_stmt_execute($stmt));
    }
    respuestaApi(['error' => 'Operación desconocida'], 400);
} catch (Throwable $error) {
    errorApi($error);
}
