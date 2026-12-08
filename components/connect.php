<?php
// Database connection.
// On a server, set DB_HOST, DB_NAME, DB_USER and DB_PASSWORD as environment variables.
// If they are not set, the local development values below are used, so a local XAMPP or
// docker-compose setup keeps working. Never use these defaults on a public site.

// Shared hosting (no environment variables)? Copy config.example.php to config.php and fill it in.
// config.php is listed in .gitignore, so your passwords never go to GitHub.
if(file_exists(__DIR__ . '/../config.php')){
   require __DIR__ . '/../config.php';
}

$db_host = getenv('DB_HOST') ?: 'localhost';
$db_port = getenv('DB_PORT') ?: '3306';
$db_name = getenv('DB_NAME') ?: 'papas_pizzeria';
$user_name = getenv('DB_USER') ?: 'papasuser';
$user_password = getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : 'papas1975';

$conn = new PDO("mysql:host=$db_host;port=$db_port;dbname=$db_name;charset=utf8mb4", $user_name, $user_password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Password helpers (hashing and checking), used by every page that includes this file.
require_once __DIR__ . '/auth.php';

?>
