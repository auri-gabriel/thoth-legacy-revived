<?php

declare(strict_types=1);

require_once __DIR__ . '/application/services/HealthResponse.php';

header('Content-Type: application/json; charset=UTF-8');

$connection = mysqli_init();
mysqli_options($connection, MYSQLI_OPT_CONNECT_TIMEOUT, 2);

$connected = false;

try {
    $connected = @$connection->real_connect(
        getenv('DB_HOST') ?: 'db',
        getenv('DB_USERNAME') ?: 'thoth',
        getenv('DB_PASSWORD') ?: 'thoth',
        getenv('DB_DATABASE') ?: 'thoth'
    );
} catch (Throwable $exception) {
    $connected = false;
}

if (!$connected) {
    http_response_code(503);
    echo json_encode(HealthResponse::readiness(false));
    exit;
}

$connection->close();
http_response_code(200);
echo json_encode(HealthResponse::readiness(true));
