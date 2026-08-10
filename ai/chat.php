<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/gemini.php';

if (empty($_SESSION['user_id'])) {
    json_response(['error' => 'Please log in to chat with Study Buddy.'], 401);
}

if (!site_setting_enabled('ai_tutor_enabled', true)) {
    json_response(['error' => 'AI study tools are currently disabled by the administrator.'], 503);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['error' => 'Method not allowed.'], 405);
}

$providedToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
$storedToken = $_SESSION['_csrf'] ?? '';

if (!$storedToken || !$providedToken || !hash_equals($storedToken, $providedToken)) {
    json_response(['error' => 'Your session expired. Please refresh the page.'], 419);
}

$raw = file_get_contents('php://input');
$payload = json_decode((string) $raw, true);
$message = trim((string) ($payload['message'] ?? ''));
$documentId = filter_var($payload['document_id'] ?? null, FILTER_VALIDATE_INT);

if ($message === '') {
    json_response(['error' => 'Type a message first.'], 422);
}

if (function_exists('mb_strlen') ? mb_strlen($message) > 4000 : strlen($message) > 4000) {
    json_response(['error' => 'That message is too long. Try to keep it under 4000 characters.'], 422);
}

$userId = current_user_id();

$promptMessage = $message;
if ($documentId) {
    $documentStmt = $pdo->prepare(
        'SELECT d.title
         FROM documents d INNER JOIN courses c ON c.course_id = d.course_id
         WHERE d.document_id = ? AND c.user_id = ? LIMIT 1'
    );
    $documentStmt->execute([$documentId, $userId]);
    $document = $documentStmt->fetch();

    if ($document) {
        $chunkStmt = $pdo->prepare(
            'SELECT chunk_text FROM document_chunks WHERE document_id = ? ORDER BY chunk_number LIMIT 40'
        );
        $chunkStmt->execute([$documentId]);
        $context = trim(implode("\n\n", array_column($chunkStmt->fetchAll(), 'chunk_text')));
        if ($context !== '') {
            $promptMessage = "Use the following document context when answering. If the answer is not in the context, say so clearly.\n\nDocument: {$document['title']}\n\nContext:\n{$context}\n\nStudent question: {$message}";
        }
    }
}

try {
    $historyStmt = $pdo->prepare(
        'SELECT role, message_text
         FROM chat_messages
         WHERE user_id = ?
         ORDER BY chat_message_id DESC
         LIMIT 20'
    );
    $historyStmt->execute([$userId]);
    $history = array_reverse($historyStmt->fetchAll());

    $reply = gemini_chat_reply($history, $promptMessage);

    $insert = $pdo->prepare(
        'INSERT INTO chat_messages (user_id, role, message_text) VALUES (?, ?, ?)'
    );
    $insert->execute([$userId, 'user', $message]);
    $insert->execute([$userId, 'assistant', $reply]);

    json_response(['reply' => $reply]);
} catch (RuntimeException $exception) {
    json_response(['error' => $exception->getMessage()], 502);
} catch (Throwable $exception) {
    error_log('Chat endpoint error: ' . $exception->getMessage());
    json_response(['error' => 'Something went wrong. Please try again.'], 500);
}
