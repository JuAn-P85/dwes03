<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../funciones/user-funtions.php");

// session_start antes de enviar nada al navegador
session_start();

$habiaSesion = cerrarSesionUsuarioJPB();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Cierre de sesión</title>
</head>

<body>
    <h1>Cierre de sesión</h1>

    <a id="enlace_listado" href="../index.php">Ver las visitas</a> |
    <a id="enlace_login" href="form-login.php">Iniciar sesión</a>

    <?php if ($habiaSesion): ?>
        <h2 id="mensaje_cierre_sesion">Sesion cerrada satisfactoriamente</h2>
    <?php else: ?>
        <h2 id="mensaje_cierre_sesion">No haba ninguna sesionn iniciada</h2>
    <?php endif; ?>

    <hr>
    <footer>
        <p>
            Desarrollo Web en Entorno Servidor - Tarea 2 - Alumno
            <b>Juan Pedro Buger ®</b>
        </p>
    </footer>
</body>

</html>