<?php

echo '<pre>';
var_dump($_POST);
echo '</pre>';

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

include_once __DIR__ . "/../funciones/dao-residentes.php";
include_once __DIR__ . "/../funciones/connect-db.php";

// codigo reutilizado de modificar
$pdo = conectarJPB();
$errores = [];
$visita = null;

$id_visita = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($pdo === false) {
    $errores[] = "No hay conexión con la base de datos.";
} else {
    if ($id_visita === false || $id_visita === null) {
        $errores[] = "El ID de la visita no es válido.";
    } else {
        $visita = obtenerVisitaJPB($pdo, $id_visita);
        if ($visita === 0) {
            $errores[] = "No existe una visita con ese ID.";
            $visita = null;
        } elseif ($visita === -1) {
            $errores[] = "Error al consultar la base de datos.";
            $visita = null;
        }
    }
}


?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

    <div id="datos_visita">
        <p><strong>Residente:</strong> <span id="dato_residente"><?php echo htmlspecialchars($visita["nombre"] . " " . $visita["apellidos"]) ?></span></p>
        <p><strong>Solicitante:</strong><?php echo htmlspecialchars($visita["solicitante"]) ?> <span id="dato_solicitante"></span></p>
        <p><strong>Fecha:</strong> <span id="dato_fecha"><?php echo htmlspecialchars($visita["fecha"]) ?></span></p>
        <p><strong>Hora de entrada:</strong> <span id="dato_inicio"><?php echo htmlspecialchars($visita["inicio"]) ?></span></p>
        <p><strong>Hora de salida:</strong> <span id="dato_fin"><?php echo htmlspecialchars($visita["fin"]) ?></span></p>
        <p><strong>Observaciones:</strong><span id="dato_observaciones"><?php echo htmlspecialchars($visita["observaciones"]) ?> </span></p>
    </div>

    <form id="form_eliminar" action="eliminar-visita.php" method="post">
        <input type="hidden" id="id_visita" name="id" value="<?php echo htmlspecialchars($visita["id"]) ?>">
        <p>
            <label for="confirmar">Confirmo que quiero eliminar esta visita</label>
            <input type="checkbox" id="confirmar" name="confirmar" value="1">
        </p>
        <p><button type="submit" id="boton_eliminar">Eliminar la visita</button></p>
    </form>

    <hr>
    <footer>
        <p>Desarrollo Web en Entorno Servidor - Ejercicio 4 - Tarea 2 - Alumno <b>Juan Pedro Buger ®</b></p>
    </footer>
</body>

</html>