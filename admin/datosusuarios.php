<?php
require_once '../php/admin_api.php';
$conexion = retornarConexion();
$accion = $_GET['accion'] ?? '';

try {
    if ($accion === 'listar') {
        $resultado = mysqli_query($conexion,
            'SELECT id_usuario, nombre_usuario, correo, rol, fecha_registro
             FROM usuarios'
        );
        respuestaApi(mysqli_fetch_all($resultado, MYSQLI_ASSOC));
    }
    if ($accion === 'consultar') {
        $id = idApi('id_usuario');
        $stmt = mysqli_prepare($conexion,
            'SELECT id_usuario, nombre_usuario, correo, rol
             FROM usuarios
             WHERE id_usuario = ?'
        );
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        respuestaApi(mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC));
    }

    exigirPost();
    if ($accion === 'borrar') {
        $id = idApi('id_usuario');
        if ($id === (int)$_SESSION['id_usuario']) {
            respuestaApi(['error' => 'No puede borrar su propia cuenta'], 400);
        }
        $stmt = mysqli_prepare($conexion, 'DELETE FROM usuarios WHERE id_usuario = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        respuestaApi(mysqli_stmt_execute($stmt));
    }

    $nombre = trim((string)($_POST['nombre_usuario'] ?? ''));
    $correo = trim((string)($_POST['correo'] ?? ''));
    $rol = (string)($_POST['rol'] ?? '');
    if ($nombre === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)
        || !in_array($rol, ['cliente', 'empleado', 'admin'], true)) {
        respuestaApi(['error' => 'Datos de usuario inválidos'], 400);
    }

    if ($accion === 'agregar') {
        $contrasena = (string)($_POST['contrasena'] ?? '');
        if (strlen($contrasena) < 6) {
            respuestaApi(['error' => 'La contraseña debe tener al menos seis caracteres'], 400);
        }
        $hash = password_hash($contrasena, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conexion,
            'INSERT INTO usuarios (nombre_usuario, correo, rol, contrasena)
             VALUES (?, ?, ?, ?)'
        );
        mysqli_stmt_bind_param($stmt, 'ssss', $nombre, $correo, $rol, $hash);
        respuestaApi(mysqli_stmt_execute($stmt));
    }
    if ($accion === 'modificar') {
        $id = idApi('id_usuario');
        $stmt = mysqli_prepare($conexion,
            'UPDATE usuarios
             SET nombre_usuario = ?, correo = ?, rol = ?
             WHERE id_usuario = ?'
        );
        mysqli_stmt_bind_param($stmt, 'sssi', $nombre, $correo, $rol, $id);
        respuestaApi(mysqli_stmt_execute($stmt));
    }
    respuestaApi(['error' => 'Operación desconocida'], 400);
} catch (Throwable $error) {
    errorApi($error);
}
