<?php
/* Classroom version (no email server): customers prove who they are with username, email and phone.
   A real website should email a one-time reset link instead. */
require '../includes/init.php';
$error = '';
if (posted()) {
    $u = row("SELECT id FROM users WHERE username = ? AND email = ? AND phone = ? AND user_type = 'customer'", [input('username'), input('email'), input('phone')]);
    $pass = $_POST['password'] ?? '';
    if (!$u) { $error = 'Those details do not match a customer account.'; }
    elseif (strlen($pass) < 8) { $error = 'Password needs at least 8 characters.'; }
    else {
        q('UPDATE users SET password = ?, remember_token = NULL WHERE id = ?', [password_hash($pass, PASSWORD_DEFAULT), $u['id']]);
        flash('Password changed.'); redirect('auth/login.php');
    }
}
$title = 'Forgot password';
include '../includes/header.php';
?>
<main class="narrow"><h1>Reset password</h1>
  <?php if ($error): ?><p class="alert bad"><?= e($error) ?></p><?php endif; ?>
  <form method="post" class="box"><?= csrf() ?>
    <label>Username<input name="username" required></label>
    <label>Email<input type="email" name="email" required></label>
    <label>Phone<input name="phone" required></label>
    <label>New password<input type="password" name="password" minlength="8" required></label>
    <button class="btn wide">Reset password</button>
  </form>
</main>
<?php include '../includes/footer.php'; ?>
