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
    http_response_code(400);
    exit('Invalid Review ID');
}
$r=viewReview(openDatabase(),$id);
if(!$r){
    http_response_code(404);
    exit('Review not found');
}
?>
<dl>
    <dt>Name</dt>
        <dd><?=escapeHtml($r['review_text'])?></dd>
    <dt>Description</dt>
        <dd><?=escapeHtml($r['rating'])?></dd>
      </dl>


<a class="btn btn-primary" href="review-edit.php?id=<?=$id?>">Edit Review</a> 
<a class="btn btn-primary" href="review-delete.php?review_id=<?=$id?>">Delete Review</a> 

<?php require_once dirname(__DIR__).'/includes/footer.php'; ?>