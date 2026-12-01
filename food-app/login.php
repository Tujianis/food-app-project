<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - FoodieFind</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<?php
require_once __DIR__.'/includes/header.php';?>    
<div> 
    <form action="authenticate.php" method="post">
        <label for="username">Username </label>
        <input id="username" name="username" required>

        <label for="password">Password </label>
        <input type="password" id="password" name="password" required>

        <button type="submit"> Login </button>
    </form>
    </div>
<?php require_once __DIR__.'/includes/footer.php'; ?>