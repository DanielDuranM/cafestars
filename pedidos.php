<?php
session_start();
require_once 'php/conexion.php';
require_once 'php/Carrito.php';
require_once 'php/csrf.php';

if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit();
}

$con = retornarConexion();
$mensaje = '';
$producto = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validarCsrf()) {
        http_response_code(400);
        $mensaje = 'La solicitud no es válida. Vuelva a intentarlo.';
    } else {
        $idProducto = filter_input(INPUT_POST, 'id_producto', FILTER_VALIDATE_INT);
        $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);
        if (!$idProducto || !$cantidad || !ReglasPedido::cantidadValida($cantidad)) {
            $mensaje = 'Seleccione una cantidad válida entre 1 y 100.';
        } else {
            $stmt = mysqli_prepare($con,
                'SELECT id_producto, precio, estado
                 FROM productos
                 WHERE id_producto = ?'
            );
            mysqli_stmt_bind_param($stmt, 'i', $idProducto);
            mysqli_stmt_execute($stmt);
            $datos = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
            if (!$datos
                || !ReglasPedido::productoDisponible($datos['estado'],
                (float)$datos['precio'],
                $cantidad)) {
                $mensaje = 'El producto no está disponible.';
            } else {
                try {
                    $carrito = new Carrito($_SESSION['carrito'] ?? []);
                    $carrito->agregar($idProducto, $cantidad);
                    $_SESSION['carrito'] = $carrito->productos();
                    header('Location: carrito.php?agregado=1');
                    exit();
                } catch (InvalidArgumentException $error) {
                    $mensaje = $error->getMessage();
                }
            }
        }
    }
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $stmt = mysqli_prepare($con, "SELECT * FROM productos WHERE id_producto = ? AND estado = 'Activo'");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $producto = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$producto && !$mensaje) $mensaje = 'Producto no encontrado o inactivo.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Seleccionar producto - CafeStars</title>
  <link href="bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/global.css">
</head>
<body>
<?php include 'componentes/header.php'; ?>
<main class="container mt-4">
  <h2>Seleccionar producto</h2>
  <?php if ($mensaje): ?><div class="alert alert-info"><?= htmlspecialchars($mensaje) ?></div><?php endif; ?>
  <?php if ($producto): ?>
    <div class="card p-3">
      <h4><?= htmlspecialchars($producto['nombre']) ?></h4>
      <p><?= nl2br(htmlspecialchars($producto['descripcion'] ?? '')) ?></p>
      <p><strong>₡<?= number_format((float)$producto['precio'], 2) ?></strong></p>
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(tokenCsrf()) ?>">
        <input type="hidden" name="id_producto" value="<?= (int)$producto['id_producto'] ?>">
        <label>Cantidad</label>
        <div class="cantidad-control d-flex gap-2 align-items-center" style="max-width: 140px;">
          <button type="button" class="btn btn-outline-secondary restar">-</button>
          <span>1</span>
          <button type="button" class="btn btn-outline-secondary sumar">+</button>
        </div>
        <input type="hidden" name="cantidad" value="1">
        <button class="btn btn-primary mt-3">Agregar al carrito</button>
      </form>
    </div>
  <?php else: ?>
    <p>Seleccione un producto desde el <a href="menu.php">menú</a>.</p>
  <?php endif; ?>
</main>
<?php include 'componentes/footer.php'; ?>
<script src="js/scripts.js" defer></script>
</body>
</html>
