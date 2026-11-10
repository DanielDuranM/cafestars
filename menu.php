<?php
session_start();
require_once('php/conexion.php');
require_once('php/csrf.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Menú - CafeStars</title>
  <link href="bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/global.css">
  <link
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
      rel="stylesheet">
</head>
<body>
<?php include('componentes/header.php'); ?>

<div class="container mt-4">
  <h2 class="mb-4 text-center">Menú de Productos</h2>

  <div class="row">
    <?php
    $con = retornarConexion();
    $res = mysqli_query($con, "SELECT * FROM productos WHERE estado='Activo' ORDER BY creado DESC");
    $logged = isset($_SESSION['usuario']) ? 1 : 0;

    while ($p = mysqli_fetch_assoc($res)):
        $id_producto = $p['id_producto'];
        $favorito = false;

        if ($logged) {
            $q = mysqli_query($con,
                "SELECT 1
                 FROM favoritos
                 WHERE id_usuario={$_SESSION['id_usuario']}
                 AND id_producto=$id_producto"
            );
            $favorito = mysqli_num_rows($q) > 0;
        }
    ?>
      <div class="col-md-4 mb-3">
        <div class="card h-100 shadow-sm">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?= htmlspecialchars($p['nombre']) ?></h5>
            <p class="card-text small"><?= nl2br(htmlspecialchars($p['descripcion'])) ?></p>
            <p class="mt-auto"><strong>₡<?= number_format($p['precio'], 2) ?></strong></p>
            <div class="d-flex justify-content-between align-items-center mt-2">
              <a href="pedidos.php?id=<?= $p['id_producto'] ?>"
                 class="btn btn-primary requires-login"
                 data-logged="<?= $logged ?>">Pedir</a>

              <button class="btn btn-light favorito-btn"
                      data-id="<?= $p['id_producto'] ?>"
                      data-fav="<?= $favorito ? '1' : '0' ?>"
                      title="<?= $favorito ? 'Quitar de favoritos' : 'Agregar a favoritos' ?>">
                <i class="bi <?= $favorito ? 'bi-heart-fill text-danger' : 'bi-heart' ?>"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
    <?php endwhile; mysqli_close($con); ?>
  </div>
</div>

<?php include('componentes/footer.php'); ?>
<script src="bootstrap-5.3.8/js/bootstrap.bundle.min.js"></script>
<script src="js/scripts.js" defer></script>

<script>
document.addEventListener('DOMContentLoaded', ()=>{
  const csrf = <?= json_encode(tokenCsrf()) ?>;
  document.querySelectorAll('.favorito-btn').forEach(btn=>{
    btn.addEventListener('click', ()=>{
      const id = btn.dataset.id;
      const fav = btn.dataset.fav === '1';
      const accion = fav ? 'eliminar' : 'agregar';

      fetch('php/favoritos_accion.php', {
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body: `id_producto=${encodeURIComponent(id)}` +
          `&accion=${encodeURIComponent(accion)}` +
          `&csrf_token=${encodeURIComponent(csrf)}`
      })
      .then(r=>r.json())
      .then(resp=>{
        if(resp.ok){
          btn.dataset.fav = fav ? '0' : '1';
          btn.innerHTML = fav
            ? '<i class="bi bi-heart"></i>'
            : '<i class="bi bi-heart-fill text-danger"></i>';
        } else if(resp.error==='no_session'){
          alert('Debes iniciar sesión para usar favoritos.');
        } else {
          alert('Error al actualizar favoritos.');
        }
      })
      .catch(()=>alert('Error de conexión con el servidor.'));
    });
  });
});
</script>

</body>
</html>
