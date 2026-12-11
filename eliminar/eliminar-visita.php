<?php

echo '<pre>';
var_dump($_POST);
echo '</pre>';


error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);


include_once __DIR__ . "/../funciones/dao-residentes.php";
include_once __DIR__ . "/../funciones/connect-db.php";

$pdo = conectarJPB();
$errores = [];
$eliminados = 0;

$id_visita = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$confirmar = filter_input(INPUT_POST, 'confirmar', FILTER_VALIDATE_INT);

if ($pdo === false) {
    $errores[] = "No hay conexión con la base de datos.";
} else {
    if ($id_visita === false || $id_visita === null) {
        $errores[] = "El ID de la visita no es válido o no se encuentra.";
    } elseif ($confirmar == null) {
        $errores[] = "No se ha marcado la casilla de confirmacion";
    } else {
        $eliminados = eliminarVisitaJPB($pdo , $id_visita );
        if ($eliminados === -1) {
            $errores[] = "Error al eliminar la visita.";
        }
    }
}

?>



<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de la eliminación - Tarea unidad 2</title>
</head>

<body>
    <h1>Resultado de la eliminación</h1>

<?php if ($errores !== []): ?>
    <h2>No se ha podido eliminar la visita</h2>
    <ul id="errores">
        <?php foreach ($errores as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php if ($errores === []): ?>
    <div id="resultado">
        <p>Registros eliminados: <span id="registros_eliminados"><?php echo htmlspecialchars($eliminados) ?></span></p>
        <p>La visita con el id : <?php echo htmlspecialchars($id_visita) ?>, ha sido eliminada </p>
    </div>
<?php endif; ?>

    <a id="enlace_listado" href="../index.php">Ver las visitas</a>

    <hr>
    <footer>
        <p>Desarrollo Web en Entorno Servidor - Ejercicio 4 - Tarea 2 - Alumno <b>Juan Pedro Buger ®</b></p>
    </footer>
</body>

</html>
