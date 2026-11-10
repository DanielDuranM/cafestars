<?php
require_once '../php/admin_api.php';
require_once '../php/ReglasPedido.php';
$conexion = retornarConexion();
$accion = $_GET['accion'] ?? '';

try {
    if ($accion === 'listar') {
        $resultado = mysqli_query($conexion, 'SELECT * FROM pedidos ORDER BY fecha_pedido DESC');
        respuestaApi(mysqli_fetch_all($resultado, MYSQLI_ASSOC));
    }
    if ($accion === 'consultar') {
        $id = idApi('id_pedido');
        $stmt = mysqli_prepare($conexion, 'SELECT * FROM pedidos WHERE id_pedido = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        respuestaApi(mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC));
    }

    exigirPost();
    if ($accion === 'borrar') {
        $id = idApi('id_pedido');
        $stmt = mysqli_prepare($conexion, 'DELETE FROM pedidos WHERE id_pedido = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        respuestaApi(mysqli_stmt_execute($stmt));
    }

    $idUsuario = filter_input(INPUT_POST, 'id_usuario', FILTER_VALIDATE_INT);
    $fechaOriginal = (string)($_POST['fecha_pedido'] ?? '');
    $instante = strtotime(str_replace('T', ' ', $fechaOriginal));
    $fecha = $instante === false ? '' : date('Y-m-d H:i:s', $instante);
    $estado = (string)($_POST['estado'] ?? '');
    $total = filter_input(INPUT_POST, 'total', FILTER_VALIDATE_FLOAT);
    if (!$idUsuario
        || $fecha === ''
        || !in_array($estado,
        ['Pendiente',
        'Preparando',
        'Listo',
        'Entregado',
        'Cancelado'],
        true)
        || $total === false || $total === null || $total < 0) {
        respuestaApi(['error' => 'Datos de pedido inválidos'], 400);
    }

    if ($accion === 'agregar') {
        if ($estado !== 'Pendiente') respuestaApi(['error' => 'Un pedido nuevo inicia pendiente'], 400);
        $stmt = mysqli_prepare($conexion,
            'INSERT INTO pedidos (id_usuario, fecha_pedido, estado, total)
             VALUES (?, ?, ?, ?)'
        );
        mysqli_stmt_bind_param($stmt, 'issd', $idUsuario, $fecha, $estado, $total);
        respuestaApi(mysqli_stmt_execute($stmt));
    }
    if ($accion === 'modificar') {
        $id = idApi('id_pedido');
        $consulta = mysqli_prepare($conexion, 'SELECT estado FROM pedidos WHERE id_pedido = ?');
        mysqli_stmt_bind_param($consulta, 'i', $id);
        mysqli_stmt_execute($consulta);
        $actual = mysqli_fetch_assoc(mysqli_stmt_get_result($consulta));
        if (!$actual
            || ($estado !== $actual['estado']
            && !ReglasPedido::puedeCambiarEstado($actual['estado'],
            $estado))) {
            respuestaApi(['error' => 'Cambio de estado no permitido'], 400);
        }
        $stmt = mysqli_prepare($conexion,
            'UPDATE pedidos
             SET id_usuario = ?, fecha_pedido = ?, estado = ?, total = ?
             WHERE id_pedido = ?'
        );
        mysqli_stmt_bind_param($stmt, 'issdi', $idUsuario, $fecha, $estado, $total, $id);
        respuestaApi(mysqli_stmt_execute($stmt));
    }
    respuestaApi(['error' => 'Operación desconocida'], 400);
} catch (Throwable $error) {
    errorApi($error);
}
