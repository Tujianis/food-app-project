<?php
require_once __DIR__.'/includes/db.php';
require_once __DIR__.'/includes/auth.php';
require_once __DIR__.'/includes/authorization.php';
require_once __DIR__.'/includes/validation.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $_POST['role'] = 'user';
	$errors = validateUser($_POST['username'], 'user', $_POST['password']);
        $errors2 = validateMember($_POST['name'], $_POST['email']);
        if(count($errors) >= 1 || count($errors2) >= 1) {
            http_response_code(403); 
            exit(implode(',', $errors));
        } else {
            try{
                $pdo = openDatabase();
                createUserAndMember($pdo, $_POST);

                $stmt = $pdo->prepare('SELECT * FROM user WHERE username = :username');
                $stmt->execute(['username' => $_POST['username']]);
                $user = $stmt->fetch();

                if (!$user) {
                    throw new RuntimeException('The new account could not be found.');
                }

                $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
                session_set_cookie_params(array(
                    'lifetime' => 0,
                    'path' => '/',
                    'secure' => $https,
                    'httponly' => true,
                    'samesite' => 'Lax',
                ));
                session_start();
                $_SESSION['user_id'] = (int)$user['user_ID'];
                $_SESSION['display_name'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['last_activity'] = time();
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                session_regenerate_id(true);

                header('Location: /home.php', true, 303);
                exit;
            } catch(InvalidArgumentException $e){
                http_response_code(422);
                echo '<h1>Request could not be submitted</h1><p>'.escapeHtml($e->getMessage()).'</p><a href="create-account.php">Return to form</a>';
            }
        }
  }
else {

}
require_once __DIR__.'/includes/header.php';
require_once __DIR__.'/includes/nav.php';
?>
<section class="management-form-page">
  <div class="management-form-heading">
    <h2>Create New Account</h2>
    <p>Join the platform to post reviews and see restaurants near you</p>
  </div>

  <form action="create-account.php" name="new_member" method="POST" class="management-form-card">
        <input type="hidden" name="role" id="role" value="user" required>
        <div class="form-group">
          <label for="username">Username</label>
          <input id="username" name="username" required>
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="name">Name</label>
          <input id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
          <input id="email" name="email" required>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn">Create Account</button>
        </div>
  </form>
</section>
<?php require_once __DIR__.'/includes/footer.php'; ?>
