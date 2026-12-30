<?php
/* One page that inserts, lists, updates and deletes every content table.
   Each field is: column => [label, type, options]. A "?" before the type means optional. */
require '../includes/init.php';
require_admin();
$status = ['active', 'inactive'];
$schema = [
  'destinations' => ['name' => ['Name', 'text'], 'country' => ['Country', 'text'], 'description' => ['Description', 'textarea'],
      'price' => ['Starting price', 'number'], 'image' => ['Image', 'image'], 'status' => ['Status', 'select', $status]],
  'packages' => ['destination_id' => ['Destination', 'link', 'SELECT id, name AS label FROM destinations'], 'title' => ['Package name', 'text'],
      'days' => ['Duration (days)', 'number'], 'price' => ['Price per person', 'number'], 'description' => ['Description', 'textarea'],
      'itinerary' => ['Itinerary', 'textarea'], 'included' => ['Included', 'textarea'], 'excluded' => ['Not included', 'textarea'],
      'image' => ['Image', 'image'], 'status' => ['Status', 'select', $status]],
  'bookings' => ['user_id' => ['Customer', 'link', 'SELECT id, username AS label FROM users'], 'package_id' => ['Package', 'link', 'SELECT id, title AS label FROM packages'],
      'travel_date' => ['Travel date', 'date'], 'travelers' => ['Travelers', 'number'], 'plan' => ['Plan', 'select', array_keys(PLANS)],
      'total' => ['Total', 'number'], 'requests' => ['Requests', '?textarea'], 'status' => ['Status', 'select', ['Pending', 'Confirmed', 'Cancelled']]],
  'payments' => ['booking_id' => ['Booking', 'link', "SELECT id, CONCAT('GB-', id) AS label FROM bookings"], 'method' => ['Method', 'select', METHODS],
      'reference' => ['Reference', '?text'], 'amount' => ['Amount', 'number'], 'status' => ['Status', 'select', ['Pending', 'Paid']]],
  'messages' => ['name' => ['Sender', 'text'], 'email' => ['Email', 'email'], 'subject' => ['Subject', 'text'], 'message' => ['Message', 'textarea'],
      'reply' => ['Reply note', '?textarea'], 'status' => ['Reply status', 'select', ['New', 'Replied']]],
  'contents' => ['slug' => ['Page key', 'text'], 'title' => ['Title', 'text'], 'body' => ['Text', 'textarea']],
];
$table = $_GET['table'] ?? '';
if (!isset($schema[$table])) { redirect('admin/index.php'); } // only known table names reach the SQL
$fields = $schema[$table];
$self = "admin/manage.php?table=$table";
$id = (int) ($_GET['id'] ?? 0);
$record = $id ? row("SELECT * FROM $table WHERE id = ?", [$id]) : null;
$links = [];
foreach ($fields as $col => $f) { if ($f[1] === 'link') { $links[$col] = array_column(rows($f[2]), 'label', 'id'); } }
$errors = [];

if (posted()) {
    try {
        if (isset($_POST['delete'])) {
            q("DELETE FROM $table WHERE id = ?", [(int) $_POST['delete']]); flash('Record deleted.'); redirect($self);
        }
        if (isset($_POST['approve']) && ($table === 'bookings' || $table === 'payments')) {
            q("UPDATE $table SET status = ? WHERE id = ?", [$table === 'payments' ? 'Paid' : 'Confirmed', (int) $_POST['approve']]);
            flash('Status updated.'); redirect($self);
        }
        $data = [];
        foreach ($fields as $col => [$label, $type]) {
            if ($type === 'image') { $data[$col] = upload($col, isset($_POST['remove_image']) ? '' : ($record[$col] ?? ''), $errors); continue; }
            $value = input($col); $optional = $type[0] === '?'; $type = ltrim($type, '?');
            if ($value === '' && !$optional) { $errors[] = "$label is required."; }
            elseif ($type === 'number' && (!is_numeric($value) || $value < 0)) { $errors[] = "$label must be a positive number."; }
            elseif ($type === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) { $errors[] = "$label is not a valid email."; }
            elseif ($type === 'date' && !strtotime($value)) { $errors[] = "$label is not a valid date."; }
            elseif ($type === 'select' && !in_array($value, $fields[$col][2], true)) { $errors[] = "Choose a valid $label."; }
            elseif ($type === 'link' && !isset($links[$col][$value])) { $errors[] = "Choose a valid $label."; }
            $data[$col] = $value;
        }
        if (!$errors) {
            $cols = array_keys($data);
            if ($record) { q("UPDATE $table SET " . implode(' = ?, ', $cols) . ' = ? WHERE id = ?', [...array_values($data), $id]); }
            else { q("INSERT INTO $table (" . implode(',', $cols) . ') VALUES (' . rtrim(str_repeat('?,', count($cols)), ',') . ')', array_values($data)); }
            flash('Saved successfully.'); redirect($self);
        }
    } catch (mysqli_sql_exception $ex) {
        $errors[] = 'Database refused the change. The record may be in use, or the value already exists.';
    }
}
$title = ucfirst($table);
include '../includes/header.php';
echo '<div class="layout">'; include '../includes/admin_menu.php'; echo "<main><h1>$title</h1>";
foreach ($errors as $x) { echo '<p class="alert bad">' . e($x) . '</p>'; }

