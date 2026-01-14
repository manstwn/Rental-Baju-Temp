<?php
// Flash Message Helpers
function setFlash($key, $message, $type = 'info')
{
    $_SESSION['flash'][$key] = [
        'message' => $message,
        'type' => $type
    ];
}

function getFlash($key)
{
    if (isset($_SESSION['flash'][$key])) {
        $flash = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $flash;
    }
    return null;
}

// Sanitize Output
function h($string)
{
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

// Redirect Helper
function redirect($path)
{
    header("Location: " . BASE_URL . $path);
    exit;
}

// Check if user is logged in
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Require Login
function requireLogin()
{
    if (!isLoggedIn()) {
        setFlash('auth', 'Please login to access this page', 'warning');
        redirect('/login.php');
    }
}

// Require Admin
function requireAdmin()
{
    requireLogin();
    if (!isAdmin()) {
        setFlash('auth', 'Access denied. Admin only.', 'danger');
        redirect('/index.php');
    }
}

// Format Currency to Rupiah
function formatRupiah($amount)
{
    return "Rp. " . number_format($amount, 0, ',', '.');
}
