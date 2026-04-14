<?php
// config.php corregido para seguir con las demás pruebas

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// RESTAURAR ESTAS LÍNEAS:
$db_host = 'localhost';        // Quitar las // del principio
$db_name = 'insecure_notes';   // Usar el nombre de tu base de datos real
$db_user = 'postgres';
$db_pass = ''; // Pon aquí tu contraseña de Postgres

$conn = pg_connect("host=$db_host dbname=$db_name user=$db_user password=$db_pass");

// El resto del archivo se queda igual...
ini_set('session.cookie_httponly', 0);
ini_set('session.cookie_samesite', '');
ini_set('session.cookie_secure', 0);
ini_set('session.use_strict_mode', 0);
//ini_set('session.use_trans_sid', 1);
session_start();
