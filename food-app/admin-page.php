<?php

require_once __DIR__.'/includes/header.php';
require_once __DIR__.'/includes/nav.php';
require_once __DIR__.'/includes/db.php';
require_once __DIR__.'/includes/auth.php';
require_once __DIR__.'/includes/authorization.php';
$user = requireLogin(openDatabase());
requireRole($user, array('Admin'));
$totalSubscriptionRevenue = getSubscriptionRevenue(openDatabase());
$totRev = $totalSubscriptionRevenue['RevenueAmount'];
?>
<section>
  <h2>Admin Management Portal</h2>
  <p style="color: var(--text-muted); margin-top: 0.5rem;">Manage restaurants and user accounts.</p>

  <div class="card-grid">
    <article class="card">
      <h3>Restaurant Management</h3>
      <p>Add a restaurant to the application and assign its owner information.</p>
      <a href="restaurant/restaurant-add.php" class="btn" style="margin-top: 1rem;">+ Add Restaurant</a>
    </article>

    <article class="card">
      <h3>User Management</h3>
      <p>Create a new user account and assign its application role.</p>
      <a href="user/user-add.php" class="btn" style="margin-top: 1rem;">+ Add User</a>
    </article>

    <article class="card">
      <h3>Subscription Revenue</h3>
      <p><?=bcdiv($totRev,1,2);?></p>
    </article>
  </div>
</section>

<?php require_once __DIR__.'/includes/footer.php'; ?>
