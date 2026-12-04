<?php
if(session_status() == PHP_SESSION_NONE){
  session_start();
}
$role = $_SESSION['role'] ?? null;
$navItems = [
  ['label' => 'Homepage', 'url' => '/home.php', 'roles'=> ['user', 'Admin']],
  ['label' => 'My Reviews', 'url' => '/member/myreviews.php', 'roles'=> ['user']],
  ['label' => 'Admin Portal', 'url' => '/admin-page.php', 'roles'=> ['Admin']],
  ['label' => 'Log Out', 'url' => '/logout.php', 'roles'=> ['user', 'Admin']]
];
?>
<a class="logo" href="../home.php">FoodieFind</a>
<nav class="navbar navbar-expand-lg navbar-dark">
  <ul>
    <?php if(!isset($_SESSION['user_id'])): ?>
      <li> <a href="/login.php">Login </a></li>
      <li> <a href="/create-account.php">Create Account</a></li>
    <?php endif; ?>
    <?php foreach($navItems as $navItem): ?>
      <?php if (in_array($role, $navItem['roles'], true)): ?>
      <li>
      <a href="<?=htmlspecialchars($navItem['url']) ?>">
        <?=htmlspecialchars($navItem['label']) ?> </a>
      </li>
    <?php endif; ?>
    <?php endforeach; ?>
  </ul>
</nav>
<body>
  <main class="container" style="max-width: 1000px">
