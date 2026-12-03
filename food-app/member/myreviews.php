<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$pdo = openDatabase();
$user = requireLogin($pdo);

if ($user['role'] !== 'user') {
    http_response_code(403);
    exit('This page is available to members only.');
}

$memberId = getMemberIdForUser($pdo, $user['user_ID']);
if ($memberId === null) {
    http_response_code(403);
    exit('No member profile is associated with this account.');
}

$reviews = getMemberReviewsWithDetails($pdo, $memberId);
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
  <h2>My Reviews</h2>
  <a href="../review/review-add.php" class="btn">+ Write a Review</a>
</div>

<?php if (!$reviews): ?>
  <div class="card"><p>You have not submitted any reviews yet.</p></div>
<?php else: ?>
  <?php foreach ($reviews as $review): ?>
    <article class="card" style="margin-bottom: 1rem;">
      <div style="display: flex; justify-content: space-between; gap: 1rem;">
        <div>
          <h3><?= escapeHtml($review['food_name']) ?></h3>
          <p style="font-weight: 600; color: var(--primary-color); margin: 0.3rem 0;"><?= escapeHtml($review['restaurant_name']) ?></p>
        </div>
        <span style="color: var(--text-muted); font-size: 0.85rem; white-space: nowrap;"><?= escapeHtml($review['date']) ?></span>
      </div>
      <p style="margin: 0.4rem 0;">Rating: <?= (int)$review['rating'] ?> / 5</p>
      <p style="margin-bottom: 1rem;"><?= escapeHtml($review['review_text']) ?></p>
      <div class="actions">
        <a href="../review/review-edit.php?id=<?= (int)$review['review_ID'] ?>" class="btn">Edit</a>
        <form action="../review/review-delete.php" method="post" onsubmit="return confirm('Delete this review?');">
          <input type="hidden" name="csrf_token" value="<?= escapeHtml($_SESSION['csrf_token']) ?>">
          <input type="hidden" name="review_id" value="<?= (int)$review['review_ID'] ?>">
          <button type="submit" class="btn btn-danger">Delete</button>
        </form>
      </div>
    </article>
  <?php endforeach; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
