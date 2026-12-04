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
    http_response_code(400);
    exit('Invalid Food ID');
}
$r=viewFood(openDatabase(),$id);
if(!$r){
    http_response_code(404);
    exit('User not found');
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


<a class="btn btn-primary" href="food-edit.php?food_ID=<?=$id?>">Edit Food</a> 
<a class="btn btn-primary" href="food-delete.php?food_ID=<?=$id?>">Delete Food</a> 

<?php require_once dirname(__DIR__).'/includes/footer.php'; ?>