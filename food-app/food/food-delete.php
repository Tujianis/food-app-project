<?php
require_once dirname(__DIR__) . '/includes/authorization.php';
require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/db.php';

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

$foodId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$food = $foodId ? getFoodBrowseDetails($pdo, $foodId) : false;

if (!$food) {
    http_response_code(404);
    exit('Food item not found.');
}

requireRestaurantManager($pdo, $user, (int)$food['restaurant_ID']);

if (!deleteFood($pdo, $foodId)) {
    http_response_code(500);
    exit('Unable to delete food item.');
}

header(
    'Location: ../restaurant/restaurant-detail.php?id=' . (int)$food['restaurant_ID'],
    true,
    303
);
exit;