<?php
require 'db.php';
session_start(); 
$category = mysqli_real_escape_string($conn, $_GET['category'] ?? '');

if (!$category) {
    echo "لم يتم تحديد قسم.";
    exit;
}

$query = "SELECT a.article_id, a.title, a.content, a.published_date
          FROM articles a
          JOIN categories c ON a.category_id = c.category_id
          WHERE c.category_name = '$category'
          ORDER BY a.published_date DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>مقالات - <?php echo htmlspecialchars($category); ?></title>
  <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
  <h2>📰 مقالات قسم: <?= htmlspecialchars($category) ?></h2>

  <?php while ($row = mysqli_fetch_assoc($result)): ?>
    <div class="news-card">
    <h3>
    <a href="../article.php?id=<?= $row['article_id'] ?>">
          <?= htmlspecialchars($row['title']) ?>
        </a>
      </h3>
      <p><?= htmlspecialchars(mb_substr($row['content'], 0, 100)) . '...' ?></p>
      <p><small>🕒 <?= htmlspecialchars($row['published_date']) ?></small></p>
    </div>
  <?php endwhile; ?>
</body>

</html>
