<?php
/**
 * ThemeForge — public/index.php
 * Dashboard. Theme selection only changes the PREVIEW BANNER, not the app.
 * App UI uses a fixed Canva-style neutral palette always.
 */

// Windows-safe ROOT path
define('ROOT', str_replace('\\', '/', dirname(__DIR__)) . '/');

require_once ROOT . 'includes/auth.php';
require_once ROOT . 'includes/themes_config.php';

require_login('../pages/login.php');

// -------------------------------------------------------
// Handle POST actions
// -------------------------------------------------------
$flash_message = '';
$flash_type    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = sanitize_input($_POST['action'] ?? '');

    if ($action === 'switch_theme') {
        $requested = sanitize_input($_POST['theme_id'] ?? '');
        if (isset($THEMES[$requested])) {
            setcookie('tf_theme', $requested, time() + (86400 * 30), '/');
            $_COOKIE['tf_theme'] = $requested;
        }
        header('Location: index.php');
        exit;
    }

    if ($action === 'toggle_mode') {
        $current  = sanitize_input($_POST['current_mode'] ?? 'light');
        $new_mode = ($current === 'dark') ? 'light' : 'dark';
        setcookie('tf_mode', $new_mode, time() + (86400 * 30), '/');
        $_COOKIE['tf_mode'] = $new_mode;
        header('Location: index.php');
        exit;
    }

    if ($action === 'upload_image') {
        if (!isset($_FILES['theme_image']) || $_FILES['theme_image']['error'] === UPLOAD_ERR_NO_FILE) {
            $flash_message = 'Please select an image file to upload.';
            $flash_type    = 'error';
        } else {
            $file     = $_FILES['theme_image'];
            $err      = $file['error'];
            $allowed  = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $max_size = 5 * 1024 * 1024;

            if ($err !== UPLOAD_ERR_OK) {
                $flash_message = 'Upload error (code ' . (int)$err . '). Try again.';
                $flash_type    = 'error';
            } elseif (!in_array($file['type'], $allowed, true)) {
                $flash_message = 'Only JPG, PNG, GIF, and WebP images are allowed.';
                $flash_type    = 'error';
            } elseif ($file['size'] > $max_size) {
                $flash_message = 'File too large. Maximum size is 5 MB.';
                $flash_type    = 'error';
            } else {
                $active_theme_id = get_active_theme();
                $ext       = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', pathinfo($file['name'], PATHINFO_EXTENSION)));
                $safe_name = $active_theme_id . '_' . time() . '.' . $ext;

                // Windows-safe absolute path
                $uploads_dir = str_replace('\\', '/', ROOT) . 'uploads/';

                // Create folder if missing
                if (!is_dir($uploads_dir)) {
                    mkdir($uploads_dir, 0755, true);
                }

                $dest = $uploads_dir . $safe_name;

                if (move_uploaded_file($file['tmp_name'], $dest)) {
                    $flash_message = 'Uploaded successfully as "' . htmlspecialchars($safe_name) . '".';
                    $flash_type    = 'success';
                } else {
                    $flash_message = 'Save failed. Make sure the uploads/ folder exists and is writable (chmod 755).';
                    $flash_type    = 'error';
                }
            }
        }
    }
}

// -------------------------------------------------------
// View data — theme applies ONLY to preview banner
// -------------------------------------------------------
$active_theme      = get_active_theme();
$active_mode       = get_active_mode();
$theme_data        = $THEMES[$active_theme];
$page_title        = 'Dashboard';
$assets_path       = '../';
$root_path         = '../';
$login_time        = (int)($_SESSION['login_time'] ?? time());
$seconds_remaining = session_seconds_remaining();

// Fixed banner content — same text/image for every theme, styling comes from CSS vars
$banner = [
    'label'    => 'Theme Preview',
    'headline' => "Design with\npurpose",
    'body'     => 'See how this palette and typeface pair look together. Switch themes from the sidebar to compare instantly.',
    'cta'      => 'Save to Gallery',
    'img'      => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=700&q=80',
    'img_alt'  => 'Design workspace with tools',
];

// Google Fonts for the selected theme (loaded only for banner)
$google_fonts_map = [
    'midnight-navy'      => 'Archivo+Black:wght@400|Archivo:wght@400;500;600',
    'crimson-editorial'  => '',
    'forest-sage'        => 'Playfair+Display:wght@700;800|Source+Serif+Pro:wght@400;600',
    'golden-dusk'        => 'Raleway:wght@600;800|Lato:wght@400;700',
    'violet-deco'        => 'Josefin+Sans:wght@600;700|Nunito:wght@400;600',
    'coral-warmth'       => 'Poppins:wght@400;600;700;800',
];
$gfont     = $google_fonts_map[$active_theme] ?? '';
$gfont_url = $gfont ? 'https://fonts.googleapis.com/css2?family=' . $gfont . '&display=swap' : '';

