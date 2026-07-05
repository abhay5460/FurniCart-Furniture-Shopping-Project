<?php

$dbServername = 'localhost:3307';
$dbPort = 3307;
$dbUsername = 'root';
$dbPassword = '';
$dbName = 'project';

try {
    $connect = mysqli_connect($dbServername, $dbUsername, $dbPassword, $dbName, $dbPort);
} catch (mysqli_sql_exception $e) {
    http_response_code(503);
    header('Content-Type: text/plain; charset=UTF-8');
    exit(
        'Database connection failed. Open XAMPP Control Panel and start MySQL (click Start beside MySQL).' . "\n\n"
        . 'If MySQL is already running, confirm it is listening on ' . $dbServername . ':' . $dbPort
        . ' and that the database name in connect/connection.php is correct.'
    );
}
