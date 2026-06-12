<?php

define('DB_HOST', 'perry2.c362wauiwvv9.us-east-2.rds.amazonaws.com');
define('DB_PORT', '3306');
define('DB_USER', 'admin');
define('DB_PASS', 'perry123_');
define('DB_NAME', 'dinocosports');

$conn = new mysqli(
    DB_HOST,
    DB_USER,
    DB_PASS,
    DB_NAME,
    DB_PORT
);

$conn->set_charset('utf8mb4');

if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
}
?>
