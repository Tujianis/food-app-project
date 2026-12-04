<?php
require_once dirname(__DIR__).'/includes/header.php';
require_once dirname(__DIR__).'/includes/nav.php';
require_once dirname(__DIR__).'/includes/db.php';
require_once dirname(__DIR__).'/includes/auth.php';
require_once dirname(__DIR__).'/includes/authorization.php';
$user = requireLogin(openDatabase());
requireRole($user, array('Admin', 'user'));
?>

<section class="management-form-page">
  <div class="management-form-heading">
    <a href="../admin-page.php" class="back-link">&larr; Back to Admin Portal</a>
    <h2>Add Restaurant</h2>
    <p>Enter the restaurant and owner information to create a new listing.</p>
  </div>

  <form action="restaurant-functions.php" name="add_restaurant" method="post" class="management-form-card">
        <input type="hidden" name="form_name" value="add_restaurant">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="user_ID" value="<?=$_SESSION['user_id']?>">
        <div class="form-group">
          <label for="restaurant_name">Restaurant Name</label>
          <input id="restaurant_name" name="restaurant_name" required>
        </div>
        <div class="form-group">
          <label for="description">Description</label>
          <input id="description" name="description" required>
        </div>
        <div class="form-group">
          <label for="address">Address</label>
          <input id="address" name="address" required>
        </div>
        <div class="form-group">
          <label for="owner_name">Owner Name</label>
          <input id="owner_name" name="owner_name" required>
        </div>
        <div class="form-group">
          <label for="phone">Phone</label>
          <input id="phone" name="phone" required>
        </div>
        <div class="form-group">
          <label for="email">Email</label>
          <input id="email" name="email" required>
        </div>
        <div class="form-group">
          <label for="type">Type</label>
          <input id="type" name="type" required>
        </div>
        <div class="form-group">
          <label for="membership">Membership</label>
          <select id="membership" name="membership" required>
              <option value="Premium">Premium - $35.99</option>
              <option value="Basic">Basic - Free</option>
          </select>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn">Create Restaurant</button>
          <a href="../admin-page.php" class="btn btn-secondary">Cancel</a>
        </div>

  </form>
</section>

<?php require_once dirname(__DIR__).'/includes/footer.php'; ?>
