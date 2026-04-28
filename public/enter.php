<?php

declare(strict_types=1);

session_start();

$postedToken = $_POST['entry_token'] ?? '';
$sessionToken = $_SESSION['entry_token'] ?? '';

if (
    !is_string($postedToken) ||
    !is_string($sessionToken) ||
    $postedToken === '' ||
    $sessionToken === '' ||
    !hash_equals($sessionToken, $postedToken)
) {
    header('Location: ./index.php');
    exit;
}

$_SESSION['can_view_profile'] = true;
$_SESSION['profile_access_time'] = time();

unset($_SESSION['entry_token']);

header('Location: ./profile.php');
exit;