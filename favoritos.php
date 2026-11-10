<?php
session_start();
require_once('php/conexion.php');

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$con = retornarConexion();

$sql = "SELECT p.id_producto, p.nombre, p.precio, p.descripcion 
        FROM favoritos f
        JOIN productos p ON f.id_producto = p.id_producto
        WHERE f.id_usuario = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_usuario);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Favoritos - CafeStars</title>
  <link href="bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/global.css">
</head>
<body>
<?php include('componentes/header.php'); ?>
<div class="container mt-4">
  <h2>Mis Favoritos</h2>
  <div class="row mt-3">
    <?php while($p = mysqli_fetch_assoc($result)): ?>
      <div class="col-md-4 mb-3">
        <div class="card h-100">
          <div class="card-body d-flex flex-column">
            <h5><?= htmlspecialchars($p['nombre']) ?></h5>
            <p><?= htmlspecialchars($p['descripcion']) ?></p>
            <p><strong>₡<?= number_format($p['precio'], 2) ?></strong></p>
            <a href="pedidos.php?id=<?= $p['id_producto'] ?>" class="btn btn-primary mt-auto">Pedir otra vez</a>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>
<?php include('componentes/footer.php'); ?>
</body>
</html>
