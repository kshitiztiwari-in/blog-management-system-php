<?php

include '../../Component/connection.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
    header('location:admin_login.php');
}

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
    $message[] = 'post deleted successfully!';

}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Post</title>

    <script src="../Js/admin_script.js"></script>
    <link rel="stylesheet" href="../css/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <!--Backup-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy"
        crossorigin="anonymous"></script>
    <!-- icons -->
    <script src="https://kit.fontawesome.com/93e9bca993.js" crossorigin="anonymous"></script>

</head>

<body class="bg-body-secondary">
    <?php include '../../Component/admin_header.php'; ?>
    <h2 class="mx-auto p-3 fw-bolder">
        <center>Your Post</center>
    </h2>
    </div>
    <div class="container-md text-center mx-auto p-2 ">
        <div class="row align-items-start">
            <!--php_code-->
            <?php
            $select_posts = $conn->prepare("SELECT * FROM `posts` WHERE admin_id = ?");
            $select_posts->execute([$admin_id]);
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
                    <div class="col-md-4 mt-4">
                        <div class="">
                            <form class="shadow mx-auto m-3 p-2 z-3 border border-black rounded text-center" method="post" action="">
                                <input type="hidden" name="post_id" value="<?= $post_id; ?>">
                                <div class="m-3 "><?php if ($fetch_posts['image'] != '') { ?>
                                        <img class="img-fluid rounded" src="../../uploaded_img/<?= $fetch_posts['image']; ?>"
                                            class="image" alt="">
                                    <?php } ?>
                                </div>
                                <div class="m-3 col-lg-5 w-50">
                                    <div class="p-2 border border-black rounded fw-semibold" style="background-color:<?php if ($fetch_posts['status'] == 'active') {
                                        echo 'limegreen';
                                    } else {
                                        echo 'coral';
                                    }
                                    ; ?>;">
                                        <?= $fetch_posts['status']; ?>
                                    </div>
                                </div>
                                <div class="m-3 col-lg-12 text-start fw-bold w-50"
                                    style="overflow: hidden; white-space: nowrap; text-overflow: clip; max-width: 100%;">
                                    <?= $fetch_posts['title']; ?>
                                </div>
                                <div class="z-100 m-3 col-lg-12 text-start "
                                    style="overflow: hidden; white-space: nowrap; text-overflow: clip; max-width: 90%;">
                                    <?= $fetch_posts['content']; ?>
                                </div>
                                <div class="m-1 col-lg-12">
                                    <div class="row justify-content-between border border-dark rounded ms-2 me-2 mb-3 mt-1 p-2">
                                        <div class="col-sm-2">
                                            <i class="fa-regular fa-comment me-1"></i><?= $total_post_comments; ?>
                                            <!-- This should show comments -->
                                        </div>
                                        <div class="col-sm-2">
                                            <i class="fa-solid fa-heart" style="color:red;"></i> <?= $total_post_likes; ?>
                                            <!-- This should show likes -->
                                        </div>
                                    </div>

                                </div>
                                <div class="mb-2 d-flex justify-content-between">
                                    <a class="w-50 border border-dark text-light btn me-1 btn-warning w-50 fw-semibold"
                                        href="./Edit_post.php?id=<?= $post_id; ?>">Edit</a>
                                    <button type="submit" name="delete"
                                        class="border border-dark btn ms-1 btn-danger w-50 fw-semibold"
                                        onclick="return confirm('delete this post?');">Delete</button>
                                </div>
                                <div>
                                    <a class="btn btn-primary w-100 fw-semibold" href="read_post.php?post_id=<?= $post_id; ?>">
                                        view post</a>
                                </div>
                            </form>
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
</body>

</html>