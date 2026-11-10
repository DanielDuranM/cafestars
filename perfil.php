<?php
session_start();
require_once('php/conexion.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$nombre = $_SESSION['usuario'];
$rol = $_SESSION['rol'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Perfil - CafeStars</title>
  <link href="bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/global.css">
  <style>
    .perfil-menu button {
      width: 100%;
      margin-bottom: 10px;
      background-color: #c0bfbf;
      border: none;
      padding: 10px;
      font-size: 18px;
    }
    .perfil-menu button:hover {
      background-color: #8b5e3c;
      color: white;
    }
  </style>
</head>
<body>
<?php include('componentes/header.php'); ?>

<div class="container mt-4">
  <h2 class="text-center mb-4">Perfil de <?= htmlspecialchars($nombre) ?></h2>

  <div class="perfil-menu text-center">
    <button onclick="window.location='favoritos.php'">Favoritos</button>
    <button onclick="window.location='pedidos_activos.php'">Pedidos Activos</button>
    <button onclick="window.location='pedidos_pasados.php'">Pedidos Pasados</button>

    <?php if ($rol === 'admin'): ?>
      <button onclick="window.location='admin.php'">Administracion</button>
    <?php endif; ?>
  </div>
</div>

<?php include('componentes/footer.php'); ?>
</body>
</html>
