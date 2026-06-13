<?php
// Theme gallery page

define('ROOT', str_replace('\\', '/', dirname(__DIR__)) . '/');

require_once ROOT . 'includes/auth.php';
require_once ROOT . 'includes/themes_config.php';

require_login('login.php');

// ---- Read uploads ----
$uploads_dir    = ROOT . 'uploads/';
$allowed_exts   = ['jpg','jpeg','png','gif','webp'];
$uploaded_images = [];

if (is_dir($uploads_dir)) {
    foreach (scandir($uploads_dir) as $file) {
        if ($file === '.' || $file === '..') continue;
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed_exts, true)) continue;

        $base       = pathinfo($file, PATHINFO_FILENAME);
        $parts      = explode('_', $base);
        array_pop($parts);
        $theme_slug = implode('-', $parts);
        $theme_name = $THEMES[$theme_slug]['name']
            ?? ucwords(str_replace('-', ' ', $theme_slug));

        $uploaded_images[] = [
            'filename'   => $file,
            'theme_slug' => $theme_slug,
            'theme_name' => $theme_name,
            'mtime'      => filemtime($uploads_dir . $file),
            'url'        => '../uploads/' . rawurlencode($file),
        ];
    }
    usort($uploaded_images, fn($a,$b) => $b['mtime'] - $a['mtime']);
}

$active_theme      = get_active_theme();
$active_mode       = get_active_mode();
$page_title        = 'Theme Gallery';
$assets_path       = '../';
$root_path         = '../';
$login_time        = (int)($_SESSION['login_time'] ?? time());
$seconds_remaining = session_seconds_remaining();

include ROOT . 'includes/header.php';
?>

  <!-- TOP BAR -->
  <div class="tf-topbar">
    <div>
      <h4><i class="fa-solid fa-images me-2"></i>Theme Gallery</h4>
      <p class="topbar-sub">
        <?= count($uploaded_images) ?> saved theme <?= count($uploaded_images) === 1 ? 'snapshot' : 'snapshots' ?>
      </p>
    </div>
    <div class="topbar-right">
      <div class="session-badge">
        <span class="dot"></span>
        Session:&nbsp;
        <span id="session-timer"
              data-login-time="<?= $login_time ?>"
              data-logout-url="logout.php">
          <?= floor($seconds_remaining/60) . ':' . str_pad($seconds_remaining%60, 2, '0', STR_PAD_LEFT) ?>
        </span>
      </div>
      <a href="../public/index.php" class="btn-upload" style="text-decoration:none;">
        <i class="fa-solid fa-arrow-left"></i> Back to Studio
      </a>
    </div>
  </div>

  <div class="section-card">
    <?php if (empty($uploaded_images)): ?>
      <div class="empty-state">
        <i class="fa-regular fa-image"></i>
        <p>No snapshots yet.</p>
        <p style="font-size:13px;">
          Go to <a href="../public/index.php">Theme Studio</a>, apply a theme,
          take a screenshot of the banner, and upload it — it'll appear here.
        </p>
      </div>
    <?php else: ?>
      <div class="gallery-grid">
        <?php foreach ($uploaded_images as $img): ?>
          <div class="gallery-card">
            <img class="gc-thumb"
                 src="<?= htmlspecialchars($img['url']) ?>"
                 alt="<?= htmlspecialchars($img['theme_name']) ?> snapshot"
                 loading="lazy" />
            <div class="gc-body">
              <?php if (isset($THEMES[$img['theme_slug']])): ?>
                <div class="gc-swatches">
                  <?php foreach ($THEMES[$img['theme_slug']]['swatches'] as $hex): ?>
                    <span class="gc-swatch" style="background:<?= htmlspecialchars($hex) ?>;"></span>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
              <div class="gc-name"><?= htmlspecialchars($img['theme_name']) ?></div>
              <div class="gc-date">
                <i class="fa-regular fa-calendar"></i>
                <?= date('M j, Y · g:i a', $img['mtime']) ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

<?php include ROOT . 'includes/footer.php'; ?>
