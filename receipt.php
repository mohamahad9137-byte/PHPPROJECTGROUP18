<?php
/* Step 4: receipt (Paid) or invoice (Pending). "Save as PDF" uses the browser's print window. */
require 'includes/init.php';
require_login();
$r = row('SELECT y.*, b.user_id, b.travel_date, b.travelers, b.plan, p.title, u.first_name, u.last_name, u.phone
          FROM payments y JOIN bookings b ON b.id = y.booking_id JOIN packages p ON p.id = b.package_id
          JOIN users u ON u.id = b.user_id WHERE y.id = ?', [(int) ($_GET['id'] ?? 0)]);
if (!$r || ($r['user_id'] != $me['id'] && $me['user_type'] !== 'admin')) { redirect('index.php'); }
$paid = $r['status'] === 'Paid';
$title = $paid ? 'Receipt' : 'Invoice';
include 'includes/header.php';
$lines = ['Number' => 'PAY-' . str_pad($r['id'], 5, '0', STR_PAD_LEFT), 'Date' => $r['created_at'],
    'Customer' => $r['first_name'] . ' ' . $r['last_name'], 'Phone' => $r['phone'], 'Booking' => 'GB-' . $r['booking_id'],
    'Package' => $r['title'] . ' (' . $r['plan'] . ')', 'Travel date' => $r['travel_date'], 'Travelers' => $r['travelers'],
    'Method' => $r['method'], 'Total' => '$' . number_format($r['amount'], 2),
    'Balance due' => '$' . number_format($paid ? 0 : $r['amount'], 2)];
?>
<main class="narrow">
  <div class="box">
    <h1>GetBack <?= $title ?></h1>
    <span class="badge <?= e($r['status']) ?>"><?= e($r['status']) ?></span>
    <table><?php foreach ($lines as $k => $v): ?><tr><th><?= $k ?></th><td><?= e($v) ?></td></tr><?php endforeach; ?></table>
    <button class="btn wide noprint" onclick="window.print()">Save as PDF / Print</button>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
