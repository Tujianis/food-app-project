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
    exit('Invalid User ID');
}
$r=viewMember(openDatabase(),$id);
if(!$r){
    http_response_code(404);
    exit('User not found');
}
?>
<dl>
    <dt>Name</dt>
        <dd><?=escapeHtml($r['name'])?></dd>
    <dt>Email</dt>
        <dd><?=escapeHtml($r['email'])?></dd>
</dl>
<a class="btn btn-primary" href="myaccount.php">My Account</a>
<a class="btn btn-primary" href="member-edit.php?member_ID=<?=$id?>">Edit member</a> 
<a class="btn btn-primary" href="member-delete.php?member_ID=<?=$id?>">Delete member</a> 
<?php require_once dirname(__DIR__).'/includes/footer.php';?>