<?php

require_once __DIR__ . '/../funciones/connect-db.php';
require_once __DIR__ . "/../funciones/dao-residentes.php";

$pdo = conectarJPB();
if ($pdo === false) {
    $errores = ['No hay conexion con la base de datos. Intentelo mas tarde o comunique con el administrador'];
    include "mostrar-form-insertar-visita.php";
    exit;
}

// Los datos del formulario llegan con los requerimientos del paso 3
$datos = filter_input_array(INPUT_POST, [
    'residente'     => FILTER_UNSAFE_RAW,
    'solicitante'   => FILTER_UNSAFE_RAW,
    'fecha'         => FILTER_UNSAFE_RAW,
    'inicio'        => FILTER_UNSAFE_RAW,
    'fin'           => FILTER_UNSAFE_RAW,
    'observaciones' => FILTER_UNSAFE_RAW,
]);

//limpieza de datos recividos
$residente  = $datos['residente'];
$solicitante   = trim($datos['solicitante'] ?? '');
$fecha         = trim($datos['fecha'] ?? '');
$inicio        = trim($datos['inicio'] ?? '');
$fin           = trim($datos['fin'] ?? '');
$observaciones = trim($datos['observaciones'] ?? '');


// se costruye el array  que se le pasara a la function insertarVisitaJPB
$datosVisita = [
    "residente_id"     => $residente,
    "solicitante"   => $solicitante,
    "fecha"         => $fecha,
    "inicio"        => $inicio,
    "fin"           => $fin,
    "observaciones" => $observaciones,
];

// variable y condiciones para mostrar los errores del paso 3 ej2

[$año, $mes, $dia] = explode('-', $fecha) + [null, null, null];
$errores = [];

if (!esResidenteExistenteJPB($pdo, (int)$residente)) {
    $errores[] = "El residente no se encuentra registrado en el sistema";
}

if (strlen($solicitante) < 3 || strlen($solicitante) > 40) {
    $errores[] = "Solicitante no valido";
}

if (
    ! preg_match('~^\d{4}-\d{2}-\d{2}$~', $fecha)
    || ! checkdate((int)$mes, (int)$dia, (int)$año)
) {
    $errores[] = "La fecha debe ser un dia valido y  con formato aaaa-mm-dd.";
}

[$hIni, $mIni] = explode(':', $inicio) + [null, null];
[$hFin, $mFin] = explode(':', $fin) + [null, null];

if (
    ! preg_match('~^\d{2}:\d{2}$~', $inicio)   // formato correcto?
    || (int)$hIni > 23 || (int)$mIni > 59      // verifica hora   
    || $inicio < '10:00'
) {
    $errores[] = "La hora de entrada debe ser valida y a las 10:00 o despues.";
}

if (
    ! preg_match('~^\d{2}:\d{2}$~', $fin)         // formato valido?
    || (int)$hFin > 23 || (int)$mFin > 59    // se verifica si es hora valida
    || $fin > '20:00'
) {
    $errores[] = "La hora de salida debe ser valida y a las 19:00 o antes.";
}

if (
    $fin <= $inicio
) {
    $errores[] = "La hora de salida debe ser posterior a la de entrada.";
}


if (strlen($observaciones) < 15 || strlen($observaciones) > 250) {
    $errores[] = "El mensaje de Obvservaciones debe estar entre 15 y 250 caracteres";
}


// muestra el formulario si hay errores
if (!empty($errores)) {
    include "mostrar-form-insertar-visita.php";
    exit;
}


$idVisita = insertarVisitaJPB($pdo, (int)$residente, $datosVisita);

if ($idVisita === -2) {
    $errores[] = "El residente ya tiene una visita programada a la misma fecha y hora";
    include "mostrar-form-insertar-visita.php";
    exit;
}

if ($idVisita === -1) {
    $errores[] = "No se ha podido registrar la visita, intentelo de nuevo";
    include "mostrar-form-insertar-visita.php";
    exit;
}
?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visita registrada - Tarea unidad 2</title>
</head>

<body>
    <h1>Visita registrada</h1>

    <div id="resultado">
        <p>La visita se ha registrado correctamente y su identificador es <span id="idVisita"><?php echo ($idVisita) ?></span>.</p>
    </div>

    <a id="enlace_insertar" href="mostrar-form-insertar-visita.php">Registrar otra visita</a> |
    <a id="enlace_listado" href="../index.php">Ver las visitas</a>

    <hr>
    <footer>
        <p>Desarrollo Web en Entorno Servidor - Ejercicio 2 - Tarea 2 - Alumno <b>Juan Pedro Buger ®</b></p>
    </footer>
</body>

</html>