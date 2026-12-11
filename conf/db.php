<?php
/*
 * Script de configuración de la conexión a la base de datos usando PDO
 * 
 * En este archivo SOLO se definen constantes. No añadas funciones ni ningún
 * otro código PHP.
 */

// Parámetros de conexión
//paso 1 ejercicio 1

define('DB_HOSTNAME', '100.68.60.128'); // tengo Mariadb corriendo en un host remoto
define('DB_PORT', 3306);
define('DB_USER', 'JPB');
define('DB_PASSWORD', 'a123456789B');
define('DB_SCHEMA', 'residencia_JP__26_27_dwes02');

// Construcción del DSN (Data Source Name)
// define ('DB_DSN','mysql:... usa las constantes antes definidas ...');
define('DB_DSN', 'mysql:host=' . DB_HOSTNAME . ';port=' . DB_PORT . ';dbname=' . DB_SCHEMA . ';charset=utf8mb4');
