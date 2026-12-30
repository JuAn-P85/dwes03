<?php

require_once(__DIR__ . "/../funciones/user-funtions.php");
require_once(__DIR__ . "/../funciones/connect-db.php");

session_start();

$errores = [];
$avisos  = [];

$usuarioActual = verificarUsuarioAutenticadoJPB();

if (is_array($usuarioActual)) {
    $avisos[] = "Ya habias hecho login como " . htmlspecialchars($usuarioActual["nombre"])
        . " (" . htmlspecialchars($usuarioActual["rol"]) . ").";
} else {
    $login    = filter_input(INPUT_POST, 'login', FILTER_UNSAFE_RAW);
    $password = filter_input(INPUT_POST, 'contraseña', FILTER_UNSAFE_RAW);

    if ($login === null || $login === '' || $password === null || $password === '') {
        $errores[] = "Debes introducir usuario y contraseña.";
    } else {
        $pdo = conectarJPB();

        if ($pdo === false) {
            $errores[] = "No se ha podido hacer login. ";
        } else {
            $resultado = iniciarSesionUsuarioJPB($pdo, $login, $password);

            if ($resultado === true) {
                $usuarioActual = verificarUsuarioAutenticadoJPB();
                $avisos[] = "Usuario autenticado correctamente.";
            } elseif ($resultado === false) {
                $errores[] = "Usuario o contraseña incorrectos.";
            } else {
                $errores[] = "No se ha podido hacer login. Intentalo de nuevo más tarde.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Resultado de la operación de login</title>
</head>

<body>
    <h1>Resultado de la operación de login</h1>

    <a id="enlace_listado" href="../index.php">Ver las visitas</a> |
    <?php if (is_array(verificarUsuarioAutenticadoJPB())): ?>
        <a id="enlace_logout" href="cerrarsesion.php">Cerrar sesión</a>
    <?php else: ?>
        <a id="enlace_login" href="form-login.php">Volver al formulario de login</a>
    <?php endif; ?>

    <?php if (count($errores) > 0): ?>
        <ul id="errores">
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if (count($avisos) > 0): ?>
        <ul id="avisos">
            <?php foreach ($avisos as $aviso): ?>
                <li><?= htmlspecialchars($aviso) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <hr>
    <footer id="autor">Desarrollo Web en Entorno Servidor -Tarea 3 - Alumno <b>Juan Pedro Buger</b></footer>
</body>

</html>