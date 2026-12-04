<?php
require_once dirname(__DIR__).'/includes/db.php';
require_once dirname(__DIR__).'/includes/authorization.php';
require_once dirname(__DIR__).'/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('POST required.');
}

$pdo = openDatabase();
$user = requireLogin($pdo);

if (!verifyCsrfToken()) {
    http_response_code(403);
    exit('Invalid CSRF token.');
}

if (($_POST['form_name'] ?? '') !== 'add_food') {
    http_response_code(400);
    exit('Invalid form.');
}

$restaurantId = filter_input(INPUT_POST, 'restaurant_id', FILTER_VALIDATE_INT);
if (!$restaurantId || !getRestaurantBrowseDetails($pdo, $restaurantId)) {
    http_response_code(404);
    exit('Restaurant not found.');
}
requireRestaurantManager($pdo, $user, $restaurantId);

$foodName = is_string($_POST['food_name'] ?? null) ? trim($_POST['food_name']) : '';
$description = is_string($_POST['description'] ?? null) ? trim($_POST['description']) : '';
$price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);

$errors = [];
if ($foodName === '' || strlen($foodName) > 100) {
    $errors[] = 'Food name is required and must be 100 characters or fewer.';
}
if (strlen($description) > 200) {
    $errors[] = 'Description must be 200 characters or fewer.';
}
if ($price === false || $price === null || $price < 0) {
    $errors[] = 'Price must be a non-negative number.';
}
if ($errors) {
    http_response_code(422);
    exit(implode(' ', $errors));
}

createFood($pdo, [
    'name' => $foodName,
    'description' => $description,
    'type' => 'Uncategorized',
    'price' => $price,
    'restaurant_ID' => $restaurantId,
]);

header('Location: ../restaurant/restaurant-detail.php?id=' . (int)$restaurantId, true, 303);
exit;
?>

