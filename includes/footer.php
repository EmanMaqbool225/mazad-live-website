  <footer class="site-footer">
    <div class="container footer-inner">
      <div class="footer-brand">
        <span class="brand-name">دار المزاد<small>Live Auction Marketplace</small></span>
        <p>منصة المزادات الرقمية المباشرة للمقتنيات النادرة، الساعات الفاخرة، الأعمال الفنية، والأجهزة المميزة.</p>
      </div>
      <div class="footer-links">
        <div>
          <h4>قاعات المزاد</h4>
          <a href="auctions.php">جميع المزادات النشطة</a>
          <a href="create-auction.php">إضافة معروض جديد للمزاد</a>
          <a href="my-bids.php">سجل مزايداتي</a>
        </div>
        <div>
          <h4>الحساب والتجربة</h4>
          <a href="login.php?demo=1">دخول سريع بحساب مزايد (Demo)</a>
          <a href="login.php">إنشاء حساب مزايد جديد</a>
        </div>
      </div>
    </div>
    <div class="container footer-bottom">
      <p>© 2026 <?= htmlspecialchars($siteName) ?>. جميع الحقوق محفوظة.</p>
    </div>
  </footer>

  <div class="toast" id="toastNotification" role="status" aria-live="polite"></div>
  <script src="assets/js/app.js"></script>
</body>
</html>
