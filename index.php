<?php

require_once __DIR__ . "/funciones/connect-db.php";
require_once __DIR__ . "/funciones/dao-residentes.php";
require_once __DIR__ . "/funciones/validaciones.php";
require_once __DIR__ . "/funciones/cookies.php";

// Busquedas de las cookies
$ultimas = obtenerUltimasFechasBuscadasJPB();
$lista = is_array($ultimas) ? $ultimas : [];

// Paso 5 ,aviso de cookies alteradas
if ($ultimas === -1) {
    $avisos[] = 'Las cookies de últimas búsquedas han sido alteradas y se han eliminado.';
}

$errores = [];
$avisos = [];

$fecha_inicio = null;
$fecha_fin = null;

$fecha_inicio_post = trim((string) filter_input(INPUT_POST, 'fecha_inicio', FILTER_UNSAFE_RAW));
$fecha_fin_post = trim((string) filter_input(INPUT_POST, 'fecha_fin', FILTER_UNSAFE_RAW));

if ($fecha_inicio_post !== '') {
    if (esFechaValidaJPB($fecha_inicio_post)) {
        $fecha_inicio = $fecha_inicio_post;
    } else {
        $errores[] = "La fecha de inicio no es valida: debe tener el formato aaaa-mm-dd y existir en el calendario.";
    }
}

if ($fecha_fin_post !== '') {
    if (esFechaValidaJPB($fecha_fin_post)) {
        $fecha_fin = $fecha_fin_post;
    } else {
        $errores[] = "La fecha de fin no es valida: debe ser valida y tener el formato aaaa-mm-dd.";
    }
}

if ($fecha_inicio !== null && $fecha_fin !== null && $fecha_fin < $fecha_inicio) {
    $avisos[] = "La fecha de fin es anterior a la fecha de inicio. Se ignora la fecha de fin y se muestran las visitas desde la fecha de inicio.";
    $fecha_fin = null;
}

// Paso 1.4 , muestra busqeudas mediante el enlace "?posicion=  " solo si no se ha enviado el formulario de filtrado
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    $posicion_get = filter_input(INPUT_GET, 'posicion', FILTER_VALIDATE_INT);

    if ($posicion_get !== null && $posicion_get !== false) {

        if (array_key_exists($posicion_get, $lista)) {
            $fecha_inicio = $lista[$posicion_get]['fecha_inicio'];
            $fecha_fin    = $lista[$posicion_get]['fecha_fin'];
            $avisos[] = 'Mostrando fechas de busqueda anterior.';
        } else {
            $errores[] = "La posicion indicada no existe entre las ultimas busquedas guardadas.";
        }
    }
}

$pdo = conectarJPB();
$visitas = null;

if ($pdo !== false) {
    $visitas = obtenerVisitasJPB($pdo, $fecha_inicio, $fecha_fin);
}

