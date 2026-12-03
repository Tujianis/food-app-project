<?php
$basePath = '.';
require_once __DIR__ . '/includes/db.php';

$pdo = openDatabase();
$restaurants = getPopularRestaurants($pdo);
require_once __DIR__ . '/includes/header.php';
require_once __DIR__.'/includes/nav.php';
?>

    <input type="text" class="search-bar" placeholder="Search for Restaurants or food items...">

    <section>
      <h2>Restaurants</h2>
      <div class="card-grid">
        <?php foreach ($restaurants as $restaurant): ?>
          <?php $detailUrl = 'restaurant/restaurant-detail.php?id=' . (int)$restaurant['restaurant_ID']; ?>
          <div class="card" style="cursor: pointer;" onclick="window.location.href='<?= escapeHtml($detailUrl) ?>'">
            <h3><a href="<?= escapeHtml($detailUrl) ?>" style="text-decoration: none; color: inherit;"><?= escapeHtml($restaurant['restaurant_name']) ?></a></h3>
            <p>Rating: <?= $restaurant['average_rating'] === null ? 'No ratings yet' : number_format((float)$restaurant['average_rating'], 1) . ' / 5' ?></p>
            <p>Followers: <?= (int)$restaurant['follower_count'] ?></p>
          </div>
        <?php endforeach; ?>
        <?php if (!$restaurants): ?>
          <p>No restaurants are available yet.</p>
        <?php endif; ?>
      </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
