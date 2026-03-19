<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];

    $query = "SELECT user_id, username, password, role FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
              header("Location: ../admin/dashboard.php");
          } else {
              header("Location: ../index.php");
          }
          
            exit;

        } else {
            echo "❌ كلمة المرور غير صحيحة.";
        }
    } else {
        echo "❌ البريد الإلكتروني غير مسجل.";
    }
}
?>

<!-- نموذج تسجيل الدخول -->
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تسجيل الدخول</title>
  <link rel="stylesheet" href="../css/styles.css">
</head>
<body style="background-color:antiquewhite;">
<main style="max-width: 400px; margin: 50px auto;">
  <h2 id="sing">🔐 تسجيل الدخول</h2>
  <form id="sing" method="post">
    <input type="email" name="email" placeholder="البريد الإلكتروني" required><br><br>
    <input type="password" name="password" placeholder="كلمة المرور" required><br><br>
    <button type="submit">دخول</button>
  </form>
</main>
</body>
</html>
