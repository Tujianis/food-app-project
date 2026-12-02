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
    $stmt=$pdo->prepare('UPDATE user SET username=? password=? role=? WHERE user_ID=?) VALUES(?,?,?,?)');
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
    $stmt=$pdo->prepare('UPDATE member SET name=? email=? WHERE member_ID=?) VALUES(?,?,?,?)');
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
function selectMemberUserInfo($pdo, $id){
    $stmt = $pdo->prepare('SELECT user.username, user.role, member.name, member.email FROM member INNER JOIN user ON user.user_ID = member.user_ID WHERE member.member_ID=?');
    $stmt->execute(['$id']);
    $memberInfo = $stmt->fetch();
    return $memberInfo;
}
//RESTAURANT
function createRestaurant($pdo, $data) {
    $stmt=$pdo->prepare('INSERT INTO restaurant(restaurant_name, description, address, owner_name, phone, email, type, membership, user_ID) VALUES(?,?,?,?,?,?,?,?,?)');
    $stmt->execute([$data['restaurant_name'],$data['description'],$data['address'],$data['owner_name'],$data['phone'],$data['email'],$data['type'],$data['membership'],$data['user_ID']]);
    return (int)$pdo->lastInsertId();
}
function updateRestaurant($pdo, $id, $data) {
    $stmt=$pdo->prepare('UPDATE restaurant SET restaurant_name=? description=? address=? owner_name=? phone=? email=? type=? WHERE restaurant_ID=?) VALUES(?,?,?,?,?,?,?,?,?)');
    $stmt->execute([$data['restaurant_name'],$data['description'],$data['address'],$data['owner_name'],$data['phone'],$data['email'],$data['type'], $id]);
    return $stmt->rowCount()===1;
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
    $stmt->execute([data['name'],data['description'],data['type'],data['price'],data['restaurant_ID'],]);
    return (int)$pdo->lastInsertId();
}
function updateFood($pdo, $id, $data) {
    $stmt=$pdo->prepare('UPDATE food SET name=? description=? type=? price=? WHERE food_ID=?) VALUES(?,?,?,?)');
    $stmt->execute([data[''],data[''],data[''],data[''], $id]);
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
    $stmt=$pdo->prepare('UPDATE review SET review_text=? rating=? WHERE review_ID=?) VALUES(?,?,?)');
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
    $stmt=$pdo->prepare('INSERT INTO user(member_ID, restaurant_ID) VALUES(?,?)');
    $stmt->execute([$data['member_ID'], $data['restaurant_ID']]);
    return (int)$pdo->lastInsertId();
}
function deleteFollow($pdo, $id){
    $stmt = $pdo->prepare('DELETE FROM follow WHERE follow_ID=?');
    $stmt->execute([$id]);
    return $stmt->rowCount()===1;
}
function getRestaurantFollowCount($pdo, $id){
    $stmt = $pdo->prepare('SELECT COUNT(follow_ID) as followCount FROM follow WHERE restauraunt_ID=?');
    $followCount = $stmt->execute(['$id']);
    return $followCount;
}
function getUserFollows($pdo, $id){
    $stmt = $pdo->prepare('SELECT restauraunt_ID FROM follow WHERE member_ID=?');
    $stmt->execute([$id]);
    $userFollows = $stmt->fetchAll();
}
//SUBSCRIPTION
function createSubscription($pdo, $data) {
    $stmt=$pdo->prepare('INSERT INTO subscription(restaurant_ID, amount) VALUES(?,?)');
    $stmt->execute([$data['restaurant_ID'], $data['amount']]);
    return (int)$pdo->lastInsertId();
}
function deleteSubscription($pdo, $id){
    $stmt = $pdo->prepare('DELETE FROM subscription WHERE subscription_ID=?');
    $stmt->execute([$id]);
    return $stmt->rowCount()===1;
}
function getSubscriptionRevenue($pdo){
    $stmt = $pdo->prepare('SELECT SUM(amount) AS totalAmount FROM subscription');
    $stmt->execute();
    $totalAmount = $stmt->fetch();
    return $totalAmount;
}
?>