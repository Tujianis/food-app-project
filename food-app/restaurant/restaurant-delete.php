<?php

require_once dirname(__DIR__).'/includes/db.php';
require_once dirname(__DIR__).'/includes/auth.php';
require_once dirname(__DIR__).'/includes/authorization.php';
$user = requireLogin(openDatabase());
$pdo = openDatabase();

if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verifyCsrfToken()){
    header('Location: login.php', true, 303);
    exit();
 }
 $id=filter_input(INPUT_POST,'restaurant_ID',FILTER_VALIDATE_INT);if(!$id||$id<1){http_response_code(401);exit('Invalid ID');}
 requireRestaurantManager($pdo, $user, $id);
 try{$ok=deleteRestaurant(openDatabase(),$id);
 if(!$ok){http_response_code(409);
 exit('Request not found or not Open');}header('Location: /admin-page.php',true,303);exit;}
 catch(Throwable $e){error_log($e->getMessage());http_response_code(500);exit('Unable to cancel');}
}
if($_SERVER['REQUEST_METHOD']!=='GET'){http_response_code(405);exit('Method not allowed');}
$id=filter_input(INPUT_GET,'restaurant_ID',FILTER_VALIDATE_INT);if(!$id||$id<1){http_response_code(400);exit('Invalid ID');}
$r=viewRestaurant($pdo,$id);if(!$r){http_response_code(404);exit('Not found');}
requireRestaurantManager($pdo, $user, $id);
require dirname(__DIR__).'/includes/header.php';
require dirname(__DIR__).'/includes/nav.php';?>
<main class="container py-4"><h1>Delete Restaurant</h1><p>Delete Restaurant #<?=$id?>? The Restaurant will be deleted.</p>
<form method="post">
    <input type="hidden" name="restaurant_ID" value="<?=$id?>">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <button class="btn btn-danger" href="restaurant-delete.php>">Yes, delete restaurant</button>
</form>
<a href="restaurant-view.php?restaurant_ID=<?=$id?>">Keep restaurant</a>

<?php require dirname(__DIR__).'/includes/footer.php';?>


