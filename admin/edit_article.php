<?php
session_start();
require '../php/db.php';

// تحقق من صلاحية المسؤول
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "غير مصرح لك بالدخول.";
    exit;
}

// تحقق من وجود المعرّف
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "معرّف غير صالح.";
    exit;
}

$article_id = (int) $_GET['id'];

// عند تعديل المقال
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title     = mysqli_real_escape_string($conn, $_POST['title']);
    $content   = mysqli_real_escape_string($conn, $_POST['content']);
    $category  = (int) $_POST['category_id'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $target_dir = '../images/';
        $image_name = time() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
    
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_url = 'images/' . $image_name;
            $sql = "UPDATE articles SET 
                        title = '$title',
                        content = '$content',
                        category_id = $category,
                        image_url = '$image_url'
                    WHERE article_id = $article_id";
        } else {
            echo "فشل رفع الصورة.";
        }
    } else {
        // لا يوجد صورة جديدة - فقط تعديل نصوص
        $sql = "UPDATE articles SET 
                    title = '$title',
                    content = '$content',
                    category_id = $category
                WHERE article_id = $article_id";
    }
    

    if (mysqli_query($conn, $sql)) {
        header("Location: dashboard.php");
        exit;
    } else {
        echo "فشل التحديث: " . mysqli_error($conn);
    }
}

// جلب المقال
$article_sql = "SELECT * FROM articles WHERE article_id = $article_id";
$article_result = mysqli_query($conn, $article_sql);
if (mysqli_num_rows($article_result) !== 1) {
    echo "المقال غير موجود.";
    exit;
}
$article = mysqli_fetch_assoc($article_result);

// جلب الأقسام
$cats = mysqli_query($conn, "SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تعديل مقال</title>
  <link rel="stylesheet" href="../css/styles.css">
</head>
<body>

<header><h1>📝 تعديل المقال</h1><a href="dashboard.php" style="color:green">↩ العودة للوحة التحكم</a></header>

<main>
  <form method="post" enctype="multipart/form-data">
    <label>عنوان المقال:</label><br>
    <input type="text" name="title" value="<?php echo htmlspecialchars($article['title']); ?>" required><br><br>

    <label>صورة المقال:</label><br>
    <input type="file" name="image"><br><br>
    <label>المحتوى:</label><br>
    <textarea name="content" rows="10" required><?php echo htmlspecialchars($article['content']); ?></textarea><br><br>

    <label>القسم:</label><br>
    <select name="category_id" required>
      <?php while ($cat = mysqli_fetch_assoc($cats)): ?>
        <option value="<?php echo $cat['category_id']; ?>" 
          <?php echo ($cat['category_id'] == $article['category_id']) ? 'selected' : ''; ?>>
          <?php echo $cat['category_name']; ?>
        </option>
      <?php endwhile; ?>
    </select><br><br>

    <button type="submit">💾 حفظ التعديلات</button>
  </form>
</main>

</body>
</html>
