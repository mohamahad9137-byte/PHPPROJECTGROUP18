<?php
/* One user form, shared by registration, profile and the admin dashboard (insert and update). */
function save_user($user, $is_admin, &$errors) {
    global $conn;
    $d = [];
    foreach (['first_name', 'last_name', 'sex', 'username', 'email', 'phone', 'user_type', 'status'] as $k) { $d[$k] = input($k); }
    // Only an administrator may choose the user type and status
    if (!$is_admin) { $d['user_type'] = $user['user_type'] ?? 'customer'; $d['status'] = $user['status'] ?? 'active'; }
    $pass = $_POST['password'] ?? '';
    if (strlen($d['first_name']) < 2 || strlen($d['last_name']) < 2) { $errors[] = 'First and last name need at least 2 letters.'; }
    if (!in_array($d['sex'], ['Male', 'Female'], true)) { $errors[] = 'Choose the sex.'; }
    if (!preg_match('/^\w{3,30}$/', $d['username'])) { $errors[] = 'Username: 3 to 30 letters, numbers or _.'; }
    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) { $errors[] = 'Enter a valid email.'; }
    if (!preg_match('/^\+?[0-9 ]{7,15}$/', $d['phone'])) { $errors[] = 'Enter a valid phone number.'; }
    if (!in_array($d['user_type'], ['admin', 'customer'], true) || !in_array($d['status'], ['active', 'not active'], true)) { $errors[] = 'Invalid type or status.'; }
    if ((!$user || $pass !== '') && strlen($pass) < 8) { $errors[] = 'Password needs at least 8 characters.'; }
    if ($pass !== ($_POST['confirm'] ?? '')) { $errors[] = 'Passwords do not match.'; }
    if (row('SELECT id FROM users WHERE (username = ? OR email = ?) AND id <> ?', [$d['username'], $d['email'], $user['id'] ?? 0])) { $errors[] = 'Username or email is already used.'; }
    $old = $user['picture'] ?? '';
    $d['picture'] = upload('picture', isset($_POST['remove_picture']) ? '' : $old, $errors);
    if ($errors) { return 0; }
    if ($pass !== '') { $d['password'] = password_hash($pass, PASSWORD_DEFAULT); }
    if ($old && $old !== $d['picture']) { @unlink(__DIR__ . '/../uploads/' . basename($old)); }
    $cols = array_keys($d);
    if ($user) {
        q('UPDATE users SET ' . implode(' = ?, ', $cols) . ' = ? WHERE id = ?', [...array_values($d), $user['id']]);
        return $user['id'];
    }
    q('INSERT INTO users (' . implode(',', $cols) . ') VALUES (' . rtrim(str_repeat('?,', count($cols)), ',') . ')', array_values($d));
    return $conn->insert_id;
}
function user_form($user, $is_admin, $errors) {
    $v = fn($k) => e($_POST[$k] ?? $user[$k] ?? '');
    $select = function ($name, $label, $options) use ($v) {
        echo "<label>$label<select name=\"$name\" required>";
        foreach ($options as $o) { echo '<option' . ($v($name) === $o ? ' selected' : '') . ">$o</option>"; }
        echo '</select></label>';
    };
    foreach ($errors as $x) { echo '<p class="alert bad">' . e($x) . '</p>'; }
    echo '<form method="post" enctype="multipart/form-data" class="box form-grid">' . csrf();
    echo '<label>User ID<input value="' . e($user['id'] ?? 'Automatic') . '" disabled></label>';
    echo '<label>First name<input name="first_name" value="' . $v('first_name') . '" required minlength="2"></label>';
    echo '<label>Last name<input name="last_name" value="' . $v('last_name') . '" required minlength="2"></label>';
    $select('sex', 'Sex', ['Male', 'Female']);
    echo '<label>Username<input name="username" value="' . $v('username') . '" required pattern="\w{3,30}"></label>';
    echo '<label>Password<input type="password" name="password" minlength="8"' . ($user ? ' placeholder="Leave empty to keep"' : ' required') . '></label>';
    echo '<label>Confirm password<input type="password" name="confirm"' . ($user ? '' : ' required') . '></label>';
    echo '<label>Phone<input name="phone" value="' . $v('phone') . '" required></label>';
    echo '<label>Email<input type="email" name="email" value="' . $v('email') . '" required></label>';
    echo '<label>Profile picture<input type="file" name="picture" accept="image/jpeg,image/png,image/webp" onchange="var i=document.getElementById(\'preview\'); if(i && this.files[0]) i.src=URL.createObjectURL(this.files[0]);"></label>';
    if (!empty($user['picture'])) { echo '<label class="pick"><input type="checkbox" name="remove_picture"> Remove current picture</label>'; }
    $select('user_type', 'User type', $is_admin ? ['customer', 'admin'] : [$user['user_type'] ?? 'customer']);
    $select('status', 'User status', $is_admin ? ['active', 'not active'] : [$user['status'] ?? 'active']);
    echo '<div class="row"><button type="reset" class="btn alt">Reset</button><button class="btn">Submit</button></div></form>';
}
