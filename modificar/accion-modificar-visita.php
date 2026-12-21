<?php

require_once __DIR__ . "/../funciones/connect-db.php";
require_once __DIR__ . "/../funciones/dao-residentes.php";
require_once __DIR__ . "/../funciones/validaciones.php";

$pdo = conectarJPB();
$errores = [];
$modifica = 0;

$id_visita = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if ($pdo === false) {
    $errores[] = "No hay conexión con la base de datos. Inténtelo más tarde o comuníqueselo al administrador.";
} elseif ($id_visita === false || $id_visita === null) {
    $errores[] = "No se ha recibido un identificador de visita válido.";
} else {
    $existe = esVisitaExistenteJPB($pdo, $id_visita);
    if ($existe === -1) {
        $errores[] = "No se ha podido comprobar la visita: error de la base de datos.";
    } elseif ($existe === false) {
        $errores[] = "No existe ninguna visita con ese identificador.";
    }
}

// Si algo ha fallado ya, se vuelve al formulario 
if ($errores !== []) {
    require __DIR__ . "/mostrar-form-modificar-visita.php";
    exit;
}

// Recogida y limpieza de los datos 
$inicio        = trim((string) filter_input(INPUT_POST, "inicio", FILTER_UNSAFE_RAW));
$fin           = trim((string) filter_input(INPUT_POST, "fin", FILTER_UNSAFE_RAW));
$observaciones = trim((string) filter_input(INPUT_POST, "observaciones", FILTER_UNSAFE_RAW));

// Las mismas comprobaciones que en el alta
$errores = [...$errores, ...validarHorasJPB($inicio, $fin)];
$errores = [...$errores, ...validarObservacionesJPB($observaciones)];

// Si los datos son incorrectos, se vuelve al formulario con los errores
// y los valores escritos
if ($errores !== []) {
    require __DIR__ . "/mostrar-form-modificar-visita.php";
    exit;
}

// Modificacion de la visita
$modifica = modificarVisitaJPB($pdo, $id_visita, $inicio, $fin, $observaciones);

// Si la base de datos falla, el error va a id="errores"
if ($modifica === -1) {
    $errores[] = "No se ha podido modificar la visita: error de la base de datos.";
    require __DIR__ . "/mostrar-form-modificar-visita.php";
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=" 1.0">
    <title>Resultado de la modificacion - Tarea unidad 2</title>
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
            <?php if ($modifica === 0): ?>
                <p>No se ha cambiado nada.</p>
            <?php else: ?>
                <p>La visita se ha modificado correctamente.</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <a id="enlace_listado" href="../index.php">Ver las visitas</a>

    <hr>
    <footer id="autor">Desarrollo Web en Entorno Servidor - Ejercicio 3 - Tarea 2 - Alumno <b>Juan Pedro Buger</b></footer>
</body>

</html>