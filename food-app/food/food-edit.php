<?php
require_once __DIR__ . '/../includes/db.php';

$foodId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$foodId) {
  http_response_code(404);
  exit('Food item not found.');
}

$pdo = openDatabase();
$food = getFoodBrowseDetails($pdo, $foodId);
if (!$food) {
  http_response_code(404);
  exit('Food item not found.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Update Food Item - FoodieFind</title>
  <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
  <header>
    <a href="../home.php" class="logo">FoodieFind</a>
  </header>

  <main class="container" style="max-width: 600px;">
    <h2>Update Food Item</h2>
    
    <form action="food-item.php" method="POST" enctype="multipart/form-data" style="margin-top: 1.5rem;">
      <input type="hidden" name="food_id" value="<?= (int)$food['food_ID'] ?>">
      <input type="hidden" name="restaurant_id" value="<?= (int)$food['restaurant_ID'] ?>">
      <div class="form-group">
        <label for="foodName">Food Item Name</label>
        <input type="text" id="foodName" name="food_name" value="<?= escapeHtml($food['name']) ?>" required>
      </div>

      <div class="form-group">
        <label for="restaurant">Restaurant</label>
        <input type="text" id="restaurant" name="restaurant" value="<?= escapeHtml($food['restaurant_name']) ?>" readonly>
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description"><?= escapeHtml($food['description']) ?></textarea>
      </div>

      <div class="form-group">
        <label for="price">Price ($)</label>
        <input type="number" step="0.01" id="price" name="price" value="<?= number_format((float)$food['price'], 2, '.', '') ?>" required>
      </div>

      <div class="form-group">
        <label for="image">Change Food Image</label>
        <input type="file" id="image" name="image">
      </div>

      <div class="actions" style="margin-top: 2rem;">
        <button type="submit" class="btn">Save Changes</button>
        <a href="../restaurant/restaurant-detail.php?id=<?= (int)$food['restaurant_ID'] ?>" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
  </main>
</body>
</html>
