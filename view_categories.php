<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$cats = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>عرض الفئات</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
  <h2>قائمة الفئات</h2>
  <a class="small-btn" href="add_category.php">➕ إضافة فئة</a>
  <table class="table">
    <thead><tr><th>ID</th><th>اسم الفئة</th></tr></thead>
    <tbody>
    <?php while($r = mysqli_fetch_assoc($cats)): ?>
      <tr>
        <td><?php echo $r['id']; ?></td>
        <td><?php echo htmlspecialchars($r['category_name']); ?></td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
  <p><a href="dashboard.php">رجوع</a></p>
</div>
</body>
</html>