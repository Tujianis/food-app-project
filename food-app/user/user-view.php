<?php
require_once dirname(__DIR__).'/includes/db.php';
require_once dirname(__DIR__).'/includes/auth.php';
require_once dirname(__DIR__).'/includes/authorization.php';
$basePath = '..';
require_once dirname(__DIR__).'/includes/header.php';
require_once dirname(__DIR__).'/includes/nav.php';

$user = requireLogin(openDatabase());
requireRole($user, array('Admin'));

$id=filter_input(INPUT_GET,'user_ID',FILTER_VALIDATE_INT);
if(!$id||$id<1){
    http_response_code(400);
    exit('Invalid User ID');
}
$r=viewUser(openDatabase(),$id);
if(!$r){
    http_response_code(404);
    exit('User not found');
}

?>

<dl>
    <dt>Username</dt>
        <dd><?=escapeHtml($r['username'])?></dd>
    <dt>Role</dt>
        <dd><?=escapeHtml($r['role'])?></dd>
</dl>


<a class="btn btn-primary" href="user-update.php?user_ID=<?=$id?>">Edit User</a> 
<a class="btn btn-primary" href="user-delete.php?user_ID=<?=$id?>">Delete User</a> 


<?php require_once dirname(__DIR__).'/includes/footer.php'; ?>