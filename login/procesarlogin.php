<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../funciones/user-funtions.php");
require_once(__DIR__ . "/../funciones/connect-db.php");

$pdo      = conectarJPB();
$login    = filter_input(INPUT_POST, 'login', FILTER_UNSAFE_RAW);
$password = filter_input(INPUT_POST, 'contraseña', FILTER_UNSAFE_RAW);

if ($login !== null && $password !== null) {
    var_dump(autenticarUsuarioJPB($pdo, $login, $password));
} else {
    echo "No se han recibido datos del formulario.";
}