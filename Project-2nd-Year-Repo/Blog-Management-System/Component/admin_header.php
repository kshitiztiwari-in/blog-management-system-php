<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login Page</title>
    <script src="https://kit.fontawesome.com/93e9bca993.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="./css/admin_style.css">
    <script src="./Js/admin_script.js"></script>
</head>

<body>
    <nav
        class="shadow fixed-top navbar navbar-expand-lg bg-body-tertiary border border-black border-top-0 border-end-0 border-start-0 ">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Blogo.</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="./home_dashboard.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="./Add_post.php">Add Post</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="./View_post.php">View Post</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="./Accounts.php">Accounts</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Profile
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="./update_profile.php">Update Profile</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="./admin_login.php">Login</a></li>
                            <li><a class="dropdown-item" href="./admin_register.php">Register</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../../Component/admin_logout.php">Logout <i
                        style="font-size:12px;" class="fa-solid fa-right-from-bracket"></span></i></a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="mt-5 p-4"><!-- top margin for all pages--></div>
    <?php
    if (isset($message)) {
        foreach ($message as $messagee) {
            echo '   
                    <div class="m-3 alert alert-danger alert-dismissible d-flex align-items-center" role="alert">
                        <p>' . $messagee . '</p>
                        <button class="btn-close" type="button" data-bs-dismiss="alert"></button>
                    </div>';
        }
    }
    ?>
</body>

</html>