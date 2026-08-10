<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/gemini.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('public/dashboard.php');
}

verify_csrf();

$documentId = filter_input(INPUT_POST, 'document_id', FILTER_VALIDATE_INT);
$documentStmt = $pdo->prepare(
    'SELECT d.document_id, d.title
     FROM documents d
     INNER JOIN courses c ON c.course_id = d.course_id
     WHERE d.document_id = ? AND c.user_id = ?
     LIMIT 1'
);
$documentStmt->execute([$documentId, current_user_id()]);
$document = $documentStmt->fetch();

if (!$document) {
    set_flash('error', 'The document could not be found.');
    redirect('public/dashboard.php');
}

if (!site_setting_enabled('flashcard_generation_enabled', true)) {
    set_flash('error', 'Flashcard generation is currently disabled by the administrator.');
    redirect('public/document.php?document_id=' . $documentId);
}

$chunkStmt = $pdo->prepare(
    'SELECT chunk_text
     FROM document_chunks
     WHERE document_id = ?
     ORDER BY chunk_number'
);
$chunkStmt->execute([$documentId]);
$sourceText = implode("\n\n", $chunkStmt->fetchAll(PDO::FETCH_COLUMN));
$sourceText = trim($sourceText);
if ($sourceText === '') {
    set_flash('error', 'This document has no readable text for flashcards.');
    redirect('public/document.php?document_id=' . $documentId);
}
$sourceText = function_exists('mb_substr') ? mb_substr($sourceText, 0, 60000) : substr($sourceText, 0, 60000);

$prompt = "Create 10 study flashcards from this document for a CSE311 database student.\n"
    . "Return only a valid JSON array. Do not use markdown fences.\n"
    . "Each item must contain exactly: front_text, back_text, difficulty.\n"
    . "difficulty must be easy, medium, or hard.\n\n"
    . "Document title: " . $document['title'] . "\n\n"
    . "Document text:\n" . $sourceText;

try {
    $cards = gemini_json(gemini_generate_text($prompt));
    $cards = $cards['flashcards'] ?? $cards['cards'] ?? $cards;
    $cards = is_array($cards) ? array_slice(array_values($cards), 0, 20) : $cards;

    if (!is_array($cards) || !$cards) {
        throw new RuntimeException('No flashcards were returned.');
    }

    $pdo->beginTransaction();
    $insert = $pdo->prepare(
        'INSERT INTO flashcards
            (document_id, source_chunk_id, front_text, back_text, difficulty, card_order, model_name, is_active)
         VALUES (?, NULL, ?, ?, ?, ?, ?, 1)'
    );

    $order = 1;
    foreach ($cards as $card) {
        $front = trim((string) ($card['front_text'] ?? ''));
        $back = trim((string) ($card['back_text'] ?? ''));
        $front = function_exists('mb_substr') ? mb_substr($front, 0, 5000) : substr($front, 0, 5000);
        $back = function_exists('mb_substr') ? mb_substr($back, 0, 5000) : substr($back, 0, 5000);
        $difficulty = strtolower(trim((string) ($card['difficulty'] ?? 'medium')));

        if ($front === '' || $back === '') {
            continue;
        }

        if (!in_array($difficulty, ['easy', 'medium', 'hard'], true)) {
            $difficulty = 'medium';
        }

        $insert->execute([
            $documentId,
            $front,
            $back,
            $difficulty,
            $order++,
            gemini_model_name()
        ]);
    }

    if ($order === 1) {
        throw new RuntimeException('The generated flashcards were empty.');
    }

    $pdo->commit();
    set_flash('success', 'Flashcards generated successfully.');
    redirect('public/flashcards.php?document_id=' . $documentId);
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    set_flash('error', app_exception_message($exception, 'Flashcards could not be generated. Please try again.'));
    redirect('public/document.php?document_id=' . $documentId);
}
