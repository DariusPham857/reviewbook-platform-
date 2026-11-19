<?php
ini_set('display_errors', '0');
error_reporting(E_ALL);
set_exception_handler(function (Throwable $error): void {
    error_log('Bookblog: ' . $error->getMessage());
    showError(500, 'Something went wrong. Please try again later.');
});
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'self'; base-uri 'none'; object-src 'none'; frame-ancestors 'none'; form-action 'self'");
header('Cache-Control: no-store');
