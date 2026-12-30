<?php
/* Any text page stored in the contents table, e.g. About */
require 'includes/init.php';
$c = content($_GET['name'] ?? 'about');
$title = $c['title'] ?: 'Page not found';
include 'includes/header.php';
?>
<main class="narrow"><img class="big" src="<?= url('assets/img/travel.svg') ?>" alt=""><h1><?= e($title) ?></h1><p><?= nl2br(e($c['body'])) ?></p></main>
<?php include 'includes/footer.php'; ?>
