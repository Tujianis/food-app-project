<?php
$basePath = '..';
require_once dirname(__DIR__).'/includes/header.php';
require_once dirname(__DIR__).'/includes/nav.php';
require_once dirname(__DIR__).'/includes/db.php';
require_once dirname(__DIR__).'/includes/auth.php';
require_once dirname(__DIR__).'/includes/authorization.php';
$user = requireLogin(openDatabase());
requireRole($user, array('Admin'));
?>

<div>
   <form action="user-functions.php" name="add_user" method="post">
        <input type="hidden" name="form_name" value="add_user">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <label for="username">Username</label>
        <input id="username" name="username" required>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        <label for="role">Role</label>
        <input id="role" name="role" required>
        <button type="submit"> Create User </button>
    </form>
</div>
<?php require_once dirname(__DIR__).'/includes/footer.php'; ?>