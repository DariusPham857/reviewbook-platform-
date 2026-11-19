<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escape($pageTitle) ?> | Bookblog</title>
    <link rel="stylesheet" href="<?= escape(BASE_URL) ?>asset/css/style.css">
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header>
    <a class="brand" href="<?= escape(pageUrl('home.php')) ?>">Bookblog</a>
    <?php require __DIR__ . '/sidebar.html.php'; ?>
</header>
