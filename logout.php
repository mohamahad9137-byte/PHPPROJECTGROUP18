<?php
/* Ask first, then destroy the session and cookies */
require '../includes/init.php';
if (posted()) {
    if ($me) { forget_token($me['id']); }
    $_SESSION = [];
    cookie(session_name(), '', time() - 3600);
    cookie('remember_user', '', time() - 3600);
    session_destroy();
    redirect('auth/login.php?out=1');
}
require_login();
$title = 'Log out';
include '../includes/header.php';
?>
<main class="narrow"><form method="post" class="box center"><?= csrf() ?>
  <h1>Log out?</h1><p>Signed in as <?= e($me['username']) ?></p>
  <button class="btn danger wide">Yes, log me out</button><a href="<?= url('index.php') ?>">Stay signed in</a>
</form></main>
<?php include '../includes/footer.php'; ?>
