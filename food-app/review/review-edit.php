<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/authorization.php';

$pdo = openDatabase();
$user = requireLogin($pdo);

requireRole($user, array('user', 'Admin'));
if($_POST['role'] != 'Admin') {
$memberId = getMemberIdForUser($pdo, $user['user_ID']);
$reviewId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($memberId === null || !$reviewId) {
    http_response_code(404);
    exit('Review not found.');
}

$review = getOwnedReviewWithDetails($pdo, $reviewId, $memberId);
if (!$review) {
    http_response_code(404);
    exit('Review not found.');
}
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        http_response_code(403);
        exit('Invalid form submission.');
    }
    
    $foodId = filter_input(INPUT_POST, 'food_id', FILTER_VALIDATE_INT);
    $rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT);
    $reviewText = trim($_POST['review_text'] ?? '');
    $food = $foodId ? getFoodBrowseDetails($pdo, $foodId) : false;

    if (!$food || $rating === false || $rating < 1 || $rating > 5 || $reviewText === '') {
        $error = 'Please select a food item, choose a rating, and enter a review.';
    } else {
      if($_POST['role'] == 'Admin'){
        updateReview($pdo, $_POST['review_ID'], $_POST);
      }
        updateOwnedReview($pdo, $reviewId, $memberId, $foodId, $rating, $reviewText);
        header('Location: /member/myaccount.php?updated=1', true, 303);
        exit;
    }
}

$restaurants = getRestaurantsForReviewForm($pdo);
$foods = getFoodsForReviewForm($pdo);
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
?>

<div style="max-width: 600px; margin: 0 auto;">
  <h2>Update Your Review</h2>
  <?php if ($error): ?>
    <p class="card" style="color: #b42318; margin-top: 1rem;"><?= escapeHtml($error) ?></p>
  <?php endif; ?>

  <form action="review-edit.php?id=<?= (int)$review['review_ID'] ?>" method="post" style="margin-top: 1.5rem;">
    <input type="hidden" name="csrf_token" value="<?= escapeHtml($_SESSION['csrf_token']) ?>">
    <div class="form-group">
      <label for="restaurantId">Restaurant</label>
      <select id="restaurantId" name="restaurant_id" required>
        <?php foreach ($restaurants as $restaurant): ?>
          <option value="<?= (int)$restaurant['restaurant_ID'] ?>" <?= (int)$restaurant['restaurant_ID'] === (int)$review['restaurant_ID'] ? 'selected' : '' ?>><?= escapeHtml($restaurant['restaurant_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label for="foodId">Food Item</label>
      <select id="foodId" name="food_id" required>
        <?php foreach ($foods as $food): ?>
          <option value="<?= (int)$food['food_ID'] ?>" data-restaurant-id="<?= (int)$food['restaurant_ID'] ?>" <?= (int)$food['food_ID'] === (int)$review['food_ID'] ? 'selected' : '' ?>><?= escapeHtml($food['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label for="rating">Your Rating</label>
      <select id="rating" name="rating" required>
        <?php for ($value = 5; $value >= 1; $value--): ?>
          <option value="<?= $value ?>" <?= $value === (int)$review['rating'] ? 'selected' : '' ?>><?= $value ?> / 5</option>
        <?php endfor; ?>
      </select>
    </div>
    <div class="form-group">
      <label for="reviewText">Your Review</label>
      <textarea id="reviewText" name="review_text" required><?= escapeHtml($review['review_text']) ?></textarea>
    </div>
    <div class="actions" style="margin-top: 2rem;">
      <button type="submit" class="btn">Save Changes</button>
      <a href="../member/myaccount.php" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>

<script>
const restaurantSelect = document.getElementById('restaurantId');
const foodSelect = document.getElementById('foodId');
function filterFoods() {
  const restaurantId = restaurantSelect.value;
  let selectedIsVisible = false;
  [...foodSelect.options].forEach((option) => {
    const isVisible = option.dataset.restaurantId === restaurantId;
    option.hidden = !isVisible;
    option.disabled = !isVisible;
    if (option.selected && isVisible) selectedIsVisible = true;
  });
  if (!selectedIsVisible) {
    const firstVisible = [...foodSelect.options].find((option) => !option.hidden);
    if (firstVisible) firstVisible.selected = true;
  }
}
restaurantSelect.addEventListener('change', filterFoods);
filterFoods();
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
