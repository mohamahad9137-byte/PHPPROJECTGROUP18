<?php
require '../includes/init.php';
if ($me) { redirect($me['user_type'] === 'admin' ? 'admin/index.php' : 'index.php'); }
$error = '';
if (posted()) {
    $u = row('SELECT * FROM users WHERE username = ?', [input('username')]);
    if (!$u || !password_verify($_POST['password'] ?? '', $u['password'])) { $error = 'Username or password is wrong.'; }
    elseif ($u['status'] !== 'active') { $error = 'This account is not active. Contact the administrator.'; }
    else {
        start_login($u, isset($_POST['remember']));
        redirect($u['user_type'] === 'admin' ? 'admin/index.php' : 'index.php');
    }
}
$title = 'Sign in';
include '../includes/header.php';
?>
<main class="narrow">
  <h1>Sign in</h1>
  <?php if (isset($_GET['expired'])): ?><p class="alert bad">Your session expired after 5 minutes. Please sign in again.</p><?php endif; ?>
  <?php if (isset($_GET['denied'])): ?><p class="alert bad">Please sign in to open that page.</p><?php endif; ?>
  <?php if (isset($_GET['out'])): ?><p class="alert ok">You have logged out.</p><?php endif; ?>
  <?php if ($error): ?><p class="alert bad"><?= e($error) ?></p><?php endif; ?>
  <form method="post" class="box"><?= csrf() ?>
    <label>Username<input name="username" value="<?= e($_COOKIE['remember_user'] ?? '') ?>" required></label>
    <label>Password<input type="password" name="password" required></label>
    <label class="pick"><input type="checkbox" name="remember"> Remember me</label>
    <button class="btn wide">Sign in</button>
    <p><a href="forgot.php">Forgot password?</a> | <a href="register.php">Sign up</a></p>
  </form>
</main>
<?php include '../includes/footer.php'; ?>
