<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'دار المزاد | منصة المزادات الرقمية المباشرة';
$heroBadge = getSetting($pdo, 'hero_badge', 'مزادات حية وموثقة — تحديث لحظي للعروض والعد التنازلي');
$sliderInterval = (int)getSetting($pdo, 'slider_interval_ms', '4000');

$slides = $pdo->query("SELECT * FROM hero_slides WHERE is_active = 1 ORDER BY sort_order ASC, id DESC")->fetchAll();
$liveAuctions = $pdo->query("SELECT * FROM auctions WHERE status = 'live' ORDER BY id ASC LIMIT 4")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<!-- Split Luxury Auction Showcase with 5-Slide Interactive Filmstrip -->
<section class="auction-hero-section" id="intro-slider" data-interval="<?= $sliderInterval ?>">
  <div class="container">
    <div class="hero-split-showcase">
      <!-- Right Column: Editorial Headline & Filmstrip Thumbnails -->
      <div class="hero-editorial-side">
        <div class="eyebrow">
          <span class="live-pulse"></span>
          <?= htmlspecialchars($heroBadge) ?>
        </div>

        <div id="heroActiveCopy">
          <?php $firstSlide = $slides[0] ?? ['title' => 'مزادات رقمية مباشرة', 'subtitle' => '', 'button_text' => 'تصفح المزادات', 'button_link' => 'auctions.php']; ?>
          <h1 id="heroSlideTitle"><?= htmlspecialchars($firstSlide['title']) ?></h1>
          <p id="heroSlideSubtitle" class="hero-lead"><?= htmlspecialchars($firstSlide['subtitle']) ?></p>
          <div class="slide-actions">
            <a href="<?= htmlspecialchars($firstSlide['button_link']) ?>" id="heroSlideBtn" class="btn btn-primary btn-lg">
              <?= htmlspecialchars($firstSlide['button_text']) ?>
            </a>
            <a href="login.php?demo=1" class="btn btn-demo btn-lg">تجربة المزايدة (Demo)</a>
          </div>
        </div>

        <!-- 5 Interactive Image Thumbnails Strip -->
        <div class="filmstrip-box">
          <div class="filmstrip-head">
            <span>معرض المزادات المميزة (<?= count($slides) ?> صور)</span>
            <div class="slider-controls-top">
              <button type="button" class="slider-arrow" id="prevSlideBtn" aria-label="السابق">→</button>
              <button type="button" class="slider-arrow" id="nextSlideBtn" aria-label="التالي">←</button>
            </div>
          </div>
          <div class="filmstrip-thumbs" id="filmstripThumbs">
            <?php foreach ($slides as $idx => $sl): ?>
              <button type="button"
                      class="thumb-item <?= $idx === 0 ? 'active' : '' ?>"
                      data-slide="<?= $idx ?>"
                      data-title="<?= htmlspecialchars($sl['title']) ?>"
                      data-subtitle="<?= htmlspecialchars($sl['subtitle']) ?>"
                      data-btn-text="<?= htmlspecialchars($sl['button_text']) ?>"
                      data-btn-link="<?= htmlspecialchars($sl['button_link']) ?>">
                <img src="<?= htmlspecialchars($sl['image_path']) ?>" alt="" />
              </button>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- Left Column: Full-Bleed Animated Frame -->
      <div class="hero-visual-frame" id="heroCarousel">
        <?php foreach ($slides as $idx => $slide): ?>
          <div class="carousel-slide <?= $idx === 0 ? 'active' : '' ?>" data-index="<?= $idx ?>">
            <img src="<?= htmlspecialchars($slide['image_path']) ?>" alt="<?= htmlspecialchars($slide['title']) ?>" class="slide-bg-image" />
            <div class="frame-caption-badge">
              <span>معروض مميز 0<?= $idx + 1 ?></span>
              <strong>مفتوح للمزايدة</strong>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- Live Auctions Grid -->
<section class="capabilities-section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="section-kicker">قاعة المزايدة المباشرة</span>
        <h2>مزادات جارية الآن — زايد قبل انتهاء الوقت</h2>
      </div>
      <a href="auctions.php" class="btn btn-outline">عرض جميع المزادات ←</a>
    </div>

    <div class="auctions-grid">
      <?php foreach ($liveAuctions as $auc): ?>
        <article class="auction-card">
          <div class="auction-img-box">
            <img src="<?= htmlspecialchars($auc['image_url']) ?>" alt="<?= htmlspecialchars($auc['title']) ?>" />
            <span class="lot-badge" dir="ltr"><?= htmlspecialchars($auc['lot_code']) ?></span>
            <div class="countdown-pill" data-ends-at="<?= htmlspecialchars($auc['ends_at']) ?>">
              جاري الحساب...
            </div>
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
                <small>عدد المزايدات</small>
                <span class="bids-pill"><?= (int)$auc['bids_count'] ?> مزايدة</span>
              </div>
            </div>
            <div class="leader-row">
              <span>المتصدر:</span>
              <strong><?= htmlspecialchars($auc['highest_bidder_name']) ?></strong>
            </div>
            <a href="lot.php?id=<?= (int)$auc['id'] ?>" class="btn btn-primary btn-block">
              ادخل قاعة المزايدة
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
