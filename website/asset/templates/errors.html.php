<?php if ($errors !== []): ?>
    <div class="error-summary" role="alert"><h2>Please check your form</h2>
    <ul><?php foreach ($errors as $error): ?><li><?= escape($error) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>
