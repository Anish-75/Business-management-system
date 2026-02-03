<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Pages accessible without login
$allowedPages = ['login.php', 'register.php'];
$currentPage = basename($_SERVER['PHP_SELF']);

// If user not logged in and page is not allowed, redirect to login
if (!in_array($currentPage, $allowedPages) && !isset($_SESSION['user_id'])) {
    header('Location: ../pages/login.php');
    exit();
}

// Set current user info variables for easy use if logged in
$user_id = $_SESSION['user_id'] ?? null;
$user_name = $_SESSION['user_name'] ?? '';
$user_email = $_SESSION['user_email'] ?? '';
$company_name = $_SESSION['company_name'] ?? '';
?>
