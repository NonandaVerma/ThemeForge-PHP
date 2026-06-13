<?php
// shared side bar and head 

$active_theme = get_active_theme();
$active_mode  = get_active_mode();
$current_page = basename($_SERVER['PHP_SELF']);
$display_name = htmlspecialchars($_SESSION['display_name'] ?? 'User');
$user_role    = htmlspecialchars($_SESSION['role'] ?? 'User');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' — ThemeForge' : 'ThemeForge' ?></title>

  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <!-- App stylesheet -->
  <link rel="stylesheet" href="<?= $assets_path ?? '../' ?>assets/css/style.css" />
</head>
<body data-theme="<?= htmlspecialchars($active_mode) ?>">
<div class="tf-wrapper">

<!-- SIDEBAR (app UI — always same fixed dark sidebar)-->
<aside class="tf-sidebar">

  <!-- Brand -->
  <div class="brand">
    <div class="brand-icon"><i class="fa-solid fa-palette"></i></div>
    <div>
      <h5>ThemeForge</h5>
      <small>Design Lab</small>
    </div>
  </div>

  <!-- Navigation -->
  <div class="sidebar-label">Navigation</div>
  <nav class="sidebar-nav">
    <a href="<?= $root_path ?? '../' ?>public/index.php"
       class="<?= ($current_page === 'index.php') ? 'active' : '' ?>">
      <i class="fa-solid fa-house"></i> Dashboard
    </a>
    <a href="<?= $root_path ?? '../' ?>pages/themes.php"
       class="<?= ($current_page === 'themes.php') ? 'active' : '' ?>">
      <i class="fa-solid fa-images"></i> Theme Gallery
    </a>
  </nav>

  <!-- Theme palette picker -->
  <div class="sidebar-label">Choose Theme</div>
  <div class="palette-list">
    <?php foreach ($THEMES as $tid => $t):
      $is_active = ($tid === $active_theme);
    ?>
    <form method="POST" action="<?= $root_path ?? '../' ?>public/index.php" style="margin:0;">
      <input type="hidden" name="action"   value="switch_theme" />
      <input type="hidden" name="theme_id" value="<?= htmlspecialchars($tid) ?>" />
      <button type="submit" class="palette-card-btn <?= $is_active ? 'is-active' : '' ?>">
        <!-- Swatch strip -->
        <div class="p-swatch">
          <?php foreach ($t['swatches'] as $hex): ?>
            <span style="background:<?= htmlspecialchars($hex) ?>;"></span>
          <?php endforeach; ?>
        </div>
        <!-- Info -->
        <div class="p-info">
          <span class="p-name"><?= htmlspecialchars($t['name']) ?></span>
          <span class="p-font" style="font-family:'<?= htmlspecialchars($t['font_heading']) ?>',serif;">
            <?= htmlspecialchars($t['font_label']) ?>
          </span>
        </div>
        <?php if ($is_active): ?>
          <i class="fa-solid fa-circle-check p-check"></i>
        <?php endif; ?>
      </button>
    </form>
    <?php endforeach; ?>
  </div>

  <!-- Dark / Light mode toggle (affects banner only — kept for cookie demonstration) -->
  <div class="mode-wrap">
    <form method="POST" action="<?= $root_path ?? '../' ?>public/index.php">
      <input type="hidden" name="action"       value="toggle_mode" />
      <input type="hidden" name="current_mode" value="<?= htmlspecialchars($active_mode) ?>" />
      <button type="submit" class="mode-btn">
        <?php if ($active_mode === 'dark'): ?>
          <i class="fa-solid fa-sun"></i> Light Mode
        <?php else: ?>
          <i class="fa-solid fa-moon"></i> Dark Mode
        <?php endif; ?>
      </button>
    </form>
  </div>

  <!-- User strip -->
  <div class="sidebar-user">
    <div class="user-avatar"><i class="fa-solid fa-user"></i></div>
    <div>
      <span class="uname"><?= $display_name ?></span>
      <span class="urole"><?= $user_role ?></span>
    </div>
    <a href="<?= $root_path ?? '../' ?>pages/logout.php"
       class="logout-link" title="Logout">
      <i class="fa-solid fa-right-from-bracket"></i>
    </a>
  </div>

</aside>

<main class="tf-main">
