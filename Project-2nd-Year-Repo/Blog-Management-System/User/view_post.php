<?php

include '../Component/connection.php';

session_start();

if(isset($_SESSION['user_id'])){
    $user_id = $_SESSION['user_id'];
 }else{
    $user_id = '';
 };
 
 // Get the post ID from the URL
 $get_id = isset($_GET['post_id']) ? $_GET['post_id'] : null;

include '../Component/like_post.php';

if(isset($_POST['add_comment'])) {
    // Sanitize form inputs
    $admin_id = filter_var($_POST['admin_id'], FILTER_SANITIZE_STRING);
    $user_name = filter_var($_POST['user_name'], FILTER_SANITIZE_STRING);
    $comment = filter_var($_POST['comment'], FILTER_SANITIZE_STRING);
 
    try {
       // Check if the comment already exists
       $verify_comment = $conn->prepare("SELECT * FROM `comments` WHERE post_id = ? AND admin_id = ? AND user_id = ? AND user_name = ? AND comment = ?");
       $verify_comment->execute([$get_id, $admin_id, $user_id, $user_name, $comment]);
 
       if($verify_comment->rowCount() > 0) {
          $message[] = 'Comment already added!';
       } else {
          // Insert the new comment
          $insert_comment = $conn->prepare("INSERT INTO `comments`(post_id, admin_id, user_id, user_name, comment) VALUES(?,?,?,?,?)");
          $insert_comment->execute([$get_id, $admin_id, $user_id, $user_name, $comment]);
 
          $message[] = 'New comment added!';
       }
    } catch (PDOException $e) {
       // Error handling
       $message[] = 'Failed to add comment: ' . $e->getMessage();
    }
 }
 
 // Display messages for debugging
 if(!empty($message)){
    foreach($message as $msg){
       echo '<p>' . $msg . '</p>';
    }
 }
 
if (isset($_POST['edit_comment'])) {
    $edit_comment_id = $_POST['edit_comment_id'];
    $edit_comment_id = filter_var($edit_comment_id, FILTER_SANITIZE_STRING);
    $comment_edit_box = $_POST['comment_edit_box'];
    $comment_edit_box = filter_var($comment_edit_box, FILTER_SANITIZE_STRING);

    $verify_comment = $conn->prepare("SELECT * FROM `comments` WHERE comment = ? AND id = ?");
    $verify_comment->execute([$comment_edit_box, $edit_comment_id]);

    if ($verify_comment->rowCount() > 0) {
        $message[] = 'comment already added!';
    } else {
        $update_comment = $conn->prepare("UPDATE `comments` SET comment = ? WHERE id = ?");
        $update_comment->execute([$comment_edit_box, $edit_comment_id]);
        $message[] = 'your comment edited successfully!';
    }
}
if (isset($_POST['edit_comment'])) {
    $edit_comment_id = $_POST['edit_comment_id'];
    $edit_comment_id = filter_var($edit_comment_id, FILTER_SANITIZE_STRING);
    $comment_edit_box = $_POST['comment_edit_box'];
    $comment_edit_box = filter_var($comment_edit_box, FILTER_SANITIZE_STRING);
 
    $verify_comment = $conn->prepare("SELECT * FROM `comments` WHERE comment = ? AND id = ?");
    $verify_comment->execute([$comment_edit_box, $edit_comment_id]);
 
    if ($verify_comment->rowCount() > 0) {
        $message[] = 'Comment already exists with the same content!';
    } else {
        $update_comment = $conn->prepare("UPDATE `comments` SET comment = ? WHERE id = ?");
        $update_comment->execute([$comment_edit_box, $edit_comment_id]);
        $message[] = 'Your comment has been edited successfully!';
    }
 }
 // Displaying the post comments
 $select_comments = $conn->prepare("SELECT * FROM `comments` WHERE post_id = ?");
 $select_comments->execute([$get_id]);
 
 if ($select_comments->rowCount() > 0) {
     while ($fetch_comments = $select_comments->fetch(PDO::FETCH_ASSOC)) {
         // Display each comment here
     }
 } else {
     echo '<p class="fw-semibold">No comments added yet!</p>';
 }
 

if (isset($_POST['delete_comment'])) {
    $delete_comment_id = $_POST['comment_id'];
    $delete_comment_id = filter_var($delete_comment_id, FILTER_SANITIZE_STRING);
    $delete_comment = $conn->prepare("DELETE FROM `comments` WHERE id = ?");
    $delete_comment->execute([$delete_comment_id]);
    $message[] = 'comment deleted successfully!';
}
if(!$get_id) {
    header('Location: index.php');  // Redirect to the home page if no post ID is found
    exit;
 }
 
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <!-- icons -->
    <script src="https://kit.fontawesome.com/93e9bca993.js" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
        </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous">
        </script>
</head>

