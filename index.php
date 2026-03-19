
<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>الرئيسية - شبكة الأخبار العالمية</title>
  <link rel="stylesheet" href="css/styles.css?v=<?php echo time(); ?>">
  <script defer src="js/main.js"></script>
</head>
<body>
<header>
<div class="did" >
    <?php if (isset($_SESSION['user_id'])): ?><p style="color:yellow;">👋 مرحبًا، <?php echo $_SESSION['username']; ?></p> 
      
      <a id="logout-a" href="php/logout.php">🚪 تسجيل الخروج</a>
    <?php else: ?>
      <a href="php/login.php" >🔑 تسجيل الدخول</a> 
      <a href="php/register.php">📝 إنشاء حساب</a>
    <?php endif; ?>
    
  </div>
  <div class="logo" >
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

<main>
  <section class="latest-news">
    <h2>أحدث الأخبار</h2>
    <?php include 'php/get_articles.php'; ?>
  </section>
</main>

<footer>
  <p>&copy; 2025 شبكة الأخبار العالمية</p>
  
</footer>
</body>
</html>
