<?php
require_once dirname(__DIR__).'/includes/header.php';
require_once dirname(__DIR__).'/includes/nav.php';
require_once dirname(__DIR__).'/includes/db.php';
require_once dirname(__DIR__).'/includes/auth.php';
require_once dirname(__DIR__).'/includes/authorization.php';
$user = requireLogin(openDatabase());
requireRole($user, array('Admin', 'user'));
?>

<div>
   <form action="restaurant-functions.php" name="add_restaurant" method="post">
        <input type="hidden" name="form_name" value="add_restaurant">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="user_ID" value="<?=$_SESSION['user_id']?>">
        <label for="restaurant_name">Restaurant Name</label>
        <input id="restaurant_name" name="restaurant_name" required>
        <label for="description">Description</label>
        <input id="description" name="description" required>
        <label for="address">address</label>
        <input id="address" name="address" required>
        <label for="owner_name">Owner Name</label>
        <input id="owner_name" name="owner_name" required>
        <label for="phone">Phone</label>
        <input id="phone" name="phone" required>
        <label for="email">Email</label>
        <input id="email" name="email" required>
        <label for="type">Type</label>
        <input id="type" name="type" required>
        <label for="membership">Membership</label>
        <select id="membership" name="membership" required>
            <option value="Premium">Premium - $35.99</option>
            <option value="Basic">Basic - Free</option> </select>
        <button type="submit"> Create Restaurant </button>

    </form>
</div>

<?php require_once dirname(__DIR__).'/includes/footer.php'; ?>