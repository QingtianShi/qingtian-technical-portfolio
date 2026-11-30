<?php
require_once __DIR__ . '/includes/auth.php';
startSession();
if (currentUser()) {
    redirectTo('/card-list.php');
}
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
startPage('Login');
?>
<main>
    <h1>Login</h1>
    <?php if ($error): ?><p role="alert"><?= e($error) ?></p><?php endif; ?>
    <form method="post" action="/authenticate.php">
        <?php csrfField(); ?>
        <label>Username <input name="userName" autocomplete="username" maxlength="100" required></label>
        <label>Password <input type="password" name="password" autocomplete="current-password" required></label>
        <button>Login</button>
    </form>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
