<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$cats = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
    $category_id = (int)$_POST['category_id'];
    $details = mysqli_real_escape_string($conn, trim($_POST['details']));
    $user_id = (int)$_SESSION['user_id'];

    // Handle image upload
    $imageName = null;
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = time() . "_" . rand(100,999) . "." . $ext;
        $targetFile = $targetDir . $imageName;
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $error = "فشل رفع الصورة";
        }
    }

    if (empty($title)) $error = "ادخل عنوان الخبر";
    else {
        $title_q = mysqli_real_escape_string($conn, $title);
        $details_q = mysqli_real_escape_string($conn, $details);
        $img_sql = $imageName ? "'$imageName'" : "NULL";
        mysqli_query($conn, "INSERT INTO news (title, category_id, details, image, user_id) VALUES ('$title_q',$category_id,'$details_q',$img_sql,$user_id)");
        echo "<script>alert('تم إضافة الخبر'); location.href='view_news.php';</script>"; exit;
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>إضافة خبر</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
  <h2>إضافة خبر</h2>
  <?php if (!empty($error)) echo "<div class='notice'>$error</div>"; ?>
  <form method="POST" enctype="multipart/form-data">
    العنوان: <input type="text" name="title" required>
    الفئة:
    <select name="category_id">
      <option value="NULL">-- اختر فئة --</option>
      <?php while($c = mysqli_fetch_assoc($cats)): ?>
        <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['category_name']); ?></option>
      <?php endwhile; ?>
    </select>
    تفاصيل الخبر: <textarea name="details" rows="6"></textarea>
    صورة الخبر: <input type="file" name="image" accept="image/*">
    <button type="submit">إضافة</button>
  </form>
  <p><a href="dashboard.php">رجوع</a> | <a href="view_news.php">عرض الأخبار</a></p>
</div>
</body>
</html>