<?php
require_once __DIR__ . '/includes/authorization.php';
$user = requireRole('Customer', 'Admin');

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_SESSION['redemption_result'])) {
    $result = $_SESSION['redemption_result'];
    unset($_SESSION['redemption_result']);
    startPage('Redemption Confirmed');
    ?>
    <main>
        <h1>Redemption Confirmed</h1>
        <p>You redeemed <?= e($result['cardName']) ?>.</p>
        <p>Available points: <?= e(number_format($result['balance'])) ?></p>
        <a href="/card-list.php">Return to Gift Card List</a>
    </main>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}
verifyPost();
$id = positiveId($_POST['card_id'] ?? null);
if ($id === null) {
    failPage(400, 'Invalid card ID');
}
$db = database();
$db->beginTransaction();
try {
    // The conditional write uses current card pricing and the session user's own Rewards account.
    $stmt = $db->prepare("UPDATE ACCOUNT
        SET points = points - (SELECT points FROM GIFTCARD WHERE cardId = :card)
        WHERE accountId = (SELECT MIN(accountId) FROM ACCOUNT WHERE userId = :user AND accountType = 'Rewards')
          AND points >= (SELECT points FROM GIFTCARD WHERE cardId = :card)
        RETURNING accountId, points");
    $stmt->execute(['card' => $id, 'user' => $user['userId']]);
    $account = $stmt->fetch();
    $stmt->closeCursor();

    $stmt = $db->prepare('SELECT cardName, points FROM GIFTCARD WHERE cardId = ?');
    $stmt->execute([$id]);
    $card = $stmt->fetch();
    $stmt->closeCursor();
    if (!$account) {
        $db->rollBack();
        if (!$card) {
            failPage(404, 'Gift card not found');
        }
        failPage(422, 'This rewards account is unavailable or has insufficient points for this card.');
    }
    $stmt = $db->prepare('INSERT INTO REDEMPTION (date, accountId, cardId, pointsRedeemed) VALUES (?, ?, ?, ?)');
    $stmt->execute([gmdate('c'), $account['accountId'], $id, $card['points']]);
    $db->commit();
} catch (PDOException $error) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    error_log($error->getMessage());
    failPage(503, 'The redemption could not be completed. Please try again.');
}
unset($_SESSION['csrf']);
$_SESSION['redemption_result'] = ['cardName' => $card['cardName'], 'balance' => $account['points']];
redirectTo('/process-redemption.php');
