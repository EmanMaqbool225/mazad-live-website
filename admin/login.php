<?php
require_once __DIR__ . '/../config/db.php';

if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT id, full_name, password_hash FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        $_SESSION['admin_id'] = (int)$admin['id'];
        $_SESSION['admin_name'] = $admin['full_name'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'اسم المستخدم أو كلمة المرور غير صحيحة.';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>إدارة دار المزاد</title>
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;600;700&family=Tajawal:wght@700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body class="admin-auth-body">
  <div class="admin-login-card">
    <div class="brand-mark" style="margin: 0 auto 1rem;">إدارة</div>
    <h2>بوابة الإدارة الخاصة</h2>
    <p class="text-muted">التحكم في صور المعرض الترحيبي وإدارة المزادات</p>
    <?php if ($error): ?><div class="alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST">
      <div class="form-group"><label>اسم المستخدم</label><input type="text" name="username" value="admin" required /></div>
      <div class="form-group"><label>كلمة المرور</label><input type="password" name="password" value="admin123" required /></div>
      <button type="submit" class="btn btn-primary btn-block btn-lg">دخول لوحة الإدارة</button>
    </form>
    <div class="login-hint">بيانات الدخول: <strong>admin</strong> / <strong>admin123</strong></div>
    <a href="../index.php" class="back-home-link">← العودة إلى الموقع</a>
  </div>
</body>
</html>
