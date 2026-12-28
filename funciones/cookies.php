<?php

require_once __DIR__ . "/../conf/cookies.conf.php";

// Calcula el hash de seguridad de los datos de la cookie.
// Concatena los datos invertidos entre dos salts definidos en conf/cookies.conf.php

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





/**
 * Lee las dos cookies de busquedas y las valida.
 *Retorna:  -2  si no ha llegado ninguna  -1  si ha llegado solo una, o si el hash no coincide,
 */



function obtenerUltimasFechasBuscadasJPB(): array|int
{
    // Lee y guarda en las variables  las dos cookies, quedan null si no hay
    $fechas = $_COOKIE['fechas_ultimas_busquedas'] ?? null;
    $hash   = $_COOKIE['hash_fechas_ultimas_busquedas'] ?? null;

    // si no llega ninguna, es un usuario nuevo o se borraron las cookies
    if ($fechas === null && $hash === null) {
        return -2;
    }

    // Si fechas or hash son nulas, es un caso invalido, las dos deben estar juntas,.
    // modificado a posteriori para incluir la funcion forzarEliminacion
    if ($fechas === null || $hash === null) {
        forzarEliminacionUltimasFechasBuscadasJPB();
        return -1;
    }

    // Recalcula el hash sobre la cookie de fechas y comparamos con el que llego en la otra cookie
    // hash_equals() compara los hash, como esta negado solo entra si son diferentes y  devuelve -1
    // modificado a posteriori para incluir la funcion forzarEliminacion
    if (!hash_equals(calcularHashJPB($fechas), $hash)) {
        forzarEliminacionUltimasFechasBuscadasJPB();
        return -1;
    }

    // Si las 3 validaciones anterioes pasan, deserialiamnos el array.
    $lista = unserialize($fechas);

    // Si unserialize() es false si el el texto no es valido
    // se comprueba con una condicion ternaria que devuelve el array o -1
    return is_array($lista) ? $lista : -1;
}





// Fuerza la eliminacion de las dos cookies: las envia vacias, con
// expiracion en tiempo pasado para que el navegador las borre.
function forzarEliminacionUltimasFechasBuscadasJPB(): void
{
    setcookie('fechas_ultimas_busquedas', '', time() - 3600, '/');
    setcookie('hash_fechas_ultimas_busquedas', '', time() - 3600, '/');
}
