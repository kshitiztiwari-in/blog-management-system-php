<?php

include '../../Component/connection.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
    header('location:admin_login.php');
}

if (isset($_POST['save'])) {

    $post_id = $_GET['id'];
    $title = $_POST['title'];
    $title = filter_var($title, FILTER_SANITIZE_STRING);
    $content = $_POST['content'];
    $content = filter_var($content, FILTER_SANITIZE_STRING);
    $category = $_POST['category'];
    $category = filter_var($category, FILTER_SANITIZE_STRING);
    $status = $_POST['status'];
    $status = filter_var($status, FILTER_SANITIZE_STRING);

    $update_post = $conn->prepare("UPDATE `posts` SET title = ?, content = ?, category = ?, status = ? WHERE id = ?");
    $update_post->execute([$title, $content, $category, $status, $post_id]);

    $message[] = 'post updated!';

    $old_image = $_POST['old_image'];
    $image = $_FILES['image']['name'];
    $image = filter_var($image, FILTER_SANITIZE_STRING);
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = '../../uploaded_img/' . $image;

    $select_image = $conn->prepare("SELECT * FROM `posts` WHERE image = ? AND admin_id = ?");
    $select_image->execute([$image, $admin_id]);

    if (!empty($image)) {
        if ($image_size > 2000000) {
            $message[] = 'images size is too large!';
        } elseif ($select_image->rowCount() > 0 and $image != '') {
            $message[] = 'please rename your image!';
        } else {
            $update_image = $conn->prepare("UPDATE `posts` SET image = ? WHERE id = ?");
            move_uploaded_file($image_tmp_name, $image_folder);
            $update_image->execute([$image, $post_id]);
            if ($old_image != $image and $old_image != '') {
                unlink('../../uploaded_img/' . $old_image);
            }
            $message[] = 'image updated!';
        }
    }


}

if (isset($_POST['delete_post'])) {

    $post_id = $_POST['post_id'];
    $post_id = filter_var($post_id, FILTER_SANITIZE_STRING);
    $delete_image = $conn->prepare("SELECT * FROM `posts` WHERE id = ?");
    $delete_image->execute([$post_id]);
    $fetch_delete_image = $delete_image->fetch(PDO::FETCH_ASSOC);
    if ($fetch_delete_image['image'] != '') {
        unlink('../../uploaded_img/' . $fetch_delete_image['image']);
    }
    $delete_post = $conn->prepare("DELETE FROM `posts` WHERE id = ?");
    $delete_post->execute([$post_id]);
    $delete_comments = $conn->prepare("DELETE FROM `comments` WHERE post_id = ?");
    $delete_comments->execute([$post_id]);
    $message[] = 'post deleted successfully!';

}

if (isset($_POST['delete_image'])) {

    $empty_image = '';
    $post_id = $_POST['post_id'];
    $post_id = filter_var($post_id, FILTER_SANITIZE_STRING);
    $delete_image = $conn->prepare("SELECT * FROM `posts` WHERE id = ?");
    $delete_image->execute([$post_id]);
    $fetch_delete_image = $delete_image->fetch(PDO::FETCH_ASSOC);
    if ($fetch_delete_image['image'] != '') {
        unlink('../../uploaded_img/' . $fetch_delete_image['image']);
    }
    $unset_image = $conn->prepare("UPDATE `posts` SET image = ? WHERE id = ?");
    $unset_image->execute([$empty_image, $post_id]);
    $message[] = 'image deleted successfully!';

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
    <h2 class="mx-auto p-3">
        <center>Edit Post</center>
    </h2>
    </div>

    <div class="mx-auto p-2 col-md-6">
        <div class="card border-black">
            <div class="card-body">
                <?php
                $post_id = $_GET['id'];
                $select_posts = $conn->prepare("SELECT * FROM `posts` WHERE id = ?");
                $select_posts->execute([$post_id]);
                if ($select_posts->rowCount() > 0) {
                    while ($fetch_posts = $select_posts->fetch(PDO::FETCH_ASSOC)) {
                        ?>
                        <form action="" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="old_image" value="<?= $fetch_posts['image']; ?>">
                            <input type="hidden" name="name" value="<?= $fetch_profile['name']; ?>">
                            <div class="form-floating mt-2 mb-3">
                                <select name="category" class="form-select border-secondary-subtle" id="floatingSelect"
                                    aria-label="Floating label select example" required>
                                    <option value="<?= $fetch_posts['status']; ?>" selected><?= $fetch_posts['status']; ?>
                                    </option>
                                    <option value="active">active</option>
                                    <option value="deactive">deactive</option>
                                </select>
                                <label for="floatingSelect">Works with selects</label>
                            </div>
                            <div class="form-floating mb-3 ">
                                <input type="text" name="title" class="form-control border-secondary-subtle" id="floatingInput"
                                    placeholder="" maxlength="100" required value="<?= $fetch_posts['title']; ?>">
                                <label for="floatingInput" value="<?= $fetch_posts['image']; ?>">Post Title</label>
                            </div>
                            <div class="form-floating mt-2">
                                <textarea name="content" class="form-control border-secondary-subtle " style="min-height:300px;"
                                    placeholder="Leave a comment here" id="floatingTextarea3" style="height: 100px" required
                                    maxlength="10000"><?= $fetch_posts['content']; ?></textarea>
                                <label for="floatingTextarea2">Write Content</label>
                            </div>
                            <div class="form-floating mt-2">
                                <select name="category" class="form-select border-secondary-subtle" id="floatingSelect"
                                    aria-label="Floating label select example" required>
                                    <option value="<?= $fetch_posts['category']; ?>" selected><?= $fetch_posts['category']; ?>
                                    </option>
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
                            <div class="m-3 text-center"><?php if ($fetch_posts['image'] != '') { ?>
                                    <img src="../../uploaded_img/<?= $fetch_posts['image']; ?>" class="img-fluid rounded" alt="">
                                    <input type="submit" value="Delete image" class=" w-75 btn btn-danger mt-4" name="delete_image">
                                <?php } ?></div>

                            <div class="mx-auto text-center mt-3 p-3">
                                <div>
                                    <input class="col-md-3 btn btn-primary" type="submit" value="Save post" name="save">
                                    <a class="col-md-3 btn btn-primary" href="View_post.php" class="option-btn">Go Back</a>
                                    <input class="col-md-3 btn btn-primary" type="submit" value="Delete post"
                                        name="delete_post">
                                </div>
                            </div>
                            </from>
                            <?php
                    }
                } else {
                    echo '<div class="m-3 alert alert-danger alert-dismissible d-flex align-items-center" role="alert">
                            <p>No posts Found!</p>
                            </div>';
                    ?>
                    <div class="col text-center">
                        <a href="View_post.php" class="col-md-4 btn btn-warning">view posts</a>
                        <a href="Add_post.php" class="col-md-4 btn btn-warning">add posts</a>
                    </div>
                </div>
            </div>
            <?php
                }
                ?>
    </div>
</body>

</html>