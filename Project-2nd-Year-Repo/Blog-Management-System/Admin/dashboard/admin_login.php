<?php

include '../../Component/connection.php';

session_start();

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $name = filter_var($name, FILTER_SANITIZE_STRING);
    $pass = sha1($_POST['pass']);
    $pass = filter_var($pass, FILTER_SANITIZE_STRING);

    $select_admin = $conn->prepare("SELECT * FROM `admin` WHERE name = ? AND password = ?");
    $select_admin->execute([$name, $pass]);

    if ($select_admin->rowCount() > 0) {
        $fetch_admin_id = $select_admin->fetch(PDO::FETCH_ASSOC);
        $_SESSION['admin_id'] = $fetch_admin_id['id'];
        header('location:./home_dashboard.php');
    } else {
        $message[] = 'incorrect username or password!';
    }

}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login Page</title>
    <link href="./css/admin_style.css" rel="stylesheet">
    <script src="./Js/admin_script.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy"
        crossorigin="anonymous"></script>

</head>

<body class="bg-secondary">
    <!-- As a heading -->
    <div>
        <nav class="navbar bg-body-tertiary">
            <div class="container-fluid">
                <span class="navbar-brand h1 m-2 p-2 fs-4">Blogo.</span>
            </div>
        </nav>
    </div>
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
    <div class="container m-5 mx-auto text-center ">
        <div class="shadow-lg mx-auto col-lg-4 col-sm-5 border border-black border-2 rounded p-5 bg-body-tertiary">
            <div class="border border-black rounded p-3 bg-body-tertiary">
                <h1 class="fs-3 ">Login</h1>
            </div>
            <form action="" method="POST">
                <div>
                    <div class="form-floating mt-5 m-3 mb-3 g-col-6 g-col-md-4">

                        <input type="text" name="name" maxlength="20" required
                            class="form-control border-secondary-subtle" id="floatingInput" placeholder=""
                            oninput="this.value = this.value.replace(/\s/g, '')">
                        <label for="floatingInput">Admin Name</label>
                    </div>
                    <div class="form-floating m-3 ">
                        <input type="password" name="pass" maxlength="20" required
                            class="form-control border-secondary-subtle" id="floatingPassword" placeholder=""
                            oninput="this.value = this.value.replace(/\s/g, '')">
                        <label for="floatingPassword">Password</label>
                    </div>
                    <div>
                        <div class="d-grid col-6 mx-auto">
                            <button class="btn btn-primary" type="submit" name="submit">Login</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="mt-5 mx-auto col-lg-4 col-sm-5 border border-black border-2 rounded p-2 bg-body-tertiary">
            <div class="m-3 mb-3 g-col-6 g-col-md-4">
                <p class="fw-semibold">Default Username = <span>admin</span> & password = <span>111</span></p>
            </div>
        </div>

    </div>
</body>

</html>