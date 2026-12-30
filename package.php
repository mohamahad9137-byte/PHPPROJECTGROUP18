<?php
require 'includes/init.php';
require 'includes/cards.php';
$p = row(PACKAGE_SQL . ' AND p.id = ?', [(int) ($_GET['id'] ?? 0)]) or redirect('packages.php');
$title = $p['title'];
include 'includes/header.php';
?>
<main class="wrap two">
  <div>
    <img class="big" src="<?= image($p['image'], $p['destination']) ?>" alt="">
    <h1><?= e($p['title']) ?></h1>
    <p><?= e($p['description']) ?></p>
    <?php foreach (['itinerary' => 'Itinerary', 'included' => 'Included', 'excluded' => 'Not included'] as $key => $label): ?>
      <h3><?= $label ?></h3><p><?= nl2br(e($p[$key])) ?></p>
    <?php endforeach; ?>
  </div>
  <div class="box">
    <h2>$<?= number_format($p['price']) ?></h2><p>per person, <?= e($p['days']) ?> days in <?= e($p['destination']) ?></p>
    <a class="btn wide" href="<?= url('book.php?package=' . $p['id']) ?>">Book now</a>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
