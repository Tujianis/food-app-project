<?php
require_once dirname(__DIR__).'/includes/db.php';
require_once dirname(__DIR__).'/includes/auth.php';
require_once dirname(__DIR__).'/includes/authorization.php';
require_once dirname(__DIR__).'/includes/validation.php';
$pdo = openDatabase();
$user = requireLogin($pdo);

requireRole($user['role'], array('user','Admin'))
$id=filter_input(INPUT_GET,'restaurant_ID',FILTER_VALIDATE_INT);
if(!$id||$id<1){
    http_response_code(400);
    exit('Invalid ID');
}
$r=viewRestaurant($pdo,$id);
if(!$r){
    http_response_code(404);
    exit('Not found');
}
requireRestaurantManager($pdo, $user, $id);

$formData = [
    'restaurant_name' => $r['restaurant_name'],
    'description' => $r['description'],
    'address' => $r['address'],
    'owner_name' => $r['owner_name'],
    'phone' => $r['phone'],
    'email' => $r['email'],
    'type' => $r['type'],
];
$errors = [];
$showConfirmation = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        http_response_code(403);
        exit('Invalid CSRF token.');
    }

    $formName = $_POST['form_name'] ?? '';
    if ($formName === 'review_restaurant_update') {
        foreach ($formData as $field => $value) {
            $formData[$field] = is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : '';
        }
        $errors = validateRestaurant(
            $formData['restaurant_name'], $formData['description'], $formData['address'],
            $formData['owner_name'], $formData['phone'], $formData['email'],
            $formData['type'], $r['membership']
        );

        if (!$errors) {
            $confirmationToken = bin2hex(random_bytes(32));
            $_SESSION['pending_restaurant_update'] = [
                'restaurant_id' => $id,
                'user_id' => (int)$user['user_ID'],
                'data' => $formData,
                'token' => $confirmationToken,
            ];
            $showConfirmation = true;
        }
    } elseif ($formName === 'confirm_restaurant_update') {
        $pending = $_SESSION['pending_restaurant_update'] ?? null;
        $submittedToken = $_POST['confirmation_token'] ?? '';
        if (!is_array($pending)
            || (int)($pending['restaurant_id'] ?? 0) !== $id
            || (int)($pending['user_id'] ?? 0) !== (int)$user['user_ID']
            || !is_string($submittedToken)
            || !is_string($pending['token'] ?? null)
            || !hash_equals($pending['token'], $submittedToken)) {
            http_response_code(400);
            exit('Please review the proposed changes before confirming them.');
        }

        $formData = $pending['data'];
        updateRestaurant($pdo, $id, $formData);
        unset($_SESSION['pending_restaurant_update']);
        header('Location: restaurant-detail.php?id=' . (int)$id, true, 303);
        exit;
    } else {
        http_response_code(400);
        exit('Invalid form.');
    }
}

require_once dirname(__DIR__).'/includes/header.php';
require_once dirname(__DIR__).'/includes/nav.php';
?>

