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
            <center>User Accounts</center>
        </h2>
    </div>
    <div class="mx-auto col-lg-8 col-md-12">
        <div class="mx-auto row m-2">
            <?php
            $select_account = $conn->prepare("SELECT * FROM `users`");
            $select_account->execute();
            if ($select_account->rowCount() > 0) {
                while ($fetch_accounts = $select_account->fetch(PDO::FETCH_ASSOC)) {
                    $user_id = $fetch_accounts['id'];
                    $count_user_comments = $conn->prepare("SELECT * FROM `comments` WHERE user_id = ?");
                    $count_user_comments->execute([$user_id]);
                    $total_user_comments = $count_user_comments->rowCount();
                    $count_user_likes = $conn->prepare("SELECT * FROM `likes` WHERE user_id = ?");
                    $count_user_likes->execute([$user_id]);
                    $total_user_likes = $count_user_likes->rowCount();
                    ?>

                    <!--php code -->
                    <div class="mt-3 col-md-4" style="order:<?php if ($fetch_accounts['id'] == $admin_id) {
                        echo '0';
                    } ?>">
                        <div class="shadow mx-auto m-1 p-1 border border-black rounded text-center">
                            <p><b>User id:</b><span> <?= $user_id; ?></span></p>
                            <p><b>Username:</b><span class="text-danger fw-semibold"> <?= $fetch_accounts['name']; ?></span>
                            </p>
                            <p><b>Total Comments:</b><span> <?= $total_user_comments; ?></span></p>
                            <p><b>Total Likes:</b><span> <?= $total_user_likes; ?></span></p>

                            <!--php code -->
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<div class="m-3 alert alert-danger alert-dismissible d-flex align-items-center" role="alert">
                        <p class="text-center">No Accounts Available!</p>
                    </div>';
            }
            ?>
        </div>
    </div>
</body>

</html>