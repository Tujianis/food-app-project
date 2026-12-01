<?php
function validateUser($username, $role, $password){
    $errors=[];
    $username = trim($username);
    $role = trim($role);
    $password = trim($password);
    if(!$username || strlen($username) > 100){
        $errors[]="Username is required and must be less than 100 characters";
    }
    if(!$role || !in_array($role, array('Customer', 'Admin'), true)){
        echo $role;
        $errors[]="Role must be either Customer or Admin";
    }
    if(!$password || strlen($password) <= 8 || strlen($password) > 100){
        $errors[]="Password must be at least 8 characters long";
    }
    return $errors;
}
?>