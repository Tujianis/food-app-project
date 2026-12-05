<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$restaurantId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$restaurantId) {
    http_response_code(404);
    exit('Restaurant not found.');
}

$pdo = openDatabase();
requireLogin($pdo);
$restaurant = getRestaurantBrowseDetails($pdo, $restaurantId);
if (!$restaurant) {
    http_response_code(404);
    exit('Restaurant not found.');
}

$followers = getRestaurantFollowerUsernames($pdo, $restaurantId);
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
?>

<section class="account-section">
  <a href="restaurant-detail.php?id=<?= (int)$restaurantId ?>" class="back-link">&larr; Back to Restaurant</a>
  <h2>Followers of <?= escapeHtml($restaurant['restaurant_name']) ?></h2>

  <div class="card" style="margin-top: 1rem;">
    <?php if (!$followers): ?>
      <p>This restaurant does not have any followers yet.</p>
    <?php else: ?>
      <ul class="follower-list">
        <?php foreach ($followers as $follower): ?>
          <li><?= escapeHtml($follower['username']) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
