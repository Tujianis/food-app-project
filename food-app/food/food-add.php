<?php
require_once dirname(__DIR__).'/includes/authorization.php';
require_once dirname(__DIR__).'/includes/auth.php';
require_once dirname(__DIR__).'/includes/db.php';
$pdo = openDatabase();
$user = requireLogin($pdo);
$restaurantId = filter_input(INPUT_GET, 'restaurant_id', FILTER_VALIDATE_INT);
if (!$restaurantId) {
  http_response_code(404);
  exit('Restaurant not found.');
}
requireRestaurantManager($pdo, $user, $restaurantId);
$restaurant = getRestaurantBrowseDetails($pdo, $restaurantId);
if (!$restaurant) {
  http_response_code(404);
  exit('Restaurant not found.');
}
require_once dirname(__DIR__).'/includes/header.php';
require_once dirname(__DIR__).'/includes/nav.php';

?>
    <h2>Add New Food Item</h2>
    
    <form action="food-functions.php" method="POST" style="margin-top: 1.5rem;">
      <input type="hidden" name="form_name" value="add_food">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
      <div class="form-group">
        <label for="foodName">Food Name</label>
        <input type="text" id="foodName" name="food_name" placeholder="e.g. Garlic Shrimp" required>
      </div>

      <div class="form-group">
        <label for="restaurant">Restaurant</label>
        <input type="hidden" name="restaurant_id" value="<?= (int)$restaurantId ?>">
        <input type="text" id="restaurant" name="restaurant" value="<?= escapeHtml($restaurant['restaurant_name']) ?>" readonly>
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" placeholder="Garlic Shrimp with Butter"></textarea>
      </div>

      <div class="form-group">
        <label for="price">Price ($)</label>
        <input type="number" min="0" step="0.01" id="price" name="price" placeholder="18.00" required>
      </div>

      <div class="actions" style="margin-top: 2rem;">
        <button type="submit" class="btn">Save Food Item</button>
        <a href="../restaurant/restaurant-detail.php?id=<?= (int)$restaurantId ?>" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
<?require_once dirname(__DIR__).'/includes/footer.php'?>
