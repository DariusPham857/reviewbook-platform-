<?php
require_once __DIR__ . "/../include/check_session.php";
requireLogin();
requireMethod(['GET', 'POST']);
requireCsrf();
$id = requestedId();
$pdo = getDatabaseConnection();
$review = findReviewById($pdo, $id);
if ($review === false) {
    showError(404, 'Review not found.');
}
if (!canManageReview($review)) {
    showError(403, 'You can only delete your own reviews.');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (deleteReview($pdo, $id) === 0) {
        showError(404, 'Review no longer exists.');
    }
    removeCover($review['image']);
    redirectTo('index.php', 'Review deleted.');
}
renderPage('delete', 'Delete review', ['review' => $review]);
