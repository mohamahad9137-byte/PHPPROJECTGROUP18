<?php
/* Step 1 and 2: traveler details and price plan */
require 'includes/init.php';
require 'includes/cards.php';
require_login();
$p = row(PACKAGE_SQL . ' AND p.id = ?', [(int) ($_GET['package'] ?? 0)]) or redirect('packages.php');
$errors = [];
if (posted()) {
    $date = input('travel_date'); $n = (int) input('travelers'); $plan = input('plan');
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || $date <= date('Y-m-d')) { $errors[] = 'Choose a travel date in the future.'; }
    if ($n < 1 || $n > 20) { $errors[] = 'Travelers must be between 1 and 20.'; }
    if (!isset(PLANS[$plan])) { $errors[] = 'Choose a price plan.'; }
    if (!$errors) {
        $total = round($p['price'] * PLANS[$plan]) * $n; // calculated on the server, never taken from the form
        q('INSERT INTO bookings (user_id, package_id, travel_date, travelers, plan, total, requests) VALUES (?,?,?,?,?,?,?)',
          [$me['id'], $p['id'], $date, $n, $plan, $total, input('requests')]);
        redirect('payment.php?booking=' . $conn->insert_id);
    }
}
$title = 'Book your trip';
include 'includes/header.php';
?>
<main class="narrow">
  <h1>Book <?= e($p['title']) ?></h1>
  <?php foreach ($errors as $x): ?><p class="alert bad"><?= e($x) ?></p><?php endforeach; ?>
  <form method="post" class="box">
    <?= csrf() ?>
    <label>Full name<input value="<?= e($me['first_name'] . ' ' . $me['last_name']) ?>" disabled></label>
    <label>Travel date<input type="date" name="travel_date" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required></label>
    <label>Number of travelers<input type="number" name="travelers" min="1" max="20" value="1" required></label>
    <fieldset><legend>Price plan per person</legend>
      <?php foreach (PLANS as $name => $factor): ?>
        <label class="pick"><input type="radio" name="plan" value="<?= $name ?>" required> <?= $name ?> <b>$<?= number_format(round($p['price'] * $factor)) ?></b></label>
      <?php endforeach; ?>
    </fieldset>
    <label>Special requests<textarea name="requests" maxlength="500"></textarea></label>
    <button class="btn wide">Continue to payment</button>
  </form>
</main>
<?php include 'includes/footer.php'; ?>
