<nav aria-label="Main navigation">
    <a href="<?= escape(pageUrl('home.php')) ?>">Reviews</a>
    <?php if (isset($_SESSION['account_id'])): ?>
        <a href="<?= escape(pageUrl('addreview.php')) ?>">Add review</a>
        <a href="<?= escape(pageUrl('profile.php')) ?>">Profile</a>
        <?php if (isAdmin()): ?><a href="<?= escape(pageUrl('users.php')) ?>">User management</a><?php endif; ?>
    <?php endif; ?>
    <a href="<?= escape(pageUrl('contact.php')) ?>">Contact</a>
    <?php if (isset($_SESSION['account_id'])): ?>
        <span><?= escape($_SESSION['account_name']) ?></span>
        <form class="logout-form" action="<?= escape(pageUrl('logout.php')) ?>" method="post">
            <input type="hidden" name="csrf_token" value="<?= escape($_SESSION['csrf']) ?>">
            <button type="submit">Log out</button>
        </form>
    <?php else: ?>
        <a href="<?= escape(pageUrl('login.php')) ?>">Log in</a>
        <a href="<?= escape(pageUrl('sign_up.php')) ?>">Sign up</a>
    <?php endif; ?>
</nav>
