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
      <h3>Subscription Revenue</h3>
      <p><?=bcdiv($totRev,1,2);?></p>
    </article>


    <article class="card">
      <h3>Restaurant Management</h3>
      <p>Add a restaurant to the application and assign its owner information.</p>
      <a href="restaurant/restaurant-add.php" class="btn" style="margin-top: 1rem;">+ Add Restaurant</a>
        <form method="POST" action="/restaurant/restaurant-detail.php"> 
          <div class="form-group">
          <label for="restaurant_id">Restaurant ID</label>
          <input id="restaurant_id" name="restaurant_id" required>
          <button type="submit" class="btn"> View/Edit/Delete Restaurant 
        </div>
      </form>
    </article>

    <article class="card">
      <h3>User Management</h3>
      <p>Create a new user account and assign its application role.</p>
      <a href="user/user-add.php" class="btn" style="margin-top: 1rem;">+ Add User</a>
      <form method="POST" action="/user/user-view.php"> 
          <div class="form-group">
          <label for="user_id">User ID to View</label>
          <input id="user_id" name="user_id" required>
          <button type="submit" class="btn"> View/Edit/Delete User 
        </div>
      </form>


    </article>

    <article class="card">
      <h3>Food Management</h3>
      <p>Add a food to the application.</p>
        <form method="POST" action="/food/food-add.php"> 
          <div class="form-group">
          <label for="restaurant_id">Restaurant ID</label>
          <input id="restaurant_id" name="restaurant_id" required>
          <button type="submit" class="btn"> Add Food to Restaurant 
        </div>
      </form>
        <form method="POST" action="/food/food-item.php"> 
          <div class="form-group">
          <label for="food_id">Food ID</label>
          <input id="food_id" name="food_id" required>
          <button type="submit" class="btn"> View/Edit/Delete Food 
        </div>
      </form>
    </article>

    <article class="card">
      <h3>Review Management</h3>
      <p>Add a review to the application.</p>
      <a href="review/review-add.php" class="btn" style="margin-top: 1rem;">+ Add Review</a>
        <form method="GET" action="/review/review-view.php"> 
          <div class="form-group">
          <label for="review_ID">Review ID</label>
          <input id="review_ID" name="review_ID" required>
          <button type="submit" class="btn"> View/Edit/Delete Review 
        </div>
      </form>
    </article>

    <article class="card">
      <h3>Member Management</h3>
      <p>Add a Member to an admin. Using this will create both account and user, since member relies on user.</p>
      <a href="member/member-add.php" class="btn" style="margin-top: 1rem;">+ Add Member And User</a>
      <a href="member/member-only-add.php" class="btn" style="margin-top: 1rem;">+ Add Only Member</a>
        <form method="GET" action="/member/member-view.php"> 
          <div class="form-group">
          <label for="member_ID">Member ID</label>
          <input id="member_ID" name="member_ID" required>
          <button type="submit" class="btn"> View/Edit/Delete Member 
        </div>
      </form>
    </article>


  </div>
</section>

<?php require_once __DIR__.'/includes/footer.php'; ?>
