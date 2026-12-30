<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/../login/control-acceso.php'; // paso 1.3 qaue requeire al usuario autenticado
require_once __DIR__ . '/../funciones/connect-db.php';
require_once __DIR__ . '/../funciones/dao-residentes.php';

// Si la conexion ya existe y los errores y los datos escritos ya estan en variables: no se vuelve a conectar.
if (!isset($pdo)) {
    $pdo = conectarJPB();
}

$errores = $errores ?? [];

// Datos que el usuario escribe o vacio si es la primera vez
$residente     = $residente ?? " ";
$solicitante   = $solicitante ?? " ";
$fecha         = $fecha ?? " ";
$inicio        = $inicio ?? " ";
$fin           = $fin ?? " ";
$observaciones = $observaciones ?? " ";

$residentes = false;

if ($pdo === false) {
    $errores[] = "No hay conexion con la base de datos. Intentelo mas tarde o comuniqueselo al administrador.";
} else {
    $residentes = obtenerResidentesJPB($pdo);
    if ($residentes === -1) {
        $errores[] = "No se ha podido obtener la lista de residentes. Intentelo mas tarde.";
        $residentes = false;
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar una visita - Tarea unidad 2</title>
</head>

<body>
    <h1>Registrar una nueva visita</h1>

    <a id="enlace_listado" href="../index.php">Ver las visitas</a>

    <?php if ($errores !== []): ?>
        <h2>No se ha podido registrar la visita</h2>
        <ul id="errores">
            <?php foreach ($errores as $error) { ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php } ?>
        </ul>
    <?php endif; ?>

    <?php if ($residentes !== false): ?>

        <form id="form_insertar" action="accion-nueva-visita.php" method="post">
            <p>
                <label for="residente">Residente al que se visita:</label><br>
                <select id="residente" name="residente">
                    <option value="">-- Selecciona un residente --</option>
                    <?php foreach ($residentes as $r) { ?>
                        <option value="<?= htmlspecialchars($r['id']) ?>" <?= ($residente == $r["id"]) ? "selected" : " " ?>><?= htmlspecialchars($r["apellidos"] . ', ' . $r["nombre"]) ?></option>
                    <?php } ?>
                    <option id="residente_no_valido" value="9999">Residente de pruebas (no existente)</option>
                </select>
            </p>

            <p>
                <label for="solicitante">Quién solicita la visita:</label><br>
                <input type="text" id="solicitante" name="solicitante" size="40" value="<?= htmlspecialchars($solicitante) ?>">
            </p>

            <p>
                <label for="fecha">Día de la visita (aaaa-mm-dd):</label><br>
                <input type="text" id="fecha" name="fecha" size="12" value="<?= htmlspecialchars($fecha) ?>">
            </p>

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

            <p><button type="submit" id="boton_insertar">Registrar la visita</button></p>
        </form>

    <?php endif; ?>

    <hr>
    <footer id="autor">Desarrollo Web en Entorno Servidor -Tarea 3 - Alumno <b>Juan Pedro Buger</b></footer>
</body>

</html>