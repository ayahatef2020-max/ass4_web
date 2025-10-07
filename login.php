<?php
// login.php
include 'db.php';
session_start();
if (isset($_SESSION['user_id'])) header("Location: dashboard.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' LIMIT 1");
    if ($user = mysqli_fetch_assoc($res)) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: dashboard.php");
            exit;
        } else $error = "كلمة المرور خاطئة";
    } else $error = "البريد غير موجود";
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>تسجيل الدخول</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
  <h2>تسجيل الدخول</h2>
  <?php if (!empty($error)) echo "<div class='notice'>$error</div>"; ?>
  <form method="POST">
    البريد الإلكتروني:<input type="email" name="email" required>
    كلمة المرور:<input type="password" name="password" required>
    <button type="submit">دخول</button>
  </form>
  <p>ما عندك حساب؟ <a href="register.php">سجل هنا</a></p>
</div>
</body>
</html>