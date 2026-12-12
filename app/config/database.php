<?php
function createDatabaseConnection(): mysqli
{
    $host = getenv('DB_HOST');
    $user = getenv('DB_USER');
    $password = getenv('DB_PASSWORD');
    $database = getenv('DB_NAME');

    if ($password === false) {
        throw new RuntimeException('Set the DB_PASSWORD environment variable.');
    }

    return new mysqli(
        $host === false ? 'localhost' : $host,
        $user === false ? 'root' : $user,
        $password,
        $database === false ? 'project2' : $database
    );
}
