<?php
require_once __DIR__ . "/../include/init.php";
requireMethod(['GET']);
$pdo = getDatabaseConnection();
$reviews = findAllReviews($pdo);
renderPage('list', 'Book reviews', ['reviews' => $reviews]);
