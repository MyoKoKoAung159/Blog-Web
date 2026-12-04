<?php
require 'config/database.php';
if (isset($_POST['submit'])) {
    $user_id = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);
    $firstname = filter_var($_POST['firstname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $lastname = filter_var($_POST['lastname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $userrole = filter_var($_POST['userrole'], FILTER_SANITIZE_NUMBER_INT);

    // Validate input
    if (!$firstname || !$lastname) {
        $_SESSION['edit-user'] = "Invalid form input on edit page";
    } else {
        // Update user in database
        $query = "UPDATE users SET firstname='$firstname', lastname='$lastname', is_admin=$userrole WHERE id=$user_id LIMIT 1";
        $result = mysqli_query($con, $query);

        if (mysqli_errno($con)) {
            $_SESSION['edit-user'] = "Couldn't update user. Try again later.";
        } else {
            $_SESSION['edit-user-success'] = "User updated successfully";
            header('location: ' . ROOT_URL . 'admin/manage-users.php');
            die();
        }
    }
}
else {
    header('location: ' . ROOT_URL . 'admin/manage-users.php');
    die();
}
?>
