<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CafeStars - Inicio</title>
  <link href="bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/global.css">
</head>
<body>
<?php include('componentes/header.php'); ?>
<main class="container mt-4">
  <section class="anuncio p-4 bg-white rounded shadow-sm">
    <h2>Ofertas y Novedades</h2>
    <p>Apartado de anuncio de ofertas, promociones o nuevos productos</p>
  </section>

  <section class="mensaje-bienvenida text-center my-4 p-4">
    <h2>Busca nuevas opciones para sentir el sabor.</h2>
    <a href="menu.php" class="btn btn-primary">Ver Menú</a>
  </section>
</main>
<?php include('componentes/footer.php'); ?>
<script src="bootstrap-5.3.8/js/bootstrap.bundle.min.js"></script>
</body>
</html>
