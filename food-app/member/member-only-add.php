<?php
require_once dirname(__DIR__).'/includes/header.php';
require_once dirname(__DIR__).'/includes/nav.php';
require_once dirname(__DIR__).'/includes/db.php';
require_once dirname(__DIR__).'/includes/auth.php';
require_once dirname(__DIR__).'/includes/authorization.php';
$user = requireLogin(openDatabase());
requireRole($user, array('Admin'));
?>

   <form action="member-functions.php" name="add-member-only" method="post">
    <input type="hidden" name="form_name" value="add-member-only">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <label for="name">Name</label>
        <input id="name" name="name" required>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
        <label for="user_ID"> User_ID </label>
        <input id="user_ID" name="user_ID" required>
    <button type="submit" class="btn"> Add Member </button>
</form>
<?php require_once dirname(__DIR__).'/includes/footer.php'; ?>