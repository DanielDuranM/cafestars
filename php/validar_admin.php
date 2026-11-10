<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if(!isset($_SESSION['usuario']) || !isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin'){
    http_response_code(403);
    exit('No tiene permisos para consultar esta página.');
}
?>
