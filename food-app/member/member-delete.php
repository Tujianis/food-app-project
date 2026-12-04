<?php
require_once dirname(__DIR__).'/includes/db.php';
require_once dirname(__DIR__).'/includes/auth.php';
require_once dirname(__DIR__).'/includes/authorization.php';
$user = requireLogin(openDatabase());
requireRole($user, array('Admin'));

if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verifyCsrfToken()){
    header('Location: login.php', true, 303);
    exit();
 }
 $id=filter_input(INPUT_POST,'member_ID',FILTER_VALIDATE_INT);if(!$id||$id<1){http_response_code(401);exit('Invalid ID');}
 try{$ok=deleteMember(openDatabase(),$id);
 if(!$ok){http_response_code(409);
 exit('Request not found or not Open');}header('Location: /admin-page.php',true,303);exit;}
 catch(Throwable $e){error_log($e->getMessage());http_response_code(500);exit('Unable to cancel');}
}
if($_SERVER['REQUEST_METHOD']!=='GET'){http_response_code(405);exit('Method not allowed');}
$id=filter_input(INPUT_GET,'member_ID',FILTER_VALIDATE_INT);if(!$id||$id<1){http_response_code(400);exit('Invalid ID');}
$r=viewMember(openDatabase(),$id);if(!$r){http_response_code(404);exit('Not found');}
require dirname(__DIR__).'/includes/header.php';
require dirname(__DIR__).'/includes/nav.php';?>
<main class="container py-4"><h1>Delete Member</h1><p>Delete Member #<?=$id?>? The user will be deleted.</p>
<form method="post">
    <input type="hidden" name="member_ID" value="<?=$id?>">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <button class="btn btn-danger" href="member-delete.php>">Yes, delete member</button>
</form>
<a href="member-view.php?member_ID=<?=$id?>">Keep Member</a></main>
<?php require dirname(__DIR__).'/includes/footer.php';?>