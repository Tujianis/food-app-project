<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/authorization.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /member/myreviews.php', true, 303);
    exit;
}

$pdo = openDatabase();
$user = requireLogin($pdo);
if ($user['role'] !== 'user' || !verifyCsrfToken()) {
    http_response_code(403);
    exit('You are not authorized to delete this review.');
}

$memberId = getMemberIdForUser($pdo, $user['user_ID']);
$reviewId = filter_input(INPUT_POST, 'review_id', FILTER_VALIDATE_INT);
if ($memberId !== null && $reviewId) {
    deleteOwnedReview($pdo, $reviewId, $memberId);
}

header('Location: /member/myreviews.php?deleted=1', true, 303);
exit;
