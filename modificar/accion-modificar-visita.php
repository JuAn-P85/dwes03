<?php

include_once __DIR__ . "/../funciones/dao-residentes.php";
include_once __DIR__ . "/../funciones/connect-db.php";
$pdo = conectarJPB();
$errores = [];
$modifica = 0;

$id_visita = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($pdo === false) {
    $errores[] = "No hay conexión con la base de datos.";
} else {
    if ($id_visita === false || $id_visita === null) {
        $errores[] = "No se ha recibido un ID de visita válido.";
    } elseif (esVisitaExistenteJPB($pdo, $id_visita) !== true) {
        $errores[] = "La visita no se encuentra entre las visitas programadas.";
    } else {
        $inicio        = trim($_POST['inicio'] ?? '');
        $fin           = trim($_POST['fin'] ?? '');
        $observaciones = trim($_POST['observaciones'] ?? '');
        $modifica = modificarVisitaJPB($pdo, $id_visita, $inicio, $fin, $observaciones);
    }
}
?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de la modificación - Tarea unidad 2</title>
</head>

<body>
    <h1>Resultado de la modificación</h1>

    <?php if ($errores !== []): ?>
        <h2>No se ha podido modificar la visita</h2>
        <ul id="errores">
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($errores === []): ?>
        <div id="resultado">
            <p>Registros modificados: <span id="registros_modificados"><?= htmlspecialchars($modifica) ?></span></p>
            <p>La visita se ha modificado correctamente.</p>
        </div>
    <?php endif; ?>

    <a id="enlace_listado" href="../index.php">Ver las visitas</a>

    <hr>
    <footer>
        <p>Desarrollo Web en Entorno Servidor - Ejercicio 3 - Tarea 2 - Alumno <b>Juan Pedro Buger ®</b></p>
    </footer>
</body>

</html>