<?php
require_once dirname(__DIR__).'/includes/header.php';
require_once dirname(__DIR__).'/includes/nav.php';
require_once dirname(__DIR__).'/includes/db.php';
require_once dirname(__DIR__).'/includes/auth.php';
require_once dirname(__DIR__).'/includes/authorization.php';
?>

<section class="management-form-page">
  <div class="management-form-heading">
    <h2>Create New Account</h2>
    <p>Join the platform to post reviews and see restaurants near you</p>
  </div>

  <form action="/user/user-functions.php" name="add_user" method="post" class="management-form-card">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="role" value="user" required>
        <div class="form-group">
          <label for="username">Username</label>
          <input id="username" name="username" required>
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="name">Name</label>
          <input id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
          <input id="email" name="email" required>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn">Create Account</button>
        </div>
  </form>
</section>
<?php require_once dirname(__DIR__).'/includes/footer.php'; ?>