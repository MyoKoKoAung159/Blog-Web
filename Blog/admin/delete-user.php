<?php
require 'config/database.php';

if(isset($_GET['id'])) {
    $user_id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT * FROM users WHERE id = $user_id LIMIT 1";
    $result = mysqli_query($con, $query);
    $user = mysqli_fetch_assoc($result);

    if(mysqli_num_rows($result) == 1){
        $avatar_name = $user['avatar'];
        $avatar_path = '../images/' . $avatar_name;
        if($avatar_path) {
            unlink($avatar_path);
        }
    }

    $thumbnail_query = "SELECT thumbnail FROM posts WHERE author_id = $user_id";
    $thumbnail_result = mysqli_query($con, $thumbnail_query);
    if(mysqli_num_rows($thumbnail_result) > 0) {
        while($thumbnail = mysqli_fetch_assoc($thumbnail_result)) {
            $thumbnail_path = '../images/' . $thumbnail['thumbnail'];
            if($thumbnail_path) {
                unlink($thumbnail_path);
            }
        }
    }


    $delete_query = "DELETE FROM users WHERE id = $user_id LIMIT 1";
    $delete_result = mysqli_query($con, $delete_query);
    if(mysqli_errno($con)) {
        $_SESSION['delete-user'] = "Couldn't delete '{$user['firstname']} '{$user['lastname']}'. Try again later.";
    } else {
        $_SESSION['delete-user-success'] = "'{$user['firstname']} '{$user['lastname']}' deleted successfully";
    }
}
header('location: ' . ROOT_URL . 'admin/manage-users.php');
die();
?>