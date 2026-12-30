<?php
require 'includes/init.php';
require 'includes/cards.php';
$title = 'Destinations';
$search = trim($_GET['search'] ?? '');
$like = "%$search%";
include 'includes/header.php';
?>
<main class="wrap">
  <h1><?= e(content('destinations')['title']) ?></h1>
  <form class="search"><input name="search" value="<?= e($search) ?>" placeholder="Name or country" maxlength="60"><button class="btn">Search</button></form>
  <?php destination_cards(rows("SELECT * FROM destinations WHERE status = 'active' AND (name LIKE ? OR country LIKE ?)", [$like, $like])); ?>
</main>
<?php include 'includes/footer.php'; ?>
