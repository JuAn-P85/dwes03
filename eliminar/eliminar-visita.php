<?php
require_once __DIR__ . '/../login/control-acceso.php'; // paso 1.3 qaue requeire al usuario autenticado
require_once __DIR__ . '/../funciones/dao-residentes.php';
require_once __DIR__ . '/../funciones/connect-db.php';

$pdo = conectarJPB();
$errores = [];
$eliminados = 0;

$id_visita = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$confirmar = filter_input(INPUT_POST, "confirmar", FILTER_VALIDATE_INT);

if ($pdo === false) {
    $errores[] = "No hay conexion con la base de datos. Intentelo mas tarde o comuniqueselo al administrador.";
} else {
    if ($id_visita === false || $id_visita === null) {
        $errores[] = "El identificador de la visita no es valido o no se ha recibido.";
    }
    if ($confirmar === null || $confirmar === false) {
        $errores[] = "Es obligatorio marcar la casilla de confirmacion para eliminar la visita.";
    }

    // Si falta el id o la confirmacion, se vuelve a la pagina de confirmacion para que el usuario pueda marcar la casilla y reintentar
    if ($errores !== []) {
        require __DIR__ . "/confirma-eliminar-visita.php";
        exit;
    }

    $eliminados = eliminarVisitaJPB($pdo, $id_visita);
    if ($eliminados === -1) {
        $errores[] = "No se ha podido eliminar la visita: error de la base de datos.";
        require __DIR__ . "/confirma-eliminar-visita.php";
        exit;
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
            <p>Registros eliminados: <span id="registros_eliminados"><?= htmlspecialchars($eliminados) ?></span></p>
            <?php if ($eliminados === 0): ?>
                <p>No se ha encontrado la visita (puede que ya estuviera eliminada).</p>
            <?php else: ?>
                <p>La visita se ha eliminado correctamente.</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <a id="enlace_listado" href="../index.php">Ver las visitas</a>

    <hr>
    <footer id="autor">Desarrollo Web en Entorno Servidor -Tarea 3 - Alumno <b>Juan Pedro Buger</b></footer>
</body>

</html>