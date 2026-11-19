<h1><?= $editing ? 'Edit review' : 'Add review' ?></h1>
<p>All fields are required. Choose JPG, PNG or WebP cover art up to 2 MB.</p>
<?php require __DIR__ . '/errors.html.php'; ?>
<form method="post" action="<?= escape(pageUrl($editing ? 'editreview.php' : 'addreview.php', $editing ? ['id' => $review['id']] : [])) ?>" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= escape($_SESSION['csrf']) ?>">
    <label for="title">Book title</label>
    <input id="title" name="title" maxlength="200" required value="<?= escape($review['title']) ?>"<?= errorAttributes('title', $errors) ?>>
    <?= fieldError('title', $errors) ?>
    <label for="body">Your review</label>
    <textarea id="body" name="body" rows="8" maxlength="10000" required<?= errorAttributes('body', $errors) ?>><?= escape($review['body']) ?></textarea>
    <?= fieldError('body', $errors) ?>
    <label for="rating">Rating (1–5)</label>
    <select id="rating" name="rating" required<?= errorAttributes('rating', $errors) ?>>
        <option value="">Choose a rating</option>
        <?php for ($number = 1; $number <= 5; $number++): ?>
        <option value="<?= $number ?>"<?= (string) $review['rating'] === (string) $number ? ' selected' : '' ?>><?= $number ?>/5</option>
        <?php endfor; ?>
    </select>
    <?= fieldError('rating', $errors) ?>
    <label for="review_date">Review date</label>
    <input type="date" id="review_date" name="review_date" min="1000-01-01" max="9999-12-31" required value="<?= escape($review['review_date']) ?>"<?= errorAttributes('review_date', $errors) ?>>
    <?= fieldError('review_date', $errors) ?>
    <?php foreach (['author_id' => ['Reviewer', $authors], 'category_id' => ['Genre', $categories]] as $field => $choice): ?>
    <label for="<?= escape($field) ?>"><?= escape($choice[0]) ?></label>
    <select id="<?= escape($field) ?>" name="<?= escape($field) ?>" required<?= errorAttributes($field, $errors) ?>>
        <option value="">Choose an option</option>
        <?php foreach ($choice[1] as $option): ?>
        <option value="<?= (int) $option['id'] ?>"<?= (string) $review[$field] === (string) $option['id'] ? ' selected' : '' ?>><?= escape($option['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <?= fieldError($field, $errors) ?>
    <?php endforeach; ?>
    <?php if ($editing): ?>
    <img class="cover" src="<?= escape(BASE_URL) ?>model/cover.php?id=<?= (int) $review['id'] ?>" alt="Current cover">
    <?php endif; ?>
    <label for="cover"><?= $editing ? 'Replace cover (optional)' : 'Cover image' ?></label>
    <input type="file" id="cover" name="cover" accept="image/jpeg,image/png,image/webp"<?= $editing ? '' : ' required' ?><?= errorAttributes('cover', $errors) ?>>
    <?= fieldError('cover', $errors) ?>
    <p>After a form error, choose your file again before submitting.</p>
    <div class="actions"><button type="submit">Save review</button><a href="<?= escape(BASE_URL) ?>model/home.php">Cancel</a></div>
</form>
