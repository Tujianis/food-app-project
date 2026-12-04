<?php
require_once dirname(__DIR__).'/includes/db.php';
require_once dirname(__DIR__).'/includes/validation.php';
require_once dirname(__DIR__).'/includes/auth.php';
require_once dirname(__DIR__).'/includes/authorization.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){
    http_response_code(405);
    exit('POST required');}
if(!verifyCsrfToken()){
    http_response_code(403);
    exit('Invalid CSRF');
}
$pdo = openDatabase();
$user = requireLogin($pdo);
switch($_POST['form_name']){
    case 'add_restaurant':
        requireRole($user, array('Admin'));
        $errors = validateRestaurant($_POST['restaurant_name'], $_POST['description'], $_POST['address'], $_POST['owner_name'], $_POST['phone'], $_POST['email'], $_POST['type'], $_POST['membership']);
        if(count($errors) >= 1) {
            http_response_code(403); 
            exit(implode(',', $errors));
        } else {
            try{
                $restaurantData = $_POST;
                $restaurantData['user_ID'] = $user['user_ID'];
                $id=createRestaurant($pdo,$restaurantData);
                header('Location: /admin-page.php',true,303);
                exit;
            } catch(InvalidArgumentException $e){
                http_response_code(422);
                echo '<h1>Request could not be submitted</h1><p>'.escapeHtml($e->getMessage()).'</p><a href="restaurant-add.php">Return to form</a>';
            }
        }
        break;
    case 'update_restaurant':
        http_response_code(400);
        exit('Restaurant updates must be confirmed on the restaurant edit page.');
    default:
        http_response_code(400);
        exit('Invalid form');
        break;
}

?>