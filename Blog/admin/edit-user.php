<?php
include 'partials/header.php';

if(isset($_GET['id'])) {
  $user_id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
  $query = "SELECT * FROM users WHERE id = $user_id";
  $result = mysqli_query($con, $query);
  $user = mysqli_fetch_assoc($result);
} else {
  header('location: ' . ROOT_URL . 'admin/manage-users.php');
  die();
}
?>


<section class="form_section">
  <div class="container form_section-container">
    <h2>Edit User</h2>
    <form action="<?= ROOT_URL ?>admin/edit-user-logic.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" value="<?= $user['id'] ?>" name="id"/>
      <input type="text" name="firstname" placeholder="First Name" />
      <input type="text" name="lastname" placeholder="Last Name" />
      <select name="userrole" id="">
        <option value="0">Author</option>
        <option value="1">Admin</option>
      </select>
      <button type="submit" name="submit" class="btn">Update User</button>
    </form>
  </div>
</section>


<?php
include '../partials/footer.php';
?>