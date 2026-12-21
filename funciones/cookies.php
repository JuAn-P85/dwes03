<?php

require_once __DIR__ . "/../conf/cookies.conf.php";

// Calcula el hash de seguridad de los datos de la cookie.
// Concatena los datos invertidos entre dos "salts" definidos como constantes
// en conf/cookies.conf.php
 
// Recibe: string $datos.
// devuelve: el hash  calculado .
 

function calcularHashJPB(string $datos): string
{
    return hash("sha256", COOKIE_SALT_JPB . strrev($datos) . COOKIE_SALT_JPB);
}

// Guarda en cookies las ultimas fechas buscadas en el filtro de visitas. Serializa el array de fechas y lo guarda en la cookie

// Recibe: array $fechas (las fechas buscadas, como máximo MAX_ULTIMAS_FECHAS_BUSCADAS).
// retorna: bool 

function enviarCookiesUltimasFechasBuscadasJPB(array $fechas): bool
{
    if (count($fechas) > MAX_ULTIMAS_FECHAS_BUSCADAS) {
        return false;
    } {

        $serial = serialize($fechas);
        $galleta1 = setcookie('fechas_ultimas_busquedas', $serial, time() + 3600, '/');
        $galleta2 = setcookie('hash_fechas_ultimas_busquedas', calcularHashJPB($serial), time() + 3600, '/');

        return $galleta1 && $galleta2;
    }
}
