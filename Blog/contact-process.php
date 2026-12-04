<?php
require 'config/database.php';

if (isset($_POST['submit'])) {
    $user_id = $_POST['user_id'];
    $message = mysqli_real_escape_string($con, $_POST['message']);

    if (empty($message)) {
        header("Location: contact.php?error=Message cannot be empty.");
        exit;
    }

    $query = "INSERT INTO contact_messages (user_id, message) 
              VALUES ('$user_id', '$message')";
    $result = mysqli_query($con, $query);

    if ($result) {
        $_SESSION['success'] = "Message sent successfully.";
    } else {
        $_SESSION['error'] = "Something went wrong. Try again.";
    }
    header("Location: contact.php");
    exit;
} else {
    header("Location: contact.php");
    exit;
}