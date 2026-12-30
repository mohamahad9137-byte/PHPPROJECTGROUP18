<?php
/* Users and customers: insert, select, update, delete */
require '../includes/init.php';
require '../includes/user_form.php';
require_admin();
$errors = [];
$id = (int) ($_GET['id'] ?? 0);
$user = $id ? row('SELECT * FROM users WHERE id = ?', [$id]) : null;
if (posted()) {
    if (isset($_POST['delete'])) {
        if ((int) $_POST['delete'] === (int) $me['id']) { flash('You cannot delete your own account.'); }
        else { q('DELETE FROM users WHERE id = ?', [(int) $_POST['delete']]); flash('User deleted.'); }
        redirect('admin/users.php');
    }
    // An admin cannot lock themselves out
    if ($id === (int) $me['id']) { $_POST['user_type'] = 'admin'; $_POST['status'] = 'active'; }
    if (save_user($user, true, $errors)) { flash('User saved.'); redirect('admin/users.php'); }
}
$title = 'Users';
include '../includes/header.php';
echo '<div class="layout">'; include '../includes/admin_menu.php'; echo '<main>';
if (isset($_GET['id'])) {
    echo '<h1>' . ($user ? 'Edit user' : 'Add user') . '</h1>';
    user_form($user, true, $errors);
} else {
    $search = '%' . trim($_GET['search'] ?? '') . '%';
    $type = ($_GET['type'] ?? '') === 'customer' ? 'customer' : '%';
    echo '<h1>' . ($type === '%' ? 'Users' : 'Customers') . '</h1><a class="btn" href="users.php?id=0">Add user</a>';
    echo '<form class="search"><input name="search" placeholder="Search name or username"><input type="hidden" name="type" value="' . e($type) . '"><button class="btn">Search</button></form>';
    echo '<table><tr><th></th><th>Name</th><th>Username</th><th>Email</th><th>Phone</th><th>Type</th><th>Status</th><th>Bookings</th><th>Actions</th></tr>';
    foreach (rows("SELECT u.*, (SELECT COUNT(*) FROM bookings b WHERE b.user_id = u.id) AS total FROM users u
                   WHERE user_type LIKE ? AND CONCAT(first_name, ' ', last_name, ' ', username) LIKE ?", [$type, $search]) as $u) {
        echo '<tr><td><img class="thumb" src="' . avatar($u['picture']) . '" alt=""></td><td>' . e($u['first_name'] . ' ' . $u['last_name']) . '</td><td>' . e($u['username'])
           . '</td><td>' . e($u['email']) . '</td><td>' . e($u['phone']) . '</td><td>' . e($u['user_type']) . '</td><td>' . e($u['status']) . '</td><td>' . $u['total']
           . '</td><td class="row"><a class="btn alt" href="users.php?id=' . $u['id'] . '">Edit</a><form method="post" onsubmit="return confirm(\'Delete this user and their bookings?\')">'
           . csrf() . '<button class="btn danger" name="delete" value="' . $u['id'] . '">Delete</button></form></td></tr>';
    }
    echo '</table>';
}
echo '</main></div>';
include '../includes/footer.php';
