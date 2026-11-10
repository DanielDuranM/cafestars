<?php
if(session_status() === PHP_SESSION_NONE) session_start();
$usuario = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : null;
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-brown">
  <div class="container">
    <a class="navbar-brand" href="/cafestars/index.php">
      <img src="/cafestars/imagenes/logo.png" alt="CafeStars" height="100">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menuNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="li nav-link" href="/cafestars/menu.php">Menú</a></li>
        <li class="nav-item"><a class="li nav-link" href="/cafestars/contacto.php">Contacto</a></li>
        <li class="li nav-item"><a class="li nav-link" href="/cafestars/acerca.php">Acerca</a></li>
        <?php if ($usuario): ?>
          <li class="nav-item">
          <a
              class="li nav-link"
              href="/cafestars/carrito.php">Carrito (<?= array_sum($_SESSION['carrito'] ?? []) ?>)</a>
          </li>
          <li class="nav-item"><a class="li nav-link" href="/cafestars/favoritos.php">Favoritos</a></li>
          <li class="nav-item">
          <a class="li nav-link" href="/cafestars/pedidos_activos.php">Mis pedidos</a>
          </li>
        <?php endif; ?>
      </ul>

      <div class="d-flex">
        <?php if($usuario): ?>
          <a href="/cafestars/perfil.php" class="btn btn-outline-light me-2">
          <?= htmlspecialchars($usuario) ?>
          </a>
          <?php if($rol === 'admin'): ?>
            <a href="/cafestars/admin.php" class="btn btn-outline-light me-2">Panel Admin</a>
          <?php endif; ?>
          <?php if($rol === 'empleado'): ?>
            <a
                href="/cafestars/admin/pedidos_pendientes.php"
                class="btn btn-outline-light me-2">Pedidos pendientes</a>
          <?php endif; ?>
          <a href="/cafestars/php/logout.php" class="btn btn-outline-light me-2">Salir</a>
        <?php else: ?>
          <a href="/cafestars/login.php" class="btn btn-outline-light me-2">Iniciar Sesión</a>
          <a href="/cafestars/register.php" class="btn btn-light">Crear Cuenta</a>
        <?php endif; ?>
    </div>
  </div>
  </div>
</nav>
<style>
.bg-brown{ background:#9D6962; }
.li{ color: black;}
</style>
