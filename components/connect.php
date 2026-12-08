<?php
// Database connection.
// On a server, set DB_HOST, DB_NAME, DB_USER and DB_PASSWORD as environment variables,
// or (on shared hosting) in config.php. See config.example.php.
// If they are not set, the local development values below are used, so a local XAMPP or
// docker-compose setup keeps working. Never use these defaults on a public site.

require_once __DIR__ . '/cfg.php';

$db_host = cfg('DB_HOST', 'localhost');
$db_port = cfg('DB_PORT', '3306');
$db_name = cfg('DB_NAME', 'papas_pizzeria');
$user_name = cfg('DB_USER', 'papasuser');
$user_password = cfg('DB_PASSWORD', 'papas1975');

$conn = new PDO("mysql:host=$db_host;port=$db_port;dbname=$db_name;charset=utf8mb4", $user_name, $user_password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Password helpers (hashing and checking), used by every page that includes this file.
require_once __DIR__ . '/auth.php';

?>
