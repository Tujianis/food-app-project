<?php
require_once dirname(__DIR__).'/includes/header.php';
require_once dirname(__DIR__).'/includes/nav.php';
require_once dirname(__DIR__).'/includes/authorization.php';
require_once dirname(__DIR__).'/includes/auth.php';
require_once dirname(__DIR__).'/includes/db.php';
$user = requireLogin(openDatabase());
requireRole($user, array('Admin', 'user'));

?>


<?require_once dirname(__DIR__).'/includes/footer.php'?>
