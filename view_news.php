<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$q = "SELECT n.*, c.category_name, u.name as author FROM news n
      LEFT JOIN categories c ON n.category_id = c.id
      LEFT JOIN users u ON n.user_id = u.id
      WHERE n.deleted=0
      ORDER BY n.id DESC";
$res = mysqli_query($conn, $q);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>عرض الأخبار</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
  <h2>الأخبار</h2>
  <a class="small-btn" href="add_news.php">➕ إضافة خبر</a>
  <table class="table">
    <thead><tr><th>ID</th><th>العنوان</th><th>الفئة</th><th>المقتطف</th><th>الصورة</th><th>المُدخل</th><th>العمليات</th></tr></thead>
    <tbody>
    <?php while($row = mysqli_fetch_assoc($res)): ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['title']); ?></td>
        <td><?php echo htmlspecialchars($row['category_name']); ?></td>
        <td><?php echo nl2br(htmlspecialchars(mb_substr($row['details'],0,100))); ?>...</td>
        <td>
          <?php if ($row['image']): ?>
            <img class="thumb" src="uploads/<?php echo $row['image']; ?>" alt="">
          <?php else: echo "-"; endif; ?>
        </td>
        <td><?php echo htmlspecialchars($row['author']); ?></td>
        <td>
          <a class="small-btn" href="edit_news.php?id=<?php echo $row['id']; ?>">تعديل</a>
          <a class="small-btn red" href="delete_news.php?id=<?php echo $row['id']; ?>" onclick="return confirm('هل تريد حذف الخبر (حذف ناعم)؟')">حذف</a>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
  <p><a href="dashboard.php">رجوع</a> | <a href="deleted_news.php">عرض المحذوفات</a></p>
</div>
</body>
</html>