<?php

function escapeHtml($v) {
    return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
}

function openDatabase($path = null) {
    if ($path === null) {
        $path = dirname(__DIR__).'/database/application.db';
    }
    $pdo = new PDO('sqlite:' . $path);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
    return $pdo;
} 

//Begin actual db functions
//USER
function createUser($pdo, $data) {
    $stmt=$pdo->prepare('INSERT INTO user(username, password, role) VALUES(?,?,?)');
    $stmt->execute([$data['username'], password_hash($data['password'], PASSWORD_DEFAULT), $data['role']]);
    return (int)$pdo->lastInsertId();
}
function updateUser($pdo, $id, $data) {
    $stmt=$pdo->prepare('UPDATE user SET username=?, password=?, role=? WHERE user_ID=?');
    $stmt->execute([$data['username'], password_hash($data['password'], PASSWORD_DEFAULT), $data['role'], $id]);
    return $stmt->rowCount()===1;
}
function viewUser($pdo, $id){
    $stmt = $pdo->prepare('SELECT username, role, user_ID FROM user WHERE user_ID=?');
    $stmt->execute([$id]);
    $user = $stmt->fetch();
    return $user;
}
function deleteUser($pdo, $id){
    $stmt = $pdo->prepare('DELETE FROM user WHERE user_ID=?');
    $stmt->execute([$id]);
    return $stmt->rowCount()===1;
}
//MEMBER
function createMember($pdo, $data) {
    $stmt=$pdo->prepare('INSERT INTO member(name, email, user_ID) VALUES(?,?,?)');
    $stmt->execute([$data['name'], $data['email'], $data['user_ID']]);
    return (int)$pdo->lastInsertId();
}
function updateMember($pdo, $id, $data) {
    $stmt=$pdo->prepare('UPDATE member SET name=?, email=? WHERE member_ID=?)');
    $stmt->execute([$data['name'], $data['email'], $id]);
    return $stmt->rowCount()===1;
}
function viewMember($pdo, $id){
    $stmt = $pdo->prepare('SELECT name, email FROM member WHERE member_ID=?');
    $stmt->execute([$id]);
    $member = $stmt->fetch();
    return $member;
}
function deleteMember($pdo, $id){
    $stmt = $pdo->prepare('DELETE FROM member WHERE member_ID=?');
    $stmt->execute([$id]);
    return $stmt->rowCount()===1;
}
function selectMemberFromUserId($pdo, $id){
    $stmt = $pdo->prepare('SELECT member_ID, name, email FROM member WHERE user_ID=?');
    $stmt->execute([$id]);
    $member = $stmt->fetch();
    return $member;

}
function selectMemberUserInfo($pdo, $id){
    $stmt = $pdo->prepare('SELECT user.username, user.role, member.name, member.email FROM member INNER JOIN user ON user.user_ID = member.user_ID WHERE member.member_ID=?');
    $stmt->execute([(int)$id]);
    $memberInfo = $stmt->fetch();
    return $memberInfo;
}
function createUserAndMember($pdo, $data){
    try{
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('INSERT INTO user(username, password, role) VALUES(?,?,?)');
        $stmt->execute([$data['username'], password_hash($data['password'], PASSWORD_DEFAULT), $data['role']]);
        $id = (int)$pdo->lastInsertId();
        $stmt1 = $pdo->prepare('INSERT INTO member(name, email, user_ID) VALUES (?,?,?)');
        $stmt1->execute([$data['name'], $data['email'], $id]);
        $pdo->commit();
        return $stmt1->rowCount()===1;
    
    } catch(Throwable $e){
        if($pdo->inTransaction()){
            $pdo->rollback();
        }
        throw $e;
    }
}
//RESTAURANT
function createRestaurant($pdo, $data) {
    try{
        $pdo->beginTransaction();

        $stmt=$pdo->prepare('INSERT INTO restaurant(restaurant_name, description, address, owner_name, phone, email, type, membership, user_ID) VALUES(?,?,?,?,?,?,?,?,?)');
        $stmt->execute([$data['restaurant_name'],$data['description'],$data['address'],$data['owner_name'],$data['phone'],$data['email'],$data['type'],$data['membership'], $data['user_ID']]);
        $id = (int)$pdo->lastInsertId();
        if($data['membership'] === 'Premium'){
            $stmtSub = $pdo->prepare('INSERT INTO subscription(restaurant_ID, amount) VALUES (?,?)');
            $stmtSub->execute([$id, 35.99]);
        }
        $pdo->commit();
        return $id;
    } catch(Throwable $e){
        if($pdo->inTransaction()){
            $pdo->rollback();
            exit;
            }
    }
}
function updateRestaurant($pdo, $id, $data) {
    $stmt = $pdo->prepare(
        'UPDATE restaurant
         SET restaurant_name = ?,
             description = ?,
             address = ?,
             owner_name = ?,
             phone = ?,
             email = ?,
             type = ?
         WHERE restaurant_ID = ?'
    );

    $stmt->execute([
        $data['restaurant_name'],
        $data['description'],
        $data['address'],
        $data['owner_name'],
        $data['phone'],
        $data['email'],
        $data['type'],
        $id
    ]);

    return $stmt->rowCount() === 1;
}
function viewRestaurant($pdo, $id){
    $stmt = $pdo->prepare('SELECT restaurant_name, description, address, owner_name, phone, email, type, membership FROM restaurant WHERE restaurant_ID=?');
    $stmt->execute([$id]);
    $restaurant = $stmt->fetch();
    return $restaurant;
}
function deleteRestaurant($pdo, $id){
    $stmt = $pdo->prepare('DELETE FROM restaurant WHERE restaurant_ID=?');
    $stmt->execute([$id]);
    return $stmt->rowCount()===1;
}
function getAverageRestaurantFoodRating($pdo, $id){
    $stmt = $pdo->prepare('SELECT AVG(review.rating) FROM review INNER JOIN food ON review.food_ID = food.food_ID  WHERE food.restaurant_ID=?'); //JOIN
    $stmt->execute([$id]);
    $avgRating = $stmt->fetch();
    return $avgRating;
}
//FOOD
function createFood($pdo, $data) {
    $stmt=$pdo->prepare('INSERT INTO food(name, description, type, price, restaurant_ID) VALUES(?,?,?,?,?)');
    $stmt->execute([$data['name'], $data['description'], $data['type'], $data['price'], $data['restaurant_ID']]);
    return (int)$pdo->lastInsertId();
}
function updateFood($pdo, $id, $data) {
    $stmt = $pdo->prepare('UPDATE food SET name = ?, description = ?, price = ? WHERE food_ID = ?');
    $stmt->execute([$data['name'], $data['description'], $data['price'], (int)$id]);
    return $stmt->rowCount()===1;
}
function viewFood($pdo, $id){
    $stmt = $pdo->prepare('SELECT name, description, type, price FROM food WHERE food_ID=?');
    $stmt->execute([$id]);
    $food = $stmt->fetch();
    return $food;
}
function deleteFood($pdo, $id){
    $stmt = $pdo->prepare('DELETE FROM food WHERE food_ID=?');
    $stmt->execute([$id]);
    return $stmt->rowCount()===1;
}
function getAllRestaurantFood($pdo, $id){
    $stmt = $pdo->prepare('SELECT * FROM food WHERE restaurant_ID=?');
    $stmt->execute([$id]);
    $foodItems = $stmt->fetchAll();
    return $foodItems;
}
function getFoodRating($pdo, $id){
    $stmt = $pdo->prepare('SELECT AVG(rating) as average_rating FROM food WHERE food_ID=?');
    $stmt->execute([$id]);
    $avg = $stmt->fetch();
    return $avg;
}
//REVIEW
function createReview($pdo, $data) {
    $stmt=$pdo->prepare('INSERT INTO review(food_ID, member_ID, review_text, rating) VALUES(?,?,?,?)');
    $stmt->execute([$data['food_ID'],$data['member_ID'],$data['review_text'],$data['rating']]);
    return (int)$pdo->lastInsertId();
}
function updateReview($pdo, $id, $data) {
    $stmt=$pdo->prepare('UPDATE review SET review_text=? rating=? WHERE review_ID=?');
    $stmt->execute([$data['review_text'], $data['rating'], $id]);
    return $stmt->rowCount()===1;
}
function viewReview($pdo, $id){
    $stmt = $pdo->prepare('SELECT review_text, rating FROM review WHERE review_ID=?');
    $stmt->execute([$id]);
    $review = $stmt->fetch();
    return $review;
}
function deleteReview($pdo, $id){
    $stmt = $pdo->prepare('DELETE FROM review WHERE review_ID=?');
    $stmt->execute([$id]);
    return $stmt->rowCount()===1;
}
function getMemberReviews($pdo, $id){
    $stmt = $pdo->prepare('SELECT * FROM review WHERE member_ID=?');
    $stmt->execute([$id]);
    $memberReviews = $stmt->fetchAll();
    return $memberReviews;
}
function getFoodReviews($pdo, $id){
    $stmt = $pdo->prepare('SELECT * FROM review WHERE food_ID=?');
    $stmt->execute([$id]);
    $foodReviews = $stmt->fetchAll();
    return $foodReviews;
}
//FOLLOW
function createFollow($pdo, $data) {
    $stmt=$pdo->prepare('INSERT INTO follow(member_ID, restaurant_ID) VALUES(?,?)');
    $stmt->execute([$data['member_ID'], $data['restaurant_ID']]);
    return (int)$pdo->lastInsertId();
}
function deleteFollow($pdo, $mid, $rid){
    $stmt = $pdo->prepare('DELETE FROM follow WHERE member_ID=? AND restaurant_ID=?');
    $stmt->execute([$mid, $rid]);
    return $stmt->rowCount()===1;
}
function getRestaurantFollowCount($pdo, $id){
    $stmt = $pdo->prepare('SELECT COUNT(follow_ID) as followCount FROM follow WHERE restauraunt_ID=?');
    $followCount = $stmt->execute(['$id']);
    return $followCount;
}
function getUserFollows($pdo, $id){
    $stmt = $pdo->prepare('SELECT restaurant_ID FROM follow WHERE member_ID=?');
    $stmt->execute([$id]);
    $userFollows = $stmt->fetchAll();
}
function getUserFollowsRestaurant($pdo, $mid, $rid){
    $stmt = $pdo->prepare('SELECT * FROM follow WHERE member_ID=? AND restaurant_ID=?');
    $stmt->execute([$mid, $rid]);
    $follow = $stmt->fetch();
    return $follow;
}
//SUBSCRIPTION
function createSubscription($pdo, $data) {
    try{
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('INSERT INTO subscription (restaurant_ID, amount) VALUES (?,?)');
        $stmt->execute([$data['restaurant_ID'], $data['amount']]);

        $id = (int)$pdo->lastInsertId();

        $stmt1 = $pdo->prepare('UPDATE restaurant SET membership=? WHERE restaurant_ID=?');
        $stmt1->execute(['Premium', $data['restaurant_ID']]);

        $pdo->commit();
    } catch(Throwable $e){
        if($pdo->inTransaction()){
            $pdo->rollback();
        }
        throw $e;
    }
}
function deleteSubscription($pdo, $id){
    try{
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('DELETE FROM subscription WHERE restaurant_ID=?');
        $stmt->execute([$id]);
        $stmt1 = $pdo->prepare('UPDATE restaurant SET membership=? WHERE restaurant_ID=?');
        $stmt1->execute(['Basic', $id]);
        $pdo->commit();
    } catch(Throwable $e){
        if($pdo->inTransaction()){
            $pdo->rollback();
        }
        throw $e;
    }

}
function getSubscriptionRevenue($pdo){
    $stmt = $pdo->prepare('SELECT SUM(amount)AS RevenueAmount FROM subscription');
    $stmt->execute();
    $totalAmount = $stmt->fetch();
    return $totalAmount;
}


