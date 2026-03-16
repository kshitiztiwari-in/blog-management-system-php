<?php

include '../../Component/connection.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
    header('location:admin_login.php');
}

if (isset($_POST['delete'])) {
    $delete_image = $conn->prepare("SELECT * FROM `posts` WHERE admin_id = ?");
    $delete_image->execute([$admin_id]);
    while ($fetch_delete_image = $delete_image->fetch(PDO::FETCH_ASSOC)) {
        unlink('../uploaded_img/' . $fetch_delete_image['image']);
    }
    $delete_posts = $conn->prepare("DELETE FROM `posts` WHERE admin_id = ?");
    $delete_posts->execute([$admin_id]);
    $delete_likes = $conn->prepare("DELETE FROM `likes` WHERE admin_id = ?");
    $delete_likes->execute([$admin_id]);
    $delete_comments = $conn->prepare("DELETE FROM `comments` WHERE admin_id = ?");
    $delete_comments->execute([$admin_id]);
    $delete_admin = $conn->prepare("DELETE FROM `admin` WHERE id = ?");
    $delete_admin->execute([$admin_id]);
    header('location:../../Component/admin_logout.php');
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="../js/admin_script.js"></script>
    <script src="../bootstrap-5.3.3-dist/js/bootstrap.js"></script>
    <link rel="stylesheet" href="../bootstrap-5.3.3-dist/css/bootstrap.css">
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

</head>

<body class="bg-body-secondary">
    <?php include '../../Component/admin_header.php'; ?>
    <div>
        <h2 class="mx-auto p-3 fw-bolder">
            <center>Admin Accounts</center>
        </h2>
    </div>
    <div class="mx-auto col-lg-8 col-md-12">
        <div class="mx-auto row m-2">
            <div class="mt-3 col-md-4">
                <div class="shadow mx-auto m-1 p-1  border border-black rounded text-center">
                    <p class="mt-2">register new admin</p>
                    <a href="../admin_register.php"><button class="btn btn-primary w-75 p-2">Register</button></a>
                </div>
            </div>


            <?php
            $select_account = $conn->prepare("SELECT * FROM `admin`");
            $select_account->execute();
            if ($select_account->rowCount() > 0) {
                while ($fetch_accounts = $select_account->fetch(PDO::FETCH_ASSOC)) {

                    $count_admin_posts = $conn->prepare("SELECT * FROM `posts` WHERE admin_id = ?");
                    $count_admin_posts->execute([$fetch_accounts['id']]);
                    $total_admin_posts = $count_admin_posts->rowCount();

                    ?>

                    <!--php code -->
                    <div class="mt-3 col-md-4" style="order:<?php if ($fetch_accounts['id'] == $admin_id) {
                        echo '0';
                    } ?>">
                        <div class="shadow mx-auto m-1 p-1 border border-black rounded text-center">
                            <p><b>Admin id:</b><span> <?= $fetch_accounts['id']; ?></span></p>
                            <p><b>Username:</b><span class="text-primary fw-semibold"> <?= $fetch_accounts['name']; ?></span>
                            </p>
                            <p><b>Total Posts:</b><span> <?= $total_admin_posts; ?></span></p>

                            <!--php code -->
                            <?php
                            if ($fetch_accounts['id'] == $admin_id) {
                                ?>
                                <form action="" method="POST">
                                    <a href="update_profile.php" class="fw-semibold btn btn-warning col-sm-5">update</a>

                                    <button type="submit" name="delete" onclick="return confirm('delete the account?');"
                                        class="fw-semibold btn btn-danger col-sm-5">Delete</button>
                                </form>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<p class="empty">no accounts available</p>';
            }
            ?>
        </div>
    </div>
</body>

</html>