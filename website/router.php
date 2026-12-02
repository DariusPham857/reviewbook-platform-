<?php

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
$pages = [
    'home.php',
    'review.php',
    'addreview.php',
    'editreview.php',
    'deletereview.php',
    'contact.php',
    'cover.php',
    'sign_up.php',
    'login.php',
    'logout.php',
    'google_login.php',
    'google_callback.php',
    'profile.php',
    'users.php'
];
if ($path === '/asset/css/style.css' || $path === '/css/style.css') {
    header('Content-Type: text/css; charset=UTF-8');
    readfile(__DIR__ . '/asset/css/style.css');
    return true;
}
if ($path === '/' || $path === '/index.php') {
    require __DIR__ . '/index.php';
    return true;
}
foreach ($pages as $page) {
    if ($path === '/model/' . $page || $path === '/' . $page) {
        require __DIR__ . '/model/' . $page;
        return true;
    }
}
http_response_code(404);
echo 'Not found';
return true;
