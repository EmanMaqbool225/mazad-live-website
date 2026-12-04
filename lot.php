<?php
require_once __DIR__ . '/config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM auctions WHERE id = ?");
$stmt->execute([$id]);
$auction = $stmt->fetch();

if (!$auction) {
    header('Location: auctions.php');
    exit;
}

$bidsStmt = $pdo->prepare("SELECT * FROM bids WHERE auction_id = ? ORDER BY amount DESC, id DESC LIMIT 15");
$bidsStmt->execute([$id]);
$bids = $bidsStmt->fetchAll();

$minNextBid = (float)$auction['current_price'] + (float)$auction['min_increment'];
$bidderDefault = $_SESSION['user_name'] ?? '';
$pageTitle = $auction['title'] . ' | قاعة المزايدة';

require_once __DIR__ . '/includes/header.php';
?>

<main class="page-main">
  <div class="container">
    <div class="lot-room-grid" id="liveLotRoom" data-auction-id="<?= (int)$auction['id'] ?>">
      <!-- Left/Right Image & Details -->
      <div class="studio-card">
        <div style="position:relative; border-radius:14px; overflow:hidden; margin-bottom:1.25rem;">
          <img src="<?= htmlspecialchars($auction['image_url']) ?>" alt="" style="width:100%; height:360px; object-fit:cover; display:block;" />
          <span class="lot-badge" dir="ltr"><?= htmlspecialchars($auction['lot_code']) ?></span>
        </div>
        <span class="cat-label"><?= htmlspecialchars($auction['category']) ?></span>
        <h1 style="font-size:1.75rem; margin:0.35rem 0 0.85rem;"><?= htmlspecialchars($auction['title']) ?></h1>
        <p class="text-muted" style="line-height:1.8;"><?= nl2br(htmlspecialchars($auction['description'])) ?></p>
        <div class="lot-specs-bar">
          <div><small>سعر الافتتاح</small><strong><?= number_format((float)$auction['starting_price'], 0) ?> ر.س</strong></div>
          <div><small>الحد الأدنى للزيادة</small><strong>+<?= number_format((float)$auction['min_increment'], 0) ?> ر.س</strong></div>
        </div>
      </div>

      <!-- Live Bidding Panel & History -->
      <div>
        <div class="studio-card bid-control-card" style="margin-bottom:1.5rem;">
          <div class="live-status-top">
            <span class="live-tag"><span class="live-pulse"></span> مزاد مباشر نشط</span>
            <div class="countdown-box" data-ends-at="<?= htmlspecialchars($auction['ends_at']) ?>">جاري الحساب...</div>
          </div>

          <div class="current-bid-hero">
            <small>أعلى مزايدة حالية</small>
            <div class="big-price" id="liveCurrentPrice"><?= number_format((float)$auction['current_price'], 0) ?> <span>ر.س</span></div>
            <div class="leader-badge">المزايد المتصدر: <strong id="liveLeaderName"><?= htmlspecialchars($auction['highest_bidder_name']) ?></strong></div>
          </div>

          <form id="placeBidForm">
            <input type="hidden" id="bidAuctionId" value="<?= (int)$auction['id'] ?>" />
            <div class="form-group">
              <label>اسم المزايد <span class="req">*</span></label>
              <input type="text" id="bidderNameInput" value="<?= htmlspecialchars($bidderDefault) ?>" placeholder="أدخل اسمك للمزايدة" required />
            </div>
            <div class="form-group">
              <label>قيمة عرضك (الحد الأدنى: <span id="minNextLabel"><?= number_format($minNextBid, 0) ?></span> ر.س) <span class="req">*</span></label>
              <input type="number" id="bidAmountInput" value="<?= $minNextBid ?>" min="<?= $minNextBid ?>" step="50" required />
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg">تقديم المزايدة الآن</button>
          </form>
        </div>

        <!-- Live Bids Feed -->
        <div class="studio-card">
          <div class="card-header">
            <h3>سجل المزايدات المباشر (<span id="liveBidsCount"><?= (int)$auction['bids_count'] ?></span>)</h3>
          </div>
          <div id="liveBidsFeed" class="bids-feed-list">
            <?php if (count($bids) === 0): ?>
              <p class="text-muted">كن أول من يفتتح المزايدة على هذا المعروض!</p>
            <?php else: ?>
              <?php foreach ($bids as $idx => $b): ?>
                <div class="bid-feed-row <?= $idx === 0 ? 'top' : '' ?>">
                  <div>
                    <strong><?= htmlspecialchars($b['bidder_name']) ?></strong>
                    <small class="text-muted" style="display:block; font-size:0.76rem;"><?= htmlspecialchars($b['created_at']) ?></small>
                  </div>
                  <span class="bid-amt"><?= number_format((float)$b['amount'], 0) ?> ر.س</span>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
