<?php
require_once __DIR__ . '/../include/init.php';
requireMethod(['GET']);

$clientId = getenv('GOOGLE_CLIENT_ID') ?: '';
$redirectUri = getenv('GOOGLE_REDIRECT_URI') ?: '';

if ($clientId === '' || $redirectUri === '') {
    showError(500, 'Google sign-in is not configured.');
}

// Issue a fresh cookie with the current SameSite=Lax setting before leaving for Google.
session_regenerate_id(true);
// Google returns this state so the application can verify the sign-in request.
$state = bin2hex(random_bytes(32));
$_SESSION['google_oauth_state'] = $state;

$params = [
    'client_id' => $clientId,
    'redirect_uri' => $redirectUri,
    'response_type' => 'code',
    'scope' => 'openid email profile',
    'state' => $state,
];

$googleUrl = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params);

header('Location: ' . $googleUrl, true, 302);
exit;
