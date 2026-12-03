
<?php
require_once __DIR__.'/includes/header.php';
require_once __DIR__.'/includes/nav.php';
?>    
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