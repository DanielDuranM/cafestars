<?php
require_once('../php/validar_personal.php');
require_once('../php/conexion.php');
require_once('../php/ColaPedidos.php');
$con = retornarConexion();
$pedidos = mysqli_query($con,
    "SELECT p.*, u.nombre_usuario
     FROM pedidos p
     JOIN usuarios u ON p.id_usuario = u.id_usuario
     WHERE p.estado IN ('Pendiente', 'Preparando', 'Listo')
     ORDER BY p.fecha_pedido ASC, p.id_pedido ASC"
);
$cola = new ColaPedidos();
while ($pedido = mysqli_fetch_assoc($pedidos)) $cola->agregar($pedido);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Pedidos Pendientes - Admin</title>
  <link href="../bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/global.css">
</head>
<body>
<?php include('../componentes/header.php'); ?>
<div class="container mt-4">
  <h2>Pedidos Pendientes</h2>
  <p>Orden de atención por fecha de llegada.</p>
  <?php while(($p = $cola->siguiente()) !== null): ?>
    <div class="card mb-2 p-2">
      <h5>
        Pedido #<?= (int)$p['id_pedido'] ?>
        - <?= htmlspecialchars($p['nombre_usuario']) ?>
        - <?= htmlspecialchars($p['estado']) ?>
      </h5>
      <p>Fecha: <?= $p['fecha_pedido'] ?> - Total: ₡<?= number_format($p['total'],2) ?></p>
      <a
          href="../estado_pedidos.php?id=<?= $p['id_pedido'] ?>"
          class="btn btn-sm btn-primary">Ver / Cambiar Estado</a>
    </div>
  <?php endwhile; ?>
</div>
<?php include '../componentes/footer.php'; ?>
</body>
</html>
