<?php
$basePath = '..';
require_once dirname(__DIR__).'/includes/header.php';
require_once dirname(__DIR__).'/includes/nav.php';
require_once dirname(__DIR__).'/includes/db.php';
require_once dirname(__DIR__).'/includes/auth.php';
require_once dirname(__DIR__).'/includes/authorization.php';
$user = requireLogin(openDatabase());
requireRole($user, array('Admin'));
$id=filter_input(INPUT_GET,'user_ID',FILTER_VALIDATE_INT);
if(!$id||$id<1){
    http_response_code(400);
    exit('Invalid ID');
}
$r=viewUser(openDatabase(),$id);
if(!$r){
    http_response_code(404);
    exit('Not found');
    }
?>
<div>
   <form action="user-functions.php" name="update_user" method="post">
        <input type="hidden" name="form_name" value="update_user">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="user_ID" value="<?$id?>">
        <label for="username">User Name</label>
        <input type="text" name="username" value="<?=escapeHtml($r['username'])?>" required>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        <label for="role">Role</label>
        <input id="role" name="role" value="<?=escapeHtml($r['role'])?>" required>
        <button type="submit"> Update User </button>
    </form>
</div>
<?php require_once dirname(__DIR__).'/includes/footer.php'; ?>