<h1>Delete review</h1>
<p>Delete “<?= escape($review['title']) ?>”? This removes the review and its cover image.</p>
<form method="post" action="<?= escape(BASE_URL) ?>model/deletereview.php?id=<?= (int) $review['id'] ?>">
    <input type="hidden" name="csrf_token" value="<?= escape($_SESSION['csrf']) ?>">
    <div class="actions"><button class="danger" type="submit">Delete review</button><a href="<?= escape(BASE_URL) ?>model/review.php?id=<?= (int) $review['id'] ?>">Cancel</a></div>
</form>
