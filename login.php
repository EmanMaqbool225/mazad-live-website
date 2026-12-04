<?php
require_once __DIR__ . '/config/db.php';

if (isset($_GET['demo']) && $_GET['demo'] == '1') {
    $stmt = $pdo->prepare("SELECT id, full_name FROM users WHERE email = ?");
    $stmt->execute(['bidder@mazad.io']);
    $u = $stmt->fetch();
    if ($u) {
        $_SESSION['user_id'] = (int)$u['id'];
        $_SESSION['user_name'] = $u['full_name'];
        header('Location: auctions.php');
        exit;
    }
}

$pageTitle = 'تسجيل الدخول أو الدخول التجريبي | دار المزاد';
require_once __DIR__ . '/includes/header.php';
?>

<main class="page-main" style="display:grid; place-items:center;">
  <div class="auth-box-card">
    <div style="text-align:center; margin-bottom:1.5rem;">
      <h2>بوابة المزايدين</h2>
      <p class="text-muted">ادخل بضغطة زر بحساب مزايد تجريبي مشحون برصيد 85,000 ر.س</p>
      <a href="login.php?demo=1" class="btn btn-demo btn-block btn-lg" style="margin-top:0.75rem;">
        ⚡ دخول سريع بحساب مزايد تجريبي (Demo Bidder)
      </a>
    </div>

    <div class="divider-text"><span>أو عبر البريد الإلكتروني</span></div>

    <div class="modal-tabs">
      <button type="button" class="tab-btn active" data-auth-tab="login">تسجيل الدخول</button>
      <button type="button" class="tab-btn" data-auth-tab="register">حساب جديد</button>
    </div>

    <form id="userLoginForm">
      <div class="form-group"><label>البريد الإلكتروني</label><input type="email" name="email" value="bidder@mazad.io" required /></div>
      <div class="form-group"><label>كلمة المرور</label><input type="password" name="password" value="demo1234" required /></div>
      <button type="submit" class="btn btn-primary btn-block btn-lg">دخول</button>
    </form>

    <form id="userRegisterForm" hidden>
      <div class="form-group"><label>الاسم الكامل</label><input type="text" name="full_name" required /></div>
      <div class="form-group"><label>البريد الإلكتروني</label><input type="email" name="email" required /></div>
      <div class="form-group"><label>كلمة المرور</label><input type="password" name="password" required minlength="6" /></div>
      <button type="submit" class="btn btn-primary btn-block btn-lg">إنشاء الحساب</button>
    </form>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
