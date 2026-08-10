<?php

require_once __DIR__ . '/../includes/bootstrap.php';

if (empty($_SESSION['user_id'])) {
    json_response(['error' => 'Please log in to chat with Study Buddy.'], 401);
}

$userId = current_user_id();

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $providedToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    $storedToken = $_SESSION['_csrf'] ?? '';

    if (!$storedToken || !$providedToken || !hash_equals($storedToken, $providedToken)) {
        json_response(['error' => 'Your session expired. Please refresh the page.'], 419);
    }

    $delete = $pdo->prepare('DELETE FROM chat_messages WHERE user_id = ?');
    $delete->execute([$userId]);
    json_response(['ok' => true]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(['error' => 'Method not allowed.'], 405);
}

$stmt = $pdo->prepare(
    'SELECT role, message_text, created_at
     FROM chat_messages
     WHERE user_id = ?
     ORDER BY chat_message_id ASC
     LIMIT 100'
);
$stmt->execute([$userId]);

json_response(['messages' => $stmt->fetchAll()]);