if (isset($_GET['id'])) { /* ---- add / edit form ---- */
    echo '<form method="post" enctype="multipart/form-data" class="box">' . csrf();
    foreach ($fields as $col => $f) {
        [$label, $type] = $f;
        $value = e($_POST[$col] ?? $record[$col] ?? '');
        $req = $type[0] === '?' || $type === 'image' ? '' : ' required';
        $type = ltrim($type, '?');
        echo "<label>$label";
        if ($type === 'textarea') { echo "<textarea name=\"$col\"$req>$value</textarea>"; }
        elseif ($type === 'select' || $type === 'link') {
            $options = $type === 'link' ? $links[$col] : array_combine($f[2], $f[2]);
            echo "<select name=\"$col\"$req>";
            foreach ($options as $k => $o) { echo '<option value="' . e($k) . '"' . ($value === e($k) ? ' selected' : '') . '>' . e($o) . '</option>'; }
            echo '</select>';
        }
        elseif ($type === 'image') { echo "<input type=\"file\" name=\"$col\" accept=\"image/jpeg,image/png,image/webp\">";
            if ($value) { echo '<span class="pick"><input type="checkbox" name="remove_image"> Remove current image</span>'; } }
        else { echo "<input type=\"$type\" name=\"$col\" value=\"$value\"" . ($type === 'number' ? ' min="0" step="any"' : '') . "$req>"; }
        echo '</label>';
    }
    echo '<button class="btn">Save</button> <a href="' . url($self) . '">Cancel</a></form>';
} else { /* ---- list ---- */
    echo '<a class="btn" href="' . url("$self&id=0") . '">Add new</a><table><tr><th>ID</th>';
    $show = array_slice(array_filter($fields, fn($f) => ltrim($f[1], '?') !== 'textarea' && $f[1] !== 'image'), 0, 5, true);
    foreach ($show as $f) { echo "<th>$f[0]</th>"; }
    echo '<th>Actions</th></tr>';
    foreach (rows("SELECT * FROM $table ORDER BY id DESC") as $r) {
        echo "<tr><td>{$r['id']}</td>";
        foreach ($show as $col => $f) { echo '<td>' . e($links[$col][$r[$col]] ?? $r[$col]) . '</td>'; }
        echo '<td class="row"><a class="btn alt" href="' . url("$self&id={$r['id']}") . '">Edit</a>';
        if ($table === 'payments') { echo '<a class="btn" href="' . url('receipt.php?id=' . $r['id']) . '">' . ($r['status'] === 'Paid' ? 'Receipt' : 'Invoice') . '</a>'; }
        if (($table === 'payments' && $r['status'] === 'Pending') || ($table === 'bookings' && $r['status'] === 'Pending')) {
            echo '<form method="post">' . csrf() . '<button class="btn" name="approve" value="' . $r['id'] . '">' . ($table === 'payments' ? 'Mark paid' : 'Confirm') . '</button></form>';
        }
        echo '<form method="post" onsubmit="return confirm(\'Delete this record?\')">' . csrf() . '<button class="btn danger" name="delete" value="' . $r['id'] . '">Delete</button></form></td></tr>';
    }
    echo '</table>';
}
echo '</main></div>';
include '../includes/footer.php';
