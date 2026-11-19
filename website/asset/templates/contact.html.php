<h1>Contact us</h1>
<p>Send a message to the blog administrator.</p>
<?php require __DIR__ . '/errors.html.php'; ?>
<form method="post" action="<?= escape(BASE_URL) ?>model/contact.php">
    <input type="hidden" name="csrf_token" value="<?= escape($_SESSION['csrf']) ?>">
    <label for="name">Your name</label>
    <input id="name" name="name" maxlength="100" required value="<?= escape($review['name']) ?>"<?= errorAttributes('name', $errors) ?>>
    <?= fieldError('name', $errors) ?>
    <label for="email">Email</label>
    <input type="email" id="email" name="email" maxlength="254" required value="<?= escape($review['email']) ?>"<?= errorAttributes('email', $errors) ?>>
    <?= fieldError('email', $errors) ?>
    <label for="message">Message</label>
    <textarea id="message" name="message" rows="8" maxlength="5000" required<?= errorAttributes('message', $errors) ?>><?= escape($review['message']) ?></textarea>
    <?= fieldError('message', $errors) ?>
    <button type="submit">Send message</button>
</form>
