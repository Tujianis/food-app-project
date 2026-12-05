<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/authorization.php';

$restaurantId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$restaurantId) {
  http_response_code(404);
  exit('Restaurant not found.');
}

$pdo = openDatabase();
$user = requireLogin($pdo);
$restaurant = getRestaurantBrowseDetails($pdo, $restaurantId);
if (!$restaurant) {
  http_response_code(404);
  exit('Restaurant not found.');
}
$member = selectMemberFromUserId($pdo, $user['user_ID']);
$isFollowed = getUserFollowsRestaurant($pdo, $member['member_ID'], $restaurantId);
$foods = getRestaurantFoodsWithRatings($pdo, $restaurantId);
$canManageRestaurant = canManageRestaurant($pdo, $user, $restaurantId);
require_once dirname(__DIR__).'/includes/header.php';
require_once dirname(__DIR__).'/includes/nav.php';
?>

    <div style="margin-bottom: 2rem;">
      <a href="../home.php" class="back-link">&larr; Back to Home</a>
      <div style="display: flex; justify-content: space-between; align-items: flex-start;">
        <div>
          <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
            <h2><?= escapeHtml($restaurant['restaurant_name']) ?></h2>
            <?php if($isFollowed): ?>
              <form action="../follow/follow.php" name="delete_follow" method="post">
                <input type="hidden" name="form_name" value="delete_follow">
                <input type="hidden" name="member_ID" value="<?=$member['member_ID']?>">
                <input type="hidden" value="<?=$restaurantId?>" name="restaurant_ID">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit" class="btn btn-secondary">Unfollow</button>
              </form>
            <?php else: ?>
              <form action="../follow/follow.php" name="add_follow" method="post">
                <input type="hidden" name="form_name" value="add_follow">
                <input type="hidden" name="member_ID" value="<?=$member['member_ID']?>">
                <input type="hidden" value="<?=$restaurantId?>" name="restaurant_ID">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit" class="btn btn-secondary">Follow</button>
              </form>
            <?php endif ?>
          </div>
          <p style="color: var(--text-muted);"><?= escapeHtml($restaurant['address']) ?></p>
          <p style="margin-top: 0.5rem;">Rating: <?= $restaurant['average_rating'] === null ? 'No ratings yet' : number_format((float)$restaurant['average_rating'], 1) . ' / 5' ?> &bull; <a href="restaurant-followers.php?id=<?= (int)$restaurantId ?>" class="follower-link">Followers: <?= (int)$restaurant['follower_count'] ?></a></p>
          <p style="margin-top: 0.5rem;"><?= escapeHtml($restaurant['description']) ?></p>
        </div>
        <?php if ($canManageRestaurant): ?>
          <div class="actions">
            <a class="btn" href="restaurant-edit.php?restaurant_ID=<?= (int)$restaurantId ?>">Edit Restaurant</a>
            <a class="btn btn-danger" href="restaurant-delete.php?restaurant_ID=<?= (int)$restaurantId ?>">Delete Restaurant</a>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <section style="margin-top: 2rem;">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h3>Available Food Items</h3>
        <div class="actions">
          <a href="../review/review-add.php?restaurant_id=<?= (int)$restaurant['restaurant_ID'] ?>" class="btn">+ Write a Review</a>
          <?php if ($canManageRestaurant): ?>
            <a href="../food/food-add.php?restaurant_id=<?= (int)$restaurant['restaurant_ID'] ?>" class="btn">+ Add Food Item</a>
          <?php endif; ?>
        </div>
      </div>
      <table class="food-table">
        <colgroup>
          <col class="food-name-column">
          <col class="food-description-column">
          <col class="food-price-column">
          <col class="food-rating-column">
          <?php if ($canManageRestaurant): ?><col class="food-actions-column"><?php endif; ?>
        </colgroup>
        <thead>
          <tr>
            <th>Food Item</th>
            <th>Description</th>
            <th>Price</th>
            <th>Rating</th>
            <?php if ($canManageRestaurant): ?><th>Actions (Owner)</th><?php endif; ?>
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
              <?php if ($canManageRestaurant): ?><td onclick="event.stopPropagation();">
                <div class="table-actions">
                  <a href="../food/food-edit.php?id=<?= (int)$food['food_ID'] ?>" class="btn table-action-btn">Edit</a>
                  <form action="../food/food-delete.php" method="POST"
                     onsubmit="return confirm('Are you sure you want to delete this food item? This cannot be undone.');">
                    <input type="hidden" name="id" value="<?= (int)$food['food_ID'] ?>">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" class="btn btn-danger table-action-btn">Delete</button>
                  </form>
                </div>
              </td><?php endif; ?>
            </tr>
          <?php endforeach; ?>
          <?php if (!$foods): ?>
            <tr><td colspan="<?= $canManageRestaurant ? 5 : 4 ?>">No food items have been added yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </section>

<?php require_once dirname(__DIR__).'/includes/footer.php'; ?>
