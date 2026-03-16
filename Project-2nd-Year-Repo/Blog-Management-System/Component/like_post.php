<?php
session_start();
include '../Component/connection.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['message'] = "You must log in to like posts!";
    header("Location: ../User/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['post_id'])) {
    $post_id = $_POST['post_id'];

    // Check if user already liked the post
    $check_likes = $conn->prepare("SELECT * FROM likes WHERE user_id = ? AND post_id = ?");
    $check_likes->execute([$user_id, $post_id]);

    if ($check_likes->rowCount() > 0) {
        // Unlike the post
        $conn->prepare("DELETE FROM likes WHERE user_id = ? AND post_id = ?")->execute([$user_id, $post_id]);
    } else {
        // Like the post
        $conn->prepare("INSERT INTO likes (user_id, post_id) VALUES (?, ?)")->execute([$user_id, $post_id]);
    }

    // Redirect back to the page
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}
?>

