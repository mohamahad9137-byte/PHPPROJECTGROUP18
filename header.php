<?php /* Page header and horizontal navigation. Set $title before including. */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'GetBack') ?> | GetBack</title>
  <link rel="icon" href="<?= url('assets/img/logo.svg') ?>">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body>
<header class="top">
  <a class="brand" href="<?= url('index.php') ?>"><img src="<?= url('assets/img/logo.svg') ?>" alt=""><span>Get<b>Back</b></span></a>
  <nav>
    <a href="<?= url('index.php') ?>">Home</a>
    <a href="<?= url('destinations.php') ?>">Destinations</a>
    <a href="<?= url('packages.php') ?>">Packages</a>
    <a href="<?= url('page.php?name=about') ?>">About</a>
    <a href="<?= url('contact.php') ?>">Contact</a>
    <?php if ($me): ?>
      <?php if ($me['user_type'] === 'admin'): ?><a href="<?= url('admin/index.php') ?>">Dashboard</a>
      <?php else: ?><a href="<?= url('customer/bookings.php') ?>">My bookings</a><?php endif; ?>
      <a href="<?= url('customer/profile.php') ?>"><img class="mini" src="<?= avatar($me['picture']) ?>" alt=""><?= e($me['first_name']) ?></a>
      <a class="btn" href="<?= url('auth/logout.php') ?>">Log out</a>
    <?php else: ?>
      <a href="<?= url('auth/login.php') ?>">Sign in</a>
      <a class="btn" href="<?= url('auth/register.php') ?>">Sign up</a>
    <?php endif; ?>
  </nav>
</header>
<script>document.querySelectorAll("nav a:not(.btn)").forEach(function(a){if(a.href===location.href)a.className="on"});</script>
<?php if ($m = flash()): ?><p class="alert ok"><?= e($m) ?></p><?php endif; ?>
