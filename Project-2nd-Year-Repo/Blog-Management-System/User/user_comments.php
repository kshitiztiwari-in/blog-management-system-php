<?php

include '../Component/connection.php';

session_start();

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    $user_id = '';
    header('location:home.php');
}
;

if (isset($_POST['edit_comment'])) {

    $edit_comment_id = $_POST['edit_comment_id'];
    $edit_comment_id = filter_var($edit_comment_id, FILTER_SANITIZE_STRING);
    $comment_edit_box = $_POST['comment_edit_box'];
    $comment_edit_box = filter_var($comment_edit_box, FILTER_SANITIZE_STRING);

    $verify_comment = $conn->prepare("SELECT * FROM `comments` WHERE comment = ? AND id = ?");
    $verify_comment->execute([$comment_edit_box, $edit_comment_id]);

    if ($verify_comment->rowCount() > 0) {
        $message[] = 'comment already added!';
    } else {
        $update_comment = $conn->prepare("UPDATE `comments` SET comment = ? WHERE id = ?");
        $update_comment->execute([$comment_edit_box, $edit_comment_id]);
        $message[] = 'your comment edited successfully!';
    }

}

if (isset($_POST['delete_comment'])) {
    $delete_comment_id = $_POST['comment_id'];
    $delete_comment_id = filter_var($delete_comment_id, FILTER_SANITIZE_STRING);
    $delete_comment = $conn->prepare("DELETE FROM `comments` WHERE id = ?");
    $delete_comment->execute([$delete_comment_id]);
    $message[] = 'comment deleted successfully!';
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Comments</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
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

    <?php include '../Component/user_header.php'; ?>
    <div class="container-md mx-auto p-2 ">

        <?php
        if (isset($_POST['open_edit_box'])) {
            $comment_id = $_POST['comment_id'];
            $comment_id = filter_var($comment_id, FILTER_SANITIZE_STRING);
            ?>
            <div class="shadow-lg col-md border border-dark rounded">
                <div class="p-2 bg-black text-light fw-semibold">Edit Your Comment</div>
                <?php
                $select_edit_comment = $conn->prepare("SELECT * FROM `comments` WHERE id = ?");
                $select_edit_comment->execute([$comment_id]);
                $fetch_edit_comment = $select_edit_comment->fetch(PDO::FETCH_ASSOC);
                ?>
                <form action="" method="POST">
                    <div class="m-3 border border-black rounded">
                        <div class="form-floating">
                            <input type="hidden" name="edit_comment_id" value="<?= $comment_id; ?>">
                            <textarea class="form-control" placeholder="Leave a comment here" id="floatingTextarea"
                                name="comment_edit_box"><?= $fetch_edit_comment['comment']; ?></textarea>
                            <label for="floatingTextarea">Edit Comment</label>
                        </div>
                    </div>
                    <div class="m-3"><button class="btn btn-primary me-2 text-light fw-semibold" type="submit"
                            name="edit_comment">Edit Comment</button><button class="btn btn-danger fw-semibold"
                            onclick="window.location.href = 'user_comments.php';">Cancle Edit</button>
                    </div>
                </form>
            </div>
        </div>
        <?php
        }
        ?>
    </div>
    <div class="container-md mx-auto p-2 ">
        <div>
            <div class="text-center fs-1 m-3 fw-bolder">Your Comments</div>
        </div>
        <div class="shadow-lg col-md border border-dark rounded">
            <div class="p-2 bg-black text-light fw-semibold">Your comments on the posts</div>
            <?php
            $select_comments = $conn->prepare("SELECT * FROM `comments` WHERE user_id = ?");
            $select_comments->execute([$user_id]);
            if ($select_comments->rowCount() > 0) {
                while ($fetch_comments = $select_comments->fetch(PDO::FETCH_ASSOC)) {
                    ?>
                    <div class="m-3 fw-semibold">
                        <?php
                        $select_posts = $conn->prepare("SELECT * FROM `posts` WHERE id = ?");
                        $select_posts->execute([$fetch_comments['post_id']]);
                        while ($fetch_posts = $select_posts->fetch(PDO::FETCH_ASSOC)) {
                            ?>
                            <p>from:<span><?= $fetch_posts['title']; ?></span> <a
                                    href="view_post.php?post_id=<?= $fetch_posts['id']; ?>">view post</a></p>
                        </div>
                        <?php
                        }
                        ?>
                    <div class="m-3 border border-black rounded">
                        <p class="p-3"><?= $fetch_comments['comment']; ?></p>
                    </div>
                    <div class="row col-md-6">
                        <form class="col-md-3 col-sm-4 ms-3 " action="" method="POST">
                            <input type="hidden" name="comment_id" value="<?= $fetch_comments['id']; ?>">
                            <button class=" mt-1 p-2 btn btn-warning text-light fw-semibold" type="submit" name="open_edit_box">Edit
                                Comment</button>
                        </form>
                        <form class="col-md-4 col-sm-4 mb-3" action="" method="POST" style="display: inline;">
                            <input type="hidden" name="comment_id" value="<?= $fetch_comments['id']; ?>">
                            <button type="submit" class=" mt-1 p-2 btn btn-danger fw-semibold" name="delete_comment"
                                onclick="return confirm('delete this comment?');">Delete Comment</button>
                        </form>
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