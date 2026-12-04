<?php
$basePath = '.';
require_once __DIR__ . '/includes/db.php';

$pdo = openDatabase();
$restaurants = getPopularRestaurants($pdo);
$foods = getPopularFoods($pdo);
require_once __DIR__ . '/includes/header.php';
require_once __DIR__.'/includes/nav.php';
?>

    <input type="text" class="search-bar" id="homeSearch" placeholder="Search restaurants or food items..." aria-label="Search restaurants or food items">

    <section>
      <h2>Restaurants</h2>
      <div class="card-grid">
        <?php foreach ($restaurants as $restaurant): ?>
          <?php $detailUrl = 'restaurant/restaurant-detail.php?id=' . (int)$restaurant['restaurant_ID']; ?>
          <div class="card searchable-item" data-search="<?= escapeHtml($restaurant['restaurant_name']) ?>" style="cursor: pointer;" onclick="window.location.href='<?= escapeHtml($detailUrl) ?>'">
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

    <section class="home-food-section">
      <h2>Food Items</h2>
      <table>
        <thead>
          <tr>
            <th>Food Item</th>
            <th>Restaurant</th>
            <th>Price</th>
            <th>Reviews</th>
            <th>Average Rating</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($foods as $food): ?>
          <?php $detailUrl = 'food/food-detail.php?id=' . (int)$food['food_ID'] . '&return_to=home'; ?>
          <tr class="searchable-item" data-search="<?= escapeHtml($food['name'] . ' ' . $food['restaurant_name']) ?>" style="cursor: pointer;" onclick="window.location.href='<?= escapeHtml($detailUrl) ?>'">
            <td><a href="<?= escapeHtml($detailUrl) ?>" style="text-decoration: underline; color: var(--primary-color); font-weight: 600;"><?= escapeHtml($food['name']) ?></a></td>
            <td><?= escapeHtml($food['restaurant_name']) ?></td>
            <td>$<?= number_format((float)$food['price'], 2) ?></td>
            <td><?= (int)$food['review_count'] ?></td>
            <td><?= $food['average_rating'] === null ? 'No ratings yet' : number_format((float)$food['average_rating'], 1) . ' / 5' ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$foods): ?>
          <tr><td colspan="5">No food items are available yet.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </section>

    <script>
      document.getElementById('homeSearch').addEventListener('input', function () {
        const query = this.value.trim().toLowerCase();
        document.querySelectorAll('.searchable-item').forEach(function (item) {
          item.hidden = query !== '' && !item.dataset.search.toLowerCase().includes(query);
        });
      });
    </script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
