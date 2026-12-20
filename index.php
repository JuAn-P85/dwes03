<?php

error_reporting(E_ALL);           // reportar TODOS los errores y warnings
ini_set('display_errors', '1');   // mostrarlos en la página


require_once __DIR__ . "/funciones/connect-db.php";
require_once __DIR__ . "/funciones/dao-residentes.php";
require_once __DIR__ . "/funciones/cookies-php";

$conexion_ko = "No se ha podido establecer una conexion a la base de datos";
$visitas = null;

$fecha_inicio = empty($_POST["fecha_inicio"]) ? null : $_POST["fecha_inicio"];  //Recoge las fechas que envia el formulario para ej1 Paso5
$fecha_fin = empty($_POST["fecha_fin"]) ? null : $_POST["fecha_fin"]; // Necesario escribir ternaria porque el null da problemas con la query


$pdo = conectarJPB();
if ($pdo) {
    $visitas = obtenerVisitasJPB($pdo, $fecha_inicio, $fecha_fin); // Consulta comppleta de ej1 paso 5
}

$errores = $errores ?? [];

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitas de la residencia - Tarea unidad 2</title>
</head>

<body>
    <h1>Visitas de la residencia</h1>

    <a id="enlace_quitar_filtro" href="index.php">Quitar el filtro</a> |
    <a id="enlace_insertar" href="insertar/mostrar-form-insertar-visita.php">Registrar una nueva visita</a> |
    <a id="enlace_ejercicio5" href="ejercicio5.html">Respuestas del ejercicio 5</a>

    <h2>Filtrar las visitas por fechas</h2>
    <form id="form_filtro" action="index.php" method="post">
        <p>
            <label for="fecha_inicio">Desde el día (aaaa-mm-dd):</label>
            <input type="text" id="fecha_inicio" name="fecha_inicio" size="12" value="<?php echo $fecha_inicio; ?>">
            <label for="fecha_fin">Hasta el día (aaaa-mm-dd):</label>
            <input type="text" id="fecha_fin" name="fecha_fin" size="12" value="<?php echo $fecha_fin; ?>">
            <button type="submit" id="boton_filtrar">Filtrar</button>
        </p>
    </form>
    <?php if ($errores !== []): ?>
        <h3>No se ha podido aplicar el filtro</h3>
        <ul id="errores">
            <?php foreach ($errores as $e) { ?>
                <li><?php echo htmlspecialchars($e) ?></li>
        </ul>

        <h3>¡Atención!</h3>
        <ul id="avisos">
            <li></li>
        </ul>

    <?php } ?>
<?php endif; ?>

<h2 id="rango">Se muestran las visitas desde <span id="rango_desde"></span> hasta <span id="rango_hasta"></span></h2>

<?php if (!$pdo): ?>
    <p id="conexion_ko" style="color:red"><?php echo ($conexion_ko); ?></p>

<?php elseif ($visitas === -1): ?>
    <p id="error_visitas" style="color:orange">No se han podido obtener las visitas.</p>

<?php elseif (count($visitas) === 0): ?>
    <p id="sin_visitas" style="color:blue">No existen visitas que cumplan con las fechas introducidas</p>

<?php else: ?>
    <table id="tabla_visitas" border="1">
        <thead>
            <tr>
                <th id="th_residente">Residente</th>
                <th id="th_solicitante">Solicitante</th>
                <th id="th_fecha">Fecha</th>
                <th id="th_inicio">Inicio</th>
                <th id="th_fin">Fin</th>
                <th id="th_observaciones">Observaciones</th>
                <th id="th_acciones">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($visitas as $v): ?>
                <tr>
                    <td><?php echo htmlspecialchars($v["nombre"] . " " . $v["apellidos"]); ?></td>
                    <td><?php echo htmlspecialchars($v["solicitante"]); ?></td>
                    <td><?php echo htmlspecialchars($v["fecha"]); ?></td>
                    <td><?php echo htmlspecialchars($v["inicio"]); ?></td>
                    <td><?php echo htmlspecialchars($v["fin"]); ?></td>
                    <td><?php echo htmlspecialchars($v["observaciones"]); ?></td>
                    <td>
                        <form class="form_modificar" action="modificar/mostrar-form-modificar-visita.php" method="post">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($v['id']); ?>">
                            <button type="submit">Modificar</button>
                        </form>
                        <form class="form_eliminar" action="eliminar/confirma-eliminar-visita.php" method="post">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($v['id']); ?>">
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<hr>
<footer>
    <p>Desarrollo Web en Entorno Servidor - Tarea 2 - Alumno <b>Juan Pedro Buger ®</b></p>
</footer>
</body>

</html>