<?php
session_start();
require '../php/db.php';

// تحقق من صلاحية المستخدم
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "غير مصرح لك بالدخول.";
    exit;
}

// عند الإرسال
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title      = mysqli_real_escape_string($conn, $_POST['title']);
    $content    = mysqli_real_escape_string($conn, $_POST['content']);
    $category   = (int) $_POST['category_id'];
    $author_id  = $_SESSION['user_id'];

    // حفظ مسار الصورة (ثابت مؤقتاً)
    $image_url = 'images/default.jpg'; // قيمة افتراضية

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $target_dir = '../images/';
        $image_name = time() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
    
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_url = 'images/' . $image_name;
        }
    }
    

    $sql = "INSERT INTO articles (title, content, image_url, category_id, author_id)
            VALUES ('$title', '$content', '$image_url', $category, $author_id)";

    if (mysqli_query($conn, $sql)) {
        header("Location: dashboard.php");
        exit;
    } else {
        echo "خطأ أثناء الحفظ: " . mysqli_error($conn);
    }
}

// جلب الأقسام
$cats = mysqli_query($conn, "SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>إضافة مقال</title>
  <link rel="stylesheet" href="../css/styles.css">
</head>
<body>

<header><h1>➕ إضافة مقال جديد</h1><a href="dashboard.php" style="color:green">↩ العودة للوحة التحكم</a></header>

<main>
  <form method="post" enctype="multipart/form-data">
    <label>عنوان المقال:</label><br>
    <input type="text" name="title" required><br><br>
    <label>صورة المقال:</label><br>
    <input type="file" name="image"><br><br>

    <label>محتوى المقال:</label><br>
    <textarea name="content" rows="10" required></textarea><br><br>

    <label>القسم:</label><br>
    <select name="category_id" required>
      <option value="">-- اختر القسم --</option>
      <?php while ($cat = mysqli_fetch_assoc($cats)): ?>
        <option value="<?php echo $cat['category_id']; ?>"><?php echo $cat['category_name']; ?></option>
      <?php endwhile; ?>
    </select><br><br>

    <button type="submit">📝 حفظ المقال</button>
  </form>
</main>

</body>
</html>
