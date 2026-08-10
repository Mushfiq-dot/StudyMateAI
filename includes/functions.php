<?php

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . app_url($path));
    exit;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['_flash'][$type] = $message;
}

function get_flash(string $type): ?string
{
    $message = $_SESSION['_flash'][$type] ?? null;
    unset($_SESSION['_flash'][$type]);
    return $message;
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $provided = (string) ($_POST['csrf_token'] ?? '');
    $stored = (string) ($_SESSION['_csrf'] ?? '');

    if (!$stored || !$provided || !hash_equals($stored, $provided)) {
        http_response_code(419);
        exit('The form session expired. Please refresh and try again.');
    }
}

function clear_auth_session(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();
}

function require_login(): void
{
    global $pdo;

    $userId = (int) ($_SESSION['user_id'] ?? 0);
    if ($userId < 1) {
        set_flash('error', 'Please log in to continue.');
        redirect('public/login.php');
    }

    // Re-check the account on every authenticated request so a suspended user
    // cannot continue using an already-open browser session.
    $stmt = $pdo->prepare('SELECT full_name, account_status, role FROM users WHERE user_id = ? LIMIT 1');
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    if (!$user || $user['account_status'] !== 'active') {
        clear_auth_session();
        session_start();
        set_flash('error', 'Your account is no longer active.');
        redirect('public/login.php');
    }

    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['role'] = $user['role'] ?? 'student';
}

function require_admin(): void
{
    require_login();

    if (($_SESSION['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Administrator access required.');
    }
}

function current_user_id(): int
{
    return (int) ($_SESSION['user_id'] ?? 0);
}

function post_string(string $key, int $maxLength = 10000): string
{
    $value = trim((string) ($_POST[$key] ?? ''));
    if (function_exists('mb_substr')) {
        return mb_substr($value, 0, $maxLength);
    }

    return substr($value, 0, $maxLength);
}

function json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function app_exception_message(Throwable $exception, string $fallback): string
{
    error_log($exception->getMessage() . "\n" . $exception->getTraceAsString());
    return app_config('app_env', 'local') === 'local' ? $exception->getMessage() : $fallback;
}

function site_setting(string $key, ?string $default = null): ?string
{
    global $pdo;
    static $cache = [];

    if (array_key_exists($key, $cache)) {
        return $cache[$key];
    }

    try {
        $stmt = $pdo->prepare('SELECT setting_value FROM site_settings WHERE setting_key = ? LIMIT 1');
        $stmt->execute([$key]);
        $value = $stmt->fetchColumn();
    } catch (Throwable $exception) {
        $value = false;
    }

    $cache[$key] = $value === false || $value === null ? $default : (string) $value;
    return $cache[$key];
}

function site_setting_enabled(string $key, bool $default = true): bool
{
    $value = site_setting($key, $default ? '1' : '0');
    return in_array(strtolower((string) $value), ['1', 'true', 'yes', 'on'], true);
}

function audit_log(string $action, string $entity, ?int $entityId = null, ?string $details = null): void
{
    global $pdo;

    try {
        $stmt = $pdo->prepare(
            'INSERT INTO admin_audit_logs (admin_user_id, action_type, entity_type, entity_id, details)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([current_user_id() ?: null, $action, $entity, $entityId, $details]);
    } catch (Throwable $exception) {
        error_log('Audit log failed: ' . $exception->getMessage());
    }
}

/**
 * Render the Markdown subset Gemini commonly returns as safe HTML.
 * The source is escaped before formatting tags are added.
 */
function render_markdown(string $markdown): string
{
    $inline = static function (string $text): string {
        $text = e($text);
        $text = preg_replace('/`([^`\n]+)`/', '<code>$1</code>', $text) ?? $text;
        $text = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $text) ?? $text;
        $text = preg_replace('/(?<!\*)\*([^*\n]+)\*(?!\*)/', '<em>$1</em>', $text) ?? $text;
        return $text;
    };

    $lines = preg_split('/\R/', trim($markdown)) ?: [];
    $html = '';
    $paragraph = [];
    $listType = null;
    $inCode = false;
    $codeLines = [];

    $flushParagraph = static function () use (&$paragraph, &$html, $inline): void {
        if ($paragraph !== []) {
            $html .= '<p>' . $inline(implode(' ', $paragraph)) . '</p>';
            $paragraph = [];
        }
    };

    $closeList = static function () use (&$listType, &$html): void {
        if ($listType !== null) {
            $html .= '</' . $listType . '>';
            $listType = null;
        }
    };

    foreach ($lines as $line) {
        if (preg_match('/^\s*```/', $line)) {
            if ($inCode) {
                $html .= '<pre><code>' . e(implode("\n", $codeLines)) . '</code></pre>';
                $codeLines = [];
                $inCode = false;
            } else {
                $flushParagraph();
                $closeList();
                $inCode = true;
            }
            continue;
        }

        if ($inCode) {
            $codeLines[] = $line;
            continue;
        }

        if (trim($line) === '') {
            $flushParagraph();
            $closeList();
            continue;
        }

        if (preg_match('/^\s*(#{1,4})\s+(.+?)\s*#*\s*$/', $line, $matches)) {
            $flushParagraph();
            $closeList();
            $level = min(4, strlen($matches[1]) + 1);
            $html .= '<h' . $level . '>' . $inline($matches[2]) . '</h' . $level . '>';
            continue;
        }

        if (preg_match('/^\s*[-*+]\s+(.+)$/', $line, $matches)) {
            $flushParagraph();
            if ($listType !== 'ul') {
                $closeList();
                $html .= '<ul>';
                $listType = 'ul';
            }
            $html .= '<li>' . $inline($matches[1]) . '</li>';
            continue;
        }

        if (preg_match('/^\s*\d+[.)]\s+(.+)$/', $line, $matches)) {
            $flushParagraph();
            if ($listType !== 'ol') {
                $closeList();
                $html .= '<ol>';
                $listType = 'ol';
            }
            $html .= '<li>' . $inline($matches[1]) . '</li>';
            continue;
        }

        if (preg_match('/^\s*>\s?(.+)$/', $line, $matches)) {
            $flushParagraph();
            $closeList();
            $html .= '<blockquote>' . $inline($matches[1]) . '</blockquote>';
            continue;
        }

        if (preg_match('/^\s*(-{3,}|_{3,}|\*{3,})\s*$/', $line)) {
            $flushParagraph();
            $closeList();
            $html .= '<hr>';
            continue;
        }

        $closeList();
        $paragraph[] = trim($line);
    }

    if ($inCode) {
        $html .= '<pre><code>' . e(implode("\n", $codeLines)) . '</code></pre>';
    }

    $flushParagraph();
    $closeList();
    return $html;
}