// Browse queries used by the public restaurant and food pages.
// Keeping these here gives the page files small, focused responsibilities and
// ensures all values that come from the URL are bound parameters.
function getPopularRestaurants($pdo, $limit = null) {
    $sql = 'SELECT r.restaurant_ID, r.restaurant_name, r.address,
                   AVG(rv.rating) AS average_rating,
                   COUNT(DISTINCT fl.follow_ID) AS follower_count
            FROM restaurant r
            LEFT JOIN food f ON f.restaurant_ID = r.restaurant_ID
            LEFT JOIN review rv ON rv.food_ID = f.food_ID
            LEFT JOIN follow fl ON fl.restaurant_ID = r.restaurant_ID
            GROUP BY r.restaurant_ID, r.restaurant_name, r.address
            ORDER BY average_rating IS NULL, average_rating DESC,
                     follower_count DESC, r.restaurant_name ASC';

    if ($limit !== null) {
        $sql .= ' LIMIT ' . max(1, min((int)$limit, 50));
    }
    return $pdo->query($sql)->fetchAll();
}

function getPopularFoods($pdo, $limit = null) {
    $sql = 'SELECT f.food_ID, f.restaurant_ID, f.name, f.description, f.price,
                   r.restaurant_name,
                   AVG(rv.rating) AS average_rating,
                   COUNT(rv.review_ID) AS review_count
            FROM food f
            INNER JOIN restaurant r ON r.restaurant_ID = f.restaurant_ID
            LEFT JOIN review rv ON rv.food_ID = f.food_ID
            GROUP BY f.food_ID, f.restaurant_ID, f.name, f.description, f.price,
                     r.restaurant_name
            ORDER BY average_rating IS NULL, average_rating DESC,
                     review_count DESC, f.name ASC';

    if ($limit !== null) {
        $sql .= ' LIMIT ' . max(1, min((int)$limit, 50));
    }
    return $pdo->query($sql)->fetchAll();
}

