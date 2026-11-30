<header class="site-header">
    <strong>AirAsia Rewards</strong>
    <?php if ($viewer = currentUser()): ?>
        <nav aria-label="Main navigation">
            <a href="/card-list.php">Gift Card List</a>
            <?php if ($viewer['role'] === 'Admin'): ?>
                <a href="/card-add.php">Add Gift Card</a>
                <a href="/cust-add.php">Add Customer</a>
            <?php else: ?>
                <a href="/customer-profile.php">My Profile</a>
            <?php endif; ?>
            <form method="post" action="/logout.php">
                <?php csrfField(); ?>
                <button>Logout</button>
            </form>
        </nav>
    <?php endif; ?>
</header>
