<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>لوحة التحكم</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
  <div class="topbar">
    <div>
      <h2>لوحة التحكم</h2>
      <div>مرحبًا، <?php echo htmlspecialchars($_SESSION['user_name']); ?></div>
    </div>
    <div class="nav">
      <a class="small-btn" href="add_category.php">➕ إضافة فئة</a>
      <a class="small-btn" href="view_categories.php">📂 عرض الفئات</a>
      <a class="small-btn" href="add_news.php">📰 إضافة خبر</a>
      <a class="small-btn" href="view_news.php">📄 عرض الأخبار</a>
      <a class="small-btn" href="deleted_news.php">🗑️ الأخبار المحذوفة</a>
      <a class="small-btn gray" href="logout.php">تسجيل خروج</a>
    </div>
  </div>

  <p class="notice">من هنا تقدر تضيف فئات، تضيف أخبار، تعدل أو تحذف (حذف ناعم) وتسترجع الأخبار المحذوفة.</p>

  <h3>ملخص</h3>
  <?php
    $c1 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM categories"))['cnt'];
    $c2 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM news WHERE deleted=0"))['cnt'];
    $c3 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM news WHERE deleted=1"))['cnt'];
  ?>
  <ul>
    <li>عدد الفئات: <?php echo $c1; ?></li>
    <li>الأخبار النشطة: <?php echo $c2; ?></li>
    <li>الأخبار المحذوفة: <?php echo $c3; ?></li>
  </ul>
</div>
</body>
</html>