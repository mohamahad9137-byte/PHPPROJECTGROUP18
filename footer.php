<?php $f = content('footer'); ?>
<footer>
  <div><strong>Get<b>Back</b></strong><p><?= e($f['body']) ?></p></div>
  <div><h4>Explore</h4><a href="<?= url('destinations.php') ?>">Destinations</a><a href="<?= url('packages.php') ?>">Packages</a></div>
  <div><h4>Company</h4><a href="<?= url('page.php?name=about') ?>">About us</a><a href="<?= url('contact.php') ?>">Contact</a></div>
  <div><h4>Contact</h4><p><?= nl2br(e(content('contact')['body'])) ?></p></div>
  <small>&copy; <?= date('Y') ?> GetBack. All rights reserved.</small>
</footer>
<?php if ($me): ?><script>window.sessionLimit = <?= SESSION_LIMIT ?>; window.loginUrl = <?= json_encode(url('auth/login.php?expired=1')) ?>;</script>
<script src="<?= url('assets/js/session.js') ?>"></script><?php endif; ?>
</body>
</html>
