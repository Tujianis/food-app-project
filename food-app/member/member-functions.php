<?php
require_once dirname(__DIR__).'/includes/db.php';
require_once dirname(__DIR__).'/includes/validation.php';
require_once dirname(__DIR__).'/includes/authorization.php';

$pdo = openDatabase();

if($_SERVER['REQUEST_METHOD']!=='POST'){
    http_response_code(405);
    exit('POST required');}
if(!verifyCsrfToken() ){
    http_response_code(403);
    exit('Invalid CSRF');
}
$memId = filter_input(INPUT_POST, 'member_ID', FILTER_VALIDATE_INT);

switch($_POST['form_name']){
    case 'add_member':
        $errors = validateUser($_POST['username'], $_POST['role'], $_POST['password']);
        $errors2 = validateMember($_POST['name'], $_POST['email']);
        if(count($errors) >= 1 || count($errors2) >= 1) {
            http_response_code(403); 
            exit(implode(',', $errors));
        } else {
            try{
                $id=createUserAndMember(openDatabase(),$_POST);
                header('Location: /home.php',true,303);
                exit;
            } catch(InvalidArgumentException $e){
                http_response_code(422);
                echo '<h1>Request could not be submitted</h1><p>'.escapeHtml($e->getMessage()).'</p><a href="member-add.php">Return to form</a>';
            }
        }
        break;
    case 'update_member':
        $errors = validateMember($_POST['name'], $_POST['email']); 
        if(count($errors) >= 1) {
            http_response_code(403); 
            exit(implode(',', $errors));
        } else {
            try{
                $id = updateMember($pdo, $memId, $_POST);
                header('Location: ../member/member-view.php?member_ID=' . $memId, true,303);
                exit();
            } catch(InvalidArgumentException $e){
                http_response_code(422);
                echo '<h1>Request could not be submitted</h1><p>'.escapeHtml($e->getMessage()).'</p><a href="member-update.php">Return to form</a>';
            }
        }
        break;
    case 'add-member-only':
        $errors = validateMember($_POST['name'], $_POST['email']); 
        if(count($errors) >= 1) {
            http_response_code(403); 
            exit(implode(',', $errors));
        } else {
            try{
                $id=createMember(openDatabase(),$_POST);
                header('Location: /home.php',true,303);
                exit;
            } catch(InvalidArgumentException $e){
                http_response_code(422);
                echo '<h1>Request could not be submitted</h1><p>'.escapeHtml($e->getMessage()).'</p><a href="member-add.php">Return to form</a>';
            }
        }
        break;
    default:
        http_response_code(400);
        exit('Invalid form');
        break;
}
?>