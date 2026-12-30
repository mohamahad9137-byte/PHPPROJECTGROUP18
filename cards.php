<?php
/* Reusable card lists */
function destination_cards($list) {
    echo '<div class="grid">';
    foreach ($list as $d) {
        echo '<article class="card"><img src="' . image($d['image'], $d['name']) . '" alt="' . e($d['name']) . '">'
           . '<h3>' . e($d['name']) . '</h3><p>' . e($d['country']) . '. ' . e($d['description']) . '</p>'
           . '<strong>From $' . number_format($d['price']) . '</strong>'
           . '<a class="btn" href="' . url('packages.php?destination=' . $d['id']) . '">View packages</a></article>';
    }
    echo $list ? '</div>' : '<p>No destinations found. Try another search.</p></div>';
}
function package_cards($list) {
    echo '<div class="grid">';
    foreach ($list as $p) {
        echo '<article class="card"><img src="' . image($p['image'], $p['destination']) . '" alt="' . e($p['title']) . '">'
           . '<h3>' . e($p['title']) . '</h3><p>' . e($p['days']) . ' days, ' . e($p['destination']) . '</p>'
           . '<strong>$' . number_format($p['price']) . '</strong>'
           . '<a class="btn" href="' . url('package.php?id=' . $p['id']) . '">Package details</a></article>';
    }
    echo $list ? '</div>' : '<p>No packages found.</p></div>';
}
const PACKAGE_SQL = "SELECT p.*, d.name AS destination FROM packages p JOIN destinations d ON d.id = p.destination_id WHERE p.status = 'active' AND d.status = 'active'";
