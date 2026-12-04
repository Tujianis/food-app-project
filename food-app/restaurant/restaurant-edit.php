<?php
require_once dirname(__DIR__).'/includes/header.php';
require_once dirname(__DIR__).'/includes/nav.php';
require_once dirname(__DIR__).'/includes/db.php';
require_once dirname(__DIR__).'/includes/auth.php';
require_once dirname(__DIR__).'/includes/authorization.php';
$user = requireLogin(openDatabase());
requireRole($user, array('Admin', 'user'));
$id=filter_input(INPUT_GET,'restaurant_ID',FILTER_VALIDATE_INT);
if(!$id||$id<1){
    http_response_code(400);
    exit('Invalid ID');
}
$r=viewRestaurant(openDatabase(),$id);
if(!$r){
    http_response_code(404);
    exit('Not found');
    }
?>

<div>
   <form action="restaurant-functions.php" name="update_restaurant" method="post">
        <input type="hidden" name="form_name" value="update_restaurant">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="restaurant_ID" value="<?=$id?>">
        <input type="hidden" name="membership" value="<?=escapeHtml($r['membership'])?>">
        <label for="restaurant_name">Restaurant Name</label>
        <input id="restaurant_name" name="restaurant_name" value="<?=escapeHtml($r['restaurant_name'])?>" required>
        <label for="description">Description</label>
        <input id="description" name="description" value="<?=escapeHtml($r['description'])?>" required>
        <label for="address">address</label>
        <input id="address" name="address" value="<?=escapeHtml($r['address'])?>" required>
        <label for="owner_name">Owner Name</label>
        <input id="owner_name" name="owner_name" value="<?=escapeHtml($r['owner_name'])?>" required>
        <label for="phone">Phone</label>
        <input id="phone" name="phone" value="<?=escapeHtml($r['phone'])?>" required>
        <label for="email">Email</label>
        <input id="email" name="email" value="<?=escapeHtml($r['email'])?>" required>
        <label for="type">Type</label>
        <input id="type" name="type" value="<?=escapeHtml($r['type'])?>" required>
        <button type="submit"> Update Restaurant </button>
    </form>
    <?php if($r['membership'] == 'Premium'): ?>
        <form action="../subscription/subscription.php" name="delete_subscription" method="post">
            <input type="hidden" name="form_name" value="delete_subscription">
            <input type="hidden" value="<?=$id?>" name="restaurant_ID">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit"> Unsubscribe from Premium</button>
        </form>
    <?php else: ?> 
        <form action="../subscription/subscription.php" name="add_subscription" method="post">
            <input type="hidden" name="form_name" value="add_subscription">
            <input type="hidden" value="<?=$id?>" name="restaurant_ID">
            <input type="hidden" value="35.99" name="amount">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit"> Subscribe to Premium for $35.99 </button>
        </form>
    <?php endif ?>
</div>
<?php require_once dirname(__DIR__).'/includes/footer.php'; ?>