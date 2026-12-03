<?php
require_once __DIR__.'/auth.php';

function requireRole($user, $allowedRoles) {
    if (!in_array($user['role'], $allowedRoles, true)) {
        header('Location: /login.php' , true, 303);
        exit('You are not authorized to perform this action.');
        }
}

// A restaurant owner is the user whose user_ID is stored on that restaurant.
// Admins may manage every restaurant.
function canManageRestaurant($pdo, $user, $restaurantId) {
    if ($user['role'] === 'Admin') {
        return true;
    }

    $stmt = $pdo->prepare('SELECT 1 FROM restaurant WHERE restaurant_ID = ? AND user_ID = ?');
    $stmt->execute([(int)$restaurantId, (int)$user['user_ID']]);
    return (bool)$stmt->fetchColumn();
}

function requireRestaurantManager($pdo, $user, $restaurantId) {
    if (!canManageRestaurant($pdo, $user, $restaurantId)) {
        http_response_code(403);
        exit('You are not authorized to manage this restaurant.');
    }
}

function verifyCsrfToken() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (empty($_POST['csrf_token']) || empty($_SESSION['csrf_token'])) {
        return false;
    }

    return hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}
?>