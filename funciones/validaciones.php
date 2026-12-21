<?php


function esFechaValidaJPB(string $fecha): bool
{
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
        return false;
    }
    [$anio, $mes, $dia] = explode('-', $fecha);
    return checkdate((int) $mes, (int) $dia, (int) $anio);
}


function esHoraValidaJPB(string $hora): bool
{
    if (!preg_match('/^\d{2}:\d{2}$/', $hora)) {
        return false;
    }
    [$h, $m] = explode(':', $hora);
    return (int) $h >= 0 && (int) $h <= 23 && (int) $m >= 0 && (int) $m <= 59;
}


function validarHorasJPB(string $inicio, string $fin): array
{
    $errores = [];

    if (!esHoraValidaJPB($inicio)) {
        $errores[] = "La hora de entrada no es valida: debe tener el formato hh:mm en horario de 24 horas.";
    } elseif ($inicio < '10:00') {
        $errores[] = "La hora de entrada no puede ser anterior a las 10:00.";
    }

    if (!esHoraValidaJPB($fin)) {
        $errores[] = "La hora de salida no es valida: debe tener el formato hh:mm en horario de 24 horas.";
    } elseif ($fin > '19:00') {
        $errores[] = "La hora de salida no puede ser posterior a las 19:00.";
    }

    if ($errores === [] && $fin <= $inicio) {
        $errores[] = "La hora de salida debe ser posterior a la hora de entrada.";
    }

    return $errores;
}


function validarObservacionesJPB(string $observaciones): array
{
    if ($observaciones !== '' && mb_strlen($observaciones) > 200) {
        return ["Las observaciones no pueden superar los 200 caracteres."];
    }
    return [];
}


function validarSolicitanteJPB(string $solicitante): array
{
    if ($solicitante === '') {
        return ["El solicitante no puede quedar vacio."];
    }
    if (mb_strlen($solicitante) > 120) {
        return ["El solicitante no puede tener mas de 120 caracteres."];
    }
    return [];
}