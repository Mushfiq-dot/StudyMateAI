<?php

function gemini_model_name(): string
{
    return trim((string) app_config('gemini_model', 'gemini-3.5-flash'));
}

function gemini_request(array $payload, int $timeout = 120): array
{
    $apiKey = trim((string) app_config('gemini_api_key', ''));

    if ($apiKey === '') {
        throw new RuntimeException('Add your Gemini API key in config/local.php first.');
    }

    if (!function_exists('curl_init')) {
        throw new RuntimeException('PHP cURL is not enabled in XAMPP.');
    }

    $model = gemini_model_name();
    if ($model === '') {
        throw new RuntimeException('Choose a Gemini model in config/local.php.');
    }

    $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    $endpoint = 'https://generativelanguage.googleapis.com/v1beta/models/'
        . rawurlencode($model) . ':generateContent';

    $curl = curl_init($endpoint);
    curl_setopt_array($curl, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => $timeout,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'x-goog-api-key: ' . $apiKey
        ],
        CURLOPT_POSTFIELDS => $json
    ]);

    $body = curl_exec($curl);
    $curlError = curl_error($curl);
    $statusCode = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    if ($body === false || $curlError !== '' || $statusCode < 200 || $statusCode >= 300) {
        error_log('Gemini request failed: ' . $curlError . ' HTTP ' . $statusCode . ' body=' . substr((string) $body, 0, 500));
        throw new RuntimeException('Gemini could not complete the request. Check the API key and model name.');
    }

    try {
        $response = json_decode((string) $body, true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        error_log('Gemini returned invalid JSON: ' . $exception->getMessage());
        throw new RuntimeException('Gemini returned an invalid response. Please try again.');
    }

    if (!is_array($response)) {
        throw new RuntimeException('Gemini returned an empty response.');
    }

    return $response;
}

function gemini_response_text(array $response, string $emptyMessage): string
{
    $parts = $response['candidates'][0]['content']['parts'] ?? [];
    $text = '';

    foreach ($parts as $part) {
        if (isset($part['text'])) {
            $text .= (string) $part['text'];
        }
    }

    if (trim($text) === '') {
        throw new RuntimeException($emptyMessage);
    }

    return trim($text);
}

function gemini_generate_text(string $prompt): string
{
    return gemini_response_text(
        gemini_request([
            'contents' => [[
                'role' => 'user',
                'parts' => [['text' => $prompt]]
            ]]
        ]),
        'Gemini returned an empty response.'
    );
}

/**
 * @param array<int, array{role: string, message_text: string}> $history
 */
function gemini_chat_reply(array $history, string $newMessage): string
{
    $contents = [];

    foreach (array_slice($history, -12) as $turn) {
        $role = ($turn['role'] ?? '') === 'assistant' ? 'model' : 'user';
        $text = trim((string) ($turn['message_text'] ?? ''));
        if ($text === '') {
            continue;
        }

        $text = function_exists('mb_substr') ? mb_substr($text, 0, 2500) : substr($text, 0, 2500);
        $contents[] = ['role' => $role, 'parts' => [['text' => $text]]];
    }

    $contents[] = ['role' => 'user', 'parts' => [['text' => $newMessage]]];

    return gemini_response_text(
        gemini_request([
            'system_instruction' => [
                'parts' => [[
                    'text' => 'You are Study Buddy, the friendly in-app AI assistant for StudyMate AI. '
                        . 'Help students understand their coursework and study effectively. Keep answers '
                        . 'clear and concise, use short headings or bullet points, and never invent facts.'
                ]]
            ],
            'contents' => $contents
        ], 60),
        'Study Buddy returned an empty response.'
    );
}

function gemini_json(string $text): array
{
    $clean = trim($text);
    $clean = preg_replace('/^```(?:json)?\s*/i', '', $clean) ?? $clean;
    $clean = preg_replace('/\s*```$/', '', $clean) ?? $clean;

    $starts = array_filter([
        strpos($clean, '['),
        strpos($clean, '{')
    ], static fn ($position) => $position !== false);

    if (!$starts) {
        throw new RuntimeException('Gemini did not return valid JSON.');
    }

    $start = min($starts);
    $endArray = strrpos($clean, ']');
    $endObject = strrpos($clean, '}');
    $end = max($endArray === false ? -1 : $endArray, $endObject === false ? -1 : $endObject);

    if ($end < $start) {
        throw new RuntimeException('Gemini did not return valid JSON.');
    }

    try {
        $decoded = json_decode(substr($clean, $start, $end - $start + 1), true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        throw new RuntimeException('Gemini returned invalid JSON.');
    }

    if (!is_array($decoded)) {
        throw new RuntimeException('Gemini returned invalid JSON.');
    }

    return $decoded;
}
