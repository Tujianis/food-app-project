<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/authorization.php';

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
requireRestaurantManager($pdo, $user, (int)$food['restaurant_ID']);

$formData = [
  'name' => $food['name'],
  'description' => $food['description'],
  'price' => number_format((float)$food['price'], 2, '.', ''),
];
$errors = [];
$showConfirmation = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!verifyCsrfToken()) {
    http_response_code(403);
    exit('Invalid CSRF token.');
  }

  $formData = [
    'name' => is_string($_POST['food_name'] ?? null) ? trim($_POST['food_name']) : '',
    'description' => is_string($_POST['description'] ?? null) ? trim($_POST['description']) : '',
    'price' => is_string($_POST['price'] ?? null) ? trim($_POST['price']) : '',
  ];
  $price = filter_var($formData['price'], FILTER_VALIDATE_FLOAT);

  if ($formData['name'] === '' || strlen($formData['name']) > 100) {
    $errors[] = 'Food name is required and must be 100 characters or fewer.';
  }
  if (strlen($formData['description']) > 200) {
    $errors[] = 'Description must be 200 characters or fewer.';
  }
  if ($price === false || $price < 0) {
    $errors[] = 'Price must be a non-negative number.';
  }

  if (!$errors && ($_POST['form_name'] ?? '') === 'confirm_food_edit') {
    updateFood($pdo, $foodId, [
      'name' => $formData['name'],
      'description' => $formData['description'],
      'price' => $price,
    ]);
    header('Location: ../restaurant/restaurant-detail.php?id=' . (int)$food['restaurant_ID'], true, 303);
    exit;
  }

  if (!$errors && ($_POST['form_name'] ?? '') === 'review_food_edit') {
    $showConfirmation = true;
  } elseif (!$errors) {
    http_response_code(400);
    exit('Invalid form.');
  }
}

require_once dirname(__DIR__).'/includes/header.php';
require_once dirname(__DIR__).'/includes/nav.php';
?>
  <main class="container" style="max-width: 600px;">
    <h2><?= $showConfirmation ? 'Confirm Food Item Changes' : 'Update Food Item' ?></h2>

    <?php if ($errors): ?>
      <div class="form-errors" role="alert"><?= escapeHtml(implode(' ', $errors)) ?></div>
    <?php endif; ?>

    <?php if ($showConfirmation): ?>
      <p>Please confirm that you want to save the following changes to <strong><?= escapeHtml($food['name']) ?></strong>.</p>
      <dl class="confirmation-details">
        <dt>Food Item Name</dt><dd><?= escapeHtml($formData['name']) ?></dd>
        <dt>Restaurant</dt><dd><?= escapeHtml($food['restaurant_name']) ?></dd>
        <dt>Description</dt><dd><?= escapeHtml($formData['description']) ?></dd>
        <dt>Price</dt><dd>$<?= number_format((float)$formData['price'], 2) ?></dd>
      </dl>
      <form action="food-edit.php?id=<?= (int)$foodId ?>" method="POST" class="actions">
        <input type="hidden" name="form_name" value="confirm_food_edit">
        <input type="hidden" name="csrf_token" value="<?= escapeHtml($_SESSION['csrf_token']) ?>">
        <input type="hidden" name="food_name" value="<?= escapeHtml($formData['name']) ?>">
        <input type="hidden" name="description" value="<?= escapeHtml($formData['description']) ?>">
        <input type="hidden" name="price" value="<?= escapeHtml($formData['price']) ?>">
        <button type="submit" class="btn">Yes, Save Changes</button>
        <a href="food-edit.php?id=<?= (int)$foodId ?>" class="btn btn-secondary">No, Keep Editing</a>
      </form>
    <?php else: ?>
    <form action="food-edit.php?id=<?= (int)$foodId ?>" method="POST" style="margin-top: 1.5rem;">
      <input type="hidden" name="form_name" value="review_food_edit">
      <input type="hidden" name="csrf_token" value="<?= escapeHtml($_SESSION['csrf_token']) ?>">
      <div class="form-group">
        <label for="foodName">Food Item Name</label>
        <input type="text" id="foodName" name="food_name" value="<?= escapeHtml($formData['name']) ?>" required>
      </div>

      <div class="form-group">
        <label for="restaurant">Restaurant</label>
        <input type="text" id="restaurant" name="restaurant" value="<?= escapeHtml($food['restaurant_name']) ?>" readonly>
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description"><?= escapeHtml($formData['description']) ?></textarea>
      </div>

      <div class="form-group">
        <label for="price">Price ($)</label>
        <input type="number" min="0" step="0.01" id="price" name="price" value="<?= escapeHtml($formData['price']) ?>" required>
      </div>

      <div class="actions" style="margin-top: 2rem;">
        <button type="submit" class="btn">Save Changes</button>
        <a href="../restaurant/restaurant-detail.php?id=<?= (int)$food['restaurant_ID'] ?>" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
    <?php endif; ?>
<?php require_once dirname(__DIR__).'/includes/footer.php'?>
