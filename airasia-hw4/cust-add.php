<?php
require_once __DIR__ . '/includes/authorization.php';
requireRole('Admin');

$fields = ['userName' => 'Username', 'firstName' => 'First name', 'lastName' => 'Last name'];
$values = [];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyPost();
    foreach ($fields as $name => $label) {
        $value = $_POST[$name] ?? '';
        $values[$name] = is_string($value) ? trim($value) : '';
        if ($values[$name] === '' || mb_strlen($values[$name]) > 100) {
            $errors[] = "$label must be 1 to 100 characters.";
        }
    }
    $password = $_POST['password'] ?? '';
    if (!is_string($password) || strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
        $errors[] = 'Password must be 8 to 72 bytes and may not contain a null character.';
    }
    if (!$errors) {
        $db = database();
        $db->beginTransaction();
        try {
            $stmt = $db->prepare('INSERT INTO "USER" (userName, firstName, lastName, password, role)
                VALUES (:userName, :firstName, :lastName, :password, \'Customer\')
                ON CONFLICT(userName) DO NOTHING');
            $stmt->execute($values + ['password' => password_hash($password, PASSWORD_DEFAULT)]);
            if ($stmt->rowCount() !== 1) {
                $db->rollBack();
                $errors[] = 'This username is already in use.';
            } else {
                $stmt = $db->prepare("INSERT INTO ACCOUNT (userId, accountType, points) VALUES (?, 'Rewards', 0)");
                $stmt->execute([$db->lastInsertId()]);
                $db->commit();
                $_SESSION['created_customer'] = $values['userName'];
                redirectTo('/cust-add.php');
            }
        } catch (Throwable $error) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $error;
        }
    }
    http_response_code(422);
}
$created = $_SESSION['created_customer'] ?? null;
unset($_SESSION['created_customer']);
startPage('Add Customer');
?>
<main>
    <h1>Add Customer</h1>
    <?php if ($created !== null): ?><p role="status">Customer <?= e($created) ?> was created with a Rewards account.</p><?php endif; ?>
    <?php foreach ($errors as $error): ?><p role="alert"><?= e($error) ?></p><?php endforeach; ?>
    <form method="post">
        <?php csrfField(); ?>
        <?php foreach ($fields as $name => $label): ?>
            <label><?= e($label) ?> <input name="<?= e($name) ?>" maxlength="100" value="<?= e($values[$name] ?? '') ?>" required></label>
        <?php endforeach; ?>
        <label>Password <input type="password" name="password" autocomplete="new-password" minlength="8" required></label>
        <button>Add Customer</button>
    </form>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
