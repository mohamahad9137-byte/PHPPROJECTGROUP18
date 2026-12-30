<?php
require '../includes/init.php';
require_admin();
$title = 'Reports';
include '../includes/header.php';
$reports = [
  'Bookings per month' => "SELECT DATE_FORMAT(created_at, '%Y-%m') AS name, COUNT(*) AS bookings, SUM(total) AS value FROM bookings GROUP BY name ORDER BY name",
  'Popular packages' => 'SELECT p.title AS name, COUNT(*) AS bookings, SUM(b.total) AS value FROM bookings b JOIN packages p ON p.id = b.package_id GROUP BY p.id, p.title ORDER BY bookings DESC',
  'Top customers' => 'SELECT u.username AS name, COUNT(*) AS bookings, SUM(b.total) AS value FROM bookings b JOIN users u ON u.id = b.user_id GROUP BY u.id, u.username ORDER BY value DESC LIMIT 10'];
?>
<div class="layout"><?php include '../includes/admin_menu.php'; ?><main><h1>Reports</h1>
<button class="btn noprint" onclick="window.print()">Save as PDF / Print</button>
<?php foreach ($reports as $heading => $sql): ?>
  <h2><?= $heading ?></h2><table><tr><th>Name</th><th>Bookings</th><th>Value ($)</th></tr>
  <?php foreach (rows($sql) as $r): ?><tr><td><?= e($r['name']) ?></td><td><?= $r['bookings'] ?></td><td><?= number_format($r['value']) ?></td></tr><?php endforeach; ?></table>
<?php endforeach; ?>
</main></div>
<?php include '../includes/footer.php'; ?>
