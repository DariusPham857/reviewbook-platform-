<?php
require_once __DIR__ . "/../include/init.php";
requireMethod(['GET']);
$id = requestedId();
$review = findReviewById(getDatabaseConnection(), $id);
$path = $review === false ? null : coverPath($review['image']);
if ($path === null || !is_file($path)) {
    showError(404, 'Cover not found.');
}
$types = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
header('Content-Type: ' . $types[pathinfo($path, PATHINFO_EXTENSION)]);
header('Content-Length: ' . filesize($path));
readfile($path);
