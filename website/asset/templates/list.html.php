<h1>Book reviews</h1>
<p>Discover a new read through our reviewers' notes.</p>
<?php if ($reviews === []): ?>
    <p>No reviews yet.<?php if (isset($_SESSION['account_id'])): ?> <a href="<?= escape(pageUrl('addreview.php')) ?>">Write the first review</a>.<?php endif; ?></p>
<?php else: ?>
    <div class="grid">
    <?php foreach ($reviews as $item): ?>
        <article class="card">
            <img src="<?= escape(BASE_URL) ?>model/cover.php?id=<?= (int) $item['id'] ?>" alt="Cover for <?= escape($item['title']) ?>">
            <div><p class="genre"><?= escape($item['category_name']) ?></p>
            <h2><a href="<?= escape(BASE_URL) ?>model/review.php?id=<?= (int) $item['id'] ?>"><?= escape($item['title']) ?></a></h2>
            <p><?= escape($item['author_name']) ?> · <?= (int) $item['rating'] ?>/5</p>
            <time datetime="<?= escape($item['review_date']) ?>"><?= escape($item['review_date']) ?></time></div>
        </article>
    <?php endforeach; ?>
    </div>
<?php endif; ?>
