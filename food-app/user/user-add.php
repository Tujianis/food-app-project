<?php
require_once dirname(__DIR__).'/includes/header.php';
require_once dirname(__DIR__).'/includes/nav.php';
require_once dirname(__DIR__).'/includes/db.php';
require_once dirname(__DIR__).'/includes/auth.php';
require_once dirname(__DIR__).'/includes/authorization.php';
$user = requireLogin(openDatabase());
requireRole($user, array('Admin'));
?>

<section class="management-form-page">
  <div class="management-form-heading">
    <a href="../admin-page.php" class="back-link">&larr; Back to Admin Portal</a>
    <h2>Add User</h2>
    <p>Create an account and assign its application role.</p>
  </div>

  <form action="user-functions.php" name="add_user" method="post" class="management-form-card">
        <input type="hidden" name="form_name" value="add_user">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <div class="form-group">
          <label for="username">Username</label>
          <input id="username" name="username" required>
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
          <label for="role">Role</label>
          <input id="role" name="role" required>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn">Create User</button>
          <a href="../admin-page.php" class="btn btn-secondary">Cancel</a>
        </div>
  </form>
</section>
<?php require_once dirname(__DIR__).'/includes/footer.php'; ?>
