<article>
    <a href="<?= escape(BASE_URL) ?>model/home.php">Back to reviews</a>
    <h1><?= escape($review['title']) ?></h1>
    <p><?= escape($review['author_name']) ?> · <?= escape($review['category_name']) ?> · <?= (int) $review['rating'] ?>/5</p>
    <time datetime="<?= escape($review['review_date']) ?>"><?= escape($review['review_date']) ?></time>
    <img class="cover" src="<?= escape(BASE_URL) ?>model/cover.php?id=<?= (int) $review['id'] ?>" alt="Cover for <?= escape($review['title']) ?>">
    <p class="body-text"><?= escape($review['body']) ?></p>
    <p>Posted by <?= escape($review['account_name'] ?? 'Legacy user') ?></p>
    <?php if (canManageReview($review)): ?>
    <div class="actions"><a href="<?= escape(BASE_URL) ?>model/editreview.php?id=<?= (int) $review['id'] ?>">Edit review</a>
    <a href="<?= escape(BASE_URL) ?>model/deletereview.php?id=<?= (int) $review['id'] ?>">Delete review</a></div>
    <?php endif; ?>
</article>
