<?php
require_once __DIR__ . '/../includes/db.php';

$restaurantId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$restaurantId) {
  http_response_code(404);
  exit('Restaurant not found.');
}

$pdo = openDatabase();
$restaurant = getRestaurantBrowseDetails($pdo, $restaurantId);
if (!$restaurant) {
  http_response_code(404);
  exit('Restaurant not found.');
}
$foods = getRestaurantFoodsWithRatings($pdo, $restaurantId);
require_once dirname(__DIR__).'/includes/header.php';
require_once dirname(__DIR__).'/includes/nav.php';
?>

    <div style="margin-bottom: 2rem;">
      <a href="../home.php" class="btn btn-secondary" style="margin-bottom: 1rem; display: inline-block;">&larr; Back to Home</a>
      <div style="display: flex; justify-content: space-between; align-items: flex-start;">
        <div>
          <h2><?= escapeHtml($restaurant['restaurant_name']) ?></h2>
          <p style="color: var(--text-muted);"><?= escapeHtml($restaurant['address']) ?></p>
          <p style="margin-top: 0.5rem;">Rating: <?= $restaurant['average_rating'] === null ? 'No ratings yet' : number_format((float)$restaurant['average_rating'], 1) . ' / 5' ?> &bull; Followers: <?= (int)$restaurant['follower_count'] ?></p>
          <p style="margin-top: 0.5rem;"><?= escapeHtml($restaurant['description']) ?></p>
        </div>
        <div>
          <button class="btn" style="margin-right: 0.5rem;">Follow Restaurant</button>
          <a href="../food/food-add.php?restaurant_id=<?= (int)$restaurant['restaurant_ID'] ?>" class="btn">+ Add Food Item</a>
          <a class="btn btn-primary" href="restaurant-delete.php?restaurant_ID=<?=$restaurantId?>">Delete Restaurant</a> 
        </div>
      </div>
    </div>

    <section style="margin-top: 2rem;">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h3>Available Food Items</h3>
        <a href="../review/review-add.php?restaurant_id=<?= (int)$restaurant['restaurant_ID'] ?>" class="btn">+ Write a Review</a>
      </div>
      <table class="food-table">
        <colgroup>
          <col class="food-name-column">
          <col class="food-description-column">
          <col class="food-price-column">
          <col class="food-rating-column">
          <col class="food-actions-column">
        </colgroup>
        <thead>
          <tr>
            <th>Food Item</th>
            <th>Description</th>
            <th>Price</th>
            <th>Rating</th>
            <th>Actions (Owner)</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($foods as $food): ?>
            <?php $foodUrl = '../food/food-detail.php?id=' . (int)$food['food_ID']; ?>
            <tr style="cursor: pointer;" onclick="window.location.href='<?= escapeHtml($foodUrl) ?>'">
              <td><a href="<?= escapeHtml($foodUrl) ?>" style="text-decoration: underline; color: var(--primary-color); font-weight: 600;"><?= escapeHtml($food['name']) ?></a></td>
              <td><?= escapeHtml($food['description']) ?></td>
              <td>$<?= number_format((float)$food['price'], 2) ?></td>
              <td><?= $food['average_rating'] === null ? 'No ratings yet' : number_format((float)$food['average_rating'], 1) . '/5' ?></td>
              <td onclick="event.stopPropagation();">
                <div class="table-actions">
                  <a href="../food/food-edit.php?id=<?= (int)$food['food_ID'] ?>" class="btn table-action-btn">Edit</a>
                  <button class="btn btn-danger table-action-btn">Delete</button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$foods): ?>
            <tr><td colspan="5">No food items have been added yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </section>

<?php require_once dirname(__DIR__).'/includes/footer.php'; ?>

