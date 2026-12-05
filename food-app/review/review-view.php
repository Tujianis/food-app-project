<?php
require_once dirname(__DIR__).'/includes/header.php';
require_once dirname(__DIR__).'/includes/nav.php';
require_once dirname(__DIR__).'/includes/db.php';
require_once dirname(__DIR__).'/includes/auth.php';
require_once dirname(__DIR__).'/includes/authorization.php';

$user = requireLogin(openDatabase());
requireRole($user, array('Admin', 'user'));

$id=filter_input(INPUT_GET,'review_ID',FILTER_VALIDATE_INT);
if(!$id||$id<1){
    $id = $_POST['review_id'];
}
$r=viewReview(openDatabase(),$id);
if(!$r){
    http_response_code(404);
    exit('Review not found');
}
?>
<dl>
    <dt>Review Text</dt>
        <dd><?=escapeHtml($r['review_text'])?></dd>
    <dt>Rating</dt>
        <dd><?=escapeHtml($r['rating'])?></dd>
      </dl>


<a class="btn btn-primary" href="review-admin-edit.php?review_ID=<?=$id?>">Edit Review</a> 
<form  method="POST" action="review-delete.php?review_id=<?=$id?>">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="review_id" value="<?=$id?>">
    <button type="submit" class="btn"> Delete Review </button>
</form> 

<?php require_once dirname(__DIR__).'/includes/footer.php'; ?>