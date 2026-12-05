<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/authorization.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /member/myaccount.php', true, 303);
    exit;
}
$pdo = openDatabase();
$user = requireLogin($pdo);
requireRole($user, array('Admin', 'user'));
$reviewId = filter_input(INPUT_POST, 'review_id', FILTER_VALIDATE_INT);

if($user['role'] == 'Admin'){
    deleteReview($pdo, $reviewId);
    header('Location: /admin-page.php?deleted=1', true, 303);
    exit;
}
$memberId = getMemberIdForUser($pdo, $user['user_ID']);
if ($memberId !== null && $reviewId) {
    deleteOwnedReview($pdo, $reviewId, $memberId);
    header('Location: /member/myaccount.php?deleted=1', true, 303);
    exit;
}


