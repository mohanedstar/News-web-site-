<?php
require 'db.php';

if (!isset($_GET['query']) || empty(trim($_GET['query']))) {
    echo "<p>لم يتم إدخال كلمة للبحث.</p>";
    exit;
}

$search = mysqli_real_escape_string($conn, trim($_GET['query']));

$query = "SELECT article_id, title, content, image_url, published_date 
          FROM articles 
          WHERE title LIKE '%$search%' OR content LIKE '%$search%' 
          ORDER BY published_date DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>نتائج البحث - <?php echo htmlspecialchars($search); ?></title>
  <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
<header>
  <h1>نتائج البحث عن: "<?php echo htmlspecialchars($search); ?>"</h1>
</header>
<main>
  <section class="latest-news">
    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $summary = mb_substr(strip_tags($row['content']), 0, 120) . '...';

            echo "
            <article class='news-card'>
              <img src='../{$row['image_url']}' alt='صورة'>
              <h3><a href='../article.php?id={$row['article_id']}'>" . htmlspecialchars($row['title']) . "</a></h3>
              <p>$summary</p>
              <small>{$row['published_date']}</small>
            </article>
            ";
        }
    } else {
        echo "<p>لا توجد نتائج مطابقة.</p>";
    }
    ?>
  </section>
</main>
</body>
</html>