<section class="management-form-page">
  <div class="management-form-heading">
    <a href="restaurant-detail.php?id=<?= (int)$id ?>" class="back-link">&larr; Back to Restaurant</a>
    <h2><?= $showConfirmation ? 'Confirm Restaurant Changes' : 'Update Restaurant' ?></h2>
    <p><?= $showConfirmation ? 'Review the proposed changes before saving them.' : 'Update the information displayed on this restaurant\'s listing.' ?></p>
  </div>

  <?php if ($errors): ?>
    <div class="form-errors" role="alert"><?= escapeHtml(implode(' ', $errors)) ?></div>
  <?php endif; ?>

  <?php if ($showConfirmation): ?>
    <div class="management-form-card">
      <dl class="confirmation-details">
        <dt>Restaurant Name</dt><dd><?= escapeHtml($formData['restaurant_name']) ?></dd>
        <dt>Description</dt><dd><?= escapeHtml($formData['description']) ?></dd>
        <dt>Address</dt><dd><?= escapeHtml($formData['address']) ?></dd>
        <dt>Owner Name</dt><dd><?= escapeHtml($formData['owner_name']) ?></dd>
        <dt>Phone</dt><dd><?= escapeHtml($formData['phone']) ?></dd>
        <dt>Email</dt><dd><?= escapeHtml($formData['email']) ?></dd>
        <dt>Type</dt><dd><?= escapeHtml($formData['type']) ?></dd>
      </dl>
      <form action="restaurant-edit.php?restaurant_ID=<?= (int)$id ?>" method="post" class="form-actions">
        <input type="hidden" name="form_name" value="confirm_restaurant_update">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="confirmation_token" value="<?= escapeHtml($_SESSION['pending_restaurant_update']['token']) ?>">
        <button type="submit" class="btn">Yes, Save Changes</button>
        <a href="restaurant-edit.php?restaurant_ID=<?= (int)$id ?>" class="btn btn-secondary">No, Keep Editing</a>
      </form>
    </div>
  <?php else: ?>
  <form action="restaurant-edit.php?restaurant_ID=<?= (int)$id ?>" name="update_restaurant" method="post" class="management-form-card">
        <input type="hidden" name="form_name" value="review_restaurant_update">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="restaurant_ID" value="<?=$id?>">
        <input type="hidden" name="membership" value="<?=escapeHtml($r['membership'])?>">
        <div class="form-group">
          <label for="restaurant_name">Restaurant Name</label>
          <input id="restaurant_name" name="restaurant_name" value="<?=escapeHtml($formData['restaurant_name'])?>" required>
        </div>
        <div class="form-group">
          <label for="description">Description</label>
          <input id="description" name="description" value="<?=escapeHtml($formData['description'])?>" required>
        </div>
        <div class="form-group">
          <label for="address">Address</label>
          <input id="address" name="address" value="<?=escapeHtml($formData['address'])?>" required>
        </div>
        <div class="form-group">
          <label for="owner_name">Owner Name</label>
          <input id="owner_name" name="owner_name" value="<?=escapeHtml($formData['owner_name'])?>" required>
        </div>
        <div class="form-group">
          <label for="phone">Phone</label>
          <input id="phone" name="phone" value="<?=escapeHtml($formData['phone'])?>" required>
        </div>
        <div class="form-group">
          <label for="email">Email</label>
          <input id="email" name="email" value="<?=escapeHtml($formData['email'])?>" required>
        </div>
        <div class="form-group">
          <label for="type">Type</label>
          <input id="type" name="type" value="<?=escapeHtml($formData['type'])?>" required>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn">Update Restaurant</button>
          <a href="restaurant-detail.php?id=<?= (int)$id ?>" class="btn btn-secondary">Cancel</a>
        </div>
  </form>
  <?php endif; ?>

  <?php if (!$showConfirmation): ?>
  <section class="management-form-card" style="margin-top: 1.5rem;">
    <h3>Membership</h3>
    <?php if($r['membership'] == 'Premium'): ?>
        <p style="margin: 0.5rem 0 1rem;">This restaurant currently has a Premium membership.</p>
        <form action="../subscription/subscription.php" name="delete_subscription" method="post">
            <input type="hidden" name="form_name" value="delete_subscription">
            <input type="hidden" value="<?=$id?>" name="restaurant_ID">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit" class="btn btn-danger">Unsubscribe from Premium</button>
        </form>
    <?php else: ?> 
        <p style="margin: 0.5rem 0 1rem;">This restaurant currently has a Basic membership.</p>
        <form action="../subscription/subscription.php" name="add_subscription" method="post">
            <input type="hidden" name="form_name" value="add_subscription">
            <input type="hidden" value="<?=$id?>" name="restaurant_ID">
            <input type="hidden" value="35.99" name="amount">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit" class="btn">Subscribe to Premium for $35.99</button>
        </form>
    <?php endif ?>
  </section>
  <?php endif; ?>
</section>
<?php require_once dirname(__DIR__).'/includes/footer.php'; ?>
