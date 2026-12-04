<?php
require_once dirname(__DIR__).'/includes/db.php';
require_once dirname(__DIR__).'/includes/auth.php';
require_once dirname(__DIR__).'/includes/authorization.php';


if($_SERVER['REQUEST_METHOD']=='POST'){
if(!verifyCsrfToken()){
    http_response_code(403);
    exit('Invalid CSRF');
}
switch($_POST['form_name']){
    case 'add_subscription':
        try{
            $id=createSubscription(openDatabase(),$_POST);
            header('Location: /home.php',true,303);
            exit;
        } catch(InvalidArgumentException $e){
            http_response_code(422);
            echo '<h1>Request could not be submitted</h1><p>'.escapeHtml($e->getMessage()).'</p><a href="user-add.php">Return to form</a>';
        }
        break;
    case 'delete_subscription':
        try{
            $id=deleteSubscription(openDatabase(), $_POST['restaurant_ID']);
                header('Location: /home.php',true,303);
                exit;
            } catch(InvalidArgumentException $e){
                http_response_code(422);
                echo '<h1>Request could not be submitted</h1><p>'.escapeHtml($e->getMessage()).'</p><a href="user-update.php">Return to form</a>';
            }
        break;
    default:
        http_response_code(400);
        exit('Invalid form');
        break;

        }        
    }

?>


