<h1>Log in</h1>
<?php if (isset($errors['login'])): ?><p class="error-summary" role="alert"><?= escape($errors['login']) ?></p><?php endif; ?>
<form action="<?= escape(pageUrl('login.php')) ?>" method="post">
    <input type="hidden" name="csrf_token" value="<?= escape($_SESSION['csrf']) ?>">
    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="<?= escape($email) ?>" autocomplete="email" required>
    <label for="password">Password</label>
    <input id="password" name="password" type="password" autocomplete="current-password" required>
    <p><button type="submit">Log in</button></p>
</form>
<p class="login-divider">Or</p>
<p><a class="google-signin" href="<?= escape(pageUrl('google_login.php')) ?>">Sign in with Google</a></p>
<p>New here? <a href="<?= escape(pageUrl('sign_up.php')) ?>">Create an account</a>.</p>
