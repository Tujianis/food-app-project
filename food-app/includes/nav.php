<?php
if(session_status() == PHP_SESSION_NONE){
  session_start();
}
$role = $_SESSION['role'];
$navItems = [
  ['label' => 'Homepage', 'url' => '/home.php', 'roles'=> ['user', 'Admin']],
  ['label' => 'Admin Portal', 'url' => '/admin-page.php', 'roles'=> ['Admin']],
  ['label' => 'Log Out', 'url' => '/logout.php', 'roles'=> ['user', 'Admin']]

];
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-danger">
  <ul>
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