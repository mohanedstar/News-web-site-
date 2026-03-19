<?php
session_start();
require 'php/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "❌ معرف المقال غير صحيح.";
    exit;
}

$article_id = (int) $_GET['id'];

// جلب المقال
$sql = "SELECT a.title, a.content, a.image_url, a.published_date, u.username AS author, c.category_name
        FROM articles a
        LEFT JOIN users u ON a.author_id = u.user_id
        LEFT JOIN categories c ON a.category_id = c.category_id
        WHERE a.article_id = $article_id";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) !== 1) {
    echo "❌ المقال غير موجود.";
    exit;
}

$article = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title><?php echo htmlspecialchars($article['title']); ?></title>
  <link rel="stylesheet" href="css/styles.css?v=<?php echo time(); ?>">
  <script defer src="js/main.js"></script>
</head>
<body>
<header>
<div class="did">
    <?php if (isset($_SESSION['user_id'])): ?>👋 مرحبًا، <?php echo $_SESSION['username']; ?> 
      
      <a id="logout-a" href="php/logout.php" >🚪 تسجيل الخروج</a>
    <?php else: ?>
      <a href="php/login.php">🔑 تسجيل الدخول</a> 
      <a href="php/register.php"  >📝 إنشاء حساب</a>
    <?php endif; ?>
  </div>
  <div class="logo">
  <img src="images/OIF (2).jpg" alt="شعار" style="width:6%; border-radius:20px 0px">
    <h1>شبكة الأخبار العالمية</h1>
  </div>
  <nav>
    <ul>
      <li><a href="index.php">الرئيسية</a></li>
      <li><a href="php/category.php?category=سياسة">سياسة</a></li>
    <li><a href="php/category.php?category=رياضة">رياضة</a></li>
    <li><a href="php/category.php?category=تكنولوجيا">تكنولوجيا</a></li>
    <li><a href="php/category.php?category=ترفيه">ترفيه</a></li>
    </ul>
  </nav>

  
  <form action="php/search.php" method="get">
    <input type="text" name="query" placeholder="ابحث عن خبر..." required>
    <button type="submit">بحث</button>
  </form>
</header>

<main style="max-width: 800px; margin: auto; padding: 20px;">
  <article class="news-card"> 
    <?php if (!empty($article['image_url'])): ?>
      <img src="<?php echo $article['image_url']; ?>" alt="صورة الخبر">
    <?php endif; ?>
    <h2><?php echo htmlspecialchars($article['title']); ?></h2>
   
   
   
    <p style="margin-top: 20px;"><?php echo nl2br($article['content']); ?></p> <br>
     <small>
      الكاتب: <?php echo $article['author'] ?? 'غير معروف'; ?> |
      القسم: <?php echo $article['category_name'] ?? 'غير محدد'; ?> |
      التاريخ: <?php echo $article['published_date']; ?>
    </small>
  </article>

  <!-- التعليقات -->
    <section class="comments-section">
    <h3>💬 التعليقات</h3>

    <?php if (isset($_SESSION['user_id'])): ?>
      <form method="post" action="php/add_comment.php">
        <input type="hidden" name="article_id" value="<?php echo $article_id; ?>">
        <textarea name="comment_text" rows="4" placeholder="اكتب تعليقك هنا..." required></textarea><br>
        <button type="submit">إرسال</button>
      </form>
    <?php else: ?>
      <p>🔐 قم <a href="php/login.php">بتسجيل الدخول</a> لكتابة تعليق.</p>

    <?php endif; ?>

    <hr>

    <?php
    $comment_sql = "SELECT c.comment_text, c.timestamp, u.username
                    FROM comments c
                    JOIN users u ON c.user_id = u.user_id
                    WHERE c.article_id = $article_id
                    ORDER BY c.timestamp DESC";

    $comments = mysqli_query($conn, $comment_sql);

    if (mysqli_num_rows($comments) > 0):
      while ($c = mysqli_fetch_assoc($comments)): ?>
        <div class="comment" >
          <strong><?php echo $c['username']; ?></strong>
          <small style="color:#888;"> (<?php echo $c['timestamp']; ?>)</small>
          <p><?php echo htmlspecialchars($c['comment_text']); ?></p>
        </div>
      <?php endwhile;
    else:
      echo "<p>لا توجد تعليقات بعد.</p>";
    endif;
    ?>
  </section>
</main>
</body>
</html>
