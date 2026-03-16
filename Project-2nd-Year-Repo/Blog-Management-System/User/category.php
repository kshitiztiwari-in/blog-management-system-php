<?php

include '../Component/connection.php';

session_start();

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    $user_id = '';
}
;

if (isset($_GET['category'])) {
    $category = $_GET['category'];
} else {
    $category = '';
}

include '../Component/like_post.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category</title>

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
            <div class="text-center fs-1 m-3">Post Categories</div>
        </div>
        <div>
            <!--php code required-->
            <div class="row align-items-start">
                <?php
                $select_posts = $conn->prepare("SELECT * FROM `posts` WHERE category = ? and status = ?");
                $select_posts->execute([$category, 'active']);
                if ($select_posts->rowCount() > 0) {
                    while ($fetch_posts = $select_posts->fetch(PDO::FETCH_ASSOC)) {

                        $post_id = $fetch_posts['id'];

                        $count_post_comments = $conn->prepare("SELECT * FROM `comments` WHERE post_id = ?");
                        $count_post_comments->execute([$post_id]);
                        $total_post_comments = $count_post_comments->rowCount();

                        $count_post_likes = $conn->prepare("SELECT * FROM `likes` WHERE post_id = ?");
                        $count_post_likes->execute([$post_id]);
                        $total_post_likes = $count_post_likes->rowCount();

                        $confirm_likes = $conn->prepare("SELECT * FROM `likes` WHERE user_id = ? AND post_id = ?");
                        $confirm_likes->execute([$user_id, $post_id]);
                        ?>
                        <div class="col-md-4">
                            <div class="shadow-lg border border-dark rounded m-1">
                                <div clas="border border-dark ">
                                    <div class="d-flex m-3 p-2 border border-dark border-top-0 border-end-0 border-start-0 ">
                                        <div class="m-1 fs-2"><i class="fa-solid fa-circle-user"></i></div>
                                        <div class="m-1 mt-2"><a
                                                href="author_posts.php?author=<?= $fetch_posts['name']; ?>"><?= $fetch_posts['name']; ?></a>
                                        </div>
                                        <div class="m-1 mt-2"><?= $fetch_posts['date']; ?></div>
                                    </div>
                                    <?php
                                    if ($fetch_posts['image'] != '') {
                                        ?>
                                        <div class="m-3">
                                            <img class="img-fluid rounded" src="../uploaded_img/<?= $fetch_posts['image']; ?>"
                                                class="post-image" alt="">
                                        </div>
                                        <?php
                                    }
                                    ?>
                                    <div class="ms-3 me-3 mb-1 mt-3  p-2">
                                        <div class="m-1 mb-2 text-start fs-3"
                                            style="overflow: hidden; white-space: nowrap; text-overflow: clip; max-width: 100%;">
                                            <?= $fetch_posts['title']; ?></div>
                                        <div class="m-1 mb-2 text-start fs-5"
                                            style="overflow: hidden; white-space: nowrap; text-overflow: clip; max-width: 100%;">
                                            <?= $fetch_posts['content']; ?>
                                        </div>
                                        <div class="m-1 mb-2 text-start"><a
                                                href="view_post.php?post_id=<?= $post_id; ?>"><button
                                                    class="btn btn-outline-secondary w-100">Read
                                                    More</button></a></div>
                                        <div class="m-1 mb-2 text-start"> <i class="fas fa-tag"></i><span>
                                                <?= $fetch_posts['category']; ?></span></div>
                                    </div>
                                    <div class="row justify-content-between border border-dark rounded ms-3 me-3 mb-3 mt-1 p-2">
                                        <div class="col-sm-3">
                                            <button class="btn" style="padding:0 ; margin:0 ;">
                                                <a href="view_post.php?post_id=<?= htmlspecialchars($post_id); ?>">
                                                    <i class="fa-regular fa-comment"></i>
                                                </a>
                                            </button>
                                            <span>(<?= htmlspecialchars($total_post_comments); ?>)</span>
                                        </div>
                                        <!-- Likes Section -->
                                        <div class="col-sm-3">
                                            <form style="padding:0;margin:3px;" method="POST"
                                                action="../Component/like_post.php">
                                                <input type="hidden" name="post_id" value="<?= $post_id; ?>">
                                                <button type="submit" class="btn"
                                                    style="padding:0 ; margin:0 ;color: <?= ($confirm_likes->rowCount() > 0) ? 'red' : 'black'; ?>;">
                                                    <i
                                                        class="<?= ($confirm_likes->rowCount() > 0) ? 'fa-solid fa-heart' : 'fa-regular fa-heart'; ?>"></i>
                                                </button>
                                                <span>(<?= htmlspecialchars($total_post_likes); ?>)</span>
                                            </form>
                                        </div>
                                    </div>
                                </div>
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
    </div>
    </div>

    <?php include '../Component/user_footer.php'; ?>

</body>

</html>