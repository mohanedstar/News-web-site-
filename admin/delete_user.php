<?php
session_start();
require '../php/db.php';

if ($_SESSION['role'] !== 'admin') exit;

$id = (int) $_GET['id'];

// منع حذف نفسه
if ($id == $_SESSION['user_id']) {
    echo "لا يمكنك حذف حسابك!";
    exit;
}

mysqli_query($conn, "DELETE FROM users WHERE user_id = $id");
header("Location: users.php");