function getRestaurantBrowseDetails($pdo, $restaurantId) {
    $stmt = $pdo->prepare(
        'SELECT r.restaurant_ID, r.restaurant_name, r.description, r.address,
                r.type, r.phone, r.email,
                AVG(rv.rating) AS average_rating,
                COUNT(DISTINCT fl.follow_ID) AS follower_count
         FROM restaurant r
         LEFT JOIN food f ON f.restaurant_ID = r.restaurant_ID
         LEFT JOIN review rv ON rv.food_ID = f.food_ID
         LEFT JOIN follow fl ON fl.restaurant_ID = r.restaurant_ID
         WHERE r.restaurant_ID = ?
         GROUP BY r.restaurant_ID, r.restaurant_name, r.description, r.address,
                  r.type, r.phone, r.email'
    );
    $stmt->execute([(int)$restaurantId]);
    return $stmt->fetch();
}

function getRestaurantFoodsWithRatings($pdo, $restaurantId) {
    $stmt = $pdo->prepare(
        'SELECT f.food_ID, f.name, f.description, f.price,
                AVG(rv.rating) AS average_rating
         FROM food f
         LEFT JOIN review rv ON rv.food_ID = f.food_ID
         WHERE f.restaurant_ID = ?
         GROUP BY f.food_ID, f.name, f.description, f.price
         ORDER BY f.name ASC'
    );
    $stmt->execute([(int)$restaurantId]);
    return $stmt->fetchAll();
}

