<?php
declare(strict_types=1);

function env_or_default(string $key, string $default): string
{
    $value = getenv($key);
    return ($value === false || $value === '') ? $default : $value;
}

$host_name = env_or_default('NGAKKHOR_DB_HOST', 'dikitracker-db');
$database = env_or_default('NGAKKHOR_DB_NAME', 'dikitracker');
$user_name = env_or_default('NGAKKHOR_DB_USER', 'dikitracker');
$password = env_or_default('NGAKKHOR_DB_PASSWORD', 'change-me');
$port = (int) env_or_default('NGAKKHOR_DB_PORT', '3306');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host_name, $user_name, $password, $database, $port);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $exception) {
    http_response_code(500);
    die('<p>Error al conectar con la base de datos.</p>');
}

$link = $conn;
