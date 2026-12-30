<?php
require '../includes/init.php';
require '../includes/user_form.php';
$errors = [];
if (posted() && save_user(null, false, $errors)) { flash('Account created. You can sign in now.'); redirect('auth/login.php'); }
$title = 'Sign up';
include '../includes/header.php';
echo '<main class="narrow"><h1>Create account</h1>';
user_form(null, false, $errors);
echo '</main>';
include '../includes/footer.php';
