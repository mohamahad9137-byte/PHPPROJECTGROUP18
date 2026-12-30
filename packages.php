<?php
require 'includes/init.php';
require 'includes/cards.php';
$title = 'Packages';
$id = (int) ($_GET['destination'] ?? 0);
include 'includes/header.php';
?>
<main class="wrap">
  <h1><?= e(content('packages')['title']) ?></h1>
  <?php package_cards($id ? rows(PACKAGE_SQL . ' AND d.id = ?', [$id]) : rows(PACKAGE_SQL)); ?>
</main>
<?php include 'includes/footer.php'; ?>
