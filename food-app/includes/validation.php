<?php
function validateUser($username, $role, $password){
    $errors=[];
    $username = trim($username);
    $role = trim($role);
    $password = trim($password);
    if(!$username || strlen($username) > 100){
        $errors[]="Username is required and must be less than 100 characters";
    }
    if(!$role || !in_array($role, array('user', 'Admin'), true)){
        $errors[]="Role must be either 'user' or 'Admin'";
    }
    if(!$password || strlen($password) <= 8 || strlen($password) > 100){
        $errors[]="Password must be at least 8 characters long";
    }
    return $errors;
}
function validateMember($name, $email){
    $errors=[];
    $username = trim($name);
    $role = trim($email);
    $password = trim($user_ID);
    if(!$name || strlen($name) > 100){
        $errors[]="Username is required and must be less than 100 characters";
    }
    if(!$email || !(filter_var($email, FILTER_VALIDATE_EMAIL))){
        $errors[]="Email must be a valid email and in proper email format.";
    }
    return $errors;
}
function validateRestaurant($restaurant_name, $description, $address, $owner_name, $phone, $email, $type, $membership){
    $errors=[];
    $restaurant_name = trim($restaurant_name);
    $description = trim($description);
    $address = trim($address);
    $owner_name = trim($owner_name);
    $phone = str_replace("-","", $phone);
    $email = trim($email);
    $type = trim($type);
    $membership = trim($membership);
    if(!$restaurant_name || strlen($restaurant_name) > 100){
        $errors[]="Restaurant Name is required and must be less than 100 characters";
    }
    if(!$description || strlen($description) > 100){
        $errors[]="Description must be less than 100 characters";
    }
    if(!$address || strlen($address) > 200){
        $errors[]="Address must be less than 200 characters";
    }
    if(!$owner_name || strlen($owner_name) > 100){
        $errors[]="Description must be less than 100 characters";
    }
    if(!$phone || strlen($phone) != 10 || !(ctype_digit($phone))){
        $errors[]="Phone number must be in ###-###-#### or ########## format ";
    }
    if(!$email || !(filter_var($email, FILTER_VALIDATE_EMAIL))){
        $errors[]="Email must be a valid email and in proper email format.";
    }
    if(!$email || strlen($type) > 30){
        $errors[]="Type must be less than 30 characters.";
    }
    if(!$membership || !in_array($membership, array('Premium', 'Basic'), true)){
        $errors[]="Type must be either 'Premium' or 'Basic'.";
    }
    return $errors;
}
?>