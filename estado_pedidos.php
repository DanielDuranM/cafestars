<?php
require_once 'php/validar_personal.php';
require_once 'php/conexion.php';
require_once 'php/ReglasPedido.php';
require_once 'php/csrf.php';

$con = retornarConexion();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$mensaje = '';
$p = null;

if ($id) {
    $stmt = mysqli_prepare($con,
        'SELECT p.*, u.nombre_usuario
         FROM pedidos p
         JOIN usuarios u ON p.id_usuario = u.id_usuario
         WHERE p.id_pedido = ?'
    );
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $p = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($p && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $nuevo = (string)($_POST['estado'] ?? '');
        if (!validarCsrf()) {
            $mensaje = 'La solicitud no es válida.';
        } elseif (!ReglasPedido::puedeCambiarEstado($p['estado'], $nuevo)) {
            $mensaje = 'No se permite ese cambio de estado.';
        } else {
            $actual = $p['estado'];
            $actualizar = mysqli_prepare($con,
                'UPDATE pedidos
                 SET estado = ?
                 WHERE id_pedido = ?
                 AND estado = ?'
            );
            mysqli_stmt_bind_param($actualizar, 'sis', $nuevo, $id, $actual);
            mysqli_stmt_execute($actualizar);
            if (mysqli_stmt_affected_rows($actualizar) === 1) {
                header('Location: estado_pedidos.php?id=' . $id . '&actualizado=1');
                exit();
            }
            $mensaje = 'El pedido fue modificado por otro usuario. Actualice la página.';
        }
    }

    if ($p) {
        $detalles = mysqli_prepare($con,
            'SELECT d.*, pr.nombre
             FROM detalle_pedidos d
             JOIN productos pr ON d.id_producto = pr.id_producto
             WHERE d.id_pedido = ?'
        );
        mysqli_stmt_bind_param($detalles, 'i', $id);
        mysqli_stmt_execute($detalles);
        $resultadoDetalles = mysqli_stmt_get_result($detalles);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Estado de pedido - CafeStars</title>
  <link href="bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/global.css">
</head>
<body>
<?php include 'componentes/header.php'; ?>
<main class="container mt-4">
<?php if ($p): ?>
  <h2>Pedido #<?= (int)$p['id_pedido'] ?> - <?= htmlspecialchars($p['nombre_usuario']) ?></h2>
  <p>Estado actual: <strong><?= htmlspecialchars($p['estado']) ?></strong></p>
  <?php if (isset($_GET['actualizado'])): ?>
  <div class="alert alert-success">Estado actualizado.</div>
  <?php endif; ?>
  <?php if ($mensaje): ?>
  <div class="alert alert-warning">
  <?= htmlspecialchars($mensaje) ?>
  </div>
  <?php endif; ?>
  <?php $opciones = ReglasPedido::transicionesPermitidas($p['estado']); ?>
  <?php if ($opciones): ?>
    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(tokenCsrf()) ?>">
      <label for="estado">Cambiar estado</label>
      <select id="estado" name="estado" class="form-control">
        <?php foreach ($opciones as $estado): ?>
          <option value="<?= htmlspecialchars($estado) ?>"><?= htmlspecialchars($estado) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn btn-primary mt-2">Actualizar</button>
    </form>
  <?php else: ?>
    <p>El pedido está finalizado.</p>
  <?php endif; ?>
  <h4 class="mt-3">Detalle</h4>
  <ul>
    <?php while ($d = mysqli_fetch_assoc($resultadoDetalles)): ?>
      <li>
        <?= htmlspecialchars($d['nombre']) ?>
        - Cantidad: <?= (int)$d['cantidad'] ?>
        - ₡<?= number_format((float)$d['subtotal'], 2) ?>
      </li>
    <?php endwhile; ?>
  </ul>
<?php else: ?>
  <p>Pedido no encontrado.</p>
<?php endif; ?>
<a href="admin/pedidos_pendientes.php">Volver a pedidos pendientes</a>
</main>
<?php include 'componentes/footer.php'; ?>
</body>
</html>
