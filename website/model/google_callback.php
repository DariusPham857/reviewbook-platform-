<?php
require_once __DIR__ . '/../include/init.php';
requireMethod(['GET']);

$expectedState = $_SESSION['google_oauth_state'] ?? '';
unset($_SESSION['google_oauth_state']);
$returnedState = isset($_GET['state']) && is_string($_GET['state']) ? $_GET['state'] : '';
if ($expectedState === '' || $returnedState === '' || !hash_equals($expectedState, $returnedState)) {
    showError(400, 'Google sign-in could not be verified. Please try again.');
}
if (isset($_GET['error'])) {
    redirectTo('login.php', 'Google sign-in was cancelled.');
}
$code = isset($_GET['code']) && is_string($_GET['code']) ? $_GET['code'] : '';
$clientId = getenv('GOOGLE_CLIENT_ID') ?: '';
$clientSecret = getenv('GOOGLE_CLIENT_SECRET') ?: '';
$redirectUri = getenv('GOOGLE_REDIRECT_URI') ?: '';
if ($code === '' || $clientId === '' || $clientSecret === '' || $redirectUri === '') {
    showError(400, 'Google sign-in could not be completed. Check the OAuth configuration and try again.');
}

// Exchange Google's one-time authorization code for an access token over HTTPS.
$tokenContext = stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => http_build_query([
        'code' => $code,
        'client_id' => $clientId,
        'client_secret' => $clientSecret,
        'redirect_uri' => $redirectUri,
        'grant_type' => 'authorization_code',
        ]),
        'timeout' => 15,
        'ignore_errors' => true,
    ],
    'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
]);
$tokenBody = @file_get_contents('https://oauth2.googleapis.com/token', false, $tokenContext);
$tokenStatus = isset($http_response_header[0])
    && preg_match('/\s(\d{3})\s/', $http_response_header[0], $statusMatch)
    ? (int) $statusMatch[1] : 0;
$token = is_string($tokenBody) ? json_decode($tokenBody, true) : null;
if ($tokenStatus !== 200 || !is_array($token) || empty($token['access_token'])) {
    showError(502, 'Google could not verify the sign-in. Please try again.');
}

// Ask Google for the profile associated with that access token.
$profileContext = stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => 'Authorization: Bearer ' . $token['access_token'] . "\r\n",
        'timeout' => 15,
        'ignore_errors' => true,
    ],
    'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
]);
$profileBody = @file_get_contents('https://openidconnect.googleapis.com/v1/userinfo', false, $profileContext);
$profileStatus = isset($http_response_header[0])
    && preg_match('/\s(\d{3})\s/', $http_response_header[0], $statusMatch)
    ? (int) $statusMatch[1] : 0;
$profile = is_string($profileBody) ? json_decode($profileBody, true) : null;
$email = is_array($profile) && isset($profile['email']) && is_string($profile['email'])
    ? strtolower($profile['email']) : '';
if ($profileStatus !== 200 || !is_array($profile) || empty($profile['email_verified'])
    || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    showError(403, 'Google did not return a verified email address.');
}

$pdo = getDatabaseConnection();
$account = findAccountByEmail($pdo, $email);
if ($account === false) {
    $name = isset($profile['name']) && is_string($profile['name']) ? trim($profile['name']) : '';
    if ($name === '') {
        $name = $email;
    }
    createGoogleAccount($pdo, mb_substr($name, 0, 100), $email);
    $account = findAccountByEmail($pdo, $email);
}

if (!(bool) $account['is_active']) {
    showError(403, 'This account is unavailable.');
}

session_regenerate_id(true);
$_SESSION['account_id'] = (int) $account['id'];
$_SESSION['account_name'] = $account['name'];
$_SESSION['account_role'] = $account['role_name'];
redirectTo('home.php', 'Logged in with Google.');
