<?php
require_once __DIR__.'../includes/db.php';
require_once __DIR__.'../includes/validation.php';
require_once __DIR__.'../includes/authorization.php';

if($_SERVER['REQUEST_METHOD']!=='POST'){
    http_response_code(405);
    exit('POST required');}
if(!verifyCsrfToken()){
    http_response_code(403);
    exit('Invalid CSRF');
}
switch($_POST['form_name']){
    case 'add_user':
        $errors = validateUser($_POST['username'], $_POST['role'], $_POST['password']);
        if(count($errors) >= 1) {
            http_response_code(403); 
            exit(implode(',', $errors));
        } else {
            try{
                $id=createUser(openDatabase(),$_POST);
                header('Location: ../admin-page.php',true,303);
                exit;
            } catch(InvalidArgumentException $e){
                http_response_code(422);
                echo '<h1>Request could not be submitted</h1><p>'.escapeHtml($e->getMessage()).'</p><a href="user-add.php">Return to form</a>';
            }
        }
        break;
    case 'edit_user':
        $errors = validateUser($_POST['username'], $_POST['password'], $_POST['role']); 
        if(count($errors) >= 1) {
            http_response_code(403); 
            exit(implode(',', $errors));
        } else {
            try{
                $id=updateUser(openDatabase(),$_POST);
                header('Location: ../admin-page.php',true,303);
                exit;
            } catch(InvalidArgumentException $e){
                http_response_code(422);
                echo '<h1>Request could not be submitted</h1><p>'.escapeHtml($e->getMessage()).'</p><a href="user-update.php">Return to form</a>';
            }
        }
        break;
    case 'delete_user':
        break;
    case 'view_user':
        break;
    default:
        http_response_code(400);
        exit('Invalid form');
        break;
}
