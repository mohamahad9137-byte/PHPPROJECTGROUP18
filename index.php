<?php
require '../includes/init.php';
require_admin();
$title = 'Dashboard';
include '../includes/header.php';
$stats = [
  'Users' => 'SELECT COUNT(*) n FROM users', 'Destinations' => 'SELECT COUNT(*) n FROM destinations',
  'Packages' => 'SELECT COUNT(*) n FROM packages', 'Bookings' => 'SELECT COUNT(*) n FROM bookings',
  'Pending bookings' => "SELECT COUNT(*) n FROM bookings WHERE status = 'Pending'",
  'Revenue ($)' => "SELECT COALESCE(SUM(amount), 0) n FROM payments WHERE status = 'Paid'"];
?>
<div class="layout"><?php include '../includes/admin_menu.php'; ?><main>
  <h1>Welcome, <?= e($me['first_name']) ?></h1>
  <div class="grid"><?php foreach ($stats as $label => $sql): ?><div class="box"><?= $label ?><h2><?= number_format(row($sql)['n']) ?></h2></div><?php endforeach; ?></div>
  <h2>Latest bookings</h2>
  <table><tr><th>Booking</th><th>Customer</th><th>Total</th><th>Status</th></tr>
  <?php foreach (rows('SELECT b.id, u.username, b.total, b.status FROM bookings b JOIN users u ON u.id = b.user_id ORDER BY b.id DESC LIMIT 8') as $b): ?>
    <tr><td>GB-<?= $b['id'] ?></td><td><?= e($b['username']) ?></td><td>$<?= number_format($b['total']) ?></td><td><span class="badge <?= e($b['status']) ?>"><?= e($b['status']) ?></span></td></tr>
  <?php endforeach; ?></table>
</main></div>
<?php include '../includes/footer.php'; ?>
