<?php

include '../../Component/connection.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:admin_login.php');
}

if(isset($_POST['submit'])){

   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);

   if(!empty($name)){
      $select_name = $conn->prepare("SELECT * FROM `admin` WHERE name = ?");
      $select_name->execute([$name]);
      if($select_name->rowCount() > 0){
         $message[] = 'username already taken!';
      }else{
         $update_name = $conn->prepare("UPDATE `admin` SET name = ? WHERE id = ?");
         $update_name->execute([$name, $admin_id]);
      }
   }

   $empty_pass = 'da39a3ee5e6b4b0d3255bfef95601890afd80709';
   $select_old_pass = $conn->prepare("SELECT password FROM `admin` WHERE id = ?");
   $select_old_pass->execute([$admin_id]);
   $fetch_prev_pass = $select_old_pass->fetch(PDO::FETCH_ASSOC);
   $prev_pass = $fetch_prev_pass['password'];
   $old_pass = sha1($_POST['old_pass']);
   $old_pass = filter_var($old_pass, FILTER_SANITIZE_STRING);
   $new_pass = sha1($_POST['new_pass']);
   $new_pass = filter_var($new_pass, FILTER_SANITIZE_STRING);
   $confirm_pass = sha1($_POST['confirm_pass']);
   $confirm_pass = filter_var($confirm_pass, FILTER_SANITIZE_STRING);

   if($old_pass != $empty_pass){
      if($old_pass != $prev_pass){
         $message[] = 'old password not matched!';
      }elseif($new_pass != $confirm_pass){
         $message[] = 'confirm password not matched!';
      }else{
         if($new_pass != $empty_pass){
            $update_pass = $conn->prepare("UPDATE `admin` SET password = ? WHERE id = ?");
            $update_pass->execute([$confirm_pass, $admin_id]);
            $message[] = 'password updated successfully!';
         }else{
            $message[] = 'please enter a new password!';
         }
      }
   }

}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="./Js/admin_script.js"></script>
    <script src="./bootstrap-5.3.3-dist/js/bootstrap.js"></script>
    <link rel="stylesheet" href="./bootstrap-5.3.3-dist/css/bootstrap.css">
    <link rel="stylesheet" href="./css/admin_style.css">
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
        <h2 class="mx-auto p-5">
            <center>Update Profile</center>
        </h2>
    </div>
    <div>
        <div class="shadow-lg card border-black mx-auto p-2 mt-5 col-lg-3 text-center">
            <div class="card-body ">
                <form action="" method="POST">
                    <div class="p-2">
                        <div class="form-floating mb-3">
                            <input type="text" name="name" maxlength="20" class="form-control border-secondary-subtle" id="floatingInput"
                                oninput="this.value = this.value.replace(/\s/g, '')" placeholder="">
                            <label for="floatingInput">New User Name</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="password" name="old_pass" maxlength="20" class="form-control border-secondary-subtle" id="floatingOldPassword"
                                placeholder="">
                            <label for="floatingPassword">Old Password</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="password" name="new_pass" maxlength="20" class="form-control border-secondary-subtle" id="floatingNewPassword"
                                placeholder="">
                            <label for="floatingPassword">New Password</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="password" name="confirm_pass" maxlength="20" class="form-control border-secondary-subtle"
                                id="floatingConfirmNewPassword" placeholder="">
                            <label for="floatingPassword">Confirm New Password</label>
                        </div>
                        <div>
                            <button type="submit" value="update now" name="submit" class="btn btn-primary col-lg-6 ">Update Now</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>