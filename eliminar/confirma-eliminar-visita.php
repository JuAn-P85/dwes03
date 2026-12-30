<?php
require_once __DIR__ . '/../login/control-acceso.php';
require_once __DIR__ . '/../funciones/dao-residentes.php';
require_once __DIR__ . '/../funciones/connect-db.php';

$pdo = conectarJPB();
$errores = [];
$visita = null;

// modificado para que solo ADMIN puede eliminar visitas
if ($usuarioAutenticado['rol'] !== 'ADMIN') {
    $errores[] = "No tienes permisos para esta operacion. Se requiere el rol ADMIN.";
} elseif ($pdo === false) {
    $errores[] = 'No hay conexion con la base de datos. Intentelo mas tarde o comuniqueselo al administrador.';
} else {
    $id_visita = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($id_visita === false || $id_visita === null) {
        $errores[] = 'El identificador de la visita no es valido.';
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
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=" 1.0">
    <title>Eliminar una visita - Tarea unidad 2</title>
</head>

<body>
    <h1>Eliminar una visita</h1>

    <a id="enlace_listado" href="../index.php">Ver las visitas</a>

    <?php if ($errores !== []): ?>
        <h2>No se ha podido eliminar la visita</h2>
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
            <p><strong>Hora de entrada:</strong> <span id="dato_inicio"><?= htmlspecialchars($visita["inicio"]) ?></span></p>
            <p><strong>Hora de salida:</strong> <span id="dato_fin"><?= htmlspecialchars($visita["fin"]) ?></span></p>
            <p><strong>Observaciones:</strong> <span id="dato_observaciones"><?= htmlspecialchars($visita["observaciones"] ?? " ") ?></span></p>
        </div>

        <form id="form_eliminar" action="eliminar-visita.php" method="post">
            <input type="hidden" id="id_visita" name="id" value="<?= htmlspecialchars($visita["id"]) ?>">
            <p>
                <label for="confirmar">Confirmo que quiero eliminar esta visita</label>
                <input type="checkbox" id="confirmar" name="confirmar" value="1">
            </p>
            <p><button type="submit" id="boton_eliminar">Eliminar la visita</button></p>
        </form>

    <?php endif; ?>

    <hr>
    <footer id="autor">Desarrollo Web en Entorno Servidor -Tarea 3 - Alumno <b>Juan Pedro Buger</b></footer>
</body>

</html>