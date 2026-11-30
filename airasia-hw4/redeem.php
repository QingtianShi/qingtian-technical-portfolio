<?php
require_once __DIR__ . '/includes/authorization.php';
requireRole('Customer', 'Admin');
$card = selectedCard(database());
startPage('Redeem Gift Card');
?>
<main>
    <h1>Redeem <?= e($card['cardName']) ?></h1>
    <p>Card value <?= e(number_format($card['cardValue'], 2)) ?></p>
    <p><?= e(number_format($card['points'])) ?> points required</p>
    <form method="post" action="/process-redemption.php">
        <?php csrfField(); ?>
        <input type="hidden" name="card_id" value="<?= e($card['cardId']) ?>">
        <button>Confirm Redemption</button>
    </form>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
