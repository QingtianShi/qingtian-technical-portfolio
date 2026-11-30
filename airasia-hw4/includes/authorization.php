<?php
require_once __DIR__ . '/auth.php';

function requireRole(string ...$roles): array
{
    $user = requireLogin();
    if (!in_array($user['role'], $roles, true)) {
        failPage(403, 'You do not have permission to open this page.');
    }
    return $user;
}
