<?php
function retornarConexion(){
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $archivoLocal = __DIR__ . '/configuracion_local.php';
    $configuracion = is_file($archivoLocal) ? require $archivoLocal : [];
    $server=getenv('CAFESTARS_DB_HOST') ?: ($configuracion['servidor'] ?? 'localhost');
    $usuario=getenv('CAFESTARS_DB_USER') ?: ($configuracion['usuario'] ?? 'root');
    $clave=getenv('CAFESTARS_DB_PASSWORD');
    if ($clave === false) {
        $clave = $configuracion['clave'] ?? '';
    }
    $base=getenv('CAFESTARS_DB_NAME') ?: 'cafestars';
    $puerto=(int)(getenv('CAFESTARS_DB_PORT') ?: ($configuracion['puerto'] ?? 3306));
    $con = mysqli_connect($server,$usuario,$clave,$base,$puerto);
    if(!$con) {
        die("Error de conexión: " . mysqli_connect_error());
    }
    mysqli_set_charset($con,'utf8mb4');
    return $con;
}
?>
