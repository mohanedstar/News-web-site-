<?php
session_start();
require '../php/db.php';

// تحقق من صلاحية الدخول كمسؤول
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "غير مصرح لك.";
    exit;
}

// منع حذف نفسه
$my_id = $_SESSION['user_id'];

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY role DESC, username ASC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>إدارة المستخدمين</title>
  <link rel="stylesheet" href="../css/styles.css">
</head>
<body>

<header>
  <h1>👥 إدارة المستخدمين</h1>
  <a href="dashboard.php" style="color:green">↩ العودة للوحة التحكم</a>
</header>

<main>
  <table border="1" width="100%" cellpadding="10">
    <thead>
      <tr>
        <th>اسم المستخدم</th>
        <th>البريد الإلكتروني</th>
        <th>الدور</th>
        <th>الإجراءات</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($u = mysqli_fetch_assoc($users)): ?>
        <tr>
          <td><?php echo htmlspecialchars($u['username']); ?></td>
          <td><?php echo htmlspecialchars($u['email']); ?></td>
          <td><?php echo $u['role']; ?></td>
          <td>
            <?php if ($u['user_id'] != $my_id): ?>
              <?php if ($u['role'] === 'user'): ?>
                <a href="make_admin.php?id=<?php echo $u['user_id']; ?>">⬆️ ترقية لمشرف</a> |
              <?php elseif ($u['role'] === 'admin'): ?>
                <a href="make_user.php?id=<?php echo $u['user_id']; ?>">⬇️ تحويل لمستخدم</a> |
              <?php endif; ?>
              <a href="delete_user.php?id=<?php echo $u['user_id']; ?>" onclick="return confirm('هل أنت متأكد من حذف المستخدم؟')">❌ حذف</a>
            <?php else: ?>
              <em>(أنت)</em>
            <?php endif; ?>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</main>

</body>
</html>
