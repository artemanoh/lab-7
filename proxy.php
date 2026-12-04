<?php
header('Content-Type: application/json; charset=utf-8');

$query = $_SERVER['QUERY_STRING'] ?? '';
$targetUrl = 'http://lab.vntu.org/api-server/lab7.php' . ($query !== '' ? '?' . $query : '');

$context = stream_context_create([
    'http' => [
        'method' => 'GET',
        'timeout' => 8,
        'ignore_errors' => true
    ]
]);

$response = @file_get_contents($targetUrl, false, $context);

if ($response === false) {
    http_response_code(502);
    echo json_encode([
        'error' => 'Не вдалося звернутися до зовнішнього API (502).'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Передаємо HTTP-статус відповіді від зовнішнього сервера, якщо він є
if (!empty($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $matches)) {
    http_response_code((int)$matches[1]);
}

echo $response;
