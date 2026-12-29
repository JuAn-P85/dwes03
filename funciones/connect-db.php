<?php

require_once __DIR__ . "/../conf/db.php";

function conectarJPB(): PDO|false // paso 2 ejercicio 1
{
    try {
        $pdo = new PDO(DB_DSN, DB_USER, DB_PASSWORD);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); // Modificacion para que los arrays sean asociativosconexion, para que el $pdo sea asociativo
        return $pdo;
    } catch (PDOException $error) {
        return false;
    }
}
