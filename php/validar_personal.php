<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['rol']) || !in_array($_SESSION['rol'], ['empleado', 'admin'], true)) {
    http_response_code(403);
    exit('No tiene permisos para consultar esta página.');
}
