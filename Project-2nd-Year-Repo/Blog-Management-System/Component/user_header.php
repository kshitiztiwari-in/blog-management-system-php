<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login Page</title>

    <!--Backup-->
    <!-- <link href="./bootstrap-5.3.3-dist/css/bootstrap.css" rel="stylesheet">
    <script src="./bootstrap-5.3.3-dist/js/bootstrap.js"></script> -->

    <!-- icon -->
    <!-- <script src="https://kit.fontawesome.com/93e9bca993.js" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy"
        crossorigin="anonymous"></script> 
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous"> -->

    <!-- My css -->
    <link href="../User/css/user_style.css" rel="stylesheet">
</head>

<body>
    <nav
        class="shadow fixed-top navbar navbar-expand-lg bg-body-tertiary border border-black border-top-0 border-end-0 border-start-0 ">
        <div class="container-fluid">
            <a class="navbar-brand ms-2 mt-2 mb-2 fs-4" href="#">Blogo.</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo02"
                aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
                <form class="d-flex col-md-4 mx-auto mt-2 mb-2" role="search" action="../User/search.php" method="POST">
                    <input class="form-control border-secondary-subtle me-2 fs-4" name="search_box" type="search"
                        placeholder="Search for Blogs" aria-label="Search" required>
                    <button class="btn btn-outline-secondary" type="submit" name="search_btn"><i
                            class="fa-solid fa-magnifying-glass fs-4"></i></button>
                </form>
                <div class="d-flex">
                    <div class="">
                        <button class="btn btn-outline-secondary dropdown-toggle mt-2 mb-2" type="button"
                            id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-bars fs-2"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-lg-end m-2" id="dp1">
                            <li><a class="dropdown-item fs-5 active" href="../User/home.php">Home</a></li>
                            <li><a class="dropdown-item fs-5" href="../User/post.php">Posts</a></li>
                            <li><a class="dropdown-item fs-5" href="../User/all_category.php">Category</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item fs-5" href="../User/authors.php">Authors</a></li>
                        </ul>
                    </div>
                    <?php
                    $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
                    $select_profile->execute([$user_id]);
                    if ($select_profile->rowCount() > 0) {
                        $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
                        ?>
                        <div class="">
                            <button class="btn btn-outline-secondary dropdown-toggle dropend mt-2 mb-2 ms-2" type="button"
                                id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-regular fa-user fs-2"></i>
                            </button>
                            <style>
                                .dropdown-toggle::after {
                                    display: none !important;
                                }
                            </style>
                            <ul class="dropdown-menu dropdown-menu-lg-end dropdown-menu-sm-start m-2" id="dp2">
                                <li><a class="dropdown-item fs-5" href="update.php">Update</a></li>
                                <li><a class="dropdown-item fs-5" href="login.php">Login</a></li>
                                <li><a class="dropdown-item fs-5" href="Register.php">Register</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item fs-5" href="../Component/user_logout.php">Logout <i
                                            class="fa-solid fa-right-from-bracket"></span></i></a></li>
                            </ul>
                        </div>
                        <?php
                    } else {
                        ?>
                        <div class="">
                            <button class="btn btn-outline-secondary dropdown-toggle dropend mt-2 mb-2 ms-2" type="button"
                                id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-regular fa-user fs-2"></i>
                            </button>
                            <style>
                                .dropdown-toggle::after {
                                    display: none !important;
                                }
                            </style>
                            <ul class="dropdown-menu dropdown-menu-lg-end dropdown-menu-sm-start m-2 text-center">
                                <li>
                                    <p class="fs-5 bold">Login First!</p>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item fs-5" href="login.php"><i
                                            class="fa-solid fa-right-to-bracket"></i> Login</a></li>
                            </ul>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </nav>
    <div class="mt-5 p-1"><!-- top margin for all pages--></div>
    <?php
    if (isset($message)) {
        foreach ($message as $message) {
            echo '   
                    <div class="m-3 alert alert-danger alert-dismissible d-flex align-items-center" role="alert">
                        <p>' . $message . '</p>
                        <button class="btn-close" type="button" data-bs-dismiss="alert"></button>
                    </div>';
        }
    }
    ?>
</body>

</html>