<?php

include '../../Component/connection.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
    header('location:admin_login.php');
}

if (isset($_POST['delete_comment'])) {

    $comment_id = $_POST['comment_id'];
    $comment_id = filter_var($comment_id, FILTER_SANITIZE_STRING);
    $delete_comment = $conn->prepare("DELETE FROM `comments` WHERE id = ?");
    $delete_comment->execute([$comment_id]);
    $message[] = 'comment delete!';

}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <!-- My css -->
    <link href="./css/user_style.css" rel="stylesheet">

    <!-- icons -->
    <script src="https://kit.fontawesome.com/93e9bca993.js" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy"
        crossorigin="anonymous"></script>
</head>

<body>

    <?php include '../../Component/admin_header.php'; ?>
    <div class="container-md mx-auto p-2 ">
        <div>
            <div class="text-center fs-1 m-1 fw-bolder">Post Comments</div>
        </div>
        <div class="shadow-lg col-md border border-dark rounded">
            <div class="p-2 bg-black text-light fw-semibold">Comments on Your the posts</div>
            <?php
            $select_comments = $conn->prepare("SELECT * FROM `comments` WHERE admin_id = ?");
            $select_comments->execute([$admin_id]);
            if ($select_comments->rowCount() > 0) {
                while ($fetch_comments = $select_comments->fetch(PDO::FETCH_ASSOC)) {
                    ?>
                    <?php
                    $select_posts = $conn->prepare("SELECT * FROM `posts` WHERE id = ?");
                    $select_posts->execute([$fetch_comments['post_id']]);
                    while ($fetch_posts = $select_posts->fetch(PDO::FETCH_ASSOC)) {
                        ?>
                        <div class="mt-2 ms-3 fw-bolder"> from : <span><?= $fetch_posts['title']; ?></span> <a
                                href="read_post.php?post_id=<?= $fetch_posts['id']; ?>">view post</a></div>
                        <?php
                    }
                    ?>
                    <div class="m-3 p-3 border border-black rounded">
                        <div class=" p-2 d-flex">
                            <i class="fas fa-user fs-4"></i>
                            <span class="ms-2 fs-5 text-danger fw-bold"><?= $fetch_comments['user_name']; ?></span>
                            <div class="ms-3 fs-5 text-primary"><?= $fetch_comments['date']; ?></div>
                        </div>
                        <div class="m-1 border border-black rounded">
                            <p class="p-3"><?= $fetch_comments['comment']; ?></p>
                        </div>
                        <div class="row col-md-6">
                            <form class="col-md-4 col-sm-4 mb-3" action="" method="POST" style="display: inline;">
                                <input type="hidden" name="comment_id" value="<?= $fetch_comments['id']; ?>">
                                <button type="submit" class=" mt-1 p-2 btn btn-danger fw-semibold" name="delete_comment"
                                    onclick="return confirm('delete this comment?');">Delete Comment</button>
                            </form>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<div class="m-3 alert alert-danger alert-dismissible d-flex align-items-center" role="alert">
                        <p class="text-center">No posts added yet!</p>
                    </div>';
            }
            ?>
        </div>

    </div>
</body>

</html>