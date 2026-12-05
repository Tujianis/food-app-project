<?php
require_once dirname(__DIR__).'/includes/header.php';
require_once dirname(__DIR__).'/includes/nav.php';
require_once dirname(__DIR__).'/includes/db.php';
require_once dirname(__DIR__).'/includes/auth.php';
require_once dirname(__DIR__).'/includes/authorization.php';
$pdo = openDatabase();
$user = requireLogin($pdo);
requireRole($user, array('Admin'));

$id=filter_input(INPUT_GET,'review_ID',FILTER_VALIDATE_INT);

if(!$id||$id<1){
    $id = $_POST['review_ID'];
}

$r=viewReview($pdo, $id);
if(!$r){
    http_response_code(404);
    exit('Not found');
}
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $foodId = filter_input(INPUT_POST, 'food_id', FILTER_VALIDATE_INT);
    $rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT);
    $reviewText = trim($_POST['review_text']);
    
    if ($rating === false || $rating < 1 || $rating > 5 || $reviewText === '') {
        $error = 'Please select a food item, choose a rating, and enter a review.';
    } else {
        try{
        updateReview($pdo, $id, $_POST);
        header('Location: ../review/review-view.php?review_ID='. $id, true, 303);
        exit();
        } catch(Throwable $e){
            throw $e;
        }
    }
}
?>

<div>
   <form action="review-admin-edit.php?review_ID=<?=$id?>" name="update_review" method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="review_ID" value="<?$id?>">
        <input type="hidden" name="member_ID" value="<?=escapeHtml($r['member_ID'])?>" required >
        <input type="hidden" name="role" value="Admin">
        <input type="hidden" name="food_ID" value="<?=escapeHtml($r['food_ID'])?>" required >
        <label for="review_text">Review Text</label>
        <input type="text" name="review_text" value="<?=escapeHtml($r['review_text'])?>" required>
        <label for="rating">Rating</label>
        <input type="text" id="rating" name="rating" value="<?=escapeHtml($r['rating'])?>" required>
        <button type="submit"> Update Review </button>
    </form>
</div>
<?php require_once dirname(__DIR__).'/includes/footer.php'; ?>