<?php
// Inicia la sesión si no estaba 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// comprueba si hay un usuario autenticado
require_once __DIR__ . '/../funciones/user-funtions.php';
$usuarioAutenticado = verificarUsuarioAutenticadoJPB();

if (
    !is_array($usuarioAutenticado) ||
    ($usuarioAutenticado['rol'] !== 'ADMIN' && $usuarioAutenticado['rol'] !== 'STAFF')
) {
    header('Location: ../login/error-no-autenticado.html');
    exit;
}
