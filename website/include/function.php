<?php

use PHPMailer\PHPMailer\PHPMailer;

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../PHPMailer/src/Exception.php';
require_once __DIR__ . '/../PHPMailer/src/SMTP.php';
require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';

function configuredSmtpMailer(): PHPMailer
{
    $mailer = new PHPMailer(true);
    $mailer->isSMTP();
    $mailer->Host = getenv('MAIL_HOST') ?: 'smtp.gmail.com';
    $mailer->Port = (int) (getenv('MAIL_PORT') ?: '587');
    $encryption = getenv('MAIL_ENCRYPTION') ?: 'tls';
    if (!in_array($encryption, ['tls', 'ssl'], true)) {
        throw new RuntimeException('SMTP encryption must be tls or ssl.');
    }
    $mailer->SMTPSecure = $encryption;
    $mailer->SMTPAuth = true;
    $mailer->Username = getenv('MAIL_USERNAME') ?: '';
    // Google displays app passwords in groups; spaces are not part of the credential.
    $mailer->Password = str_replace(' ', '', getenv('MAIL_PASSWORD') ?: '');
    if (!filter_var($mailer->Username, FILTER_VALIDATE_EMAIL) || $mailer->Password === '') {
        throw new RuntimeException('SMTP account is not configured.');
    }
    $mailer->Timeout = 10;
    $mailer->SMTPDebug = 0;
    $mailer->CharSet = 'UTF-8';
    $mailer->setFrom(getenv('MAIL_FROM') ?: $mailer->Username, getenv('MAIL_FROM_NAME') ?: 'Bookblog');
    return $mailer;
}

function sendContactMessage(array $values): bool
{
    $body = "Name: " . $values['name'] . "\nReply email: " . $values['email'] . "\n\n" . $values['message'];
    try {
        if ((getenv('MAIL_DRIVER') ?: 'mail') === 'mail') {
            // Retain native mail for isolated local tests and Mailpit.
            return mail(getenv('MAIL_ADMIN'), 'Bookblog contact', $body, [
                'From' => getenv('MAIL_FROM'), 'Reply-To' => $values['email'],
                'MIME-Version' => '1.0', 'Content-Type' => 'text/plain; charset=UTF-8',
            ]);
        }
        if (getenv('MAIL_DRIVER') !== 'smtp') {
            return false;
        }
        $mailer = configuredSmtpMailer();
        $mailer->addAddress(getenv('MAIL_ADMIN'));
        $mailer->addReplyTo($values['email'], $values['name']);
        $mailer->Subject = 'Bookblog contact';
        $mailer->Body = $body;
        return $mailer->send();
    } catch (Throwable $error) {
        // Never log SMTP dialogue, credentials or the submitted message.
        error_log('Bookblog contact: mail delivery failed.');
        return false;
    }
}

function pageUrl(string $page, array $parameters = []): string
{
    if ($page === 'index.php') {
        $page = 'home.php';
    }
    $url = BASE_URL . 'model/' . $page;
    return $url . ($parameters === [] ? '' : '?' . http_build_query($parameters));
}

function escape(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
} // take value into string

function inputText(array $input, string $key): string
{
    return isset($input[$key]) && is_string($input[$key]) ? trim($input[$key]) : '';
}

function requireMethod(array $methods): void
{
    if (!in_array($_SERVER['REQUEST_METHOD'], $methods, true)) {
        header('Allow: ' . implode(', ', $methods));
        showError(405, 'Method not allowed.');
    }
}

function requestedId(): int
{
    $value = $_GET['id'] ?? null;
    if (!is_string($value) || !ctype_digit($value)) {
        showError(400, 'A positive review ID is required.');
    }
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        showError(400, 'A positive review ID is required.');
    }
    return $id;
}

function renderPage(string $template, string $pageTitle, array $variables = []): never
{
    // The controller provides explicit variables; template names are fixed in code.
    $reviews = $variables['reviews'] ?? [];
    $review = $variables['review'] ?? [];
    $authors = $variables['authors'] ?? [];
    $categories = $variables['categories'] ?? [];
    $errors = $variables['errors'] ?? [];
    $editing = $variables['editing'] ?? false;
    $message = $variables['message'] ?? '';
    $name = $variables['name'] ?? '';
    $email = $variables['email'] ?? '';
    $account = $variables['account'] ?? [];
    $users = $variables['users'] ?? [];
    $roles = $variables['roles'] ?? [];
    $search = $variables['search'] ?? '';
    ob_start();
    require WEBSITE_ROOT . '/asset/templates/' . $template . '.html.php';
    $contentView = ob_get_clean();
    require WEBSITE_ROOT . '/asset/templates/layout.html.php';
    exit;
}

function showError(int $status, string $message): never
{
    http_response_code($status);
    renderPage('error', 'Bookblog', ['message' => $message]);
}

function redirectTo(string $location, string $notice): never
{
    $_SESSION['notice'] = $notice;
    header('Location: ' . pageUrl($location), true, 303);
    exit;
}

function fieldError(string $field, array $errors): string
{
    if (!isset($errors[$field])) {
        return '';
    }
    return '<p class="error" id="' . escape($field) . '-error">' . escape($errors[$field]) . '</p>';
}

function errorAttributes(string $field, array $errors): string
{
    return isset($errors[$field]) ? ' aria-invalid="true" aria-describedby="' . escape($field) . '-error"' : '';
}

