<?php
require_once __DIR__ . '/includes/authorization.php';
$user = requireRole('Customer');
$stmt = database()->prepare('SELECT u.firstName, u.lastName, u.userName, a.accountType, a.points
    FROM "USER" u JOIN ACCOUNT a ON a.userId = u.userId WHERE u.userId = ? ORDER BY a.accountId');
$stmt->execute([$user['userId']]);
$accounts = $stmt->fetchAll();
startPage('My Profile');
?>
<main>
    <h1>My Profile</h1>
    <?php if (!$accounts): ?><p>No rewards account is available.</p><?php endif; ?>
    <?php foreach ($accounts as $account): ?>
        <dl>
            <dt>Name</dt><dd><?= e($account['firstName'] . ' ' . $account['lastName']) ?></dd>
            <dt>Username</dt><dd><?= e($account['userName']) ?></dd>
            <dt>Account type</dt><dd><?= e($account['accountType']) ?></dd>
            <dt>Available points</dt><dd><?= e(number_format($account['points'])) ?></dd>
        </dl>
    <?php endforeach; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
