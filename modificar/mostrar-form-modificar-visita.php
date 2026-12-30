<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../login/control-acceso.php'; // paso 1.3: requiere usuario autenticado
require_once __DIR__ . "/../funciones/connect-db.php";
require_once __DIR__ . "/../funciones/dao-residentes.php";

$pdo = conectarJPB();
$errores = [];
$visita = null;

//  modificado para que solo solo ADMIN pueda modificar  en paso 1.3.4
if ($usuarioAutenticado['rol'] !== 'ADMIN') {
    $errores[] = "No tienes permisos para esta operacion. Se requiere el rol ADMIN para modificar visitas.";
} elseif ($pdo === false) {
    $errores[] = "No hay conexion con la base de datos. Intentelo mas tarde o comuniqueselo al administrador.";
} else {
    // Esta página se abre desde el listado con un enlace, por lo que el id llega por GET
    $id_visita = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($id_visita === false || $id_visita === null) {
        $errores[] = "No se ha recibido un identificador de visita válido.";
    } else {
        $visita = obtenerVisitaJPB($pdo, $id_visita);
        if ($visita === 0) {
            $errores[] = "No existe ninguna visita con ese identificador.";
            $visita = null;
        } elseif ($visita === -1) {
            $errores[] = "No se ha podido consultar la visita: error de la base de datos.";
            $visita = null;
        }
    }
}


$inicio        = $inicio ?? ($visita['inicio'] ?? "");
$fin           = $fin ?? ($visita['fin'] ?? '');
$observaciones = $observaciones ?? ($visita['observaciones'] ?? "");
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=" 1.0">
    <title>Modificar una visita - Tarea unidad 2</title>
</head>

<body>
    <h1>Modificar una visita</h1>

    <a id="enlace_listado" href="../index.php">Ver las visitas</a>

    <?php if ($errores !== []): ?>
        <h2>No se puede modificar la visita</h2>
        <ul id="errores">
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($visita !== null): ?>

        <div id="datos_visita">
            <p><strong>Residente:</strong> <span id="dato_residente"><?= htmlspecialchars($visita["apellidos"] . ', ' . $visita["nombre"]) ?></span></p>
            <p><strong>Solicitante:</strong> <span id="dato_solicitante"><?= htmlspecialchars($visita["solicitante"]) ?></span></p>
            <p><strong>Fecha:</strong> <span id="dato_fecha"><?= htmlspecialchars($visita["fecha"]) ?></span></p>
        </div>

        <form id="form_modificar" action="accion-modificar-visita.php" method="post">
            <input type="hidden" id="id_visita" name="id" value="<?= htmlspecialchars($visita["id"]) ?>">

            <p>
                <label for="inicio">Hora de entrada (hh:mm):</label><br>
                <input type="text" id="inicio" name="inicio" size="6" value="<?= htmlspecialchars($inicio) ?>">
            </p>

            <p>
                <label for="fin">Hora de salida (hh:mm):</label><br>
                <input type="text" id="fin" name="fin" size="6" value="<?= htmlspecialchars($fin) ?>">
            </p>

            <p>
                <label for="observaciones">Observaciones (opcional):</label><br>
                <textarea id="observaciones" name="observaciones" rows="3" cols="60"><?= htmlspecialchars($observaciones) ?></textarea>
            </p>

            <p><button type="submit" id="boton_modificar">Guardar los cambios</button></p>
        </form>

    <?php endif; ?>

    <hr>
    <footer id="autor">Desarrollo Web en Entorno Servidor -Tarea 3 - Alumno <b>Juan Pedro Buger</b></footer>
</body>

</html>