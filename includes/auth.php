<?php
// Here check session and session timeout (to be included at every protected page)

// define used for declaring global constants
define('SESSION_MAX_AGE', 300);   // 5 minutes in seconds
define('SESSION_NAME','TF_SESSION');

// Start session = here PHP_SESSION_NONE is built in constant to check no session started yet
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}
// Guard: redirect to login if not authenticated

// string $login_path: This is a Type Hint that tells PHP: "This function expects a piece of text (a path)." If you ever accidentally try to pass a number or an object into this function, PHP will throw an error . And '../pages/login.php'- is Default Argument which means If the person calling this function doesn't provide location, then it should send them to ../pages/login.php
function require_login(string $login_path = '../pages/login.php'): void // void here is return type (no return type expected)
{
    if (empty($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true) {
        header('Location: ' . $login_path);
        exit;
    }

    // Session timeout check
    if (isset($_SESSION['login_time'])) {
        $elapsed = time() - (int)$_SESSION['login_time'];
        if ($elapsed > SESSION_MAX_AGE) {
            // Destroy session and redirect
            session_unset();
            session_destroy();
            header('Location: ' . $login_path . '?reason=timeout');
            exit;
        }
    }
}

// Get active theme from cookie 
function get_active_theme(): string
{
    $allowed = [
        'midnight-navy', 'crimson-editorial', 'forest-sage',
        'golden-dusk', 'violet-deco', 'coral-warmth'
    ];
    $cookie_val = $_COOKIE['tf_theme'] ?? 'midnight-navy';
    return in_array($cookie_val, $allowed, true) ? $cookie_val : 'midnight-navy';
}

// Get active mode (light/dark) from cookie
function get_active_mode(): string
{
    $val = $_COOKIE['tf_mode'] ?? 'light';
    return ($val === 'dark') ? 'dark' : 'light';
}

// Sanitize user input
function sanitize_input(string $input): string
{
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

// Get seconds remaining in session
function session_seconds_remaining(): int
{
    if (!isset($_SESSION['login_time'])) return 0;
    $remaining = SESSION_MAX_AGE - (time() - (int)$_SESSION['login_time']);
    return max(0, $remaining);
}
