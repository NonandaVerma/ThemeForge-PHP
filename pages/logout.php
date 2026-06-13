<?php
require_once '../includes/auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}

// Destroy all session data
session_unset();
session_destroy();

// Redirect to login
header('Location: ../pages/login.php');
exit;
