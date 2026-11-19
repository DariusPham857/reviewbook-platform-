<?php

require_once __DIR__ . '/include/init.php';
requireMethod(['GET']);
header('Location: ' . pageUrl('home.php'), true, 302);
exit;
