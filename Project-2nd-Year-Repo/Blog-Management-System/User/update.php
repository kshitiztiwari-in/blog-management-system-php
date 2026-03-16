<?php

include '../Component/connection.php';

session_start();

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    $user_id = '';
    header('location:home.php');
}
;

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $name = filter_var($name, FILTER_SANITIZE_STRING);

    $email = $_POST['email'];
    $email = filter_var($email, FILTER_SANITIZE_STRING);

    if (!empty($name)) {
        $update_name = $conn->prepare("UPDATE `users` SET name = ? WHERE id = ?");
        $update_name->execute([$name, $user_id]);
    }

    if (!empty($email)) {
        $select_email = $conn->prepare("SELECT * FROM `users` WHERE email = ?");
        $select_email->execute([$email]);
        if ($select_email->rowCount() > 0) {
            $message[] = 'email already taken!';
        } else {
            $update_email = $conn->prepare("UPDATE `users` SET email = ? WHERE id = ?");
            $update_email->execute([$email, $user_id]);
        }
    }

    $empty_pass = 'da39a3ee5e6b4b0d3255bfef95601890afd80709';
    $select_prev_pass = $conn->prepare("SELECT password FROM `users` WHERE id = ?");
    $select_prev_pass->execute([$user_id]);
    $fetch_prev_pass = $select_prev_pass->fetch(PDO::FETCH_ASSOC);
    $prev_pass = $fetch_prev_pass['password'];
    $old_pass = sha1($_POST['old_pass']);
    $old_pass = filter_var($old_pass, FILTER_SANITIZE_STRING);
    $new_pass = sha1($_POST['new_pass']);
    $new_pass = filter_var($new_pass, FILTER_SANITIZE_STRING);
    $confirm_pass = sha1($_POST['confirm_pass']);
    $confirm_pass = filter_var($confirm_pass, FILTER_SANITIZE_STRING);

    if ($old_pass != $empty_pass) {
        if ($old_pass != $prev_pass) {
            $message[] = 'old password not matched!';
        } elseif ($new_pass != $confirm_pass) {
            $message[] = 'confirm password not matched!';
        } else {
            if ($new_pass != $empty_pass) {
                $update_pass = $conn->prepare("UPDATE `users` SET password = ? WHERE id = ?");
                $update_pass->execute([$confirm_pass, $user_id]);
                $message[] = 'password updated successfully!';
            } else {
                $message[] = 'please enter a new password!';
            }
        }
    }

}

?>maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')"
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile</title>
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
    <div>
        <h2 class="mx-auto p-3 fw-bolder">
            <center>Update Profile</center>
        </h2>
    </div>
    <div class="m-2">
        <div class="shadow-lg card border-black mx-auto p-2 mt-5 col-lg-3 text-center">
            <div class="card-body ">
                <form>
                    <div class="p-2">
                        <div class="form-floating mb-3">
                            <input type="text" name="name" class="form-control border-secondary-subtle"
                                id="floatingInput" placeholder="" maxlength="50"
                                oninput="this.value = this.value.replace(/\s/g, '')">
                            <label for="floatingInput"><?= $fetch_profile['name']; ?></label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="email" name="email" class="form-control border-secondary-subtle"
                                id="floatingInput" placeholder="" maxlength="50"
                                oninput="this.value = this.value.replace(/\s/g, '')">
                            <label for="floatingInput"><?= $fetch_profile['email']; ?></label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="password" name="old_pass" class="form-control border-secondary-subtle"
                                id="floatingOldPassword" placeholder="" maxlength="50"
                                oninput="this.value = this.value.replace(/\s/g, '')">
                            <label for="floatingPassword">Old Password</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="password" name="new_pass" class="form-control border-secondary-subtle"
                                id="floatingNewPassword" placeholder="" maxlength="50"
                                oninput="this.value = this.value.replace(/\s/g, '')">
                            <label for="floatingPassword">New Password</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="password" name="confirm_pass" class="form-control border-secondary-subtle"
                                id="floatingConfirmNewPassword" placeholder="" maxlength="50"
                                oninput="this.value = this.value.replace(/\s/g, '')">
                            <label for="floatingPassword">Confirm New Password</label>
                        </div>
                        <div>
                            <button class="btn btn-primary col-lg-6 w-100 ">Update Now</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php include '../Component/user_footer.php'; ?>
</body>

</html>