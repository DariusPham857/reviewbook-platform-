<?php
require_once __DIR__ . "/../include/init.php";
requireMethod(['GET']);
$id = requestedId();
$review = findReviewById(getDatabaseConnection(), $id);
if ($review === false) {
    showError(404, 'Review not found.');
}
renderPage('detail', $review['title'], ['review' => $review]);
