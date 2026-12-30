<?php
require 'includes/init.php';
$errors = [];
if (posted()) {
    [$name, $email, $subject, $message] = [input('name'), input('email'), input('subject'), input('message')];
    if (strlen($name) < 2) { $errors[] = 'Enter your name.'; }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Enter a valid email.'; }
    if ($subject === '' || strlen($message) < 5) { $errors[] = 'Enter a subject and a message.'; }
    if (!$errors) {
        q('INSERT INTO messages (name, email, subject, message) VALUES (?,?,?,?)', [$name, $email, $subject, $message]);
        flash('Thank you. Your message was sent.'); redirect('contact.php');
    }
}
$c = content('contact'); $title = $c['title'];
include 'includes/header.php';
?>
<main class="narrow">
  <img class="big" src="<?= url('assets/img/zanzibar.svg') ?>" alt="">
  <h1><?= e($title) ?></h1><p><?= nl2br(e($c['body'])) ?></p>
  <?php foreach ($errors as $x): ?><p class="alert bad"><?= e($x) ?></p><?php endforeach; ?>
  <form method="post" class="box"><?= csrf() ?>
    <label>Name<input name="name" maxlength="80" required></label>
    <label>Email<input type="email" name="email" maxlength="120" required></label>
    <label>Subject<input name="subject" maxlength="120" required></label>
    <label>Message<textarea name="message" minlength="5" maxlength="1000" required></textarea></label>
    <button class="btn">Send message</button>
  </form>
</main>
<?php include 'includes/footer.php'; ?>
