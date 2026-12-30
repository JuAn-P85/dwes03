<?php
// Inicia la sesión 
session_start();

// Comprueba si hay un usuario autenticado
require_once __DIR__ . '/../funciones/user-funtions.php';
$usuarioAutenticado = verificarUsuarioAutenticadoJPB();

// Sin usuario o mal rol , redirige al error
if (
    $usuarioAutenticado === false ||
    ($usuarioAutenticado['rol'] !== 'ADMIN' && $usuarioAutenticado['rol'] !== 'STAFF')
) {
    header('Location: ../login/error-no-autenticado.html');
    exit;
}
