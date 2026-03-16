<?php

include '../Component/connection.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

if(isset($_POST['submit'])){

   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $pass = sha1($_POST['pass']);
   $pass = filter_var($pass, FILTER_SANITIZE_STRING);
   $cpass = sha1($_POST['cpass']);
   $cpass = filter_var($cpass, FILTER_SANITIZE_STRING);

   $select_user = $conn->prepare("SELECT * FROM `users` WHERE email = ?");
   $select_user->execute([$email]);
   $row = $select_user->fetch(PDO::FETCH_ASSOC);

   if($select_user->rowCount() > 0){
      $message[] = 'email already exists!';
   }else{
      if($pass != $cpass){
         $message[] = 'confirm password not matched!';
      }else{
         $insert_user = $conn->prepare("INSERT INTO `users`(name, email, password) VALUES(?,?,?)");
         $insert_user->execute([$name, $email, $cpass]);
         $select_user = $conn->prepare("SELECT * FROM `users` WHERE email = ? AND password = ?");
         $select_user->execute([$email, $pass]);
         $row = $select_user->fetch(PDO::FETCH_ASSOC);
         if($select_user->rowCount() > 0){
            $_SESSION['user_id'] = $row['id'];
            header('location:home.php');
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
    <title>User Register Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- icons -->
    <script src="https://kit.fontawesome.com/93e9bca993.js" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy"
        crossorigin="anonymous"></script>
</head>
<body class="bg-secondary">


    <?php include '../Component/user_header.php'; ?>
    <div class="background-1 container m-5 mx-auto text-center ">
        <div class="shadow-lg mx-auto col-lg-4 col-sm-5 border border-black border-2 rounded p-5 bg-body-tertiary">
            <div class="border border-black rounded p-3 bg-body-tertiary">
                <h1 class="fs-3 fw-bolder ">Register</h1>
            </div>
            <form action="" method="post">
            <div>
                <div class="form-floating mt-5 m-3 mb-3 g-col-6 g-col-md-4">
                    <input type="text" name="name" class="form-control" id="floatingInput" placeholder="" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
                    <label for="floatingInput">User Name</label>
                </div>
                <div class="form-floating m-3 ">
                    <input type="email" name="email" class="form-control" id="floatingEmail" placeholder="" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
                    <label for="floatingPassword">Email</label>
                </div>
                <div class="form-floating m-3 mb-3 g-col-6 g-col-md-4">
                    <input type="password" name="pass" class="form-control" id="floatingPassword" placeholder="" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
                    <label for="floatingInput">Password</label>
                </div>
                <div class="form-floating m-3 ">
                    <input type="password" name="cpass" class="form-control" id="floatingCPassword" placeholder="" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
                    <label for="floatingPassword">Confirm Password</label>
                </div>
                <div>
                    <p>already have an account? <a href="login.php">login now</a></p>
                    <div class="d-grid col-6 mx-auto">
                        <button class="btn btn-primary" name="submit" type="submit">Register</button>
                    </div>
                </div>
            </div>
            </form>
        </div>
    </div>
    <?php include '../Component/user_footer.php'; ?>
</body>

</html>