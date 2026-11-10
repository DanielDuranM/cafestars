<?php
session_start();
require_once('php/conexion.php');
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}
$id_usuario = $_SESSION['id_usuario'];
$con = retornarConexion();

$sql = "SELECT * FROM pedidos
        WHERE id_usuario = ?
          AND estado IN ('Pendiente','Preparando','Listo')
        ORDER BY fecha_pedido DESC";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_usuario);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Pedidos Activos - CafeStars</title>
  <link href="bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/global.css">
</head>
<body>
<?php include('componentes/header.php'); ?>
<div class="container mt-4">
  <h2>Pedidos Activos</h2>
  <?php if (isset($_GET['creado']) && ctype_digit((string)$_GET['creado'])): ?>
    <div class="alert alert-success">Pedido #<?= (int)$_GET['creado'] ?> registrado correctamente.</div>
  <?php endif; ?>
  <?php while($p = mysqli_fetch_assoc($res)): ?>
    <div class="card mb-2 p-3">
      <p><strong>ID Pedido:</strong> <?= $p['id_pedido'] ?></p>
      <p><strong>Estado:</strong> <?= $p['estado'] ?></p>
      <p><strong>Total:</strong> ₡<?= number_format($p['total'],2) ?></p>
      <p><strong>Fecha:</strong> <?= $p['fecha_pedido'] ?></p>
    </div>
  <?php endwhile; ?>
</div>
<?php include('componentes/footer.php'); ?>
</body>
</html>