function validateReview(array $review, array $authors, array $categories): array
{
    $errors = [];
    foreach (['title' => 200, 'body' => 10000] as $key => $limit) {
        if ($review[$key] === '' || mb_strlen($review[$key]) > $limit) {
            $errors[$key] = 'Enter between 1 and ' . $limit . ' characters.';
        }
    }
    if (!in_array($review['rating'], ['1', '2', '3', '4', '5'], true)) {
        $errors['rating'] = 'Choose a rating from 1 to 5.';
    }
    foreach (['author_id' => $authors, 'category_id' => $categories] as $key => $options) {
        if (!in_array($review[$key], array_map('strval', array_column($options, 'id')), true)) {
            $errors[$key] = 'Choose an available option.';
        }
    }
    $date = false;
    if (preg_match('/\A[0-9]{4}-[0-9]{2}-[0-9]{2}\z/', $review['review_date'])) {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $review['review_date']);
    }
    if (!$date || $date->format('Y-m-d') !== $review['review_date']
        || $review['review_date'] < '1000-01-01' || $review['review_date'] > '9999-12-31') {
        $errors['review_date'] = 'Enter a valid date.';
    }
    return $errors;
}

// SQL is fixed by the application; user values are supplied separately.
function executeQuery(PDO $pdo, string $sql, array $parameters = []): PDOStatement
{
    $statement = $pdo->prepare($sql);
    $statement->execute($parameters);
    return $statement;
}

function reviewSelectSql(): string
{
    return 'SELECT review.id, review.title, review.body, review.rating, review.review_date,
        review.image, review.author_id, review.category_id, review.account_id,
        author.name AS author_name, category.name AS category_name, account.name AS account_name
        FROM review INNER JOIN author ON review.author_id = author.id
        INNER JOIN category ON review.category_id = category.id
        LEFT JOIN account ON review.account_id = account.id';
}

function findAllReviews(PDO $pdo): array
{
    return executeQuery($pdo, reviewSelectSql() . ' ORDER BY review.review_date DESC, review.id DESC')->fetchAll();
}

function findReviewById(PDO $pdo, int $reviewId): array|false
{
    return executeQuery($pdo, reviewSelectSql() . ' WHERE review.id = :id', ['id' => $reviewId])->fetch();
}

function findAllAuthors(PDO $pdo): array
{
    return executeQuery($pdo, 'SELECT id, name FROM author ORDER BY name')->fetchAll();
}

function findAllCategories(PDO $pdo): array
{
    return executeQuery($pdo, 'SELECT id, name FROM category ORDER BY name')->fetchAll();
}

function insertReview(PDO $pdo, array $review): int
{
    executeQuery($pdo, 'INSERT INTO review (title, body, rating, review_date, image, author_id, category_id, account_id)
        VALUES (:title, :body, :rating, :review_date, :image, :author_id, :category_id, :account_id)', $review);
    return (int) $pdo->lastInsertId();
}

function canManageReview(array $review): bool
{
    if (!isset($_SESSION['account_id'])) {
        return false;
    }
    return isAdmin() || ((int) ($review['account_id'] ?? 0) === (int) $_SESSION['account_id']);
}

function updateReview(PDO $pdo, int $reviewId, array $review): int
{
    $review['id'] = $reviewId;
    return executeQuery($pdo, 'UPDATE review SET title=:title, body=:body, rating=:rating,
        review_date=:review_date, image=:image, author_id=:author_id, category_id=:category_id
        WHERE id=:id', $review)->rowCount();
}

function deleteReview(PDO $pdo, int $reviewId): int
{
    return executeQuery($pdo, 'DELETE FROM review WHERE id=:id', ['id' => $reviewId])->rowCount();
}

function coverPath(string $filename): ?string
{
    if (!preg_match('/\A[a-f0-9]{32}\.(jpg|png|webp)\z/', $filename)) {
        return null;
    }
    return WEBSITE_ROOT . '/asset/uploads/covers/' . $filename;
}

function validateCover(array $file, bool $required, array &$errors): ?string
{
    $code = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($code === UPLOAD_ERR_NO_FILE) {
        if ($required) {
            $errors['cover'] = 'Choose a cover image.';
        }
        return null;
    }
    if ($code !== UPLOAD_ERR_OK || !is_string($file['tmp_name'] ?? null)
        || !is_uploaded_file($file['tmp_name'])) {
        $errors['cover'] = 'The upload failed. Choose the file again.';
        return null;
    }
    $size = filesize($file['tmp_name']);
    $type = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if ($size === false || $size < 1 || $size > 2 * 1024 * 1024) {
        $errors['cover'] = 'Choose an image no larger than 2 MB.';
        return null;
    }
    if (!isset($types[$type])) {
        $errors['cover'] = 'Choose a real JPG, PNG or WebP image.';
        return null;
    }
    return $types[$type];
}

function storeCover(array $file, string $extension): string
{
    $name = bin2hex(random_bytes(16)) . '.' . $extension;
    if (!move_uploaded_file($file['tmp_name'], coverPath($name))) {
        throw new RuntimeException('Could not store cover.');
    }
    return $name;
}

function removeCover(string $filename): void
{
    $path = coverPath($filename);
    if ($path !== null && is_file($path) && !unlink($path)) {
        error_log('Bookblog: could not remove unused cover.');
    }
}
