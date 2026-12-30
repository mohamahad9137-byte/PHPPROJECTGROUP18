<aside class="side dark">
  <?php
  $menu = ['admin/index.php' => 'Overview', 'admin/users.php' => 'Users', 'admin/users.php?type=customer' => 'Customers'];
  foreach (['destinations', 'packages', 'bookings', 'payments', 'messages', 'contents'] as $t) { $menu["admin/manage.php?table=$t"] = ucfirst($t); }
  $menu += ['admin/reports.php' => 'Reports', 'customer/profile.php' => 'Settings', 'auth/logout.php' => 'Log out'];
  foreach ($menu as $link => $label): ?><a href="<?= url($link) ?>"><?= $label ?></a><?php endforeach; ?>
</aside>
