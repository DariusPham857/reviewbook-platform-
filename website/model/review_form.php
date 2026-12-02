<?php
require_once __DIR__ . "/../include/check_session.php";
requireLogin();

if (!isset($editing)) {
    showError(404, 'Not found.');
}
requireMethod(['GET', 'POST']);
requireCsrf();
$id = $editing ? requestedId() : null;
$pdo = getDatabaseConnection();
$original = $editing ? findReviewById($pdo, $id) : null;
if ($editing && $original === false) {
    showError(404, 'Review not found.');
}
if ($editing && !canManageReview($original)) {
    showError(403, 'You can only edit your own reviews.');
}
$authors = findAllAuthors($pdo);
$categories = findAllCategories($pdo);
$review = ['title' => '', 'body' => '', 'rating' => '', 'review_date' => date('Y-m-d'),
    'author_id' => '', 'category_id' => ''];
if ($editing) {
    foreach ($review as $field => $value) {
        $review[$field] = (string) $original[$field];
    }
    $review['id'] = $id;
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['title', 'body', 'rating', 'review_date', 'author_id', 'category_id'] as $field) {
        $review[$field] = inputText($_POST, $field);
    }
    $errors = validateReview($review, $authors, $categories);
    $file = is_array($_FILES['cover'] ?? null) ? $_FILES['cover'] : [];
    $extension = validateCover($file, !$editing, $errors);
    if ($errors === []) {
        $newImage = null;
        try {
            if ($extension !== null) {
                $newImage = storeCover($file, $extension);
            }
            $values = $review;
            unset($values['id']);
            $values['image'] = $newImage ?? $original['image'];
            if ($editing) {
                updateReview($pdo, $id, $values);
            } else {
                $values['account_id'] = (int) $_SESSION['account_id'];
                insertReview($pdo, $values);
            }
        } catch (Throwable $error) {
            if ($newImage !== null) {
                removeCover($newImage);
            }
            error_log('Bookblog review save: ' . $error->getMessage());
            $errors['save'] = 'Could not save your review. Please try again.';
            http_response_code(503);
        }
        if ($errors === []) {
            if ($editing && $newImage !== null) {
                removeCover($original['image']);
            }
            redirectTo('index.php', 'Review saved.');
        }
    } else {
        http_response_code(422);
    }
}
renderPage('form', $editing ? 'Edit review' : 'Add review', [
    'review' => $review, 'authors' => $authors, 'categories' => $categories,
    'errors' => $errors, 'editing' => $editing,
]);
