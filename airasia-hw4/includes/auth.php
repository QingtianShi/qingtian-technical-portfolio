<?php
require_once __DIR__ . '/cards.php';

function startSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'path' => '/', 'httponly' => true, 'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function requireLogin(): array
{
    startSession();
    return currentUser() ?? redirectTo('/login.php');
}

function csrfToken(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrfField(): void
{
    echo '<input type="hidden" name="csrf" value="' . e(csrfToken()) . '">';
}

function verifyPost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        failPage(405, 'Submit this action using the form.');
    }
    $token = $_POST['csrf'] ?? null;
    if (!is_string($token) || !hash_equals(csrfToken(), $token)) {
        failPage(403, 'The form expired. Reload the page and try again.');
    }
}
