<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
verifyPost();
$_SESSION = [];
$params = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires' => time() - 3600, 'path' => $params['path'],
    'domain' => $params['domain'], 'secure' => $params['secure'],
    'httponly' => $params['httponly'], 'samesite' => 'Lax',
]);
session_destroy();
redirectTo('/login.php');
