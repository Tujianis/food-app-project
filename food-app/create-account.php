<?php
require_once __DIR__.'/includes/header.php';
require_once __DIR__.'/includes/nav.php';
require_once __DIR__.'/includes/db.php';
require_once __DIR__.'/includes/auth.php';
require_once __DIR__.'/includes/authorization.php';
require_once __DIR__.'/includes/validation.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $errors = validateUser($_POST['username'], $_POST['role'], $_POST['password']);
        $errors2 = validateMember($_POST['name'], $_POST['email']);
        if(count($errors) >= 1 || count($errors2) >= 1) {
            http_response_code(403); 
            exit(implode(',', $errors));
        } else {
            try{
                $id=createUserAndMember(openDatabase(),$_POST);
                header('Location: /home.php', true, 303);
            } catch(InvalidArgumentException $e){
                http_response_code(422);
                echo '<h1>Request could not be submitted</h1><p>'.escapeHtml($e->getMessage()).'</p><a href="create-account.php">Return to form</a>';
            }
        }
  }
else {

}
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