<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'طرح معروض جديد للمزاد | دار المزاد';
require_once __DIR__ . '/includes/header.php';
?>

<main class="page-main">
  <div class="container" style="max-width:760px;">
    <div class="section-head">
      <div>
        <span class="section-kicker">إدراج معروض جديد</span>
        <h1>اطرح مقتنياتك في قاعة المزادات الحية</h1>
      </div>
    </div>

    <div class="studio-card">
      <form id="createAuctionForm">
        <div class="form-group">
          <label>عنوان المعروض <span class="req">*</span></label>
          <input type="text" name="title" required placeholder="مثال: ساعة جيب أثرية مطلية بالذهب 1920" />
        </div>
        <div class="form-row-2">
          <div class="form-group">
            <label>التصنيف</label>
            <select name="category">
              <option value="ساعات فاخرة">ساعات فاخرة</option>
              <option value="مقتنيات نادرة">مقتنيات نادرة</option>
              <option value="فنون ولوحات">فنون ولوحات</option>
              <option value="إلكترونيات مميزة">إلكترونيات مميزة</option>
            </select>
          </div>
          <div class="form-group">
            <label>مدة المزاد (بالساعات)</label>
            <select name="duration_hours">
              <option value="6">6 ساعات</option>
              <option value="12">12 ساعة</option>
              <option value="24" selected>24 ساعة</option>
              <option value="48">48 ساعة</option>
            </select>
          </div>
        </div>
        <div class="form-row-2">
          <div class="form-group">
            <label>سعر الافتتاح (ر.س) <span class="req">*</span></label>
            <input type="number" name="starting_price" required min="50" value="1000" />
          </div>
          <div class="form-group">
            <label>الحد الأدنى للزيادة (ر.س)</label>
            <input type="number" name="min_increment" required min="10" value="100" />
          </div>
        </div>
        <div class="form-group">
          <label>رابط صورة المعروض (URL) <span class="req">*</span></label>
          <input type="url" name="image_url" required value="https://images.unsplash.com/photo-1509048191080-d2984bad6ae5?auto=format&fit=crop&w=900&q=80" />
        </div>
        <div class="form-group">
          <label>وصف تفصيلي وحالة المعروض <span class="req">*</span></label>
          <textarea name="description" rows="4" required placeholder="اذكر الحالة الفنية، سنة الصنع، والملحقات المرفقة..."></textarea>
        </div>
        <button type="submit" class="btn btn-primary btn-block btn-lg">نشر المعروض في المزاد المباشر</button>
      </form>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
