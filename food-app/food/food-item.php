<?php
require_once dirname(__DIR__).'/includes/header.php';
require_once dirname(__DIR__).'/includes/nav.php';
require_once dirname(__DIR__).'/includes/authorization.php';
require_once dirname(__DIR__).'/includes/auth.php';
require_once dirname(__DIR__).'/includes/db.php';

$user = requireLogin(openDatabase());
requireRole($user, array('Admin', 'user'));

$id=filter_input(INPUT_GET,'food_ID',FILTER_VALIDATE_INT);
if(!$id||$id<1){
    $id = $_POST['food_id'];
}
$r=viewFood(openDatabase(),$id);
if(!$r){
    http_response_code(404);
    exit('Food not found');
}
?>
<dl>
    <dt>Name</dt>
        <dd><?=escapeHtml($r['name'])?></dd>
    <dt>Description</dt>
        <dd><?=escapeHtml($r['description'])?></dd>
    <dt>Type</dt>
        <dd><?=escapeHtml($r['type'])?></dd>
    <dt>Price</dt>
        <dd><?=escapeHtml($r['price'])?></dd>
      </dl>


<a class="btn btn-primary" href="food-edit.php?id=<?=$id?>">Edit Food</a> 
<form action="food-delete.php?food_ID=<?=$id?>" method="POST">
    <input type="hidden" name="id" value="<?=$id?>">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <button type="submit" class="btn btn-danger"> Delete Food </button>
</form> 

<?php require_once dirname(__DIR__).'/includes/footer.php'; ?>