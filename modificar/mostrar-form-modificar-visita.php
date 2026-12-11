<?php
require_once __DIR__ . '/../funciones/connect-db.php';
require_once __DIR__ . '/../funciones/dao-residentes.php';
$pdo = conectarJPB();
$errores = [];
$visita = null;

if ($pdo === false) {
    $errores[] = "No hay conexión con la base de datos.";
} else {
    $id_visita = $_POST["id"] ?? null;
    $visita = obtenerVisitaJPB($pdo, (int)$id_visita);
    if ($visita === 0) {
        $errores[] = "No hay una visita con esos datos";
        $visita = null;
    } elseif ($visita === -1) {
        $errores[] = "";
        $visita = null;
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            <p><strong>Residente:</strong><?php echo htmlspecialchars($visita["nombre"] . " " . $visita["apellidos"]) ?> <span id="dato_residente"> </span></p>
            <p><strong>Solicitante:</strong> <?php echo htmlspecialchars($visita["solicitante"]) ?><span id="dato_solicitante"></span></p>
            <p><strong>Fecha:</strong> <?php echo htmlspecialchars($visita["fecha"]) ?><span id="dato_fecha"></span></p>

        </div>

        <form id="form_modificar" action="accion-modificar-visita.php" method="post">
            <input type="hidden" id="id_visita" name="id" value="<?php echo htmlspecialchars($visita["id"]); ?>">

            <p>
                <label for="inicio">Hora de entrada (hh:mm):</label><br>
                <input type="text" id="inicio" name="inicio" size="6" value="<?php echo htmlspecialchars($visita["inicio"]) ?>">
            </p>

            <p>
                <label for="fin">Hora de salida (hh:mm):</label><br>
                <input type="text" id="fin" name="fin" size="6" value="<?php echo htmlspecialchars($visita["fin"]) ?>">
            </p>

            <p>
                <label for="observaciones">Observaciones (opcional):</label><br>
                <textarea id="observaciones" name="observaciones" rows="3" cols="60"><?php echo htmlspecialchars($visita["observaciones"]) ?></textarea>
            </p>

            <p><button type="submit" id="boton_modificar">Guardar los cambios</button></p>
        </form>
    <?php endif; ?>

    <hr>
    <footer>
        <p>Desarrollo Web en Entorno Servidor - Ejercicio 3 - Tarea 2 - Alumno <b>Juan Pedro Buger ®</b></p>
    </footer>
</body>

</html>