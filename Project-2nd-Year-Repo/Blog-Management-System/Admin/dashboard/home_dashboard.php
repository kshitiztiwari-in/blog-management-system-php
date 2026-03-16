<?php

include '../../Component/connection.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
    header('location:admin_login.php');
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy"
        crossorigin="anonymous"></script>

    <link rel="stylesheet" href="../css/admin_style.css">
    <script src="../Js/admin_script.js"></script>
</head>

<body class="bg-body-secondary">
    <?php include '../../Component/admin_header.php'; ?>
    <div>
        <h2 class="mx-auto p-3 fw-bolder">
            <center>Dashboard</center>
        </h2>
    </div>
    <div class="mx-auto p-3">
        <div class="container text-center">
            <div class="row align-items-start">
                <div class="col-md">
                    <div class="shadow card m-3 border-black">
                        <div class="card-body ">
                            <?php $fetch_profile = $conn->prepare("SELECT * FROM `admin` WHERE id = ?");
                            $fetch_profile->execute([$admin_id]);
                            if ($fetch_profile->rowCount() > 0) {
                                $fetch_profile = $fetch_profile->fetch(PDO::FETCH_ASSOC);
                            }
                            ?>
                            <p class="fs-3 fw-semibold">Welcome</p>
                            <p class="border rounded border-secondary-subtle fs-4 fw-lighter">
                                <?= $fetch_profile['name']; ?>
                            </p>
                            <a href="update_profile.php"><button class="w-100 btn btn-primary">Update
                                    Profile</button></a>
                        </div>
                    </div>
                </div>
                <div class="col-md">
                    <div class="shadow card m-3 border-black">
                        <div class="card-body">
                            <?php
                            $select_posts = $conn->prepare("SELECT * FROM `posts` WHERE admin_id = ?");
                            $select_posts->execute([$admin_id]);
                            $numbers_of_posts = $select_posts->rowCount();
                            ?>
                            <p class="fs-3 fw-semibold"><?= $numbers_of_posts; ?></p>
                            <p class="border rounded border-secondary-subtle fs-4 fw-lighter">Post Added</p>
                            <a href="Add_post.php"><button class="w-100 btn btn-primary">Add New Post</button></a>
                        </div>
                    </div>
                </div>
                <div class="col-md">
                    <div class="shadow card m-3 border-black">
                        <div class="card-body">
                            <?php
                            $select_active_posts = $conn->prepare("SELECT * FROM `posts` WHERE admin_id = ? AND status = ?");
                            $select_active_posts->execute([$admin_id, 'active']);
                            $numbers_of_active_posts = $select_active_posts->rowCount();
                            ?>
                            <p class="fs-3 fw-semibold"><?= $numbers_of_active_posts; ?></p>
                            <p class="border rounded border-secondary-subtle fs-4 fw-lighter">Active Posts</p>
                            <a href="View_post.php"><button class="w-100 btn btn-primary">See Posts</button></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container text-center mt-2">
            <div class="row align-items-start">
                <div class="col-md">
                    <div class="shadow card m-3 border-black">
                        <div class="card-body">
                            <?php
                            $select_deactive_posts = $conn->prepare("SELECT * FROM `posts` WHERE admin_id = ? AND status = ?");
                            $select_deactive_posts->execute([$admin_id, 'deactive']);
                            $numbers_of_deactive_posts = $select_deactive_posts->rowCount();
                            ?>
                            <p class="fs-3 fw-semibold"><?= $numbers_of_deactive_posts; ?></p>
                            <p class="border rounded border-secondary-subtle fs-4 fw-lighter">Deactive Posts</p>
                            <a href="View_post.php"><button class="w-100 btn btn-primary">See Posts</button></a>
                        </div>
                    </div>
                </div>
                <div class="col-md">
                    <div class="shadow card m-3 border-black">
                        <div class="card-body">
                            <?php
                            $select_users = $conn->prepare("SELECT * FROM `users`");
                            $select_users->execute();
                            $numbers_of_users = $select_users->rowCount();
                            ?>
                            <p class="fs-3 fw-semibold"><?= $numbers_of_users ?></p>
                            <p class="border rounded border-secondary-subtle fs-4 fw-lighter">User Account</p>
                            <a href="user_accounts.php"><button class="w-100 btn btn-primary">See User</button></a>
                        </div>
                    </div>
                </div>
                <div class="col-md">
                    <div class="shadow card m-3 border-black">
                        <div class="card-body">
                            <?php
                            $select_admins = $conn->prepare("SELECT * FROM `admin`");
                            $select_admins->execute();
                            $numbers_of_admins = $select_admins->rowCount();
                            ?>
                            <p class="fs-3 fw-semibold"><?= $numbers_of_admins ?></p>
                            <p class="border rounded border-secondary-subtle fs-4 fw-lighter">Admin Account</p>
                            <a href="Accounts.php"><button class="w-100 btn btn-primary">See Admin</button></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container text-center mt-2">
            <div class="row align-items-start">
                <div class="col-md">
                    <div class="shadow card m-3 border-black">
                        <div class="card-body">
                            <?php
                            $select_comments = $conn->prepare("SELECT * FROM `comments` WHERE admin_id = ?");
                            $select_comments->execute([$admin_id]);
                            $numbers_of_comments = $select_comments->rowCount();
                            ?>
                            <p class="fs-3 fw-semibold"><?= $numbers_of_comments; ?></p>
                            <p class="border rounded border-secondary-subtle fs-4 fw-lighter">Comments Added</p>
                            <a href="comments.php" class="w-100 btn btn-primary">See Comments</a>
                        </div>
                    </div>
                </div>
                <div class="col-md">
                    <div class="shadow card m-3 border-black">
                        <div class="card-body">
                            <?php
                            $select_likes = $conn->prepare("SELECT * FROM `likes` WHERE post_id IN (SELECT id FROM posts WHERE admin_id = ?)");
                            $select_likes->execute([$admin_id]);
                            $numbers_of_likes = $select_likes->rowCount();
                            ?>
                            <p class="fs-3 fw-semibold"><?= $numbers_of_likes; ?></p>
                            <p class="border rounded border-secondary-subtle fs-4 fw-lighter">Total Likes</p>
                            <a href="View_post.php"><button class="w-100 btn btn-primary">See Posts</button></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</body>

</html>