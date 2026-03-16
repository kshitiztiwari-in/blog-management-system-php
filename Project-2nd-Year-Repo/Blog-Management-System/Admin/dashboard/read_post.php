<?php

include '../../Component/connection.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
    header('location:admin_login.php');
}

$get_id = $_GET['post_id'];

if (isset($_POST['delete'])) {

    $p_id = $_POST['post_id'];
    $p_id = filter_var($p_id, FILTER_SANITIZE_STRING);
    $delete_image = $conn->prepare("SELECT * FROM `posts` WHERE id = ?");
    $delete_image->execute([$p_id]);
    $fetch_delete_image = $delete_image->fetch(PDO::FETCH_ASSOC);
    if ($fetch_delete_image['image'] != '') {
        unlink('../uploaded_img/' . $fetch_delete_image['image']);
    }
    $delete_post = $conn->prepare("DELETE FROM `posts` WHERE id = ?");
    $delete_post->execute([$p_id]);
    $delete_comments = $conn->prepare("DELETE FROM `comments` WHERE post_id = ?");
    $delete_comments->execute([$p_id]);
    header('location:view_posts.php');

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
    <div class="container-md text-center mx-auto p-2 ">
        <div>
            <!--php code required-->
            <div class="row align-items-start">
                <?php
                $select_posts = $conn->prepare("SELECT * FROM `posts` WHERE admin_id = ? AND id = ?");
                $select_posts->execute([$admin_id, $get_id]);
                if ($select_posts->rowCount() > 0) {
                    while ($fetch_posts = $select_posts->fetch(PDO::FETCH_ASSOC)) {
                        $post_id = $fetch_posts['id'];

                        $count_post_comments = $conn->prepare("SELECT * FROM `comments` WHERE post_id = ?");
                        $count_post_comments->execute([$post_id]);
                        $total_post_comments = $count_post_comments->rowCount();

                        $count_post_likes = $conn->prepare("SELECT * FROM `likes` WHERE post_id = ?");
                        $count_post_likes->execute([$post_id]);
                        $total_post_likes = $count_post_likes->rowCount();

                        ?>
                        <div class="col-md mt-4">
                            <div class="border border-dark rounded m-1">
                                <div clas="border border-dark">
                                    <div class="d-flex m-3 p-2 border border-dark border-top-0 border-end-0 border-start-0 ">
                                        <div class="border border-dark w-25 p-2 rounded" style="background-color:<?php if ($fetch_posts['status'] == 'active') {
                                            echo 'limegreen';
                                        } else {
                                            echo 'coral';
                                        }
                                        ; ?>;">
                                            <?= $fetch_posts['status']; ?>
                                        </div>
                                    </div>
                                    <?php
                                    if ($fetch_posts['image'] != '') {
                                        ?>
                                        <div class="m-3">
                                            <img class="img-fluid rounded" src="../../uploaded_img/<?= $fetch_posts['image']; ?>"
                                                class="post-image" alt="">
                                        </div>
                                        <?php
                                    }
                                    ?>
                                    <div class="ms-3 me-3 mb-1 mt-3  p-2">
                                        <div class="m-1 mb-2 text-start fs-3"
                                            style="overflow: hidden; white-space: nowrap; text-overflow: clip; max-width: 100%;">
                                            <?= $fetch_posts['title']; ?>
                                        </div>
                                        <div class="m-1 mb-2 text-start text-break fs-5">
                                            <?= $fetch_posts['content']; ?>
                                        </div>

                                        <div class="m-1 mb-2 text-start"> <i class="fas fa-tag"></i><span>
                                                <?= $fetch_posts['category']; ?></span></div>
                                    </div>
                                    <div class="row justify-content-between border border-dark rounded ms-3 me-3 mb-3 mt-1 p-2">
                                        <div class="col-sm-3 "><i class="fa-regular fa-comment"></i><span>
                                                (<?= $total_post_comments; ?>)</span></div>
                                        <div class="col-sm-3 "><i class="fa-regular fa-heart "></i><span>
                                                (<?= $total_post_likes; ?>)</span></div>
                                    </div>
                                    <div class="mx-auto text-center mt-3 p-3">
                                        <div>
                                            <input class="col-md-3 btn btn-warning text-light fw-semibold" type="submit" value="Save post" name="save">
                                            <a class="col-md-3 btn btn-primary fw-semibold" href="View_post.php" class="option-btn">Go
                                                Back</a>
                                            <input class="col-md-3 btn btn-danger fw-semibold" type="submit" value="Delete post"
                                                name="delete_post">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo '<div class="col mx-auto"><div class="border border-dark rounded w-25 mx-auto"><p class="m-3 text-danger fw-semibold text-center">no posts added yet! <a href="Add_post.php" class="btn btn-primary">Add post</a></p></div></div>';
                }
                ?>
            </div>
        </div>
    </div>
    <div class="container-md text-center mx-auto p-2 ">
        <?php
        $select_comments = $conn->prepare("SELECT * FROM `comments` WHERE post_id = ?");
        $select_comments->execute([$get_id]);
        if ($select_comments->rowCount() > 0) {
            while ($fetch_comments = $select_comments->fetch(PDO::FETCH_ASSOC)) {
                ?>

                <div>
                    <div class="m-3 p-3 border border-black rounded text-start">
                        <div class="d-flex">
                        <div><i class="fas fa-user fs-2 mt-3 ms-1"></i></div>
                        <div class="mt-2">
                            <span class="ms-2 fw-bolder"><?= $fetch_comments['user_name']; ?></span>
                            <div class="ms-2 text-primary" style="font-size:15px;"><?= $fetch_comments['date']; ?></div>
                        </div>
                        </div>
                        <div class="m-1 border border-black rounded text-start">
                            <p class="p-3"><?= $fetch_comments['comment']; ?></p>
                        </div>
                        <div class="row col-md-6">
                            <form class="col-md-4 col-sm-4 mb-3" action="" method="POST" style="display: inline;">
                                <input type="hidden" name="comment_id" value="<?= $fetch_comments['id']; ?>">
                                <button type="submit" class="ms-1 mt-1 p-2 btn btn-danger fw-semibold" name="delete_comment"
                                    onclick="return confirm('delete this comment?');">Delete Comment</button>
                            </form>
                        </div>
                    </div>
                    <?php
            }
        } else {
            echo '<div class="m-3 alert alert-danger alert-dismissible d-flex align-items-center" role="alert">
                        <p class="text-center">No Comments Added!</p>
                    </div>';
        }
        ?>
        </div>
    </div>