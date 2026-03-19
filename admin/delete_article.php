<?php
session_start();
require '../php/db.php';

// تحقق من صلاحية المستخدم
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "غير مصرح لك بالحذف.";
    exit;
}

// تحقق من وجود المعرّف وصحته
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "طلب غير صالح.";
    exit;
}

$article_id = (int) $_GET['id'];

// حذف المقال
$sql = "DELETE FROM articles WHERE article_id = $article_id";
if (mysqli_query($conn, $sql)) {
    header("Location: dashboard.php");
    exit;
} else {
    echo "فشل الحذف: " . mysqli_error($conn);
}
?>
