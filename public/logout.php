<?php
require_once __DIR__ . '/../inc/auth.php';

session_unset();
session_destroy();

// Start a new session just to set the flash message
session_start();
$_SESSION['flash']['auth'] = [
    'message' => 'You have been logged out.',
    'type' => 'info'
];

header('Location: login.php');
exit;
