<?php
require '../includes/init.php';
require_login();
if (posted()) { // a customer may cancel only their own booking while it is still pending
    q("UPDATE bookings SET status = 'Cancelled' WHERE id = ? AND user_id = ? AND status = 'Pending'", [(int) input('cancel'), $me['id']]);
    flash('Booking cancelled.'); redirect('customer/bookings.php');
}
$title = 'My bookings';
include '../includes/header.php';
$list = rows('SELECT b.*, p.title, y.id AS pay_id, y.status AS pay_status FROM bookings b JOIN packages p ON p.id = b.package_id
              LEFT JOIN payments y ON y.booking_id = b.id WHERE b.user_id = ? ORDER BY b.id DESC', [$me['id']]);
?>
<main class="wrap"><h1>My bookings</h1>
<?php if (!$list): ?><p>No bookings yet. <a href="<?= url('packages.php') ?>">Browse packages</a></p><?php endif; ?>
<?php foreach ($list as $b): ?>
  <div class="box row">
    <div><h3><?= e($b['title']) ?></h3>GB-<?= $b['id'] ?>, <?= e($b['travel_date']) ?>, $<?= number_format($b['total']) ?></div>
    <span class="badge <?= e($b['status']) ?>"><?= e($b['status']) ?></span>
    <?php if ($b['pay_id']): ?><a class="btn" href="<?= url('receipt.php?id=' . $b['pay_id']) ?>"><?= $b['pay_status'] === 'Paid' ? 'Receipt' : 'Invoice' ?></a>
    <?php elseif ($b['status'] !== 'Cancelled'): ?><a class="btn" href="<?= url('payment.php?booking=' . $b['id']) ?>">Pay now</a><?php endif; ?>
    <?php if ($b['status'] === 'Pending'): ?><form method="post" onsubmit="return confirm('Cancel this booking?')"><?= csrf() ?><button class="btn danger" name="cancel" value="<?= $b['id'] ?>">Cancel</button></form><?php endif; ?>
  </div>
<?php endforeach; ?>
</main>
<?php include '../includes/footer.php'; ?>
