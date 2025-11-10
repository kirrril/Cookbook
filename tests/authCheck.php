<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['comment_text'])) {
    $_SESSION['unsaved_comment'] = $_POST['comment_text'];
    $_SESSION['recipe_id'] = $_POST['recipe_id'];
}

if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_to'] = $_SERVER['REQUEST_URI'];
    header("Location: signIn.php");
    exit;
}
?>