function getFoodBrowseDetails($pdo, $foodId) {
    $stmt = $pdo->prepare(
        'SELECT f.food_ID, f.restaurant_ID, f.name, f.description, f.type, f.price,
                r.restaurant_name, AVG(rv.rating) AS average_rating
         FROM food f
         INNER JOIN restaurant r ON r.restaurant_ID = f.restaurant_ID
         LEFT JOIN review rv ON rv.food_ID = f.food_ID
         WHERE f.food_ID = ?
         GROUP BY f.food_ID, f.restaurant_ID, f.name, f.description, f.type, f.price,
                  r.restaurant_name'
    );
    $stmt->execute([(int)$foodId]);
    return $stmt->fetch();
}

function getFoodReviewsWithMembers($pdo, $foodId) {
    $stmt = $pdo->prepare(
        'SELECT rv.review_ID, rv.review_text, rv.rating, rv.date, m.name AS member_name
         FROM review rv
         INNER JOIN member m ON m.member_ID = rv.member_ID
         WHERE rv.food_ID = ?
         ORDER BY rv.date DESC, rv.review_ID DESC'
    );
    $stmt->execute([(int)$foodId]);
    return $stmt->fetchAll();
}

// Review queries are scoped to the authenticated member to prevent a member
// from viewing, editing, or deleting another member's review.
function getMemberIdForUser($pdo, $userId) {
    $stmt = $pdo->prepare('SELECT member_ID FROM member WHERE user_ID = ?');
    $stmt->execute([(int)$userId]);
    $member = $stmt->fetch();
    return $member ? (int)$member['member_ID'] : null;
}

