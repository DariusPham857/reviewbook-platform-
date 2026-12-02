<?php
require_once __DIR__ . "/../include/check_session.php"; 
requireMethod(['GET', 'POST']); 
requireCsrf();
$review = ['name' => '', 'email' => '', 'message' => ''];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($review as $field => $value) {
        $review[$field] = inputText($_POST, $field);
    }
    foreach (['name' => 100, 'message' => 5000] as $field => $limit) {
        if ($review[$field] === '' || mb_strlen($review[$field]) > $limit) {
            $errors[$field] = 'Enter between 1 and ' . $limit . ' characters.';
        }
    }
    if (!filter_var($review['email'], FILTER_VALIDATE_EMAIL) || strlen($review['email']) > 254
        || preg_match('/[\r\n]/', $review['email'])) {
        $errors['email'] = 'Enter a valid email address.';
    }
    if ($errors !== []) {
        http_response_code(422);
    } else {
        $recipient = getenv('MAIL_ADMIN') ?: '';
        $from = getenv('MAIL_FROM') ?: '';
        $configured = true;
        foreach ([$recipient, $from] as $address) {
            if (!filter_var($address, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', $address)) {
                $configured = false;
            }
        }
        if (!$configured) {
            $errors['delivery'] = 'Contact delivery is unavailable. Please try again later.';
            http_response_code(503);
        } else {
            $sent = sendContactMessage($review);
            if ($sent) {
                redirectTo('contact.php', 'The mail server accepted your message for delivery.');
            }
            error_log('Bookblog contact: mail transport failed.');
            $errors['delivery'] = 'Your message could not be sent. Please try again later.';
            http_response_code(503);
        }
    }
}
renderPage('contact', 'Contact', ['review' => $review, 'errors' => $errors]);
