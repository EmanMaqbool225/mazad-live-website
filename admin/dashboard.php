<?php
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$flashMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add_slide') {
        $title = trim($_POST['title'] ?? '');
        $subtitle = trim($_POST['subtitle'] ?? '');
        $buttonText = trim($_POST['button_text'] ?? 'تصفح المزادات');
        $buttonLink = trim($_POST['button_link'] ?? 'auctions.php');
        $sortOrder = (int)($_POST['sort_order'] ?? 1);
        $imageUrl = trim($_POST['image_url'] ?? '');
        $finalImg = '';

        if (isset($_FILES['slide_image']) && $_FILES['slide_image']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['slide_image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                $rel = 'uploads/slides/slide_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['slide_image']['tmp_name'], __DIR__ . '/../' . $rel)) {
                    $finalImg = $rel;
                }
            }
        } elseif ($imageUrl !== '') {
            $finalImg = $imageUrl;
        }

        if ($title !== '' && $finalImg !== '') {
            $pdo->prepare("INSERT INTO hero_slides (title, subtitle, button_text, button_link, image_path, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)")
                ->execute([$title, $subtitle, $buttonText, $buttonLink, $finalImg, $sortOrder]);
            $flashMsg = 'تمت إضافة الصورة الترحيبية بنجاح.';
        }
    }
    if ($action === 'toggle_slide') {
        $pdo->prepare("UPDATE hero_slides SET is_active = 1 - is_active WHERE id = ?")->execute([(int)$_POST['slide_id']]);
        $flashMsg = 'تم تحديث الشريحة.';
    }
    if ($action === 'delete_slide') {
        $pdo->prepare("DELETE FROM hero_slides WHERE id = ?")->execute([(int)$_POST['slide_id']]);
        $flashMsg = 'تم حذف الشريحة.';
    }
}

$totalAuctions = (int)$pdo->query("SELECT COUNT(*) FROM auctions")->fetchColumn();
$totalBids = (int)$pdo->query("SELECT COUNT(*) FROM bids")->fetchColumn();
$slides = $pdo->query("SELECT * FROM hero_slides ORDER BY sort_order ASC, id DESC")->fetchAll();
$auctions = $pdo->query("SELECT * FROM auctions ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>لوحة الإدارة | دار المزاد</title>
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;600;700&family=Tajawal:wght@700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <div class="brand">
        <span class="brand-mark">إدارة</span>
        <span class="brand-name">لوحة تحكم دار المزاد<small>مرحباً، <?= htmlspecialchars($_SESSION['admin_name']) ?></small></span>
      </div>
      <div class="header-actions">
        <a href="../index.php" target="_blank" class="btn btn-outline btn-sm">معاينة الموقع ↗</a>
        <a href="logout.php" class="btn btn-ghost btn-sm">خروج</a>
      </div>
    </div>
  </header>

  <main class="container admin-main">
    <?php if ($flashMsg): ?><div class="alert-banner success"><?= htmlspecialchars($flashMsg) ?></div><?php endif; ?>

    <div class="admin-stats-grid">
      <div class="stat-box"><span>إجمالي المزادات</span><strong><?= $totalAuctions ?></strong></div>
      <div class="stat-box"><span>إجمالي المزايدات المسجلة</span><strong><?= $totalBids ?></strong></div>
      <div class="stat-box"><span>الصور الترحيبية النشطة</span><strong><?= count(array_filter($slides, fn($s) => (int)$s['is_active'] === 1)) ?></strong></div>
    </div>

    <section class="admin-panel-card">
      <div class="card-header"><h3>إدارة الصور الترحيبية (5 صور افتراضية + إمكانية الإضافة)</h3></div>
      <div class="admin-slider-grid">
        <form method="POST" enctype="multipart/form-data" class="admin-upload-box">
          <input type="hidden" name="action" value="add_slide" />
          <div class="form-group"><label>رفع صورة</label><input type="file" name="slide_image" accept="image/*" /></div>
          <div class="form-group"><label>أو رابط صورة</label><input type="url" name="image_url" placeholder="https://..." /></div>
          <div class="form-group"><label>العنوان</label><input type="text" name="title" required /></div>
          <div class="form-group"><label>الوصف</label><textarea name="subtitle" rows="2"></textarea></div>
          <div class="form-row-2">
            <div class="form-group"><label>نص الزر</label><input type="text" name="button_text" value="تصفح المزادات" /></div>
            <div class="form-group"><label>الرابط</label><input type="text" name="button_link" value="auctions.php" /></div>
          </div>
          <button type="submit" class="btn btn-primary btn-block">إضافة الصورة للمعرض</button>
        </form>

        <div class="admin-slides-list">
          <?php foreach ($slides as $s):
            $thumb = (strpos($s['image_path'], 'http') === 0) ? $s['image_path'] : '../' . $s['image_path'];
          ?>
            <div class="admin-slide-item">
              <img src="<?= htmlspecialchars($thumb) ?>" class="admin-slide-thumb" alt="" />
              <div style="flex:1;">
                <h4><?= htmlspecialchars($s['title']) ?></h4>
                <p style="font-size:0.84rem;"><?= htmlspecialchars($s['subtitle']) ?></p>
                <form method="POST" style="display:inline;">
                  <input type="hidden" name="action" value="toggle_slide" />
                  <input type="hidden" name="slide_id" value="<?= (int)$s['id'] ?>" />
                  <button type="submit" class="btn btn-outline btn-xs"><?= $s['is_active'] ? 'إخفاء' : 'تفعيل' ?></button>
                </form>
                <form method="POST" style="display:inline;" onsubmit="return confirm('حذف؟');">
                  <input type="hidden" name="action" value="delete_slide" />
                  <input type="hidden" name="slide_id" value="<?= (int)$s['id'] ?>" />
                  <button type="submit" class="text-btn" style="color:#dc2626;margin-right:0.5rem;">حذف</button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="admin-panel-card">
      <div class="card-header"><h3>المزادات المسجلة</h3></div>
      <div class="table-responsive">
        <table class="data-table">
          <thead><tr><th>الرمز</th><th>العنوان</th><th>السعر الحالي</th><th>المزايدات</th><th>المتصدر</th></tr></thead>
          <tbody>
            <?php foreach ($auctions as $a): ?>
              <tr>
                <td dir="ltr"><strong><?= htmlspecialchars($a['lot_code']) ?></strong></td>
                <td><?= htmlspecialchars($a['title']) ?></td>
                <td><?= number_format((float)$a['current_price'], 0) ?> ر.س</td>
                <td><?= (int)$a['bids_count'] ?></td>
                <td><?= htmlspecialchars($a['highest_bidder_name']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</body>
</html>
