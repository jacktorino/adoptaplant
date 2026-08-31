<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Database Configuration
|--------------------------------------------------------------------------
*/

$host = 'localhost'; // Fixed: removed the web server port 8080
$dbport = '3306';    // MySQL port
$dbname = 'u724192156_plantinventory';
$username = 'root';
$password = 'Testing123!';

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$dbport};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'error' => 'Database connection failed.',
        'details' => $e->getMessage(),
    ]);
    exit;
}
