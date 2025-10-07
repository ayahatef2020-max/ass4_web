<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$res = mysqli_query($conn, "SELECT n.*, c.category_name, u.name as author FROM news n LEFT JOIN categories c ON n.category_id=c.id LEFT JOIN users u ON n.user_id=u.id WHERE n.deleted=1 ORDER BY n.id DESC");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>المحذوفات</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
  <h2>الأخبار المحذوفة</h2>
  <table class="table">
    <thead><tr><th>ID</th><th>العنوان</th><th>الفئة</th><th>الصورة</th><th>المُدخل</th><th>العمليات</th></tr></thead>
    <tbody>
    <?php while($row = mysqli_fetch_assoc($res)): ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['title']); ?></td>
        <td><?php echo htmlspecialchars($row['category_name']); ?></td>
        <td><?php echo $row['image'] ? '<img class="thumb" src="uploads/'.$row['image'].'">' : '-'; ?></td>
        <td><?php echo htmlspecialchars($row['author']); ?></td>
        <td>
          <a class="small-btn" href="restore_news.php?id=<?php echo $row['id']; ?>">استرجاع</a>
          <a class="small-btn red" href="restore_news.php?permanent=1&id=<?php echo $row['id']; ?>" onclick="return confirm('حذف نهائي؟ لا يمكن التراجع')">حذف نهائي</a>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
  <p><a href="dashboard.php">رجوع</a></p>
</div>
</body>
</html>