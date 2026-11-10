<?php
session_start();
require_once('php/conexion.php');
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conexion = retornarConexion();
    $usuario = trim($_POST['usuario']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conexion,
        "SELECT id_usuario, nombre_usuario, correo, contrasena, rol
         FROM usuarios
         WHERE correo = ? OR nombre_usuario = ?"
    );
    mysqli_stmt_bind_param($stmt, "ss", $usuario, $usuario);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($res)) {
        if (password_verify($password, $row['contrasena'])) {
            session_regenerate_id(true);
            $_SESSION['usuario'] = $row['nombre_usuario'];
            $_SESSION['id_usuario'] = $row['id_usuario'];
            $_SESSION['rol'] = $row['rol'];
            header("Location: index.php");
            exit();
        } else {
            $mensaje = "Contraseña incorrecta.";
        }
    } else {
        $mensaje = "Usuario no encontrado.";
    }
    mysqli_close($conexion);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Login - CafeStars</title>
  <link href="bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/global.css">
</head>
<body>
<?php include('componentes/header.php'); ?>
<div class="container">
  <div class="card login-card p-4 shadow">
    <h3 class="text-center">Iniciar Sesión</h3>
    <?php if($mensaje): ?>
    <div class="alert alert-danger">
    <?= htmlspecialchars($mensaje) ?>
    </div>
    <?php endif; ?>
    <form method="POST">
      <label>Usuario o Correo</label>
      <input type="text" name="usuario" class="form-control" required>
      <label class="mt-2">Contraseña</label>
      <input type="password" name="password" class="form-control" required>
      <button class="btn btn-primary w-100 mt-3">Entrar</button>
      <p class="mt-2 text-center">¿No tienes cuenta? <a href="register.php">Crear cuenta</a></p>
    </form>
  </div>
</div>
<?php include('componentes/footer.php'); ?>
</body>
</html>
