<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$foodId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$foodId) {
  http_response_code(404);
  exit('Food item not found.');
}

$pdo = openDatabase();
$user = requireLogin($pdo);
$food = getFoodBrowseDetails($pdo, $foodId);
if (!$food) {
  http_response_code(404);
  exit('Food item not found.');
}

$returnToHome = ($_GET['return_to'] ?? '') === 'home';
$backUrl = $returnToHome
  ? '../home.php'
  : '../restaurant/restaurant-detail.php?id=' . (int)$food['restaurant_ID'];
$backLabel = $returnToHome ? 'Back to Home' : 'Back to Restaurant';

$reviews = getFoodReviewsWithMembers($pdo, $foodId);
require_once dirname(__DIR__).'/includes/header.php';
require_once dirname(__DIR__).'/includes/nav.php';
?>

    <div style="margin-bottom: 2rem;">
      <a href="<?= escapeHtml($backUrl) ?>" class="back-link">&larr; <?= escapeHtml($backLabel) ?></a>
      
      <!-- Food Item Header Info -->
      <div style="display: flex; justify-content: space-between; align-items: flex-start;">
        <div>
          <h2><?= escapeHtml($food['name']) ?></h2>
          <p style="color: var(--text-muted);">Restaurant:
            <a href="../restaurant/restaurant-detail.php?id=<?= (int)$food['restaurant_ID'] ?>" style="color: var(--primary-color); text-decoration: underline; font-weight: 600;">
              <?= escapeHtml($food['restaurant_name']) ?>
            </a>
          </p>
          <p style="font-size: 1.1rem; font-weight: bold; color: var(--primary-color); margin-top: 0.3rem;">$<?= number_format((float)$food['price'], 2) ?></p>
          <p style="margin-top: 0.5rem;">Description: <?= escapeHtml($food['description']) ?></p>
          <p style="margin-top: 0.3rem;">Average Rating: <strong><?= $food['average_rating'] === null ? 'No ratings yet' : number_format((float)$food['average_rating'], 1) . ' / 5' ?></strong></p>
        </div>
      </div>
    </div>

    <!-- Section: Reviews for this Food Item -->
    <section style="margin-top: 3rem;">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
      <h3>Reviews for <?= escapeHtml($food['name']) ?></h3> 
      <a href="../review/review-add.php?food_id=<?= (int)$food['food_ID'] ?>" class="btn">+ Write a Review</a>
      </div>  
      <?php foreach ($reviews as $review): ?>
        <div class="card" style="margin-top: 1rem;">
          <div style="display: flex; justify-content: space-between;">
            <strong><?= escapeHtml($review['member_name']) ?></strong>
            <span style="color: var(--text-muted); font-size: 0.85rem;"><?= escapeHtml(date('F j, Y', strtotime($review['date']))) ?></span>
          </div>
          <p style="color: var(--primary-color); margin: 0.3rem 0;">Rating: <?= (int)$review['rating'] ?>/5</p>
          <p style="margin-bottom: 1rem;">&ldquo;<?= escapeHtml($review['review_text']) ?>&rdquo;</p>
        </div>
      <?php endforeach; ?>
      <?php if (!$reviews): ?>
        <p>No reviews have been posted for this food item yet.</p>
      <?php endif; ?>
    </section>

<?php require_once dirname(__DIR__).'/includes/footer.php'; ?>
