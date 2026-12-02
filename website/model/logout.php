<?php
require_once __DIR__ . '/../include/init.php';
requireMethod(['POST']);
requireCsrf();
unset($_SESSION['account_id'], $_SESSION['account_name'], $_SESSION['account_role']);
session_regenerate_id(true);
redirectTo('home.php', 'Logged out.');
