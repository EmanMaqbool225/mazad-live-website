<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'سجل مزايداتي | دار المزاد';

$userId = $_SESSION['user_id'] ?? null;
if ($userId) {
    $stmt = $pdo->prepare("
        SELECT b.*, a.title, a.lot_code, a.current_price, a.highest_bidder_name, a.id AS aid
        FROM bids b
        JOIN auctions a ON b.auction_id = a.id
        WHERE b.user_id = ?
        ORDER BY b.id DESC
    ");
    $stmt->execute([$userId]);
} else {
    $stmt = $pdo->query("
        SELECT b.*, a.title, a.lot_code, a.current_price, a.highest_bidder_name, a.id AS aid
        FROM bids b
        JOIN auctions a ON b.auction_id = a.id
        ORDER BY b.id DESC LIMIT 15
    ");
}
$myBids = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<main class="page-main">
  <div class="container">
    <div class="page-header-row">
      <div>
        <span class="section-kicker">متابعة العروض</span>
        <h1>سجل المزايدات المباشرة (<?= count($myBids) ?>)</h1>
      </div>
      <a href="auctions.php" class="btn btn-primary">العودة لقاعة المزادات</a>
    </div>

    <div class="studio-card">
      <div class="table-responsive">
        <table class="data-table">
          <thead>
            <tr><th>رقم المعروض</th><th>اسم المعروض</th><th>مزايدتك</th><th>أعلى عرض حالي</th><th>المتصدر الآن</th><th>إجراء</th></tr>
          </thead>
          <tbody>
            <?php foreach ($myBids as $mb): ?>
              <tr>
                <td dir="ltr"><strong><?= htmlspecialchars($mb['lot_code']) ?></strong></td>
                <td><?= htmlspecialchars($mb['title']) ?></td>
                <td><strong><?= number_format((float)$mb['amount'], 0) ?> ر.س</strong></td>
                <td><?= number_format((float)$mb['current_price'], 0) ?> ر.س</td>
                <td><span class="pill pill-accent"><?= htmlspecialchars($mb['highest_bidder_name']) ?></span></td>
                <td><a href="lot.php?id=<?= (int)$mb['aid'] ?>" class="btn btn-outline btn-xs">متابعة المزاد</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
