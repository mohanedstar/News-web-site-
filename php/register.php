<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];

    if (empty($username) || empty($email) || empty($password)) {
        echo "يرجى ملء جميع الحقول.";
        exit;
    }

    // تشفير كلمة المرور
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // إدخال البيانات
    $query = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed_password')";
    if (mysqli_query($conn, $query)) {
        echo "✅ تم إنشاء الحساب بنجاح. <a href='login.php'>تسجيل الدخول</a>";
    } else {
        echo "❌ خطأ أثناء التسجيل: " . mysqli_error($conn);
    }
}
?>

<!-- نموذج التسجيل -->
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تسجيل حساب جديد</title>
  <link rel="stylesheet" href="../css/styles.css">
</head>
<body >
<main style="max-width: 400px; margin: 50px auto;">
  <h2 id="sing">📋 تسجيل مستخدم جديد</h2>
  <form id="sing" method="post">
    <input type="text" name="username" placeholder="اسم المستخدم" required><br><br>
    <input type="email" name="email" placeholder="البريد الإلكتروني" required><br><br>
    <input type="password" name="password" placeholder="كلمة المرور" required><br><br>
    <button type="submit">إنشاء حساب</button>
  </form>
</main>
</body>
</html>
