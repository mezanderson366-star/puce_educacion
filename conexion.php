<?php
declare(strict_types=1);

$host = getenv('DB_HOST') ?: 'localhost';
$database = getenv('DB_NAME') ?: 'inventario_educacion';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS');

if ($password === false) {
    $password = '';
}

$dsn = "mysql:host={$host};dbname={$database};charset=utf8mb4";

return new PDO($dsn, $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
