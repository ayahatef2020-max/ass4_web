<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cat = mysqli_real_escape_string($conn, trim($_POST['category_name']));
    if ($cat == "") $error = "ادخل اسم الفئة";
    else {
        mysqli_query($conn, "INSERT INTO categories (category_name) VALUES ('$cat')");
        echo "<script>alert('تم إضافة الفئة'); location.href='view_categories.php';</script>"; exit;
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>إضافة فئة</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
  <h2>إضافة فئة جديدة</h2>
  <?php if (!empty($error)) echo "<div class='notice'>$error</div>"; ?>
  <form method="POST">
    اسم الفئة: <input type="text" name="category_name" required>
    <button type="submit">إضافة</button>
  </form>
  <p><a href="dashboard.php">رجوع للوحة التحكم</a></p>
</div>
</body>
</html>