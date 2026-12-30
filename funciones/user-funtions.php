<?php

// llamada al los  archivos
require_once __DIR__ . "/../conf/user.conf.php";
require_once __DIR__ . "/connect-db.php";

/**
 * Funciones del ejercion 1.2


 * Comprueba las credenciales la tabla usuarios y retorna un array con datos,
 * false si el usuario no existe o la contraseña no es correcta y
 * -1 si se produce un error en la base de datos.
 */
function autenticarUsuarioJPB(PDO $pdo, string $login, string $password): array|int|false
{
    try {
        $sql = "SELECT id, login, rol
                FROM usuarios
                WHERE login = :login
                  AND password = SHA2(CONCAT(REVERSE(login), :salt, REVERSE(:password)), 256)";

        $consulta = $pdo->prepare($sql);
        $consulta->execute([
            ':login'    => $login,
            ':salt'     => USER_PASSWORD_SALT,
            ':password' => $password,
        ]);

        $fila = $consulta->fetch();

        if ($fila === false) {
            return false;
        }
        return $fila;
    } catch (PDOException $e) {
        return -1;
    }
}



//Si las credenciales son correctas, guarda los datos del usuario en $_SESSION.
// Retorna true si es correcto el guardado  y false si las credenciales
// no lo son y -1 si hay error en la base de datos.
//
function iniciarSesionUsuarioJPB(PDO $pdo, string $login, string $password): bool|int
{
    $resultado = autenticarUsuarioJPB($pdo, $login, $password);

    if ($resultado === -1) {
        return -1;
    }
    if ($resultado === false) {
        return false;
    }

    $_SESSION['authJPB'] = [
        'id'           => $resultado['id'],
        'login'        => $resultado['login'],
        'rol'          => $resultado['rol'],
        'ultimoacceso' => time(),
    ];

    return true;
}




// Comprueba si hay un usuario autenticado en la sesion
// retorna un array con nombre' y rol, o false .


function verificarUsuarioAutenticadoJPB(): array|int|false
{
    // sesiones no activas: retorna -1
    if (session_status() === PHP_SESSION_NONE) {
        return -1;
    }

    // Sin usuario autenticado retorna false
    if (!isset($_SESSION["authJPB"])
        || !isset($_SESSION["authJPB"]["id"])
        || !isset($_SESSION["authJPB"]["login"])
        || !isset($_SESSION["authJPB"]["rol"])
        || !isset($_SESSION["authJPB"]["ultimoacceso"])) {
        return false;   
    }

    // inactivo demasiado tiempo, logout y -2
    if ((time() - $_SESSION["authJPB"]["ultimoacceso"]) > SESSION_MAX_INACTIVITY) {
        cerrarSesionUsuarioJPB();
        return -2;
    }

    // dentro del tiempo: renovar y retornar
    $_SESSION["authJPB"]["ultimoacceso"] = time();
    return [
        "nombre" => $_SESSION["authJPB"]["login"],
        "rol"    => $_SESSION["authJPB"]["rol"],
    ];
}

// Elimina los datos del usuario de la sesión
// si habia un usuario autenticado retorna true
function cerrarSesionUsuarioJPB(): bool
{
    $habiaSesion = isset($_SESSION["authJPB"]);

    unset($_SESSION["authJPB"]);

    if (ini_get("session.use_cookies")) {
        $p = session_get_cookie_params();
        setcookie(session_name(), "", time() - 42000, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
    }
    session_destroy();

    return $habiaSesion;
}
