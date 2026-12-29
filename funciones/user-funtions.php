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