function getMemberReviewsWithDetails($pdo, $memberId) {
    $stmt = $pdo->prepare(
        'SELECT rv.review_ID, rv.review_text, rv.rating, rv.date,
                f.name AS food_name, r.restaurant_name
         FROM review rv
         INNER JOIN food f ON f.food_ID = rv.food_ID
         INNER JOIN restaurant r ON r.restaurant_ID = f.restaurant_ID
         WHERE rv.member_ID = ?
         ORDER BY rv.date DESC, rv.review_ID DESC'
    );
    $stmt->execute([(int)$memberId]);
    return $stmt->fetchAll();
}

function getFollowedRestaurantsWithDetails($pdo, $memberId) {
    $stmt = $pdo->prepare(
        'SELECT r.restaurant_ID, r.restaurant_name,
                AVG(rv.rating) AS average_rating,
                COUNT(rv.review_ID) AS review_count
         FROM restaurant r
         INNER JOIN (
             SELECT DISTINCT restaurant_ID
             FROM follow
             WHERE member_ID = ?
         ) AS fl ON fl.restaurant_ID = r.restaurant_ID
         LEFT JOIN food f ON f.restaurant_ID = r.restaurant_ID
         LEFT JOIN review rv ON rv.food_ID = f.food_ID
         GROUP BY r.restaurant_ID, r.restaurant_name
         ORDER BY r.restaurant_name ASC'
    );
    $stmt->execute([(int)$memberId]);
    return $stmt->fetchAll();
}

function getRestaurantFollowerUsernames($pdo, $restaurantId) {
    $stmt = $pdo->prepare(
        'SELECT DISTINCT u.username
         FROM follow fl
         INNER JOIN member m ON m.member_ID = fl.member_ID
         INNER JOIN user u ON u.user_ID = m.user_ID
         WHERE fl.restaurant_ID = ?
         ORDER BY u.username ASC'
    );
    $stmt->execute([(int)$restaurantId]);
    return $stmt->fetchAll();
}

function getOwnedReviewWithDetails($pdo, $reviewId, $memberId) {
    $stmt = $pdo->prepare(
        'SELECT rv.review_ID, rv.food_ID, rv.review_text, rv.rating,
                f.restaurant_ID, f.name AS food_name, r.restaurant_name
         FROM review rv
         INNER JOIN food f ON f.food_ID = rv.food_ID
         INNER JOIN restaurant r ON r.restaurant_ID = f.restaurant_ID
         WHERE rv.review_ID = ? AND rv.member_ID = ?'
    );
    $stmt->execute([(int)$reviewId, (int)$memberId]);
    return $stmt->fetch();
}

function getRestaurantsForReviewForm($pdo) {
    return $pdo->query(
        'SELECT restaurant_ID, restaurant_name FROM restaurant ORDER BY restaurant_name ASC'
    )->fetchAll();
}

function getFoodsForReviewForm($pdo) {
    return $pdo->query(
        'SELECT food_ID, restaurant_ID, name FROM food ORDER BY name ASC'
    )->fetchAll();
}

function updateOwnedReview($pdo, $reviewId, $memberId, $foodId, $rating, $reviewText) {
    $stmt = $pdo->prepare(
        'UPDATE review SET food_ID = ?, rating = ?, review_text = ?
         WHERE review_ID = ? AND member_ID = ?'
    );
    $stmt->execute([(int)$foodId, (int)$rating, $reviewText, (int)$reviewId, (int)$memberId]);
    return $stmt->rowCount() === 1;
}

function deleteOwnedReview($pdo, $reviewId, $memberId) {
    $stmt = $pdo->prepare('DELETE FROM review WHERE review_ID = ? AND member_ID = ?');
    $stmt->execute([(int)$reviewId, (int)$memberId]);
    return $stmt->rowCount() === 1;
}
?>
