<?php

include '../../Component/connection.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
    header('location:admin_login.php');
}
;

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $name = filter_var($name, FILTER_SANITIZE_STRING);
    $pass = sha1($_POST['pass']);
    $pass = filter_var($pass, FILTER_SANITIZE_STRING);
    $cpass = sha1($_POST['cpass']);
    $cpass = filter_var($cpass, FILTER_SANITIZE_STRING);

    $select_admin = $conn->prepare("SELECT * FROM `admin` WHERE name = ?");
    $select_admin->execute([$name]);

    if ($select_admin->rowCount() > 0) {
        $message[] = 'username already exists!';
    } else {
        if ($pass != $cpass) {
            $message[] = 'confirm passowrd not matched!';
        } else {
            $insert_admin = $conn->prepare("INSERT INTO `admin`(name, password) VALUES(?,?)");
            $insert_admin->execute([$name, $cpass]);
            $message[] = 'new admin registered!';
        }
    }

}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Admin Register Page</title>

    <link href="./css/admin_style.css" rel="stylesheet">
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
    <?php include '../../Component/admin_header.php'; ?>
    <div class="background-1 container m-5 mx-auto text-center ">
        <div class="mx-auto col-lg-4 col-sm-5 border border-black border-2 rounded p-5 bg-body-tertiary">
            <div class="border border-black rounded p-3 bg-body-tertiary">
                <h1 class="fs-3 ">Register</h1>
            </div>
            <form action="" method="POST">
                <div>
                    <div class="form-floating mt-5 m-3 mb-3 g-col-6 g-col-md-4">
                        <input type="name" name="name" maxlength="20" required
                            class="form-control border-secondary-subtle" id="floatingInput" placeholder=""
                            oninput="this.value = this.value.replace(/\s/g, '')">
                        <label for="floatingInput">User Name</label>
                    </div>
                    <div class="form-floating m-3 mb-3 g-col-6 g-col-md-4">
                        <input type="password" name="pass" maxlength="20" required
                            class="form-control border-secondary-subtle" id="floatingPassword" placeholder=""
                            oninput="this.value = this.value.replace(/\s/g, '')">
                        <label for="floatingInput">Password</label>
                    </div>
                    <div class="form-floating m-3 ">
                        <input type="password" name="cpass" maxlength="20" required
                            class="form-control border-secondary-subtle" id="floatingCPassword" placeholder=""
                            oninput="this.value = this.value.replace(/\s/g, '')">
                        <label for="floatingPassword">Confirm Password</label>
                    </div>
                    <div>
                        <p>already have an account? <a href="admin_login.php">login now</a></p>
                        <div class="d-grid col-6 mx-auto">
                            <button class="btn btn-primary" type="submit" name="submit">Login</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>

</html>