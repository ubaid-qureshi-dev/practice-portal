<?php
session_start();

$errors = [
    'login_error' => $_SESSION['login_error'] ?? '',
    'signup_error' => $_SESSION['signup_error'] ?? ''
];  

$active_form = $_SESSION['active_form'] ?? 'login-form';

session_unset();

function showForm($error) {
    return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}

function isActiveForm($form_name, $active_form) {
    return $active_form === $form_name ? 'active' : '';
}





?>






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login/sign-up</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    

    <div class="container">
        <div class="form-box <?= isActiveForm('login-form', $active_form) ?>" id="login-form">
            <form action="login_signup.php" method="post">
                <h2>Login</h2>
                <?= showForm($errors['login_error']); ?>
                <input type="hidden" name="action" value="login">
                <input type="email" name="email" class="input-field" placeholder="Enter your email" required>
                <input type="password" name="password" class="input-field" placeholder="Enter your password" required>
                <button type="submit" class="submit-btn" name="login" value="1">Login</button>
                <p class="text">Don't have an account? <a href="#" id="signup-query" onclick="showForm('signup-form')">Sign up</a></p>
            </form>
        </div>


        <div class="form-box <?= isActiveForm('signup-form', $active_form); ?>" id="signup-form">
            <form action="login_signup.php" method="post">
                <h2>Sign Up</h2>
                <?= showForm($errors['signup_error']); ?>
                <input type="hidden" name="action" value="signup">
                <input type="text" name="name" class="input-field" placeholder="Enter your name" required>  
                <input type="email" name="email" class="input-field" placeholder="Enter your email" required>
                <input type="password" name="password" class="input-field" placeholder="Enter your password" required>
                <select name="role" id="role">
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
                <button type="submit" class="submit-btn" name="signup" value="1">Sign Up</button>
                <p class="text">Already have an account? <a href="#" id="login-query" onclick="showForm('login-form')">Login</a></p>
            </form>
        </div>
    </div>

<script src="./script.js"></script>
</body>
</html>