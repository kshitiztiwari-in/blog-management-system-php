<?php

include '../Component/connection.php';

session_start();

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    $user_id = '';
}
;

include '../Component/like_post.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authors</title>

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
    <div class="container-md text-center mx-auto p-2 ">
        <div>
            <div class="text-center fs-1 m-3 fw-bolder">Authors</div>
        </div>
        <div class="row col-lg-8 mx-auto m-1">
            <?php
            $select_author = $conn->prepare("SELECT * FROM `admin`");
            $select_author->execute();
            if ($select_author->rowCount() > 0) {
                while ($fetch_authors = $select_author->fetch(PDO::FETCH_ASSOC)) {

                    $count_admin_posts = $conn->prepare("SELECT * FROM `posts` WHERE admin_id = ? AND status = ?");
                    $count_admin_posts->execute([$fetch_authors['id'], 'active']);
                    $total_admin_posts = $count_admin_posts->rowCount();

                    // $count_admin_likes = $conn->prepare("SELECT * FROM `likes` WHERE admin_id = ?");
                    // $count_admin_likes->execute([$fetch_authors['id']]);
                    //$total_admin_likes = $count_admin_likes->rowCount();
                    // $count_admin_likes = $conn->prepare("SELECT * FROM `likes` WHERE admin_id = ?");
                    // $count_admin_likes->execute([$fetch_authors['id']]);
                    // $total_admin_likes = $count_admin_likes->rowCount();
                    $count_admin_likes = $conn->prepare("
                    SELECT COUNT(*) FROM `likes` 
                    JOIN `posts` ON likes.post_id = posts.id 
                    WHERE posts.admin_id = ?
                    ");
                    $count_admin_likes->execute([$fetch_authors['id']]);
                    $total_admin_likes = $count_admin_likes->fetchColumn();

                    $count_admin_comments = $conn->prepare("SELECT * FROM `comments` WHERE admin_id = ?");
                    $count_admin_comments->execute([$fetch_authors['id']]);
                    $total_admin_comments = $count_admin_comments->rowCount();

                    ?>
                    <div class="p-2  col-md-4">
                        <div class="shadow border border-dark rounded mx-auto p-2">
                            <div><b>
                                    <p>author :
                                </b><span><?= $fetch_authors['name']; ?></span></p>
                            </div>

                            <div><b>
                                    <p>total posts :
                                </b><span><?= $total_admin_posts; ?></span></p>
                            </div>
                            <div><b>
                                    <p>posts likes :
                                </b><span><?= $total_admin_likes; ?></span></p>
                            </div>
                            <div><b>
                                    <p>posts comments :
                                </b><span><?= $total_admin_comments; ?></span></p>
                            </div>
                            <a href="author_posts.php?author=<?= $fetch_authors['name']; ?>" class="btn btn-dark w-100">view
                                posts</a>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<div class="m-3 alert alert-danger alert-dismissible d-flex align-items-center" role="alert">
                        <p class="text-center">No Author Found!</p>
                    </div>';
            }
            ?>
        </div>
    </div>
    <?php include '../Component/user_footer.php'; ?>
</body>

</html>