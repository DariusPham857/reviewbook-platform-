<h1>Create account</h1>
<?php if ($errors !== []): ?><p class="error-summary" role="alert">Please correct the fields below.</p><?php endif; ?>
<form action="<?= escape(pageUrl('sign_up.php')) ?>" method="post">
    <input type="hidden" name="csrf_token" value="<?= escape($_SESSION['csrf']) ?>">
    <label for="name">Name</label>
    <input id="name" name="name" type="text" value="<?= escape($name) ?>" autocomplete="name" maxlength="100" required<?= errorAttributes('name', $errors) ?>>
    <?= fieldError('name', $errors) ?>
    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="<?= escape($email) ?>" autocomplete="email" maxlength="254" required<?= errorAttributes('email', $errors) ?>>
    <?= fieldError('email', $errors) ?>
    <label for="password">Password</label>
    <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required<?= errorAttributes('password', $errors) ?>>
    <?= fieldError('password', $errors) ?>
    <p><button type="submit">Sign up</button></p>
</form>
<p>Already have an account? <a href="<?= escape(pageUrl('login.php')) ?>">Log in</a>.</p>
