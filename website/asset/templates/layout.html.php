<?php require __DIR__ . '/header.html.php'; ?>
<main id="main">
    <?php if (isset($_SESSION['notice'])): ?>
        <p role="status" class="notice"><?= escape($_SESSION['notice']) ?></p>
        <?php unset($_SESSION['notice']); ?>
    <?php endif; ?>
    <?php // Generated only by server-owned templates; dynamic values are escaped there. ?>
    <?= $contentView ?>
</main>
<?php require __DIR__ . '/footer.html.php'; ?>
