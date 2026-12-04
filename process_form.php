<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'ok' => false,
        'message' => 'Дозволено лише POST-запити.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$rating  = filter_var($_POST['rating'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 5]
]);
$comment = trim($_POST['comment'] ?? '');

$errors = [];

if ($name === '' || mb_strlen($name) < 2) {
    $errors[] = "Вкажіть коректне ім'я (мінімум 2 символи).";
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Вкажіть коректну електронну адресу.";
}

if ($rating === false || $rating === null) {
    $errors[] = "Оберіть оцінку від 1 до 5.";
}

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode([
        'ok' => false,
        'message' => 'Перевірте заповнення форми:',
        'errors' => $errors
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Безпечна підготовка даних для виводу у відповіді
$safeName    = htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$safeEmail   = htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$safeComment = htmlspecialchars($comment, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

echo json_encode([
    'ok' => true,
    'message' => 'Анкету успішно надіслано!',
    'data' => [
        'name' => $safeName,
        'email' => $safeEmail,
        'rating' => $rating,
        'comment' => $safeComment
    ]
], JSON_UNESCAPED_UNICODE);
