<?php
/* Step 3: choose a payment method. Demo only: no real money moves and no PIN or card number is collected. */
require 'includes/init.php';
require_login();
$b = row('SELECT b.*, p.title FROM bookings b JOIN packages p ON p.id = b.package_id WHERE b.id = ? AND b.user_id = ?',
         [(int) ($_GET['booking'] ?? 0), $me['id']]) or redirect('customer/bookings.php');
if ($old = row('SELECT id FROM payments WHERE booking_id = ?', [$b['id']])) { redirect('receipt.php?id=' . $old['id']); }
$errors = [];
if (posted()) {
    $method = input('method'); $ref = input('reference');
    if (!in_array($method, METHODS, true)) { $errors[] = 'Choose a payment method.'; }
    if ($method !== 'Cash at office' && !preg_match('/^[A-Za-z0-9+@._ -]{5,60}$/', $ref)) { $errors[] = 'Enter your phone number, email or transfer reference.'; }
    if (!$errors) {
        q('INSERT INTO payments (booking_id, method, reference, amount) VALUES (?,?,?,?)', [$b['id'], $method, $ref, $b['total']]);
        redirect('receipt.php?id=' . $conn->insert_id);
    }
}
$title = 'Payment';
include 'includes/header.php';
?>
<main class="narrow">
  <h1>Pay $<?= number_format($b['total'], 2) ?></h1><p><?= e($b['title']) ?>, <?= e($b['plan']) ?> plan</p>
  <?php foreach ($errors as $x): ?><p class="alert bad"><?= e($x) ?></p><?php endforeach; ?>
  <form method="post" class="box">
    <?= csrf() ?>
    <div class="methods"><?php foreach (METHODS as $m): ?><label class="pick"><input type="radio" name="method" value="<?= e($m) ?>" required> <?= e($m) ?></label><?php endforeach; ?></div>
    <label>Phone number, email or transfer reference<input name="reference" maxlength="60"></label>
    <button class="btn wide">Submit payment</button>
    <small>Your payment shows as Pending until an administrator confirms it. Never enter a PIN here.</small>
  </form>
</main>
<?php include 'includes/footer.php'; ?>
