<?php
require '../includes/init.php';
require '../includes/user_form.php';
require_login();
$errors = [];
if (posted() && save_user($me, false, $errors)) { flash('Profile updated.'); redirect('customer/profile.php'); }
$title = 'My profile';
include '../includes/header.php';
echo '<main class="narrow"><img id="preview" class="avatar" src="' . avatar($me['picture']) . '" alt=""><h1>My profile</h1>';
user_form($me, false, $errors);
echo '</main>';
include '../includes/footer.php';
