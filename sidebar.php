<aside class="side">
  <h3>Destinations</h3>
  <?php foreach (rows("SELECT id, name FROM destinations WHERE status = 'active' ORDER BY name") as $d): ?>
    <a href="<?= url('packages.php?destination=' . $d['id']) ?>"><?= e($d['name']) ?></a>
  <?php endforeach; ?>
  <h3>We accept</h3>
  <p><?= e(implode(', ', METHODS)) ?></p>
</aside>