<body>

    <?php include '../Component/user_header.php'; ?>

    <?php
    if (isset($_POST['open_edit_box'])) {
        $comment_id = $_POST['comment_id'];
        $comment_id = filter_var($comment_id, FILTER_SANITIZE_STRING);
        ?>

        <div class="container-md text-center mx-auto p-2 ">
            <div class="shadow border border-dark rounded">
                <p class="text-start p-2 text-light bg-black fw-semibold">edit your comment</p>
                <?php
                $select_edit_comment = $conn->prepare("SELECT * FROM `comments` WHERE id = ?");
                $select_edit_comment->execute([$comment_id]);
                $fetch_edit_comment = $select_edit_comment->fetch(PDO::FETCH_ASSOC);
                ?>
                <form action="" method="POST" class="p-2">
                    <input type="hidden" name="edit_comment_id" value="<?= $comment_id; ?>">
                    <div class="form-floating">
                        <textarea class="form-control" name="comment_edit_box" placeholder="Leave a comment here" id="floatingTextarea2"
                            style="height: 100px"><?= htmlspecialchars($fetch_edit_comment['comment']); ?></textarea>
                        <label for="floatingTextarea2">Please Enter Your
                            Comments</label>
                        <div class="p-2 mt-2 text-start"><button type="submit" class="btn btn-warning"
                                name="edit_comment">edit comment</button>
                            <?php
                            $get_id = isset($_GET['post_id']) ? intval($_GET['post_id']) : 0;
                            ?>
                            <a href="view_post.php?post_id=<?= htmlspecialchars($get_id, ENT_QUOTES, 'UTF-8'); ?>"
                                class="btn btn-danger">
                                cancel edit
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <?php
    }
    ?>
    <div class="container-md text-center mx-auto p-2 ">
        <div>
            <!--php code required-->
            <div class="row align-items-start">
                <?php
                if (isset($_GET['post_id'])) {
                    $get_id = filter_var($_GET['post_id'], FILTER_SANITIZE_STRING);
                } else {
                    die('Post ID is not defined!');
                }
                $select_posts = $conn->prepare("SELECT * FROM `posts` WHERE status = ? AND id = ?");
                $select_posts->execute(['active', $get_id]);

                if ($select_posts->rowCount() > 0) {
                    while ($fetch_posts = $select_posts->fetch(PDO::FETCH_ASSOC)) {

                        $post_id = $fetch_posts['id'];

                        $count_post_comments = $conn->prepare("SELECT * FROM `comments` WHERE post_id = ?");
                        $count_post_comments->execute([$post_id]);
                        $total_post_comments = $count_post_comments->rowCount();

                        $count_post_likes = $conn->prepare("SELECT * FROM `likes` WHERE post_id = ?");
                        $count_post_likes->execute([$post_id]);
                        $total_post_likes = $count_post_likes->rowCount();

                        $confirm_likes = $conn->prepare("SELECT * FROM `likes` WHERE user_id = ? AND post_id = ?");
                        $confirm_likes->execute([$user_id, $post_id]);
                        ?>
                        <div class="col-md mt-4">
                            <div class="shadow-lg border border-dark rounded m-1">
                                <div clas="border border-dark">
                                    <div class="d-flex m-3 p-2 border border-dark border-top-0 border-end-0 border-start-0 ">
                                        <div class="m-1 fs-2"><i class="fa-solid fa-circle-user"></i></div>
                                        <div class="m-1 mt-2"><a
                                                href="author_posts.php?author=<?= $fetch_posts['name']; ?>"><?= $fetch_posts['name']; ?></a>
                                        </div>
                                        <div class="m-1 mt-2"><?= $fetch_posts['date']; ?></div>
                                    </div>
                                    <?php
                                    if ($fetch_posts['image'] != '') {
                                        ?>
                                        <div class="m-3">
                                            <img class="img-fluid rounded" src="../uploaded_img/<?= $fetch_posts['image']; ?>"
                                                class="post-image" alt="">
                                        </div>
                                        <?php
                                    }
                                    ?>
                                    <div class="ms-3 me-3 mb-1 mt-3  p-2">
                                        <div class="m-1 mb-2 text-start fs-3"
                                            style="overflow: hidden; white-space: nowrap; text-overflow: clip; max-width: 100%;">
                                            <?= $fetch_posts['title']; ?>
                                        </div>
                                        <div class="m-1 mb-2 text-start text-break fs-5">
                                            <?= $fetch_posts['content']; ?>
                                        </div>

                                        <div class="m-1 mb-2 text-start"> <i class="fas fa-tag"></i><span>
                                                <?= $fetch_posts['category']; ?></span></div>
                                    </div>
                                    <div class="row justify-content-between border border-dark rounded ms-3 me-3 mb-3 mt-1 p-2">
                                    <div class="col-sm-3">
                                        <button class="btn" style="padding:0 ; margin:0 ;">
                                            <a href="view_post.php?post_id=<?= htmlspecialchars($post_id); ?>">
                                                <i class="fa-regular fa-comment"></i>
                                            </a>
                                        </button>
                                        <span>(<?= htmlspecialchars($total_post_comments); ?>)</span>
                                    </div>     
                                    <!-- Likes Section -->
                                    <div class="col-sm-3">
                                        <form style="padding:0;margin:3px;" method="POST" action="../Component/like_post.php">
                                            <input type="hidden" name="post_id" value="<?= $post_id; ?>">
                                            <button type="submit" class="btn" style="padding:0 ; margin:0 ;color: <?= ($confirm_likes->rowCount() > 0) ? 'red' : 'black'; ?>;">
                                                <i class="<?= ($confirm_likes->rowCount() > 0) ? 'fa-solid fa-heart' : 'fa-regular fa-heart'; ?>"></i>
                                            </button>
                                            <span>(<?= htmlspecialchars($total_post_likes); ?>)</span>
                                        </form>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo '<div class="m-3 alert alert-danger alert-dismissible d-flex align-items-center" role="alert">
                        <p class="text-center">No posts added yet!</p>
                        
                    </div>';
                }
                ?>
            </div>
            <div class="container-md text-center mx-auto p-2 ">
                <a href="post.php"><button class="btn btn-dark text-center mt-5">View All Posts</button></a>
            </div>
        </div>

    </div>
    <section class="comments-container">
        <div class="container-md text-center mx-auto p-2 ">
            <div class="shadow border border-dark rounded">
                <p class="text-start p-2 text-light bg-black fw-semibold">add comment</p>
                <?php
                if ($user_id != '') {
                    $select_admin_id = $conn->prepare("SELECT * FROM `posts` WHERE id = ?");
                    $select_admin_id->execute([$get_id]);
                    $fetch_admin_id = $select_admin_id->fetch(PDO::FETCH_ASSOC);
                    ?>
                    <form action="" method="post" class="add_comment text-start">
                        <input type="hidden" name="admin_id" value="<?= $fetch_admin_id['admin_id']; ?>">
                        <input type="hidden" name="user_name" value="<?= $fetch_profile['name']; ?>">
                        <p class="p-2 ms-2"><i class="fas fa-user"></i><a href="update.php"
                                class="ms-2"><?= $fetch_profile['name']; ?></a>
                        </p>
                        <div class="form-floating p-2">
                            <textarea class="form-control" name="comment" maxlength="1000" cols="30" rows="10"
                                placeholder="Leave a comment here" id="floatingTextarea2" style="height: 100px"
                                required></textarea>
                            <label for="floatingTextarea2">Write your comment...</label>
                            <input type="submit" value="add comment" class="btn btn-primary mt-2" name="add_comment">
                        </div>
                    </form>
                    <?php
                } else {
                    ?>
                    <div class="add-comment p-2">
                        <p class="fw-semibold">please login to add or edit your comment</p>
                        <a href="login.php" class="btn btn-primary">login now</a>
                    </div>
                    <?php
                }
                ?>
            </div>
            <div class="mt-5 mb-3 shadow border border-dark rounded mt-2">
                <p class="text-start p-2 text-light bg-black fw-semibold">post comments</p>
                <div class="user-comments-container">
                    <?php
                    $select_comments = $conn->prepare("SELECT * FROM `comments` WHERE post_id = ?");
                    $select_comments->execute([$get_id]);
                    $get_id = isset($_GET['post_id']) ? intval($_GET['post_id']) : 0;
                    if ($select_comments->rowCount() > 0) {
                        while ($fetch_comments = $select_comments->fetch(PDO::FETCH_ASSOC)) {
                            ?>
                            <div class="show-comments" style="<?php if ($fetch_comments['user_id'] == $user_id) {
                                echo 'order:-1;';
                            } ?>">
                                <div class="comment-user text-start">
                                    <div class="d-flex">
                                        <i class="fs-2 p-2 fas fa-user"></i>
                                        <div class="text-start">
                                            <span><?= $fetch_comments['user_name']; ?></span>
                                            <div><?= $fetch_comments['date']; ?></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="m-2 p-2 text-start text-light fw-semibold bg-dark rounded 
                                    <?= ($fetch_comments['user_id'] == $user_id) ? 'bg-black text-white' : ''; ?>">
                                    <p class="ms-3" style="margin:0 ; padding:0;"><?= $fetch_comments['comment']; ?></p>
                                </div>

                                <?php
                                if ($fetch_comments['user_id'] == $user_id) {
                                    ?>
                                    <form action="" method="POST" class="p-2 text-start">
                                        <input type="hidden" name="comment_id" value="<?= $fetch_comments['id']; ?>">
                                        <button type="submit" class="btn btn-warning" name="open_edit_box">edit comment</button>
                                        <button type="submit" class="btn btn-danger" name="delete_comment"
                                            onclick="return confirm('delete this comment?');">delete comment</button>
                                    </form>
                                    <?php
                                }
                                ?>
                            </div>
                            <?php
                        }
                    } else {
                        echo '<p class="fw-semibold">no comments added yet!</p>';
                    }
                    ?>

                </div>
            </div>
    </section>
    <?php include '../Component/user_footer.php'; ?>
</body>

</html>