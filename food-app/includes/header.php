<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodieFind</title>
  <link rel="stylesheet" href="<?= $basePath ?? '.' ?>/css/styles.css">
</head>
<body>
  <header>
    <a href="<?= $basePath ?? '.' ?>/home.php" class="logo">FoodieFind</a>
    <nav>
      <a href="<?= $basePath ?? '.' ?>/home.php">Home</a>
      <a href="<?= $basePath ?? '.' ?>/member/myreviews.php">My reviews</a>
      <a href="<?= $basePath ?? '.' ?>/logout.php">Logout</a>
    </nav>
  </header>
  <main class="container">