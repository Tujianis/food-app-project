<?php
require_once dirname(__DIR__).'/includes/authorization.php';
require_once dirname(__DIR__).'/includes/auth.php';
require_once dirname(__DIR__).'/includes/db.php';
$pdo = openDatabase();
$user = requireLogin($pdo);
$foodId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$food = $foodId ? getFoodBrowseDetails($pdo, $foodId) : false;
if (!$food) {
    http_response_code(404);
    exit('Food item not found.');
}
requireRestaurantManager($pdo, $user, (int)$food['restaurant_ID']);
require_once dirname(__DIR__).'/includes/header.php';
require_once dirname(__DIR__).'/includes/nav.php';

?>


<?require_once dirname(__DIR__).'/includes/footer.php'?>
