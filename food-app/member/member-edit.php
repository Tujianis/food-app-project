<?php
require_once dirname(__DIR__).'/includes/header.php';
require_once dirname(__DIR__).'/includes/nav.php';
require_once dirname(__DIR__).'/includes/db.php';
require_once dirname(__DIR__).'/includes/auth.php';
require_once dirname(__DIR__).'/includes/authorization.php';
$user = requireLogin(openDatabase());
requireRole($user, array('Admin'));
$id=filter_input(INPUT_GET,'member_ID',FILTER_VALIDATE_INT);
if(!$id||$id<1){
    http_response_code(400);
    exit('Invalid ID');
}
$r=viewMember(openDatabase(),$id);
if(!$r){
    http_response_code(404);
    exit('Not found');
    }
?>
<div>
   <form action="member-functions.php" name="update_member" method="post">
        <input type="hidden" name="form_name" value="update_member">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="member_ID" value="<?=(int)$id?>">
        <label for="name">Name</label>
        <input id="name" type="text" name="name" value="<?=escapeHtml($r['name'])?>" required>
        <label for="email">Email</label>
        <input id="email" name="email" type="text" value="<?=escapeHtml($r['email'])?>" required>
        <button type="submit"> Update Member </button>
    </form>
</div>

<?php require_once dirname(__DIR__).'/includes/footer.php'; ?>