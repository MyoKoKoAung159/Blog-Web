<?php
require 'config/constants.php';
$con = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if(mysqli_errno($con)) {
     die(mysqli_error($connection));
}
?>
