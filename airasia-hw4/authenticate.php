<?php
require_once __DIR__ . '/includes/auth.php';
startSession();
verifyPost();
$name = $_POST['userName'] ?? '';
$password = $_POST['password'] ?? '';
$stmt = database()->prepare('SELECT userId, userName, password, role FROM "USER" WHERE userName = ?');
$stmt->execute([is_string($name) ? trim($name) : '']);
$user = $stmt->fetch();
if ($user && is_string($password) && password_verify($password, $user['password'])
    && in_array($user['role'], ['Admin', 'Customer'], true)) {
    session_regenerate_id(true);
    unset($user['password']);
    $_SESSION = ['user' => $user];
    redirectTo('/card-list.php');
}
$_SESSION['login_error'] = 'Invalid username or password.';
redirectTo('/login.php');
