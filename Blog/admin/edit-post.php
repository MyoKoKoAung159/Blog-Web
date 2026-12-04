<?php
include 'partials/header.php';
$category_query = "SELECT * FROM categories";
$categories_result = mysqli_query($con, $category_query);

if(isset($_GET['id'])) {
  $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
  $query = "SELECT * FROM posts WHERE id = $id";
  $result = mysqli_query($con, $query);
  $post = mysqli_fetch_assoc($result);
}else{
  header('location: ' . ROOT_URL . 'admin/index.php');
  die();
}
?>


<section class="form_section">
  <div class="container form_section-container">
    <h2>Edit Post</h2>
    <form action="<?= ROOT_URL ?>admin/edit-post-logic.php" enctype="multipart/form-data" method="POST">
      <input type="hidden" name="id" value="<?= $post['id'] ?>" />
      <input type="hidden" name="previous_thumbnail_name" value="<?= $post['thumbnail'] ?>" />
      <input type="text" name="title" value="<?= $post['title'] ?>" placeholder="Title" />
      <select name="category">
        <?php while ($category = mysqli_fetch_assoc($categories_result)): ?>
          <option value="<?= $category['id'] ?>"><?= $category['title'] ?></option>
        <?php endwhile ?>
      </select>

      <textarea rows="10" name="body" id="" placeholder="Body"><?= $post['body']?></textarea>
      <?php if (!empty($_SESSION['user_is_admin'])) : ?>
      <div class="form_control inline">
        <input type="checkbox" name="is_featured" id="is_featured" value="1" checked />
        <label for="is_featured">Featured</label>
      </div>
      <?php endif ?>
      <div class="form_control">
        <label for="thumbnail">Change Thumbnail</label>
        <input type="file" name="thumbnail" id="thumbnail" />
      </div>
      <button type="submit" name="submit" class="btn">Update Post</button>
    </form>
  </div>
</section>


<?php
include '../partials/footer.php';
?>