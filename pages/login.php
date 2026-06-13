<?php
// login page :-- Post form --> input sanitize --> validate --> session created --> redirect

require_once '../includes/auth.php';
require_once '../includes/themes_config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}

// Already logged in → dashboard
if (!empty($_SESSION['authenticated'])) {
    header('Location: ../public/index.php');
    exit;
}

$errors      = [];
$input_user  = '';
$timeout_msg = '';

if (isset($_GET['reason']) && $_GET['reason'] === 'timeout') {
  $timeout_msg = 'Your session expired after 5 minutes of inactivity. Please sign in again.';
}

// POST: handle login-
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Sanitize
    $input_user = sanitize_input($_POST['username'] ?? '');
    $input_pass = trim($_POST['password'] ?? '');

    // 2. Presence validation
    if ($input_user === '') $errors['username'] = 'Username is required.';
    if ($input_pass === '') $errors['password'] = 'Password is required.';

    // 3. Length validation
    if (strlen($input_user) > 50) $errors['username'] = 'Username too long.';
    if (strlen($input_pass) > 100) $errors['password'] = 'Password too long.';

    // 4. Credential check
    if (empty($errors)) {
        $matched = null;
        if (isset($USERS[$input_user]) && password_verify($input_pass, $USERS[$input_user]['password_hash'])) {
            $matched = $USERS[$input_user];
        }

        if ($matched) {
            // 5. Prevent session fixation
            session_regenerate_id(true);

            // 6. Set session data
            $_SESSION['authenticated'] = true;
            $_SESSION['username']      = $matched['username'];
            $_SESSION['display_name']  = $matched['display_name'];
            $_SESSION['role']          = $matched['role'];
            $_SESSION['login_time']    = time();  // for timeout guard

            header('Location: ../public/index.php');
            exit;
        } else {
            $errors['general'] = 'Invalid username or password.';
        }
    }
}

$active_mode = get_active_mode();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign In — ThemeForge</title>
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body data-theme="<?= htmlspecialchars($active_mode) ?>">

<div class="login-page">
  <div class="blob blob-1"></div>
  <div class="blob blob-2"></div>
  <div class="blob blob-3"></div>

  <div class="login-card">

    <div class="login-logo"><i class="fa-solid fa-palette"></i></div>

    <h2>Welcome back</h2>
    <p class="login-subtitle">Sign in to your ThemeForge workspace</p>

    <!-- Timeout notice -->
    <?php if ($timeout_msg): ?>
      <div class="login-alert info">
        <i class="fa-solid fa-clock"></i> <?= htmlspecialchars($timeout_msg) ?>
      </div>
    <?php endif; ?>

    <!-- Credential error -->
    <?php if (!empty($errors['general'])): ?>
      <div class="login-alert error">
        <i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($errors['general']) ?>
      </div>
    <?php endif; ?>

    <!-- FORM -->
    <form method="POST" action="login.php" novalidate>

      <div class="tf-input-group">
        <label for="username">Username</label>
        <div class="input-icon-wrap">
          <i class="fa-solid fa-user"></i>
          <input type="text" id="username" name="username"
                 value="<?= htmlspecialchars($input_user) ?>"
                 placeholder="Enter your username"
                 autocomplete="username" maxlength="50"
                 class="<?= !empty($errors['username']) ? 'is-invalid' : '' ?>" />
        </div>
        <?php if (!empty($errors['username'])): ?>
          <div class="field-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <?= htmlspecialchars($errors['username']) ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="tf-input-group">
        <label for="password">Password</label>
        <div class="input-icon-wrap">
          <i class="fa-solid fa-lock"></i>
          <input type="password" id="password" name="password"
                 placeholder="Enter your password"
                 autocomplete="current-password" maxlength="100"
                 class="<?= !empty($errors['password']) ? 'is-invalid' : '' ?>" />
        </div>
        <?php if (!empty($errors['password'])): ?>
          <div class="field-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <?= htmlspecialchars($errors['password']) ?>
          </div>
        <?php endif; ?>
      </div>

      <button type="submit" class="btn-login">
        <i class="fa-solid fa-right-to-bracket"></i> Sign In
      </button>

    </form>

    <div class="login-footer">
      <i class="fa-solid fa-circle-info" style="margin-right:4px;"></i>
      Demo &nbsp;|&nbsp; <code>admin</code> / <code>admin123</code>
      &nbsp;&nbsp; <code>student</code> / <code>pass1234</code>
    </div>

  </div>
</div>

</body>
</html>
