<?php
session_start();
require '../php/db.php';

// تحقق من صلاحية المسؤول
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "غير مصرح لك بالدخول.";
    exit;
}

// جلب المقالات
$sql = "SELECT a.article_id, a.title, c.category_name, a.published_date
        FROM articles a
        LEFT JOIN categories c ON a.category_id = c.category_id
        ORDER BY a.article_id DESC";
$result = mysqli_query($conn, $sql);


// إحصائيات
$stats = [];

// عدد المقالات
$res = mysqli_query($conn, "SELECT COUNT(*) AS total_articles FROM articles");
$stats['articles'] = mysqli_fetch_assoc($res)['total_articles'];

// عدد المستخدمين
$res = mysqli_query($conn, "SELECT COUNT(*) AS total_users FROM users");
$stats['users'] = mysqli_fetch_assoc($res)['total_users'];

// عدد التعليقات
$res = mysqli_query($conn, "SELECT COUNT(*) AS total_comments FROM comments");
$stats['comments'] = mysqli_fetch_assoc($res)['total_comments'];

// عدد التعليقات الجديدة
$res = mysqli_query($conn, "SELECT COUNT(*) AS new_comments FROM comments WHERE is_read = 0");
$stats['new_comments'] = mysqli_fetch_assoc($res)['new_comments'];

?>


<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>لوحة التحكم</title><?php
$notif_sql = "SELECT COUNT(*) AS new_comments FROM comments WHERE is_read = 0";
$notif_result = mysqli_query($conn, $notif_sql);
$notif = mysqli_fetch_assoc($notif_result);
$new_comments = $notif['new_comments'];
?>

  <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
  <header><h1>لوحة تحكم المسؤول</h1>
  <div style="margin-top: 10px;
    height:fit-content;
    width:fit-content;
    padding:4px;">
    <?php if (isset($_SESSION['user_id'])): ?>👋 مرحبًا، <?php echo $_SESSION['username']; ?> 
      <a href="../php/logout.php" style="color:red">🚪 تسجيل الخروج</a>
    <?php else: ?>
      <a href="php/login.php" style="color:green">🔑 تسجيل الدخول</a> 
      <a href="php/register.php"style="color:green">📝 إنشاء حساب</a>
    <?php endif; ?>
    </div></header>
  
  <section class="dashboard-stats">
  <div class="stat-card">
    <h3>📄 المقالات</h3>
    <p><?php echo $stats['articles']; ?></p>
  </div>
  <div class="stat-card">
    <h3><a href="users.php" >👥 المستخدمون</a></h3>
    <p><?php echo $stats['users']; ?></p>
  </div>
  <div class="stat-card">
    <h3><a href="comments.php" >💬 التعليقات</a></h3>
    <p><?php echo $stats['comments']; ?></p>
  </div>
  <div class="stat-card">
    <h3>🔔 تعليقات جديدة</h3>
    <p><?php echo $stats['new_comments']; ?></p>
  </div>
</section>

  <?php if ($new_comments > 0): ?>
  <div style="color:red; font-weight:bold;">
    🔔 لديك <?php echo $new_comments; ?> تعليق جديد بانتظار المراجعة.
    <a href="comments.php">عرض التعليقات</a>
  </div>
<?php endif; ?>

  <main>
    <a href="add_article.php" class="add-btn">➕ إضافة مقال جديد</a>
    <a href="edit_article.php?id=3">📝 تعديل</a> |
<a href="delete_article.php?id=3" onclick="return confirm('هل أنت متأكد؟')">❌ حذف</a>

    <table border="1" width="100%" cellpadding="10">
      <thead>
        <tr>
          <th>العنوان</th>
          <th>القسم</th>
          <th>تاريخ النشر</th>
          <th>الإجراءات</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><?php echo $row['category_name'] ?? 'غير معروف'; ?></td>
            <td><?php echo $row['published_date']; ?></td>
            <td>
              <a href="edit_article.php?id=<?php echo $row['article_id']; ?>">📝 تعديل</a> |
              <a href="delete_article.php?id=<?php echo $row['article_id']; ?>" onclick="return confirm('هل أنت متأكد؟')">❌ حذف</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </main>
</body>
</html>
