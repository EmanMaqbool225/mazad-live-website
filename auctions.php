<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'المزادات الحية | دار المزاد';

$cat = $_GET['cat'] ?? '';
if ($cat !== '') {
    $stmt = $pdo->prepare("SELECT * FROM auctions WHERE status = 'live' AND category = ? ORDER BY ends_at ASC");
    $stmt->execute([$cat]);
} else {
    $stmt = $pdo->query("SELECT * FROM auctions WHERE status = 'live' ORDER BY ends_at ASC");
}
$auctions = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<main class="page-main">
  <div class="container">
    <div class="page-header-row">
      <div>
        <span class="section-kicker">مباشر الآن</span>
        <h1>قاعة المزادات المفتوحة (<?= count($auctions) ?>)</h1>
      </div>
      <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
        <a href="auctions.php" class="btn btn-sm <?= $cat === '' ? 'btn-primary' : 'btn-outline' ?>">الكل</a>
        <a href="auctions.php?cat=ساعات فاخرة" class="btn btn-sm <?= $cat === 'ساعات فاخرة' ? 'btn-primary' : 'btn-outline' ?>">ساعات فاخرة</a>
        <a href="auctions.php?cat=مقتنيات نادرة" class="btn btn-sm <?= $cat === 'مقتنيات نادرة' ? 'btn-primary' : 'btn-outline' ?>">مقتنيات نادرة</a>
        <a href="auctions.php?cat=فنون ولوحات" class="btn btn-sm <?= $cat === 'فنون ولوحات' ? 'btn-primary' : 'btn-outline' ?>">فنون ولوحات</a>
        <a href="auctions.php?cat=إلكترونيات مميزة" class="btn btn-sm <?= $cat === 'إلكترونيات مميزة' ? 'btn-primary' : 'btn-outline' ?>">إلكترونيات</a>
      </div>
    </div>

    <div class="auctions-grid">
      <?php foreach ($auctions as $auc): ?>
        <article class="auction-card">
          <div class="auction-img-box">
            <img src="<?= htmlspecialchars($auc['image_url']) ?>" alt="<?= htmlspecialchars($auc['title']) ?>" />
            <span class="lot-badge" dir="ltr"><?= htmlspecialchars($auc['lot_code']) ?></span>
            <div class="countdown-pill" data-ends-at="<?= htmlspecialchars($auc['ends_at']) ?>">جاري الحساب...</div>
          </div>
          <div class="auction-body">
            <span class="cat-label"><?= htmlspecialchars($auc['category']) ?></span>
            <h3><?= htmlspecialchars($auc['title']) ?></h3>
            <div class="price-meter">
              <div>
                <small>أعلى عرض حالي</small>
                <strong><?= number_format((float)$auc['current_price'], 0) ?> ر.س</strong>
              </div>
              <div style="text-align:left;">
                <small>المزايدات</small>
                <span class="bids-pill"><?= (int)$auc['bids_count'] ?> مزايدة</span>
              </div>
            </div>
            <div class="leader-row">
              <span>المتصدر:</span>
              <strong><?= htmlspecialchars($auc['highest_bidder_name']) ?></strong>
            </div>
            <a href="lot.php?id=<?= (int)$auc['id'] ?>" class="btn btn-primary btn-block">زايد الآن</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
