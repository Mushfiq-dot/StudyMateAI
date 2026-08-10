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

if (!site_setting_enabled('quiz_generation_enabled', true)) {
    set_flash('error', 'Quiz generation is currently disabled by the administrator.');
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
    set_flash('error', 'This document has no readable text for a quiz.');
    redirect('public/document.php?document_id=' . $documentId);
}
$sourceText = function_exists('mb_substr') ? mb_substr($sourceText, 0, 60000) : substr($sourceText, 0, 60000);

$prompt = "Create a 5-question multiple-choice quiz from this document for a CSE311 database student.\n"
    . "Return only valid JSON. Do not use markdown fences.\n"
    . "Use this exact structure: {\"title\":\"...\",\"instructions\":\"...\",\"difficulty\":\"medium\",\"questions\":[{\"question_text\":\"...\",\"explanation\":\"...\",\"points\":1,\"options\":[{\"letter\":\"A\",\"text\":\"...\",\"is_correct\":true},{\"letter\":\"B\",\"text\":\"...\",\"is_correct\":false},{\"letter\":\"C\",\"text\":\"...\",\"is_correct\":false},{\"letter\":\"D\",\"text\":\"...\",\"is_correct\":false}]}]}.\n"
    . "Each question must have exactly one correct option. difficulty must be easy, medium, or hard.\n\n"
    . "Document title: " . $document['title'] . "\n\n"
    . "Document text:\n" . $sourceText;

try {
    $quiz = gemini_json(gemini_generate_text($prompt));
    $questions = $quiz['questions'] ?? [];
    $questions = is_array($questions) ? array_slice(array_values($questions), 0, 20) : $questions;

    if (!is_array($questions) || !$questions) {
        throw new RuntimeException('No quiz questions were returned.');
    }

    $title = trim((string) ($quiz['title'] ?? ($document['title'] . ' Quiz')));
    $instructions = trim((string) ($quiz['instructions'] ?? 'Choose the best answer for each question.'));
    $title = function_exists('mb_substr') ? mb_substr($title, 0, 255) : substr($title, 0, 255);
    $instructions = function_exists('mb_substr') ? mb_substr($instructions, 0, 5000) : substr($instructions, 0, 5000);
    $difficulty = strtolower(trim((string) ($quiz['difficulty'] ?? 'medium')));

    if (!in_array($difficulty, ['easy', 'medium', 'hard'], true)) {
        $difficulty = 'medium';
    }

    $pdo->beginTransaction();

    $quizInsert = $pdo->prepare(
        "INSERT INTO quizzes
            (document_id, title, instructions, difficulty, generation_status, model_name)
         VALUES (?, ?, ?, ?, 'completed', ?)"
    );
    $quizInsert->execute([
        $documentId,
        $title,
        $instructions,
        $difficulty,
        gemini_model_name()
    ]);
    $quizId = (int) $pdo->lastInsertId();

    $questionInsert = $pdo->prepare(
        'INSERT INTO quiz_questions
            (quiz_id, question_order, question_text, explanation, points)
         VALUES (?, ?, ?, ?, ?)'
    );
    $optionInsert = $pdo->prepare(
        'INSERT INTO quiz_question_options
            (quiz_question_id, option_letter, option_text, is_correct)
         VALUES (?, ?, ?, ?)'
    );

    $questionOrder = 1;
    foreach ($questions as $question) {
        $questionText = trim((string) ($question['question_text'] ?? ''));
        $explanation = trim((string) ($question['explanation'] ?? ''));
        $points = max(0.01, min(100, (float) ($question['points'] ?? 1)));
        $options = $question['options'] ?? [];

        if ($questionText === '' || !is_array($options)) {
            continue;
        }

        $validOptions = [];
        foreach ($options as $option) {
            $letter = strtoupper(trim((string) ($option['letter'] ?? '')));
            $optionText = trim((string) ($option['text'] ?? ''));

            if (in_array($letter, ['A', 'B', 'C', 'D'], true) && $optionText !== '') {
                $rawCorrect = $option['is_correct'] ?? false;
                $isCorrect = $rawCorrect === true || $rawCorrect === 1
                    || in_array(strtolower((string) $rawCorrect), ['1', 'true', 'yes'], true);
                $validOptions[$letter] = [
                    'text' => $optionText,
                    'correct' => $isCorrect
                ];
            }
        }

        if (count($validOptions) < 2 || count(array_filter($validOptions, static fn ($item) => $item['correct'])) !== 1) {
            continue;
        }

        $questionInsert->execute([
            $quizId,
            $questionOrder,
            $questionText,
            $explanation,
            $points > 0 ? $points : 1
        ]);
        $quizQuestionId = (int) $pdo->lastInsertId();

        foreach ($validOptions as $letter => $option) {
            $optionInsert->execute([
                $quizQuestionId,
                $letter,
                $option['text'],
                $option['correct'] ? 1 : 0
            ]);
        }

        $questionOrder++;
    }

    if ($questionOrder === 1) {
        throw new RuntimeException('The generated quiz did not contain valid questions.');
    }

    $pdo->commit();
    set_flash('success', 'Quiz generated successfully.');
    redirect('public/quiz.php?quiz_id=' . $quizId);
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    set_flash('error', app_exception_message($exception, 'The quiz could not be generated. Please try again.'));
    redirect('public/document.php?document_id=' . $documentId);
}
