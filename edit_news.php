<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: view_news.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
    $category_id = (int)$_POST['category_id'];
    $details = mysqli_real_escape_string($conn, trim($_POST['details']));

    // image
    $imageName = null;
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = time() . "_" . rand(100,999) . "." . $ext;
        $targetFile = $targetDir . $imageName;
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $error = "فشل رفع الصورة";
        } else {
            // حذف الصورة القديمة إذا كانت موجودة
            $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM news WHERE id=$id"))['image'];
            if ($old && file_exists("uploads/".$old)) @unlink("uploads/".$old);
        }
    }

    if (empty($title)) $error = "ادخل عنوان";
    else {
        $img_sql = $imageName ? "image='".mysqli_real_escape_string($conn,$imageName)."'," : "";
        mysqli_query($conn, "UPDATE news SET title='".mysqli_real_escape_string($conn,$title)."', category_id=$category_id, details='".mysqli_real_escape_string($conn,$details)."', $img_sql updated_at=NOW() WHERE id=$id");
        echo "<script>alert('تم التعديل'); location.href='view_news.php';</script>"; exit;
    }
}

$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM news WHERE id=$id LIMIT 1"));
$cats = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>تعديل خبر</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
  <h2>تعديل الخبر</h2>
  <?php if (!empty($error)) echo "<div class='notice'>$error</div>"; ?>
  <form method="POST" enctype="multipart/form-data">
    العنوان: <input type="text" name="title" value="<?php echo htmlspecialchars($row['title']); ?>" required>
    الفئة:
    <select name="category_id">
      <option value="NULL">-- اختر فئة --</option>
      <?php while($c = mysqli_fetch_assoc($cats)): ?>
        <option value="<?php echo $c['id']; ?>" <?php if($c['id']==$row['category_id']) echo 'selected'; ?>><?php echo htmlspecialchars($c['category_name']); ?></option>
      <?php endwhile; ?>
    </select>
    تفاصيل: <textarea name="details" rows="6"><?php echo htmlspecialchars($row['details']); ?></textarea>
    الصورة الحالية:
    <?php if ($row['image']): ?>
      <div><img class="thumb" src="uploads/<?php echo $row['image']; ?>" alt=""></div>
    <?php else: echo "<div>- لا توجد صورة</div>"; endif; ?>
    رشح صورة جديدة: <input type="file" name="image" accept="image/*">
    <button type="submit">حفظ التعديلات</button>
  </form>
  <p><a href="view_news.php">رجوع</a></p>
</div>
</body>
</html>