include ROOT . 'includes/header.php';
?>

  <!-- ======== TOP BAR ======== -->
  <div class="tf-topbar">
    <div>
      <h4><i class="fa-solid fa-swatchbook me-2"></i>Theme Studio</h4>
      <p class="topbar-sub">
        Welcome back, <strong><?= htmlspecialchars($_SESSION['display_name'] ?? '') ?></strong>
      </p>
    </div>
    <div class="topbar-right">
      <div class="session-badge">
        <span class="dot"></span>
        Session:&nbsp;
        <span id="session-timer"
              data-login-time="<?= $login_time ?>"
              data-logout-url="../pages/logout.php">
          <?= floor($seconds_remaining / 60) . ':' . str_pad($seconds_remaining % 60, 2, '0', STR_PAD_LEFT) ?>
        </span>
      </div>
      <a href="../pages/logout.php" class="btn-topbar-logout">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
      </a>
    </div>
  </div>

  <!-- ======== FLASH MESSAGE ======== -->
  <?php if ($flash_message): ?>
    <div class="tf-alert <?= htmlspecialchars($flash_type) ?>">
      <i class="fa-solid fa-<?= ($flash_type === 'success') ? 'circle-check' : 'circle-exclamation' ?>"></i>
      <?= htmlspecialchars($flash_message) ?>
    </div>
  <?php endif; ?>

  <!-- ======== ACTIVE THEME INFO STRIP ======== -->
  <div class="theme-info-strip">
    <div class="theme-strip-swatches">
      <?php foreach ($theme_data['swatches'] as $hex): ?>
        <span class="strip-swatch" style="background:<?= htmlspecialchars($hex) ?>;"></span>
      <?php endforeach; ?>
    </div>
    <div>
      <span class="strip-name"><?= htmlspecialchars($theme_data['name']) ?></span>
      <span class="strip-meta">
        <i class="fa-solid fa-font"></i>
        <?= htmlspecialchars($theme_data['font_heading']) ?> / <?= htmlspecialchars($theme_data['font_body']) ?>
      </span>
    </div>
    <div class="strip-hint ms-auto">
      ← Pick a theme from the sidebar to update the banner below
    </div>
  </div>

  <!-- ======== PREVIEW BANNER (theme-scoped vars only inside .banner-preview) ======== -->
  <?php if ($gfont_url): ?>
    <link rel="stylesheet" href="<?= htmlspecialchars($gfont_url) ?>" />
  <?php endif; ?>

  <!-- Inline CSS: injects the selected theme's tokens ONLY into .banner-preview -->
  <style>
    .banner-preview {
      --bp-primary:    <?= htmlspecialchars($theme_data['swatches'][0]) ?>;
      --bp-secondary:  <?= htmlspecialchars($theme_data['swatches'][1]) ?>;
      --bp-accent:     <?= htmlspecialchars($theme_data['swatches'][2]) ?>;
      --bp-font-head:  '<?= htmlspecialchars($theme_data['font_heading']) ?>', serif, sans-serif;
      --bp-font-body:  '<?= htmlspecialchars($theme_data['font_body']) ?>', sans-serif;
    }
  </style>

  <div class="banner-preview">
    <div class="banner-inner">

      <!-- Left: fixed photo -->
      <div class="banner-img-side">
        <img src="<?= htmlspecialchars($banner['img']) ?>"
             alt="<?= htmlspecialchars($banner['img_alt']) ?>"
             loading="lazy" />
        <div class="banner-img-overlay"></div>
      </div>

      <!-- Right: styled by selected theme vars -->
      <div class="banner-text-side">
        <div class="banner-badge">
          <i class="fa-solid fa-palette"></i>
          <?= htmlspecialchars($theme_data['name']) ?>
        </div>
        <div class="banner-label"><?= htmlspecialchars($banner['label']) ?></div>
        <h2 class="banner-headline"><?= nl2br(htmlspecialchars($banner['headline'])) ?></h2>
        <p class="banner-body"><?= htmlspecialchars($banner['body']) ?></p>
        <button class="banner-cta" type="button"
                onclick="document.getElementById('theme_image').click()">
          <i class="fa-solid fa-cloud-arrow-up"></i>
          <?= htmlspecialchars($banner['cta']) ?>
        </button>
      </div>

    </div>
  </div>

  <!-- ======== UPLOAD SECTION ======== -->
  <div class="upload-section">
    <h6>
      <i class="fa-solid fa-image"></i>
      Save Theme Snapshot
    </h6>
    <p class="upload-desc">
      Take a screenshot of the banner above, then upload it to save this theme look to your gallery.
      It'll be tagged automatically with the active theme name.
    </p>

    <form method="POST" action="index.php" enctype="multipart/form-data" novalidate>
      <input type="hidden" name="action" value="upload_image" />
      <div class="upload-row">
        <div class="upload-input-wrap">
          <input type="file"
                 name="theme_image"
                 id="theme_image"
                 class="upload-file-input"
                 accept="image/jpeg,image/png,image/gif,image/webp" />
          <div class="upload-hint">
            <i class="fa-solid fa-circle-info"></i>
            JPG, PNG, GIF or WebP · Max 5 MB ·
            Saved as <code><?= htmlspecialchars($active_theme) ?>_[timestamp].ext</code>
          </div>
        </div>
        <button type="submit" class="btn-upload">
          <i class="fa-solid fa-cloud-arrow-up"></i> Upload
        </button>
        <a href="../pages/themes.php" class="btn-themes">
          <i class="fa-solid fa-images"></i> View Gallery
        </a>
      </div>
    </form>
  </div>

<?php include ROOT . 'includes/footer.php'; ?>
