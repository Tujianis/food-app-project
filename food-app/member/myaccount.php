<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/authorization.php';

$pdo = openDatabase();
$user = requireLogin($pdo);
requireRole($user, array('user'));

$memberId = getMemberIdForUser($pdo, $user['user_ID']);
if ($memberId === null) {
    http_response_code(403);
    exit('No member profile is associated with this account.');
}

$member = selectMemberUserInfo($pdo, $memberId);
$followedRestaurants = getFollowedRestaurantsWithDetails($pdo, $memberId);
$reviews = getMemberReviewsWithDetails($pdo, $memberId);
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
?>

<section class="account-section">
  <h2>My Account</h2>
  <div class="account-details-card">
    <dl class="account-details">
      <dt>Name</dt>
      <dd><?= escapeHtml($member['name']) ?></dd>
      <dt>Email Address</dt>
      <dd><?= escapeHtml($member['email']) ?></dd>
      <dt>Username</dt>
      <dd><?= escapeHtml($member['username']) ?></dd>
    </dl>
  </div>
</section>

<section class="account-section">
  <h2>Favorite Restaurants</h2>
  <table class="account-table">
    <thead>
      <tr>
        <th>Restaurant Name</th>
        <th>Average Rating</th>
        <th>Total Reviews</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($followedRestaurants as $restaurant): ?>
        <?php $restaurantUrl = '../restaurant/restaurant-detail.php?id=' . (int)$restaurant['restaurant_ID']; ?>
        <tr class="clickable-row" onclick="window.location.href='<?= escapeHtml($restaurantUrl) ?>'">
          <td><a href="<?= escapeHtml($restaurantUrl) ?>" class="table-link"><?= escapeHtml($restaurant['restaurant_name']) ?></a></td>
          <td><?= $restaurant['average_rating'] === null ? 'No ratings yet' : number_format((float)$restaurant['average_rating'], 1) . ' / 5' ?></td>
          <td><?= (int)$restaurant['review_count'] ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$followedRestaurants): ?>
        <tr><td colspan="3">You are not following any restaurants yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</section>

<section class="account-section">
  <div class="account-section-heading">
    <h2>My Reviews</h2>
    <a href="../review/review-add.php" class="btn">+ Write a Review</a>
  </div>

  <?php if (!$reviews): ?>
    <div class="card"><p>You have not submitted any reviews yet.</p></div>
  <?php else: ?>
    <?php foreach ($reviews as $review): ?>
      <article class="card review-card">
        <div class="review-card-heading">
          <div>
            <h3><?= escapeHtml($review['food_name']) ?></h3>
            <p class="review-restaurant-name"><?= escapeHtml($review['restaurant_name']) ?></p>
          </div>
          <span class="review-date"><?= escapeHtml($review['date']) ?></span>
        </div>
        <p class="review-rating">Rating: <?= (int)$review['rating'] ?> / 5</p>
        <p class="review-text"><?= escapeHtml($review['review_text']) ?></p>
        <div class="actions">
          <a href="../review/review-edit.php?id=<?= (int)$review['review_ID'] ?>" class="btn">Edit</a>
          <form action="../review/review-delete.php" method="post" onsubmit="return confirm('Delete this review?');">
            <input type="hidden" name="csrf_token" value="<?= escapeHtml($_SESSION['csrf_token']) ?>">
            <input type="hidden" name="review_id" value="<?= (int)$review['review_ID'] ?>">
            <button type="submit" class="btn btn-danger">Delete</button>
          </form>
        </div>
      </article>
    <?php endforeach; ?>
  <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
