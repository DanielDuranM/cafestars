<?php
require_once("php/conexion.php");
$mensaje = "";
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $conexion = retornarConexion();
    $usuario = trim($_POST['usuario']);
    $correo = trim($_POST['correo']);
    $password = $_POST['password'];
    $confirm = $_POST['confirmar'];

    if($password !== $confirm){
        $mensaje = "Las contraseñas no coinciden.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conexion, "INSERT INTO usuarios(nombre_usuario, correo, contrasena) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $usuario, $correo, $hash);
        if(@mysqli_stmt_execute($stmt)){
            $mensaje = "Cuenta creada correctamente. <a href='login.php'>Inicia sesión</a>";
        } else {
            $mensaje = "Error al registrar. El correo o usuario ya existe.";
        }
    }
    mysqli_close($conexion);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro - CafeStars</title>
  <link href="bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/global.css">
</head>
<body>
<?php include('componentes/header.php'); ?>
<div class="container">
  <div class="card login-card p-4 shadow">
    <h3 class="text-center">Crear Cuenta</h3>
    <?php if($mensaje): ?><div class="alert alert-info"><?= $mensaje ?></div><?php endif; ?>
    <form method="POST">
      <label>Usuario</label>
      <input type="text" name="usuario" class="form-control" required>
      <label class="mt-2">Correo Electrónico</label>
      <input type="email" name="correo" class="form-control" required>
      <label class="mt-2">Contraseña</label>
      <input type="password" name="password" class="form-control" required>
      <label class="mt-2">Confirmar Contraseña</label>
      <input type="password" name="confirmar" class="form-control" required>
      <button class="btn btn-primary w-100 mt-3">Registrar</button>
      <p class="mt-2 text-center">¿Ya tienes cuenta? <a href="login.php">Iniciar sesión</a></p>
    </form>
  </div>
</div>
<?php include('componentes/footer.php'); ?>
</body>
</html>
