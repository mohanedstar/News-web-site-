<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $article_id   = (int) $_POST['article_id'];
    $user_id      = $_SESSION['user_id'];
    $comment_text = mysqli_real_escape_string($conn, trim($_POST['comment_text']));

    if (!empty($comment_text)) {
        $query = "INSERT INTO comments (article_id, user_id, comment_text) 
                  VALUES ($article_id, $user_id, '$comment_text')";
        mysqli_query($conn, $query);
    }
}

header("Location: ../article.php?id=$article_id");
exit;
?>
