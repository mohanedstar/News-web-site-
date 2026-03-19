<?php
session_start();
require '../php/db.php';

if ($_SESSION['role'] !== 'admin') exit;

$id = (int) $_GET['id'];
mysqli_query($conn, "UPDATE users SET role = 'user' WHERE user_id = $id");
header("Location: users.php");
