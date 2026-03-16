<?php

include '../../Component/connection.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
    header('location:admin_login.php');
}

if (isset($_POST['publish'])) {

    $name = $_POST['name'];
    $name = filter_var($name, FILTER_SANITIZE_STRING);
    $title = $_POST['title'];
    $title = filter_var($title, FILTER_SANITIZE_STRING);
    $content = $_POST['content'];
    $content = filter_var($content, FILTER_SANITIZE_STRING);
    $category = $_POST['category'];
    $category = filter_var($category, FILTER_SANITIZE_STRING);
    $status = 'active';

    $image = $_FILES['image']['name'];
    $image = filter_var($image, FILTER_SANITIZE_STRING);
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = '../../uploaded_img/' . $image;

    $select_image = $conn->prepare("SELECT * FROM `posts` WHERE image = ? AND admin_id = ?");
    $select_image->execute([$image, $admin_id]);

    if (isset($image)) {
        if ($select_image->rowCount() > 0 and $image != '') {
            $message[] = 'image name repeated!';
        } elseif ($image_size > 2000000) {
            $message[] = 'images size is too large!';
        } else {
            move_uploaded_file($image_tmp_name, $image_folder);
        }
    } else {
        $image = '';
    }

    if ($select_image->rowCount() > 0 and $image != '') {
        $message[] = 'please rename your image!';
    } else {
        $insert_post = $conn->prepare("INSERT INTO `posts`(admin_id, name, title, content, category, image, status) VALUES(?,?,?,?,?,?,?)");
        $insert_post->execute([$admin_id, $name, $title, $content, $category, $image, $status]);
        $message[] = 'post published!';
    }

}

if (isset($_POST['draft'])) {

    $name = $_POST['name'];
    $name = filter_var($name, FILTER_SANITIZE_STRING);
    $title = $_POST['title'];
    $title = filter_var($title, FILTER_SANITIZE_STRING);
    $content = $_POST['content'];
    $content = filter_var($content, FILTER_SANITIZE_STRING);
    $category = $_POST['category'];
    $category = filter_var($category, FILTER_SANITIZE_STRING);
    $status = 'deactive';

    $image = $_FILES['image']['name'];
    $image = filter_var($image, FILTER_SANITIZE_STRING);
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = '../../uploaded_img/' . $image;

    $select_image = $conn->prepare("SELECT * FROM `posts` WHERE image = ? AND admin_id = ?");
    $select_image->execute([$image, $admin_id]);

    if (isset($image)) {
        if ($select_image->rowCount() > 0 and $image != '') {
            $message[] = 'image name repeated!';
        } elseif ($image_size > 2000000) {
            $message[] = 'images size is too large!';
        } else {
            move_uploaded_file($image_tmp_name, $image_folder);
        }
    } else {
        $image = '';
    }

    if ($select_image->rowCount() > 0 and $image != '') {
        $message[] = 'please rename your image!';
    } else {
        $insert_post = $conn->prepare("INSERT INTO `posts`(admin_id, name, title, content, category, image, status) VALUES(?,?,?,?,?,?,?)");
        $insert_post->execute([$admin_id, $name, $title, $content, $category, $image, $status]);
        $message[] = 'draft saved!';
    }

}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy"
        crossorigin="anonymous"></script>

    <link rel="stylesheet" href="../css/admin_style.css">
    <script src="../Js/admin_script.js"></script>
</head>

<body class="bg-body-secondary">
    <?php include '../../Component/admin_header.php'; ?>
    <h2 class="mx-auto p-3 fw-bolder">
        <center>Add New Post</center>
    </h2>
    </div>
    <div class="mx-auto p-2 col-md-6">
        <div class="shadow-lg card border-black">
            <div class="card-body">
                <form action="" method="post" enctype="multipart/form-data">
                    <?php
                    $fetch_profile = null; // Initialize the variable to avoid warnings
                    
                    $select_profile = $conn->prepare("SELECT name FROM `admin` WHERE id = ?");
                    $select_profile->execute([$admin_id]);
                    if ($select_profile->rowCount() > 0) {
                        $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
                    } else {
                        $fetch_profile = ['name' => 'Unknown']; // Fallback if no admin is found
                    }
                    ?>

                    <input type="hidden" name="name"
                        value="<?= htmlspecialchars($fetch_profile['name'] ?? 'Unknown'); ?>">

                    <div class="form-floating mb-3 ">
                        <input type="text" name="title" class="form-control border-secondary-subtle" id="floatingInput"
                            placeholder="" maxlength="100" required>
                        <label for="floatingInput">Post Title</label>
                    </div>
                    <div class="form-floating mt-2">
                        <textarea name="content" class="form-control border-secondary-subtle " style="min-height:300px;"
                            placeholder="Leave a comment here" id="floatingTextarea3" style="height: 100px" required
                            maxlength="10000"></textarea>
                        <label for="floatingTextarea2">Write Content</label>
                    </div>
                    <div class="form-floating mt-2">
                        <select name="category" class="form-select border-secondary-subtle" id="floatingSelect"
                            aria-label="Floating label select example" required>
                            <option value="" selected disabled>-- select category* </option>
                            <option value="nature">nature</option>
                            <option value="education">education</option>
                            <option value="pets and animals">pets and animals</option>
                            <option value="technology">technology</option>
                            <option value="fashion">fashion</option>
                            <option value="entertainment">entertainment</option>
                            <option value="gaming">gaming</option>
                            <option value="music">music</option>
                            <option value="sports">sports</option>
                            <option value="news">news</option>
                            <option value="lifestyle">lifestyle</option>
                            <option value="personal">personal</option>
                            <option value="health and fitness">health and fitness</option>
                            <option value="business">business</option>
                            <option value="shopping">shopping</option>
                        </select>
                        <label for="floatingSelect">Works with selects</label>
                    </div>
                    <div class="input-group mt-2">
                        <input type="file" name="image" class="form-control border-secondary-subtle"
                            id="inputGroupFile04" aria-describedby="inputGroupFileAddon04" aria-label="Upload"
                            accept="image/jpg, image/jpeg, image/png, image/webp">

                    </div>
                    <div class="mx-auto text-center mt-3 p-3">
                        <div>
                            <input class="col-md-5 btn btn-primary" type="submit" value="Publish Post" name="publish">
                            <input class="col-md-5 btn btn-primary" type="submit" value="Save As Draft" name="draft">
                        </div>
                    </div>
                    </from>
            </div>
        </div>
    </div>
</body>

</html>