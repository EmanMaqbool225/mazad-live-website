<?php
if (!isset($pdo)) {
    require_once __DIR__ . '/../config/db.php';
}
$siteName = getSetting($pdo, 'site_name', 'دار المزاد | منصة المزادات الرقمية المباشرة');
$currentPage = basename($_SERVER['PHP_SELF']);
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pageTitle ?? $siteName) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&family=Tajawal:wght@500;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <a href="index.php" class="brand">
        <span class="brand-mark">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14.5 12.5L19 8l-3-3-4.5 4.5"/>
            <path d="M9.5 17.5L5 22l-3-3 4.5-4.5"/>
            <path d="M12 15l-3-3 6-6 3 3-6 6z"/>
            <line x1="2" y1="22" x2="22" y2="22"/>
          </svg>
        </span>
        <span class="brand-name">دار المزاد<small>Live Auction House</small></span>
      </a>

      <nav class="main-nav" id="mainNav">
        <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">الرئيسية</a>
        <a href="auctions.php" class="<?= $currentPage === 'auctions.php' ? 'active' : '' ?>">المزادات الحية</a>
        <a href="create-auction.php" class="<?= $currentPage === 'create-auction.php' ? 'active' : '' ?>">اطرح معروضاً</a>
        <a href="my-bids.php" class="<?= $currentPage === 'my-bids.php' ? 'active' : '' ?>">مزايداتي</a>
      </nav>

      <div class="header-actions">
        <?php if ($isLoggedIn): ?>
          <a href="my-bids.php" class="user-badge-pill">
            <span class="live-pulse"></span>
            <?= htmlspecialchars(mb_substr($userName, 0, 20)) ?>
          </a>
          <a href="api/auth.php?action=logout" class="btn btn-outline btn-sm">خروج</a>
        <?php else: ?>
          <a href="login.php?demo=1" class="btn btn-demo btn-sm">دخول مزايد (Demo)</a>
          <a href="login.php" class="btn btn-primary btn-sm">تسجيل الدخول</a>
        <?php endif; ?>
        <button class="mobile-menu-toggle" id="mobileMenuBtn" aria-label="القائمة">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </header>
