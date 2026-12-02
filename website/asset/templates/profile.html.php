<h1>Your profile</h1>
<?php require __DIR__ . '/errors.html.php'; ?>
<img class="avatar" src="<?= escape(BASE_URL) ?><?= $account['avatar'] ? 'asset/uploads/avatars/' . $account['avatar'] : 'asset/image/default-user.svg' ?>" alt="Your profile picture">
<form method="post" action="<?= escape(pageUrl('profile.php')) ?>" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= escape($_SESSION['csrf']) ?>">
    <label for="name">Name</label>
    <input id="name" name="name" type="text" value="<?= escape($account['name']) ?>" autocomplete="name" maxlength="100" required<?= errorAttributes('name', $errors) ?>>
    <?= fieldError('name', $errors) ?>
    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="<?= escape($account['email']) ?>" autocomplete="email" maxlength="254" required<?= $account['login_provider'] === 'google' ? ' readonly aria-describedby="email-help"' : errorAttributes('email', $errors) ?>>
    <?php if ($account['login_provider'] === 'google'): ?><p id="email-help">Google account emails cannot be changed here.</p><?php endif; ?>
    <?= fieldError('email', $errors) ?>
    <label for="avatar">Profile picture (optional)</label>
    <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp"<?= errorAttributes('avatar', $errors) ?>>
    <?= fieldError('avatar', $errors) ?>
    <p>Choose a JPG, PNG or WebP image up to 2 MB.</p>
    <p><button type="submit">Save profile</button></p>
</form>
