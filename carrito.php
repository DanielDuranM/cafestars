<?php
session_start();
require_once 'php/conexion.php';
require_once 'php/Carrito.php';
require_once 'php/CalculosPedido.php';
require_once 'php/Pedido.php';
require_once 'php/csrf.php';

if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit();
}

$con = retornarConexion();
$carrito = new Carrito($_SESSION['carrito'] ?? []);
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validarCsrf()) {
        http_response_code(400);
        $mensaje = 'La solicitud no es válida.';
    } elseif (($_POST['accion'] ?? '') === 'quitar') {
        $carrito->quitar((int)($_POST['id_producto'] ?? 0));
        $_SESSION['carrito'] = $carrito->productos();
        header('Location: carrito.php');
        exit();
    } elseif (($_POST['accion'] ?? '') === 'confirmar') {
        try {
            $idPedido = Pedido::registrar($con, (int)$_SESSION['id_usuario'], $carrito);
            $_SESSION['carrito'] = [];
            header('Location: pedidos_activos.php?creado=' . $idPedido);
            exit();
        } catch (Throwable $error) {
            error_log('Error al guardar pedido: ' . $error->getMessage());
            $mensaje = 'No fue posible registrar el pedido. Verifique los productos y vuelva a intentarlo.';
        }
    }
}

$lineas = [];
if (!$carrito->estaVacio()) {
    $stmt = mysqli_prepare($con,
        'SELECT id_producto, nombre, precio, estado
         FROM productos
         WHERE id_producto = ?'
    );
    foreach ($carrito->productos() as $idProducto => $cantidad) {
        mysqli_stmt_bind_param($stmt, 'i', $idProducto);
        mysqli_stmt_execute($stmt);
        $producto = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if ($producto) {
            $lineas[] = [
                'id_producto' => $idProducto,
                'nombre' => $producto['nombre'],
                'precio' => (float)$producto['precio'],
                'cantidad' => $cantidad,
                'disponible' => ReglasPedido::productoDisponible(
                    $producto['estado'],
                    (float)$producto['precio'],
                    $cantidad
                ),
            ];
        } else {
            $lineas[] = [
                'id_producto' => $idProducto,
                'nombre' => 'Producto no disponible',
                'precio' => 0,
                'cantidad' => $cantidad,
                'disponible' => false,
            ];
        }
    }
    mysqli_stmt_close($stmt);
}
$lineas = CalculosPedido::agregarSubtotales($lineas);
$total = CalculosPedido::total($lineas);
$todosDisponibles = !in_array(false, array_column($lineas, 'disponible'), true);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Carrito - CafeStars</title>
  <link href="bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/global.css">
</head>
<body>
<?php include 'componentes/header.php'; ?>
<main class="container mt-4">
  <h2>Mi carrito</h2>
  <?php if (isset($_GET['agregado'])): ?>
  <div class="alert alert-success">Producto agregado al carrito.</div>
  <?php endif; ?>
  <?php if ($mensaje): ?>
    <div class="alert alert-warning">
      <?= htmlspecialchars($mensaje) ?>
    </div>
  <?php endif; ?>
  <?php if (!$lineas): ?>
    <p>El carrito está vacío. <a href="menu.php">Consultar menú</a></p>
  <?php else: ?>
    <table class="table table-striped">
      <thead><tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($lineas as $linea): ?>
        <tr>
          <td>
            <?= htmlspecialchars($linea['nombre']) ?>
            <?= !$linea['disponible'] ? ' (no disponible)' : '' ?>
          </td>
          <td><?= (int)$linea['cantidad'] ?></td>
          <td>₡<?= number_format($linea['precio'], 2) ?></td>
          <td>₡<?= number_format($linea['subtotal'], 2) ?></td>
          <td>
            <form method="POST">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(tokenCsrf()) ?>">
              <input type="hidden" name="accion" value="quitar">
              <input type="hidden" name="id_producto" value="<?= (int)$linea['id_producto'] ?>">
              <button class="btn btn-outline-danger btn-sm">Quitar</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <p><strong>Total: ₡<?= number_format($total, 2) ?></strong></p>
    <?php if (!$todosDisponibles): ?>
    <p class="text-danger">Quite los productos no disponibles antes de continuar.</p>
    <?php endif; ?>
    <a href="menu.php" class="btn btn-outline-primary">Agregar más productos</a>
    <form method="POST" class="d-inline">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(tokenCsrf()) ?>">
      <input type="hidden" name="accion" value="confirmar">
      <button class="btn btn-primary" <?= $todosDisponibles ? '' : 'disabled' ?>>Confirmar pedido</button>
    </form>
  <?php endif; ?>
</main>
<?php include 'componentes/footer.php'; ?>
</body>
</html>
