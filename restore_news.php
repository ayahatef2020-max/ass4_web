<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$id = (int)($_GET['id'] ?? 0);
$permanent = isset($_GET['permanent']) ? 1 : 0;

if ($id > 0) {
    if ($permanent) {
        // حذف سجل نهائي + حذف ملف الصورة إن وجد
        $img = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM news WHERE id=$id"))['image'];
        if ($img && file_exists("uploads/".$img)) @unlink("uploads/".$img);
        mysqli_query($conn, "DELETE FROM news WHERE id=$id");
    } else {
        // استرجاع
        mysqli_query($conn, "UPDATE news SET deleted=0 WHERE id=$id");
    }
}
header("Location: deleted_news.php");
exit;