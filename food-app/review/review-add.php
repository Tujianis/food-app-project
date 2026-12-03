<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/authorization.php';

$pdo = openDatabase();
$user = requireLogin($pdo);

if ($user['role'] !== 'user') {
    http_response_code(403);
    exit('This page is available to members only.');
}

$memberId = getMemberIdForUser($pdo, $user['user_ID']);
if ($memberId === null) {
    http_response_code(403);
    exit('No member profile is associated with this account.');
}

$lockedRestaurantId = filter_input(INPUT_GET, 'restaurant_id', FILTER_VALIDATE_INT) ?: null;
$preselectedFoodId = filter_input(INPUT_GET, 'food_id', FILTER_VALIDATE_INT) ?: null;
$preselectedFood = $preselectedFoodId ? getFoodBrowseDetails($pdo, $preselectedFoodId) : null;
if ($preselectedFoodId && !$preselectedFood) {
    http_response_code(404);
    exit('Food item not found.');
}
if ($preselectedFood && !$lockedRestaurantId) {
    $lockedRestaurantId = (int)$preselectedFood['restaurant_ID'];
}
$lockedRestaurant = $lockedRestaurantId ? getRestaurantBrowseDetails($pdo, $lockedRestaurantId) : null;
if ($lockedRestaurantId && !$lockedRestaurant) {
    http_response_code(404);
    exit('Restaurant not found.');
}

$selectedRestaurantId = $lockedRestaurantId;
$selectedFoodId = $preselectedFood ? (int)$preselectedFood['food_ID'] : null;
$selectedRating = 5;
$reviewText = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        http_response_code(403);
        exit('Invalid form submission.');
    }

    $selectedRestaurantId = $lockedRestaurantId ?: filter_input(INPUT_POST, 'restaurant_id', FILTER_VALIDATE_INT);
    $selectedFoodId = filter_input(INPUT_POST, 'food_id', FILTER_VALIDATE_INT);
    $selectedRating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT);
    $reviewText = trim($_POST['review_text'] ?? '');
    $food = $selectedFoodId ? getFoodBrowseDetails($pdo, $selectedFoodId) : false;

    $restaurantIsValid = $selectedRestaurantId && getRestaurantBrowseDetails($pdo, $selectedRestaurantId);
    $foodMatchesRestaurant = $food && (int)$food['restaurant_ID'] === (int)$selectedRestaurantId;

    if (!$restaurantIsValid || !$foodMatchesRestaurant || $selectedRating === false || $selectedRating < 1 || $selectedRating > 5 || $reviewText === '') {
        $error = 'Please select a restaurant, a food item from that restaurant, a rating, and enter your review.';
    } else {
        createReview($pdo, [
            'food_ID' => $selectedFoodId,
            'member_ID' => $memberId,
            'rating' => $selectedRating,
            'review_text' => $reviewText,
        ]);
        header('Location: /member/myreviews.php?created=1', true, 303);
        exit;
    }
}

$restaurants = getRestaurantsForReviewForm($pdo);
$foods = getFoodsForReviewForm($pdo);
$formQuery = [];
if ($lockedRestaurantId) {
    $formQuery['restaurant_id'] = (int)$lockedRestaurantId;
}
if ($preselectedFoodId) {
    $formQuery['food_id'] = (int)$preselectedFoodId;
}
$formAction = 'review-add.php' . ($formQuery ? '?' . http_build_query($formQuery) : '');
$cancelUrl = $lockedRestaurantId
    ? '../restaurant/restaurant-detail.php?id=' . (int)$lockedRestaurantId
    : '../member/myreviews.php';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
?>

<div style="max-width: 600px; margin: 0 auto;">
  <h2>Write a Review</h2>

  <?php if ($error): ?>
    <p class="card" style="color: #b42318; margin-top: 1rem;"><?= escapeHtml($error) ?></p>
  <?php endif; ?>

  <form action="<?= escapeHtml($formAction) ?>" method="post" style="margin-top: 1.5rem;">
    <input type="hidden" name="csrf_token" value="<?= escapeHtml($_SESSION['csrf_token']) ?>">
    <?php if ($lockedRestaurantId): ?>
      <input type="hidden" name="restaurant_id" value="<?= (int)$lockedRestaurantId ?>">
    <?php endif; ?>

    <div class="form-group">
      <label for="restaurantId">Restaurant</label>
      <select id="restaurantId" name="restaurant_id" required <?= $lockedRestaurantId ? 'disabled' : '' ?>>
        <?php if (!$lockedRestaurantId): ?>
          <option value="">Select a restaurant</option>
        <?php endif; ?>
        <?php foreach ($restaurants as $restaurant): ?>
          <option value="<?= (int)$restaurant['restaurant_ID'] ?>" <?= (int)$restaurant['restaurant_ID'] === (int)$selectedRestaurantId ? 'selected' : '' ?>><?= escapeHtml($restaurant['restaurant_name']) ?></option>
        <?php endforeach; ?>
      </select>
      <?php if ($lockedRestaurantId): ?>
        <small style="color: var(--text-muted);">Restaurant selected from the restaurant page.</small>
      <?php endif; ?>
    </div>

    <div class="form-group">
      <label for="foodId">Food Item</label>
      <select id="foodId" name="food_id" required>
        <option value="">Select a food item</option>
        <?php foreach ($foods as $food): ?>
          <option value="<?= (int)$food['food_ID'] ?>" data-restaurant-id="<?= (int)$food['restaurant_ID'] ?>" <?= (int)$food['food_ID'] === (int)$selectedFoodId ? 'selected' : '' ?>><?= escapeHtml($food['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="form-group">
      <label for="rating">Your Rating</label>
      <select id="rating" name="rating" required>
        <?php for ($value = 5; $value >= 1; $value--): ?>
          <option value="<?= $value ?>" <?= $value === (int)$selectedRating ? 'selected' : '' ?>><?= $value ?> / 5</option>
        <?php endfor; ?>
      </select>
    </div>

    <div class="form-group">
      <label for="reviewText">Your Review</label>
      <textarea id="reviewText" name="review_text" placeholder="Write a review..." required><?= escapeHtml($reviewText) ?></textarea>
    </div>

    <div class="actions" style="margin-top: 2rem;">
      <button type="submit" class="btn">Submit Review</button>
      <a href="<?= escapeHtml($cancelUrl) ?>" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>

<script>
const restaurantSelect = document.getElementById('restaurantId');
const foodSelect = document.getElementById('foodId');

function filterFoods() {
  const restaurantId = restaurantSelect.value;
  let selectedIsVisible = foodSelect.value === '';
  [...foodSelect.options].forEach((option) => {
    if (!option.dataset.restaurantId) return;
    const isVisible = option.dataset.restaurantId === restaurantId;
    option.hidden = !isVisible;
    option.disabled = !isVisible;
    if (option.selected && isVisible) selectedIsVisible = true;
  });
  if (!selectedIsVisible) foodSelect.value = '';
}

restaurantSelect.addEventListener('change', filterFoods);
filterFoods();
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
