<?php
require_once __DIR__ . '/environment.php';

function createDatabaseConnection(): mysqli
{
    $host = getenv('DB_HOST');
    $user = getenv('DB_USER');
    $password = getenv('DB_PASSWORD');
    $database = getenv('DB_NAME');
    $port = getenv('DB_PORT');

    if ($password === false) {
        throw new RuntimeException('Set DB_PASSWORD in the project .env file or process environment.');
    }

    $port = $port === false ? 3306 : filter_var($port, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 65535],
    ]);
    if ($port === false) {
        throw new RuntimeException('DB_PORT must be an integer between 1 and 65535.');
    }

    $connection = new mysqli(
        $host === false ? 'localhost' : $host,
        $user === false ? 'root' : $user,
        $password,
        $database === false ? 'DATA_DB' : $database,
        $port
    );

    if (!$connection->set_charset('utf8mb4')) {
        throw new RuntimeException('Unable to set the database connection character set to utf8mb4.');
    }

    return $connection;
}
