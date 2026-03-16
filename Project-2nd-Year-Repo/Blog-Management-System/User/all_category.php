<?php

include '../Component/connection.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

include '../Component/like_post.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Categories</title>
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
<body>
    <?php include '../Component/user_header.php'; ?>
    <div class="text-center fs-1 m-3 fw-bolder">Categories</div>
    <div class="col-md-12 mx-auto p-2">
        <div class="shadow-lg col-md-7 border border-black rounded mx-auto m-3 p-4">
        <div class=" m-1 p-3 fs-3"><span class="p-3 border border-black rounded me-3">1</span><a href="category.php?category=nature">Nature</a></div>
        <div class=" m-1 p-3 fs-3"><span class="p-3 border border-black rounded me-3">2</span><a href="category.php?category=education">Education</a></div>
        <div class=" m-1 p-3 fs-3"><span class="p-3 border border-black rounded me-3">3</span><a href="category.php?category=music">Music</a></div>
        <div class=" m-1 p-3 fs-3"><span class="p-3 border border-black rounded me-3">4</span><a href="category.php?category=gaming">Gaming</a></div>
        <div class=" m-1 p-3 fs-3"><span class="p-3 border border-black rounded me-3">5</span><a href="category.php?category=personal">Personal</a></div>
        <div class=" m-1 p-3 fs-3"><span class="p-3 border border-black rounded me-3">6</span><a href="category.php?category=pets and animals">Pets & Animals</a></div>
        <div class=" m-1 p-3 fs-3"><span class="p-3 border border-black rounded me-3">7</span><a href="category.php?category=entertaniment">Entertaniment</a></div>
        <div class=" m-1 p-3 fs-3"><span class="p-3 border border-black rounded me-3">8</span><a href="category.php?category=fashion">Fashion</a></div>
        <div class=" m-1 p-3 fs-3"><span class="p-3 border border-black rounded me-3">9</span><a href="category.php?category=technology">Technology</a></div>
        <div class=" m-1 p-3 fs-3"><span class="p-3 border border-black rounded me-3">10</span><a href="category.php?category=sports">Sports</a></div>
        <div class=" m-1 p-3 fs-3"><span class="p-3 border border-black rounded me-3">11</span><a href="category.php?category=news">News</a></div>
        <div class=" m-1 p-3 fs-3"><span class="p-3 border border-black rounded me-3">12</span><a href="category.php?category=lifestyle">Life Style</a></div>
        <div class=" m-1 p-3 fs-3"><span class="p-3 border border-black rounded me-3">13</span><a href="category.php?category=health and fitness">Health & Fitness</a></div>
        <div class=" m-1 p-3 fs-3"><span class="p-3 border border-black rounded me-3">14</span><a href="category.php?category=business">Business</a></div>
        <div class=" m-1 p-3 fs-3"><span class="p-3 border border-black rounded me-3">15</span><a href="category.php?category=shopping">Shopping</a></div></div>
    </div>
    <?php include '../Component/user_footer.php'; ?>
</body>

</html>