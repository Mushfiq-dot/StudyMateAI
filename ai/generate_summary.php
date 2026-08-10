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
    'SELECT d.document_id, d.title, d.processing_status, c.course_id
     FROM documents d
     INNER JOIN courses c ON c.course_id = d.course_id
     WHERE d.document_id = ? AND c.user_id = ? LIMIT 1'
);
$documentStmt->execute([$documentId, current_user_id()]);
$document = $documentStmt->fetch();

if (!$document) {
    set_flash('error', 'The document could not be found.');
    redirect('public/dashboard.php');
}

if (!site_setting_enabled('ai_tutor_enabled', true)) {
    set_flash('error', 'AI study tools are currently disabled by the administrator.');
    redirect('public/document.php?document_id=' . $documentId);
}

if ($document['processing_status'] !== 'processed') {
    set_flash('error', 'This document is not ready for AI tools yet.');
    redirect('public/document.php?document_id=' . $documentId);
}

try {
    $chunkStmt = $pdo->prepare(
        'SELECT chunk_text FROM document_chunks WHERE document_id = ? ORDER BY chunk_number'
    );
    $chunkStmt->execute([$documentId]);
    $chunks = $chunkStmt->fetchAll(PDO::FETCH_COLUMN);
    $sourceText = trim(implode("\n\n", $chunks));

    if ($sourceText === '') {
        throw new RuntimeException('This document has no readable text.');
    }

    $sourceText = function_exists('mb_substr')
        ? mb_substr($sourceText, 0, 60000)
        : substr($sourceText, 0, 60000);

    $prompt = "You are a helpful university study assistant. Summarize the following study document for a CSE311 student.\n\n"
        . "Document title: " . $document['title'] . "\n\n"
        . "Return these sections using Markdown headings and bullet points:\n"
        . "1. Main ideas\n2. Important definitions\n3. Key database concepts or examples\n4. Five exam-focused takeaways\n\n"
        . "Use clear language and do not invent facts.\n\nDocument text:\n" . $sourceText;

    $model = gemini_model_name();
    $summaryText = gemini_generate_text($prompt);

    $insert = $pdo->prepare(
        "INSERT INTO ai_summaries
            (document_id, summary_type, summary_title, summary_text,
             model_name, prompt_version, generation_status)
         VALUES (?, 'detailed', ?, ?, ?, 'v2', 'completed')"
    );
    $insert->execute([
        $documentId,
        $document['title'] . ' Summary',
        $summaryText,
        $model
    ]);

    set_flash('success', 'AI summary generated successfully.');
} catch (Throwable $exception) {
    set_flash('error', app_exception_message($exception, 'The summary could not be generated. Please try again.'));
}

redirect('public/document.php?document_id=' . $documentId);
