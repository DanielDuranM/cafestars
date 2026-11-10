<?php
require_once('php/validar_admin.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Admin - CafeStars</title>
  <link href="bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/global.css">
</head>
<body>
<?php include('componentes/header.php'); ?>
<div class="container mt-4">
  <h2>Menú de Administración</h2>
  <ul class="list-group">
    <li class="list-group-item"><a href="admin/productos_admin.php" class="btn btn-primary">Administrar Productos</a></li>
    <li class="list-group-item"><a href="admin/usuarios_admin.php" class="btn btn-primary">Administrar Cuentas</a></li>
    <li class="list-group-item"><a href="admin/pedidos_admin.php" class="btn btn-primary">Historial Pedidos </a></li>
    <li class="list-group-item"><a href="admin/pedidos_pendientes.php" class="btn btn-primary">Pedidos Pendientes</a></li>
  </ul>
</div>
<?php include('componentes/footer.php'); ?>
</body>
</html>
