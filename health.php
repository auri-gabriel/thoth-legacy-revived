<?php

declare(strict_types=1);

require_once __DIR__ . '/application/services/HealthResponse.php';

header('Content-Type: application/json; charset=UTF-8');
http_response_code(200);
echo json_encode(HealthResponse::liveness());
