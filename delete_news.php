<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    mysqli_query($conn, "UPDATE news SET deleted=1 WHERE id=$id");
}
header("Location: view_news.php");
exit;