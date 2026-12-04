<?php
include 'partials/header.php';
if (!isset($_SESSION['user-id'])): ?>
  <section class="contact">
    <div class="container contact-content">
      <h1>Contact Us</h1>
      <p>Please <a href="signin.php">login</a> to contact our team.</p>
    </div>
  </section>
<?php
else:
  // Get logged-in user data
  $user_id = $_SESSION['user-id'];
  $query = "SELECT username, email FROM users WHERE id=$user_id LIMIT 1";
  $result = mysqli_query($con, $query);
  $user = mysqli_fetch_assoc($result);
?>
  <section class="contact">
    <div class="container contact-content">
      <?php if (isset($_SESSION['success'])): ?>
        <div class="alert_message success container">
          <p><?= $_SESSION['success'];
              unset($_SESSION['success']); ?></p>
        </div>
      <?php elseif (isset($_SESSION['error'])): ?>
        <div class="alert_message error container">
          <p><?= $_SESSION['error'];
              unset($_SESSION['error']); ?></p>
        </div>
      <?php endif; ?>
      <h1>Contact Us</h1>

      <form action="contact-process.php" method="POST" class="contact-form">
        <input type="hidden" name="user_id" value="<?= $user_id ?>">

        <div class="form-group">
          <label for="name">Your Name</label>
          <input type="text" id="name" value="<?= $user['username'] ?>" readonly>
        </div>

        <div class="form-group">
          <label for="email">Your Email</label>
          <input type="email" id="email" value="<?= $user['email'] ?>" readonly>
        </div>

        <div class="form-group">
          <label for="message">Your Message</label>
          <textarea name="message" id="message" rows="6" required placeholder="Write your message..."></textarea>
        </div>

        <button type="submit" name="submit" class="btn">Send Message</button>
      </form>
    </div>
  </section>

<?php endif; ?>

<?php
include 'partials/footer.php';
?>