<?php
// register.php
include 'db.php';
session_start();
if (isset($_SESSION['user_id'])) header("Location: dashboard.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];

    if ($name == "" || $email == "" || $password == "") {
        $error = "املأ كل الحقول";
    } else {
        // تحقق إن الإيميل مش مستخدم
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email' LIMIT 1");
        if (mysqli_num_rows($check) > 0) {
            $error = "هذا البريد مستخدم من قبل";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            mysqli_query($conn, "INSERT INTO users (name,email,password) VALUES ('$name','$email','$hash')");
            echo "<script>alert('تم إنشاء الحساب بنجاح'); location.href='login.php';</script>";
            exit;
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>تسجيل</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
  <h2>إنشاء حساب جديد</h2>
  <?php if (!empty($error)) echo "<div class='notice'>$error</div>"; ?>
  <form method="POST">
    الاسم:<input type="text" name="name" required>
    البريد الإلكتروني:<input type="email" name="email" required>
    كلمة المرور:<input type="password" name="password" required>
    <button type="submit">تسجيل</button>
  </form>
  <p>لديك حساب؟ <a href="login.php">سجل الدخول هنا</a></p>
</div>
</body>
</html>