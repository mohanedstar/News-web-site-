<?php
// إعدادات الاتصال بقاعدة البيانات
$host = 'localhost';
$user = 'root';
$pass = ''; // كلمة المرور الافتراضية في XAMPP فارغة
$db   = 'news_db';

// إنشاء الاتصال
$conn = mysqli_connect($host, $user, $pass, $db);

// التحقق من الاتصال
if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}
?>
