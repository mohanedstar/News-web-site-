<?php
session_start();
require '../php/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "غير مصرح لك.";
    exit;
}

// تعليم كل التعليقات كمقروءة
mysqli_query($conn, "UPDATE comments SET is_read = 1 WHERE is_read = 0");

// جلب التعليقات
$sql = "SELECT c.comment_text, c.timestamp, a.title, u.username
        FROM comments c
        JOIN articles a ON c.article_id = a.article_id
        JOIN users u ON c.user_id = u.user_id
        ORDER BY c.timestamp DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>كل التعليقات</title>
  <link rel="stylesheet" href="../css/styles.css">
</head>
<body>

<header><h1>💬 التعليقات الواردة</h1><a href="dashboard.php" style="color:green">↩ العودة للوحة التحكم</a></header>

<main>
  <?php while ($c = mysqli_fetch_assoc($result)): ?>
    <div class="comment">
      <p><strong><?php echo $c['username']; ?></strong> علّق على "<em><?php echo $c['title']; ?></em>"</p>
      <p><?php echo htmlspecialchars($c['comment_text']); ?></p>
      <small><?php echo $c['timestamp']; ?></small>
      <hr>
    </div>
  <?php endwhile; ?>
</main>

</body>
</html>