// con este if se guarda la busqueda en las cookies si todo esta correcto
// Solo se guarda en cookies lo que viene del formulario (POST)

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && $errores === []
    && ($fecha_inicio !== null || $fecha_fin !== null)
) {

    // la busqueda del usuario
    $busqueda = [
        'fecha_inicio' => $fecha_inicio,
        'fecha_fin' => $fecha_fin,
    ];

    // Si la busqueda ya esta en la lista, se quita para reinsertarla al principio
    foreach ($lista as $e => $v) {
        if (
            $v['fecha_inicio'] === $busqueda['fecha_inicio']
            && $v['fecha_fin'] === $busqueda['fecha_fin']
        ) {
            unset($lista[$e]);  // elimina la entrada duplicada
        }
    }

    // primero la mas reciente
    array_unshift($lista, $busqueda);

    // limite de busqueas segun requerimientos
    if (count($lista) > MAX_ULTIMAS_FECHAS_BUSCADAS) {
        array_pop($lista);
    }

    if (!enviarCookiesUltimasFechasBuscadasJPB($lista)) {
        $avisos[] = 'No se han podido guardar las ultimas busquedas en el navegador.';
    }
}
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

    <?php if ($pdo === false): ?>https://www.disneyplus.com/es-es/play/0007d7a0-2515-411e-9294-2de6a7b8d00e?contextId=EiR1cm46ZXZlbnQ6aW5mb2Jsb2NrOmJyb3dzZTp2MTphY3Rpb24aP2NvbS5kaXNuZXlzdHJlYW1pbmcuc2VydmljZS5uYW1vcmEuaW5mb2Jsb2NrLkluZm9CbG9ja0dlbmVyYXRvciIkMzU4ZGQ4YjAtYTM0MS00NmEwLTk2OGYtYmMwMzRhNjhhODdiMiAKHjIwMjYtMTItMjhUMTg6MzA6MjMuMjk1MTQxODkyWjqKAQqHAWh0dHBzOi8vZ2l0aHViLnR3ZGNncmlkLm5ldC9Db250cmFjdC1SZWdpc3RyeS9jb250cmFjdC1yZWdpc3RyeS9ibG9iL3YyMDI2LjEwLjA3LjgzMDYvc3BlY3MvY3MvaW5mb19ibG9jay9ldmVudC9icm93c2UvdjEvYWN0aW9uLnNtaXRoeUIWChRhcHBsaWNhdGlvbi9wcm90b2J1ZkoICgZiaW5hcnlqAggDWowCCokCCg5mcm9tX2JlZ2lubmluZxI%2FCj11cm46ZHM6Y21wOmV2YTphbGlkU2F2ZWQvN2MxYmNjMjktYTkxMS00YWViLTg1MzYtNDFlMjcxZWFkMGIwGiYKJDAwMDdkN2EwLTI1MTUtNDExZS05Mjk0LTJkZTZhN2I4ZDAwZSImCiQ3YzFiY2MyOS1hOTExLTRhZWItODUzNi00MWUyNzFlYWQwYjAqJgokYWE3MTFkNDEtN2U3Ny00OTNiLWIzZmEtZTJhYWNjNmQyMmMyUiYKJGMzMzAxYTkwLTUzMjYtNDM2ZC04YjQyLTRjMGMyNThkYjA1ZVoWChR1cm46ZHM6Y21wOmV2YTptb3ZpZQ%3D%3D

        <p>No se ha podido conectar con la base de datos. Intentelo de nuevo mas tarde o comuniqueselo al administrador.</p>

    <?php else: ?>

        <h2>Filtrar las visitas por fechas</h2>
        <form id="form_filtro" action="index.php" method="post">
            <p>
                <label for="fecha_inicio">Desde el día (aaaa-mm-dd):</label>
                <input type="text" id="fecha_inicio" name="fecha_inicio" size="12" value="<?= htmlspecialchars($fecha_inicio ?? '') ?>">
                <label for="fecha_fin">Hasta el día (aaaa-mm-dd):</label>
                <input type="text" id="fecha_fin" name="fecha_fin" size="12" value="<?= htmlspecialchars($fecha_fin ?? '') ?>">
                <button type="submit" id="boton_filtrar">Filtrar</button>
            </p>
        </form>

        <h2>Ultimas busquedas por fecha</h2>

        <?php if ($ultimas === -1): // paso 1.5 ?>  
            <p id="mensaje_ultimas_fechas">Las cookies de ultimas busquedas han sido alteradas y se han eliminado.</p>
        <?php elseif ($lista !== []): ?>
            <ul id="lista_ultimas_fechas">
                <?php foreach ($lista as $posicion => $v): // muestra con enlaces las ultimas busquedas u envia $posicion con GET
                ?>
                    <li>
                        <a href="index.php?posicion=<?= $posicion ?>">
                            Desde <?= htmlspecialchars($v['fecha_inicio'] ?? 'cualquier dia') ?>
                            hasta <?= htmlspecialchars($v['fecha_fin'] ?? 'cualquier dia') ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p id="mensaje_ultimas_fechas">No hay ultimas busquedas guardadas.</p>
        <?php endif; ?>

        <?php if ($errores !== []): ?>
            <h3>No se ha podido aplicar el filtro</h3>
            <ul id="errores">
                <?php foreach ($errores as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?php if ($avisos !== []): ?>
            <h3>¡Atención!</h3>
            <ul id="avisos">
                <?php foreach ($avisos as $aviso): ?>
                    <li><?= htmlspecialchars($aviso) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?php if ($errores === []): ?>
            <h2 id="rango">Se muestran las visitas desde
                <span id="rango_desde"><?= htmlspecialchars($fecha_inicio ?? "cualquier dia") ?></span> hasta
                <span id="rango_hasta"><?= htmlspecialchars($fecha_fin ?? "cualquier dia") ?></span>
            </h2>
        <?php endif; ?>

        <?php if ($visitas === -1): ?>
            <p id="error_visitas">No se han podido obtener las visitas. Intentelo de nuevo mas tarde.</p>
        <?php elseif (count($visitas) === 0): ?>
            <p id="sin_visitas">No hay visitas que cumplan las condiciones indicadas.</p>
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
                            <td><?= htmlspecialchars($v["nombre"] . " " . $v["apellidos"]) ?></td>
                            <td><?= htmlspecialchars($v["solicitante"]) ?></td>
                            <td><?= htmlspecialchars($v["fecha"]) ?></td>
                            <td><?= htmlspecialchars($v["inicio"]) ?></td>
                            <td><?= htmlspecialchars($v["fin"]) ?></td>
                            <td><?= htmlspecialchars($v["observaciones"] ?? '') ?></td>
                            <td>
                                <form class="form_modificar" action="modificar/mostrar-form-modificar-visita.php" method="post">
                                    <input type="hidden" name="id" value="<?= htmlspecialchars($v['id']) ?>">
                                    <button type="submit">Modificar</button>
                                </form>
                                <form class="form_eliminar" action="eliminar/confirma-eliminar-visita.php" method="post">
                                    <input type="hidden" name="id" value="<?= htmlspecialchars($v['id']) ?>">
                                    <button type="submit">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

    <?php endif; ?>

    <hr>
    <footer id="autor">Desarrollo Web en Entorno Servidor -Tarea 3 - Alumno <b>Juan Pedro Buger</b></footer>
</body>

</html>